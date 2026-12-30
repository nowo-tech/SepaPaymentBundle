# Feature Specification: SepaPaymentBundle baseline (100% code coverage)

**Feature Branch**: `001-baseline`  
**Created**: 2026-07-07  
**Status**: Active  
**Input**: Backfill GitHub Spec Kit baseline documenting 100% of production code in `src/`.

**Related docs**: [`docs/SPEC-DRIVEN-DEVELOPMENT.md`](../../docs/SPEC-DRIVEN-DEVELOPMENT.md), [`docs/CONFIGURATION.md`](../../docs/CONFIGURATION.md), [`docs/USAGE.md`](../../docs/USAGE.md)  
**Code inventory (traceability)**: [`code-inventory.md`](code-inventory.md)

---

## Summary

**Package**: `nowo-tech/sepa-payment-bundle`  
**Configuration root**: `nowo_sepa_payment`

Symfony bundle for SEPA payment operations: ISO 20022 XML generation (pain.001 credit transfer, pain.008 direct debit), parsing, IBAN/BIC/credit-card validation, mandate management, export, Spanish CCC conversion, and console utilities.

---

## User Scenarios & Testing

See user stories US-01…US-05 in [`docs/SPEC-DRIVEN-DEVELOPMENT.md`](../../docs/SPEC-DRIVEN-DEVELOPMENT.md).

### User Story 1 — Generate bank-ready XML (Priority: P1)

**Given** populated `CreditTransferData` or `DirectDebitData`, **When** the integrator calls the generator service, **Then** pain.001 or pain.008 XML is returned, optionally XSD-validated, with before/after events dispatched.

### User Story 2 — Validate IBAN/BIC before export (Priority: P1)

**Given** an invalid IBAN, **When** `IbanValidator` or `#[Iban]` runs, **Then** validation fails with translatable message; cached validators reuse results when enabled.

### User Story 3 — Manage direct debit mandates (Priority: P2)

**Given** a new mandate, **When** `MandateService::create()` runs, **Then** status/sequence transitions are tracked; production apps MUST replace in-memory `MandateRepository` with persistent storage.

### User Story 4 — CLI utilities (Priority: P3)

**Given** operators without custom UI, **When** console commands run, **Then** IBAN, credit card, CCC, and DD XML parsing produce human-readable or JSON output.

---

## Requirements

### Bundle & configuration

- **FR-BUNDLE-001**: Bundle MUST expose alias `nowo_sepa_payment`.
- **FR-CFG-001**: Config MUST define `default_currency` (default `EUR`).
- **FR-CFG-002**: Extension MUST load `services.yaml` and publish `%nowo_sepa_payment.default_currency%`.
- **FR-DI-001**: All public services documented in [`docs/USAGE.md`](../../docs/USAGE.md) MUST be wired with autowire defaults.

### Generation & parsing

- **FR-GEN-001 / FR-GEN-002**: Generators MUST produce Digitick\Sepa-compatible XML, support optional XSD validation, BIC lookup, HTTP response helper, and generation events.
- **FR-GEN-003**: `IdentifierGenerator` MUST produce unique MsgId, PmtInfId, EndToEndId, MandateId values.
- **FR-GEN-004 / FR-PARSE-003 / FR-MODEL-004**: Deprecated Remesa* classes MUST delegate to CreditTransfer equivalents until removal in 2.0.0.
- **FR-PARSE-001 / FR-PARSE-002**: Parsers MUST extract header, payment info, and transactions from valid XML.
- **FR-GEN-005**: The direct debit generator MUST accept per-call `DirectDebitGenerationOptions` (null = bundle config), write several `PmtInf` blocks (`PaymentInformationData`), pain.008.001.02 / .08 / .09 (`Pain008Version`), the sequence type per `SequenceTypeMode`, and an ISO 20022 generic initiating-party id (`PartyIdentification`).
- **FR-MODEL-001**: Credit transfer data objects (`CreditTransferData`, `Transaction`).
- **FR-MODEL-002**: Direct debit data objects (`DirectDebitData`, `DirectDebitTransaction`); one file holds one or more payment information blocks.
- **FR-MODEL-003**: Mandate model: `Mandate`, the change entry `MandateHistory` and the `MandateStatus` enum.
- **FR-MODEL-005**: `Amount` keeps transaction amounts as integer cents; decimal strings are read digit by digit, never through a float.

### Bank reports

- **FR-REPORT-001**: `PaymentStatusReportParser` MUST parse pain.002.001.03 / .10 into plain value objects (`PaymentStatusReport`, `PaymentInformationStatus`, `TransactionStatus`, `StatusReason`); the host matches statuses by original end-to-end id (the bundle does no matching).
- **FR-REPORT-002**: `DebitCreditNotificationParser` MUST parse camt.054.001.02 / .08 (`DebitCreditNotification`, `AccountNotification`, `NotificationEntry`, `NotificationTransaction`) including R-transaction return reasons.
- **FR-REPORT-003**: `ReasonCode` lists the ISO 20022 / EPC reason codes of SEPA R-transactions.
- Both report parsers load documents through `IsoReportLoader`: size cap, no network, no DTD, supported namespace and validation against the bundled XSD; stateless (worker-safe).

### Validation

- **FR-VAL-001…010**: Service validators and cached decorators:
  - FR-VAL-001: IBAN validator (`IbanValidator`).
  - FR-VAL-002: BIC validator (`BicValidator`).
  - FR-VAL-003: credit card validator, Luhn and card type (`CreditCardValidator`).
  - FR-VAL-004: SEPA country list (`SepaCountryValidator`).
  - FR-VAL-005: SEPA creditor identifier, MOD97-10 (`SepaCreditorIdentifierValidator`).
  - FR-VAL-006: amount, currency and date rules (`SepaBusinessRulesValidator`).
  - FR-VAL-007: SEPA character set sanitizing (`SepaStringSanitizer`).
  - FR-VAL-009: cached IBAN validator (`CachedIbanValidator`).
  - FR-VAL-010: cached BIC validator (`CachedBicValidator`).
- **FR-CONSTRAINT-001…005**: Symfony constraint attributes MUST delegate to service validators with translation keys under `NowoSepaPaymentBundle` domain: `#[Iban]` (FR-CONSTRAINT-001), `#[Bic]` (FR-CONSTRAINT-002), `#[CreditCard]` (FR-CONSTRAINT-003), `#[SepaCountry]` (FR-CONSTRAINT-004) and `#[SepaCreditorIdentifier]` (FR-CONSTRAINT-005).
- **FR-VAL-008**: XSD validation MUST support pain.001 and pain.008 when schema files are available and MUST restore the previous `libxml_use_internal_errors()` mode after each call.

### Mandates

- **FR-MANDATE-001**: Service MUST support create, revoke, suspend, reactivate, sequence transitions, and transaction eligibility checks.
- **FR-MANDATE-002**: Default in-memory repository is for dev/demo and is **request-scoped** (`ResetInterface` + `WorkerStateResetSubscriber`); production apps MUST bind a persistent implementation.
- **FR-MANDATE-003**: `MandateSnapshot` is an immutable snapshot of every mandate field so a host repository can store mandates in its own table (DDD path, 2.3); `MandateEvidence` (optional e-mandate acceptance evidence), `MandateAmendment` (EPC amendment details) and strict `SnapshotDate` parsing of stored rows complete it.

### Events, export, utilities

- **FR-EVENT-001…003**: Before/after event classes:
  - FR-EVENT-001: `BeforeValidationEvent` / `AfterValidationEvent`. The bundle never dispatches them (deprecated since 2.4.0, removed in 3.0).
  - FR-EVENT-002: `BeforeCreditTransferGenerationEvent` / `AfterCreditTransferGenerationEvent`, dispatched by the credit transfer generator; listeners may replace the data or the XML.
  - FR-EVENT-003: `BeforeDirectDebitGenerationEvent` / `AfterDirectDebitGenerationEvent`, the same for the direct debit generator.
- **FR-EVENT-004**: 2.4.0 framework-free twins of the generation events (`Event/Generation/*`): plain objects, no Symfony base class (REQ-ARCH-001 rule 3).
- **FR-EVENT-005**: `MandateService` dispatches `MandateCreated/Revoked/Suspended/Reactivated/SequenceTypeChanged` events (base `MandateEvent`) carrying ids and plain values only.
- **FR-MASK-001**: `IbanMaskerInterface` / `IbanMasker` mask IBANs for display, logs and CSV exports (country code + check digits and at most the last 4 characters visible).
- **FR-HTTP-001**: `SepaXmlResponseFactory` wraps generated XML in a download response; the generator ports return plain strings, so hexagonal hosts never need it.
- **FR-EXPORT-001 / FR-EXPORT-002**: Export/import JSON and CSV via injectable stream handler.
- **FR-LOOKUP-001**: BIC lookup from IBAN using bundled reference data where country supported; runtime `addMapping()` is request-scoped; permanent mappings via `$customMappings`.
- **FR-WORKER-001**: Bundle MUST clear tagged request-scoped services at the start of every main HTTP request so FrankenPHP worker mode without kernel reset matches classic PHP-FPM isolation for in-memory state.
- **FR-CACHE-001**: Optional PSR-16 cache for boolean validation results (TTL default 3600s).
- **FR-CONV-001**: CCC↔IBAN for Spanish accounts.
- **FR-LOG-001**: Structured logging for generation, validation, parse, and error paths.
- **FR-CLI-001**: Four console commands as listed in inventory.
- **FR-I18N-001**: Locale YAML files for validator messages under `NowoSepaPaymentBundle` domain.

---

- **FR-API-001**: 2.0 — every concrete class is `final`; extension points are interfaces aliased to the defaults (`XsdValidatorInterface`, `DirectDebitParserInterface`, `IbanValidatorInterface`, `BicValidatorInterface`, `CreditCardValidatorInterface`, `SepaCountryValidatorInterface`, `SepaCreditorIdentifierValidatorInterface`, plus the existing repository / lookup / cache / CSV interfaces), decoration and events. Generators, the parse command and the constraint validators depend on the interfaces; `CachedIbanValidator` / `CachedBicValidator` implement them.

## Success Criteria

- **SC-001**: **134/134** production files under `src/` mapped in [`code-inventory.md`](code-inventory.md) (audited 2026-11-16; `git ls-files src | wc -l`).
- **SC-002**: Generated XML samples in tests pass XSD when schemas enabled.
- **SC-003**: PHPUnit + PHPStan pass in CI (`composer qa`).
- **SC-004**: Deprecated APIs documented in CHANGELOG/UPGRADING with 2.0.0 removal target.
- **SC-005**: Worker-mode integration test proves no mandate / runtime BIC leak across consecutive main requests on one kernel.

---

## Out of scope

- Bank SFTP upload, payment status webhooks, PSD2 open banking APIs.
- Persistent mandate storage implementation (integrator responsibility).
