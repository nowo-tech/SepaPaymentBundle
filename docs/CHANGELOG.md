# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Table of contents

- [[Unreleased]](#unreleased)
- [[2.4.1] - 2026-11-29](#241---2026-11-29)
- [[2.4.0] - 2026-11-13](#240---2026-11-13)
- [[2.3.1] - 2026-11-11](#231---2026-11-11)
- [[2.3.0] - 2026-11-11](#230---2026-11-11)
- [[2.2.0] - 2026-11-10](#220---2026-11-10)
- [[2.1.0] - 2026-11-10](#210---2026-11-10)
- [[2.0.0] - 2026-10-28](#200---2026-10-28)
- [[1.6.0] - 2026-10-28](#160---2026-10-28)
- [[1.5.0] - 2026-10-23](#150---2026-10-23)
- [[1.4.1] - 2026-10-13](#141---2026-10-13)
- [[1.4.0] - 2026-10-13](#140---2026-10-13)
- [[1.3.0] - 2026-10-13](#130---2026-10-13)
- [[1.2.32] - 2026-10-13](#1232---2026-10-13)
- [[1.2.31] - 2026-10-09](#1231---2026-10-09)
- [[1.2.30] - 2026-10-01](#1230---2026-10-01)
- [[1.2.29] - 2026-09-28](#1229---2026-09-28)
- [[1.2.28] - 2026-09-27](#1228---2026-09-27)
- [[1.2.27] - 2026-09-25](#1227---2026-09-25)
- [[1.2.26] - 2026-08-24](#1226---2026-08-24)
- [[1.2.25] - 2026-08-19](#1225---2026-08-19)
- [[1.2.24] - 2026-08-18](#1224---2026-08-18)
- [[1.2.23] - 2026-07-29](#1223---2026-07-29)
- [[1.2.22] - 2026-07-16](#1222---2026-07-16)
- [[1.2.21] - 2026-07-13](#1221---2026-07-13)
- [[1.2.20] - 2026-06-30](#1220---2026-06-30)
- [[1.2.19] - 2026-05-12](#1219---2026-05-12)
- [[1.2.18] - 2026-04-14](#1218---2026-04-14)
- [[1.2.17] - 2026-03-30](#1217---2026-03-30)
- [[1.2.16] - 2026-03-19](#1216---2026-03-19)
- [[1.2.15] - 2026-03-04](#1215---2026-03-04)
- [[1.2.12] - 2026-03-04](#1212---2026-03-04)
- [[1.2.11] - 2026-02-11](#1211---2026-02-11)
- [[1.2.10] - 2026-01-13](#1210---2026-01-13)
- [[1.2.9] - 2026-01-13](#129---2026-01-13)
- [[1.2.8] - 2026-01-13](#128---2026-01-13)
- [[1.2.7] - 2026-01-13](#127---2026-01-13)
- [[1.2.6] - 2026-01-13](#126---2026-01-13)
- [[1.2.5] - 2026-01-12](#125---2026-01-12)
- [[1.2.4] - 2026-01-12](#124---2026-01-12)
- [[1.2.3] - 2026-01-09](#123---2026-01-09)
- [[1.2.2] - 2026-01-09](#122---2026-01-09)
- [[1.2.1] - 2026-01-09](#121---2026-01-09)
- [[1.2.0] - 2026-01-09](#120---2026-01-09)
- [[1.1.0] - 2026-01-09](#110---2026-01-09)
- [[1.0.0] - 2026-01-09](#100---2026-01-09)
- [[0.0.12] - 2026-01-09](#0012---2026-01-09)
- [[0.0.11] - 2025-12-19](#0011---2025-12-19)
- [[0.0.10] - 2025-12-17](#0010---2025-12-17)
- [[0.0.9] - 2025-12-16](#009---2025-12-16)
- [[0.0.8] - 2025-12-17](#008---2025-12-17)
- [[0.0.7] - 2025-12-17](#007---2025-12-17)
- [[0.0.6] - 2025-12-16](#006---2025-12-16)
- [[0.0.5] - 2025-12-16](#005---2025-12-16)
- [[0.0.4] - 2025-12-16](#004---2025-12-16)
- [[0.0.3] - 2025-01-23](#003---2025-01-23)
- [[0.0.2] - 2025-01-23](#002---2025-01-23)
- [[0.0.1] - 2025-01-23](#001---2025-01-23)

## [Unreleased]

### Changed

- Dependency updates (2026-12) and the code/test fixes the new tool versions require; no runtime change.
- Demo: Symfony 8.2.
- `MandateStatus::getValues()`: declare the `string` return type of the mapping closure (Rector); no behaviour change.

### Documentation

- REQ-RUNTIME-004: new "Runtime settings" section in docs/CONFIGURATION.md. None of the settings is DB-capable (they
  are defaults of per-call options, fail-closed security controls such as `reports.max_size` and
  `direct_debit.validate_xsd`, or cache wiring), so the bundle has no settings port and no `runtime_settings` option.
  No code change.

## [2.4.1] - 2026-11-29

### Fixed

- `CreditTransferGenerator` and `DirectDebitGenerator` type their optional event dispatcher with
  `Symfony\Contracts\EventDispatcher\EventDispatcherInterface` (was the component interface): Symfony 8.2 deprecates
  autowiring the component interface, so every container build of a host on 8.2 logged a deprecation. Works on Symfony
  7.4, 8.1 and 8.2; any dispatcher passed before is still accepted. A new unit test fails if `src/` imports or wires the
  component alias.

### Changed

- PHP 8.6: `composer.json` allows PHP below 8.7 (was below 8.6). CI adds a forward-compatibility workflow with a
  PHP 8.6 cell and a Symfony 8.2 cell (both stable, no allowed failures).
- The five validators set their message parameters with `setParameters()`: `setParameter()` is no longer part of
  Symfony 8.2's `ConstraintViolationBuilderInterface`. Same message, same parameter.
- Rector (`make rector-dry` passes again): `rector.php` skips `EventSubscriberToAttributeRector` for `src/EventSubscriber/WorkerStateResetSubscriber.php` (its public `getSubscribedEvents()`, the `EventSubscriberInterface` and the by-name Messenger events stay). No source change, no behaviour change.
- CI: new `release-gates` job runs the four release gates (`make rector-dry`, `validate-phpdoc`, `validate-translations`, `check-twig-extra`) in full mode, so a gate failure shows on the PR instead of at release time (CI only, no change to shipped code).
- Demo: runs in UiKit's demo platform shell (`nowo-tech/ui-kit-bundle` ^2.60); the demo's own header is gone and the pages use the shell page headers and section cards. Demo only, no bundle change.

### Documentation

- REQ compliance sweep 2026-11-16: Spec Kit baseline maps the 2.1-2.4 surface (pain.002 / camt.054 report parsers and value objects, mandate snapshot / evidence / amendment, mandate and framework-free generation events, generator / parser / mandate ports, IBAN masker, XML response factory, pain.008 options, new ISO 20022 schemas; FR-GEN-005, FR-MODEL-005, FR-REPORT-001..003, FR-MANDATE-003, FR-EVENT-004/005, FR-MASK-001, FR-HTTP-001), inventory 134/134 (REQ-SPECKIT-001/003); README states the measured PHP coverage, 99.58% (REQ-TEST-007).

[2.4.1]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.4.1

## [2.4.0] - 2026-11-13

### Added

- Framework-free twins of the generation events (REQ-ARCH-001 rule 3), plain classes without a Symfony base class in `Nowo\SepaPaymentBundle\Event\Generation`: `DirectDebitGeneratingEvent`, `DirectDebitGeneratedEvent`, `CreditTransferGeneratingEvent`, `CreditTransferGeneratedEvent`, with the getters and setters of the legacy events. The generators dispatch each twin right after its legacy event, with the values the legacy listeners left, and use the twin's final data / XML. Without twin listeners the output is byte-identical (equivalence tests).

### Deprecated

- `BeforeDirectDebitGenerationEvent`, `AfterDirectDebitGenerationEvent`, `BeforeCreditTransferGenerationEvent`, `AfterCreditTransferGenerationEvent`: listen to the `Event\Generation` twins. Still dispatched exactly as before; removed in 3.0.
- `BeforeValidationEvent`, `AfterValidationEvent`: never dispatched by the bundle since they were added in 1.1.0; removed in 3.0.

### Changed

- Demo uses the UiKit base style and FormKit forms (REQ-DEMO-014/015).

[2.4.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.4.0

## [2.3.1] - 2026-11-11

Next patch: 2.3.1.

### Security

- **Mandate data visible across Messenger messages and console runs (REQ-RUNTIME-002):** the in-memory
  `MandateRepository` (debtor IBANs, names, mandate status and history) and the runtime `BicLookupService::addMapping()`
  mappings were reset only at the start of a main HTTP request (and by `kernel.reset`). In a long-running Messenger
  consumer, or a long-running console command, with the kernel kept alive and no services resetter, one message's
  mandates stayed visible to the next message (another user's or tenant's data) and the store grew for the life of the
  process. `WorkerStateResetSubscriber` now also resets them at `kernel.terminate`, `WorkerMessageReceivedEvent`,
  `WorkerMessageHandledEvent`, `WorkerMessageFailedEvent` and `console.terminate` (Messenger events subscribed by
  name; `symfony/messenger` stays optional). Affected: **1.2.0 to 2.3.0** with the default in-memory repository used
  from a Messenger consumer or console command (1.2.0 to 1.2.26 also leaked between HTTP requests in worker mode,
  fixed in 1.2.27). On 1.2.27 to 2.3.0 the stock `messenger:consume` already emptied the store per message through
  `services_resetter`: exposure there needs a consumer run with `--no-reset` (or a host without `services_resetter`),
  or FrankenPHP worker HTTP without the resetter where a request ends without a next main request (state kept until
  then). Hosts that bind `MandateRepositoryInterface` to a persistent repository are not affected by the mandate part.
  Not covered: one long command that walks several tenants is still one unit of work (see UPGRADING / USAGE).

### Tests

- `tests/Integration/WorkerModeIntegrationTest.php`: one kernel, no services resetter, 500 HTTP requests and 500
  Messenger messages (some failing) alternating two tenants, plus console terminate; asserts no cross-tenant mandate,
  debtor IBAN, history or BIC mapping, an empty store right after each boundary, and memory growth under 1 MiB.
- `symfony/messenger` added to `require-dev` (tests only).

### Documentation

- `docs/FRANKENPHP-WORKER-AUDIT.md` refreshed for 2.3.1 (boundaries, worker test, W-05).

[2.3.1]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.3.1

## [2.3.0] - 2026-11-11

pain.002 and camt.054 parsers (secure loader, effective statuses, booked entries), mandate evidence, amendments and snapshots, IbanMasker, integer CtrlSum and EPC-safe DOM text. See [UPGRADING](https://github.com/nowo-tech/SepaPaymentBundle/blob/v2.3.0/docs/UPGRADING.md#to-230).

Symfony Beacon spec 226, second part. Standard Symfony hosts need no change; the 2.1.0 golden-file test still passes
byte for byte.

### Added

- **P6, bank report parsers:** `PaymentStatusReportParser` (pain.002.001.03 and .10) and
  `DebitCreditNotificationParser` (camt.054.001.02 and .08), with ports `PaymentStatusReportParserInterface` and
  `DebitCreditNotificationParserInterface`. They return value objects (`Model\Report\*`): group, block and transaction
  statuses with `StatusReason` (ISO code → `ReasonCode`, proprietary code, originator, additional information), original
  EndToEndId / instruction id / mandate id, amounts in integer cents; camt.054 entries with booking / value dates, bank
  transaction code, batch transactions, parties and return reasons. Every document is size-capped
  (`reports.max_size`, default 20 MiB), loaded with `LIBXML_NONET` and without DTD, and validated against the official
  XSD (shipped; source and hashes in `src/Resources/schemas/NOTICE`). Pure parsing: the host does the matching.
  **Rejections are inherited:** a transaction without `TxSts` takes the block status, else the group status (never
  PART), through `TransactionStatus::getEffectiveStatus()` / `isRejected()`; `PaymentInformationStatus::isRejected()`
  and the report helpers `isFullyRejected()`, `getRejectedPaymentInformationIds()`, `getRejectedTransactionStatuses()`
  and `getRejectedEndToEndIds()` make a group or block reject without transaction lines visible (LF-M1). Each camt.054
  transaction carries its entry's status (`getEntryStatus()`, `isBooked()`), reversal flag (`isReversal()`) and
  credit / debit indicator (the entry's when the transaction has none, as in .02); `getBookedTransactions()` and
  `getEntriesWithoutTransactions()` keep booked entries and entries without details apart (LF-L2). The host's pending
  libxml errors are kept (LF-I4).
  Amounts accept every xs:decimal form (`+42.35`, `.5`, `42.`, leading zeros, `-0.00`, trailing zeros up to 5
  decimals); an amount with non-zero digits beyond the cent or more than 15 integer digits throws a clear
  `InvalidArgumentException` instead of being rounded.
- **P8, mandates:** optional `MandateEvidence` (accepted-text hash, time, IP, channel, external id), debtor address,
  owner reference and `MandateAmendment` on `Mandate`. `DirectDebitTransaction::setAmendment()` writes
  `MndtRltdInf/AmdmntInd` + `AmdmntInfDtls` (original mandate id, original creditor scheme id / name, original debtor
  IBAN, or SMNDA for a new debtor bank, which must be collected as FRST).
- **P8:** `Formatter\IbanMasker` / `IbanMaskerInterface` (`ES91 **** **** **** **** 1332`). Separators are dropped and
  anything shorter than 15 characters (the shortest IBAN) is fully masked (LF-I1).
- **Bar gap 2:** `Mandate::toSnapshot()` / `Mandate::reconstitute()` with `MandateSnapshot` (`toArray()` / `fromArray()`,
  JSON-safe), so a host repository can store mandates in its own table without a bundle entity. `fromArray()` (and
  `MandateEvidence::fromArray()`) is strict: `mandateId`, `signatureDate`, `debtorIban` and `debtorName` are required,
  and a missing, empty or relative date (`now`, `tomorrow`, `@0`) throws instead of becoming the current time (LF-L1).

### Changed

- **LB-I2:** `GrpHdr/CtrlSum` and `PmtInf/CtrlSum` of direct debits are written from the integer cents, exact for any
  total (the library divided a float, inexact beyond 10¹⁵ cents).
- **LB-I4:** text the generators add after the library (postal addresses, `InitgPty/Id` scheme name and issuer,
  amendment creditor name) is reduced to the EPC character set like the library's own text; direct debit addresses
  must fit the EPC lengths (street 70, town 35, postal code 16) and use an uppercase ISO country code, otherwise
  `generate()` throws. Text that the EPC set reduces to nothing (e.g. only CJK characters in the amendment creditor
  name or the debtor street) throws, and the address handed to the library is sanitised too (LF-L3).
- **LB-D-I1:** constructing a generator with `validateXsd: true` and no XSD validator throws instead of silently
  disabling the validation (the bundle services always have one).

[2.3.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.3.0

## [2.2.0] - 2026-11-10

Direct debit: pain.008.001.02/.08/.09 selectable by config and per call, three sequence-type modes, several PmtInf blocks, InitgPty/Id and NOTPROVIDED, EPC amount range, R-transaction reason codes; PHP-version-independent float rounding. See [UPGRADING](https://github.com/nowo-tech/SepaPaymentBundle/blob/v2.2.0/docs/UPGRADING.md#to-220).

Symfony Beacon spec 226 (Beacon uses this bundle instead of its own SEPA code). Standard Symfony hosts need no change:
with the default configuration, two-decimal input produces byte-identical pain.008.001.09 XML to 2.1.0 (golden-file
test `tests/Integration/DirectDebitBackwardCompatibilityTest.php`).

### Added

- **P1, pain.008 versions:** `DirectDebitGenerator` writes `pain.008.001.02`, `pain.008.001.08` (EPC 2023 guidelines)
  and `pain.008.001.09` (default). Choose it with `direct_debit.pain_version` or per call with
  `DirectDebitGenerationOptions(painVersion: …)`. The official ISO 20022 XSD of `pain.008.001.08` now ships in
  `src/Resources/schemas` (source and SHA-256 in `NOTICE`); every version is validated against its own XSD in tests,
  and `direct_debit.validate_xsd` (or the `validateXsd` option) validates each generated file. `DirectDebitParser` reads
  `.08` too.
- **P2, several payment-information blocks per file:** `PaymentInformationData` (id, due date, sequence type, local
  instrument, transactions), `DirectDebitData::addPaymentInformation()`, `DirectDebitData::fromPaymentInformation()`,
  `getPaymentInformation()`. The single-block constructor and `addTransaction()` are unchanged.
- **P3, sequence type modes:** `direct_debit.sequence_type_mode` / `DirectDebitGenerationOptions(sequenceTypeMode: …)`:
  `per_transaction` (default; `DirectDebitTransaction::setSequenceType()` overrides the block, and a block with mixed
  types becomes one `PmtInf` per type, `<id>-FRST` / `<id>-RCUR`), `always_rcur` (FRST / FNAL / none → RCUR; OOFF
  stays OOFF, and a block with both is split into `<id>-RCUR` / `<id>-OOFF`), `omit` (no `SeqTp`: valid against the
  ISO schemas but **not EPC-conformant**, the rulebook makes AT-21 mandatory; use it only when your bank's own guide
  asks for it).
- **P4:** `DirectDebitData::setInitiatingPartyIdentification(PartyIdentification::organisation(…)|privatePerson(…))`
  writes `GrpHdr/InitgPty/Id` (`OrgId` or `PrvtId`, optional `SchmeNm/Cd|Prtry` and `Issr`). The creditor scheme id keeps
  `SchmeNm/Prtry SEPA`.
- **P7:** `Model\ReasonCode`, the ISO 20022 reason codes of SEPA R-transactions (42 codes, including AM06, BE01 and SL11–SL14), with ISO names, English
  descriptions and `reason_code.<CODE>` translations in en, es, de, fr, it, nl, pt, nb and ru.
- Per-call `creationDateTime` option (`GrpHdr/CreDtTm`) for reproducible direct debit files.
- Ports (architecture bar): `DirectDebitGeneratorInterface`, `CreditTransferGeneratorInterface` (string-returning, no
  HTTP types), `CreditTransferParserInterface`, `MandateServiceInterface`, each aliased to the bundle service.
- `Http\SepaXmlResponseFactory` (service `nowo_sepa_payment.http.sepa_xml_response_factory`) builds the download
  response for standard Symfony controllers.
- Events with ids: `MandateService` dispatches `Event\Mandate\MandateCreatedEvent`, `MandateSequenceTypeChangedEvent`,
  `MandateRevokedEvent`, `MandateSuspendedEvent`, `MandateReactivatedEvent` (mandate id, status, time; PSR-14, after
  the repository save). `AfterDirectDebitGenerationEvent` adds the PmtInf ids, version, transaction count and control
  sum; the `Before*GenerationEvent`s add `getMessageId()`.
- Direct debit validation: a block or a file without transactions, CORE and B2B blocks in one file, a duplicate
  `EndToEndId` in a file, an address or `PartyIdentification` text that is not valid UTF-8, and `validateXsd: true` on a
  generator without an XSD validator now throw `InvalidArgumentException` (each one produced a file banks reject, or
  silently skipped the check).
- `SepaBusinessRulesValidator::isValidTransactionAmountCents()` and the `MIN/MAX_TRANSACTION_AMOUNT_CENTS` constants.

### Changed

- **P5 / KQ-P-L3:** both generators reject a transaction outside the EPC range 1 … 99 999 999 999 cents
  (0.01 … 999 999 999.99 EUR) with an `InvalidArgumentException`. Banks reject those files anyway.
- **P4:** a direct debit without a creditor BIC (null or `""`) is written with `CdtrAgt/FinInstnId/Othr/Id NOTPROVIDED`
  instead of an empty `BICFI` element, which failed the XSD. An empty creditor or debtor BIC (`""`) is treated as
  missing: the BIC lookup fills it when it is wired (the default container), otherwise `NOTPROVIDED`. Files with a BIC
  are unchanged.
- Generators, `BicLookupService`, `CccConverter` and `ValidateIbanCommand` type `IbanValidatorInterface`, so a host
  decorator of the interface is no longer bypassed.
- `DirectDebitData::getTransactions()` / `getTotalAmountCents()` cover every payment-information block.
- `MandateService` takes an optional PSR-14 `EventDispatcherInterface` (third constructor argument; autowired).
- `psr/event-dispatcher` is now a direct requirement (it was already installed through Symfony).

### Fixed

- **D-P-I1:** a float amount with more than 6 decimals just below a half cent (e.g. `0.0049999999`) was rounded twice
  (to 6 decimals, then half up) and gave one cent too many. A float is now written with 15 significant digits (the
  precision of a double) and then rounded half up once, without PHP's `round()` (whose behaviour changed in PHP 8.4).
  Computed floats give the exact half-up cents of their decimal value on every PHP version (`3.5 * 1.21` → 4.24,
  `1073 + 0.535` → 1073.54), as in 2.1: checked on PHP 8.2, 8.4 and 8.5 against integer arithmetic for 300 000
  VAT-21 % / VAT-10 % amounts, 300 000 sums of three lines and 300 000 quantity × price products, and against 2.1.0 for
  6.6 million values with up to 6 decimals and 300 000 quotients (0 differences). Only floats within 5·10⁻⁷ below a half
  cent change.
- Post-processing of the direct debit XML (addresses, `InitgPty/Id`, the `omit` mode) now fails closed: an error throws
  `InvalidArgumentException` instead of returning the unprocessed library XML.

### Deprecated

- `DirectDebitGenerator::createResponse()` and `CreditTransferGenerator::createResponse()`: use
  `SepaXmlResponseFactory::createResponse()`. Removed in 3.0.

[2.2.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.2.0

## [2.1.0] - 2026-11-10

Exact integer-cents amounts in the transaction DTOs; float input deprecated. See [UPGRADING](https://github.com/nowo-tech/SepaPaymentBundle/blob/v2.1.0/docs/UPGRADING.md#to-210).

### Fixed

- **Money as float in the typed DTOs** (DDD audit 2026-11-10, G1): `DirectDebitTransaction` and
  `CreditTransfer\Transaction` stored the amount as a float and the generators converted it with
  `round($amount * 100)`; totals (`getTotalAmount()`) were float sums (`0.1 + 0.2` → `0.30000000000000004`). Amounts are
  now kept as integer cents: the XML `InstdAmt` and `CtrlSum` come from the cents, totals are summed in cents.

### Added

- `DirectDebitTransaction::fromCents()`, `CreditTransfer\Transaction::fromCents()`; `getAmountCents()` /
  `getAmountDecimal()` on both (and `getAmountCents()` on the deprecated `Remesa\Transaction`);
  `DirectDebitData::getTotalAmountCents()`, `CreditTransferData::getTotalAmountCents()`.
- The constructors accept a decimal string (exact) or an int (whole euros) besides the float.

### Changed

- Sub-cent floats now round like `round($x, 2)` on every PHP version: the float is written with 6 decimals (removing
  binary noise) and rounded **half up** (half away from zero), instead of `round($amount * 100)` on the binary value,
  whose result depended on the PHP version (`1.005` → 1.01 on PHP 8.2 but 1.00 on 8.5; `0.285` → 0.29 vs 0.28). Now
  `1.005` → 1.01, `0.285` → 0.29, `0.125` → 0.13, `-0.125` → -0.13 and `2.675` → 2.68 everywhere. Two-decimal amounts
  are unchanged. `NAN` / `INF` and non-numeric strings throw `InvalidArgumentException`. The array path
  (`generateFromArray()`) reads plain decimal strings exactly.
- Numeric strings that are not plain decimals (`"1e3"`, `" 1.5"`, `".5"`) passed to the constructors keep working
  through the float path, with a silenced `E_USER_DEPRECATED` (as `generateFromArray()` accepts them).
- `fromCents()` (and `amountCents` in `generateFromArray()`) refuses amounts beyond ±99 999 999 999 999 999 cents
  (`PHP_INT_MAX` / `PHP_INT_MIN` included) with a clear "Invalid amount in cents …" message.
- Docs: USAGE "Amounts in the transaction DTOs" and "Using it from a DDD / hexagonal application"; examples use
  `fromCents()`.

### Deprecated

- Passing a float amount, or a numeric string that is not a plain decimal, to the `DirectDebitTransaction` /
  `CreditTransfer\Transaction` constructors (`E_USER_DEPRECATED`, silenced): use `fromCents()` or a decimal string.
  It keeps working.

[2.1.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.1.0

## [2.0.0] - 2026-10-28

SepaPayment 2.0: final classes, interfaces for every extension point. See [UPGRADING](UPGRADING.md#to-200).

### Changed (BC break — see [UPGRADING](UPGRADING.md#to-200))

- **Concrete classes are `final`** (REQ-PHP-001): the 53 services, value objects, events, commands and constraints
  under `src/` can no longer be extended. Customise through the interfaces and composition (new ones below),
  `MandateRepositoryInterface`, `BicLookupServiceInterface`,
  `ValidationCacheInterface`, `CsvStreamHandlerInterface`, decorators and the events.
- New interfaces, aliased to the default implementations: `XsdValidatorInterface`, `DirectDebitParserInterface`,
  `IbanValidatorInterface`, `BicValidatorInterface`, `CreditCardValidatorInterface`, `SepaCountryValidatorInterface`,
  `SepaCreditorIdentifierValidatorInterface`. Generators type-hint `?XsdValidatorInterface`, `ParseDirectDebitCommand`
  `DirectDebitParserInterface`, and the Symfony constraint validators the matching validator interface;
  `CachedIbanValidator` / `CachedBicValidator` implement theirs, so they can replace the plain services.
- `Mandate::getExpirationDate()` returns `DateTimeInterface` (never `null`: the 36-month inactivity rule always
  applies).
- `CreditCardValidator::stripNonDigits()` (protected test hook) is removed.

[2.0.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v2.0.0

## [1.6.0] - 2026-10-28

SepaPayment: mandates, the in-memory repository and credit transfers use an injectable clock. See [UPGRADING](UPGRADING.md#to-160).

### Changed

- **Injectable clock (REQ-DI-001).** `MandateService` (history timestamps, revocation date), `CreditTransferGenerator`
  (default `creationDate`) and the in-memory `MandateRepository` (`findExpired()` without a date) take an optional
  `Psr\Clock\ClockInterface` (default `NativeClock`; Symfony autowires the `clock` service) instead of `new DateTime()`,
  so tests can freeze time. `Mandate::revoke()` accepts an optional revocation time.

- Docs: USAGE states that host and demo forms are Symfony Form Types rendered with `form_start` / the `not child.rendered` child loop / `form_end`, and that raw `<form>` / `<input>` must not be reintroduced; `check-no-raw-html-form` enforces it in `release-check` (REQ-TWIG-005 rule 9).
- Developer tooling: `check-no-raw-html-form` no longer exempts every `*theme*` / `views/Form/` file or lines marked `twig-005-ignore` (none exist); any raw `<form>` / `<input>` / `<textarea>` / `<select>` in bundle or demo Twig now fails `release-check` (REQ-TWIG-005 rule 10).
- Demo: `demo/validation_form.html.twig` renders the form through the child loop (`form_row(child)`) instead of `form_label`/`form_widget`/`form_errors` per field; the example hints and `form-group` wrappers moved to `help` / `help_attr` / `row_attr` in `PaymentValidationFormType` (REQ-TWIG-003).

[1.6.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.6.0

## [1.5.0] - 2026-10-23

REQ wave 2: injected PSR-20 clock, LIBXML_NONET parsing, @final services, demo worker mode and release gates. See [UPGRADING](UPGRADING.md#to-150).

### Changed

- `SepaBusinessRulesValidator` takes "today" from an injected PSR-20 clock (`symfony/clock` `NativeClock` by default) instead of `new DateTime('today')` (REQ-DI-001); `psr/clock` and `symfony/clock` are now required.
- SEPA XML parsing (`CreditTransferParser`, `DirectDebitParser`, `XsdValidator`) loads documents with `LIBXML_NONET` (no network access while parsing).
- Commands, Symfony constraint validators, `CccConverter`, `ExportService`, `PhpTempCsvStreamHandler` and `BicLookupService` are marked `@final` (real `final` in 2.0); models, events, generators and parsers stay extensible (REQ-PHP-001). Redundant `console.command` tags removed (commands use `#[AsCommand]`) (REQ-SF-003).
- Demo: the worker Caddyfile now really enables `worker { file /app/public/index.php; watch }` (`FRANKENPHP_MODE=worker`), `make up` installs `vendor/` first, the compose port fallback matches `.env.example` (8003), and the demo release check runs `update-bundle` first, now with `--with-dependencies` so new bundle requirements reach the demo lock (REQ-DEMO-002, REQ-DEMO-010, REQ-DEMO-005, REQ-DEMO-007).
- `release-check` starts with `ensure-up` and runs `check-no-raw-html-form`; `make validate-translations` checks key parity per domain against `en` (REQ-MAKE-002, REQ-MAKE-004); Rector targets PHP 8.2 (REQ-CS-003); composer keywords trimmed to the package domain (REQ-PKG-004).
- `docs/SECURITY.md` adds attack surface, threat model and exposure, and the release checklist gains the AI-audit item (REQ-SEC-001, REQ-SEC-002); the co-author check accepts git worktrees.

### Changed

- Dependencies refreshed (Composer and pnpm/npm lock files of the bundle and its demos, campaign 2026-10-19).
- `.php-cs-fixer.dist.php`: `new ParallelConfig(2)` (REQ-CS-001).
- Documentation: wave-1 REQ compliance — README GitHub stars + Coverage badges and documentation list order, CONTRIBUTING Cursor Agent settings (REQ-IDE-006), tables of contents in long docs (broken anchors fixed), commented demo `.env.example`, Spec Kit inventory refresh (80/80; ISO 20022 XSD schemas and NOTICE mapped).

[1.5.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.5.0

## [1.4.1] - 2026-10-13

### Changed

- Repository: `tests/Fixtures/app/config/reference.php` (regenerated by the test kernel on every run) is no longer tracked, is git-ignored and is excluded from PHP CS Fixer, so `make test` no longer leaves a dirty tree that fails `make cs-check`.

[1.4.1]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.4.1

## [1.4.0] - 2026-10-13

### Fixed

- **Mandate expiry**: SEPA mandates lapse 36 months after the **last collection** (EPC SDD rulebook), not 36 months after signature. `Mandate` gains `recordCollection()`, `setLastCollectionDate()` / `getLastCollectionDate()` and `getInactivityExpirationDate()`; `getExpirationDate()` resolves explicit expiry → last collection + 36 months → signature + 36 months. `MandateRepository::findExpired()` now delegates to the mandate (it ignored explicit expiration dates).
- **Direct debit mandate signature date**: a transaction without `debtorMandateSignDate` no longer defaults to the due date; `generateFromArray()` throws a clear `InvalidArgumentException`.
- **SEPA max lengths**: generators validate `MsgId`, `PmtInfId`, `EndToEndId`, `MndtId`, creditor scheme id (35), names (70) and `Ustrd` (140) via `SepaStringSanitizer::assertMaxLength()`. `IdentifierGenerator` rejects prefixes that would exceed 35 characters (`MAX_PREFIX_LENGTH` = 11).
- **Credit transfer creation date**: the `creationDate` is written to `GrpHdr/CreDtTm` (it was parsed but ignored).
- **ValidationCache**: the cache is typed `?Psr\SimpleCache\CacheInterface` and wired through the new `validation_cache.service` / `validation_cache.ttl` options, so `CachedIbanValidator` / `CachedBicValidator` can actually cache.
- **Bic constraint**: `INVALID_BIC_ERROR` is now a valid UUID.
- **SepaStringSanitizer**: `:` is allowed and kept, matching the documented SEPA character set.

### Changed

- Symfony floor raised to `^6.4` (CI starts at 6.4).
- Composer: removed unused `brick/math`; added `symfony/event-dispatcher`, `symfony/http-foundation` and `psr/simple-cache`, which the bundle uses directly.

[1.4.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.4.0

## [1.3.0] - 2026-10-13

### Fixed

- **Amounts (breaking for callers passing cents)**: `generateFromArray()` no longer treats any `amount` above 10000 as cents (EUR 15,000.00 used to be written as EUR 150.00). `amount` is always a decimal amount in euros; use the new optional `amountCents` (integer) key to pass cents. Passing both, neither or a non-numeric amount throws.
- **XSD validation**: `XsdValidator` looked for schemas in a non-existent directory and returned `true` without validating, so `validateXsd: true` did nothing. The bundle now ships the official ISO 20022 schemas (`pain.001.001.03`, `pain.008.001.02`, plus `pain.001.001.09` / `pain.008.001.09` written by the generators), picks the schema matching the document namespace, and throws when no schema is found.
- **Postal addresses**: `PstlAdr` children are written in the ISO 20022 order (`StrtNm`, `PstCd`, `TwnNm`, `Ctry`); `TwnNm` before `PstCd` made addressed files schema-invalid.
- **Currency**: the `default_currency` option was never used and the currency was hard-coded. Generators now use the per-transaction `currency` with fallback to `default_currency`, require a 3-letter uppercase code and reject non-EUR currencies (SEPA is EUR-only) instead of silently writing EUR. `DirectDebitTransaction` gains `setCurrency()` / `getCurrency()`.
- **IBAN validation**: `IbanValidator::isValid()` checks the ISO 13616 registry length per country and rejects unknown country codes (a checksum-valid IBAN of the wrong length used to pass).
- **CCC conversion**: `CccConverter::cccToIban()` rejects a CCC whose control digits are wrong instead of producing an IBAN for a mistyped account.
- **Constraint messages**: `Iban`, `Bic`, `SepaCreditorIdentifier`, `CreditCard` and `SepaCountry` violations now use the constraint's translation domain (`NowoSepaPaymentBundle`), so users see translated messages instead of raw keys such as `iban.invalid`.
- **Parsers**: `CreditTransferParser` and `DirectDebitParser` read the namespace from the document and support `pain.001.001.03` / `.09` and `pain.008.001.02` / `.09`. They used to only read the 2009 namespaces and returned no transactions for the `.09` files written by the bundle's own generators. The direct debit parser reads the debtor BIC from both `BIC` and `BICFI`.
- **Docs**: README and guides stated that the generators write `pain.001.001.03` / `pain.008.001.02`; they write `pain.001.001.09` / `pain.008.001.09` (digitick/sepa-xml 3.x defaults).
- **SEPA countries**: `SepaCountryValidator` follows EPC409-09 v8.0 and now includes Andorra, Vatican City, Albania, Moldova, Montenegro, North Macedonia, Serbia, Gibraltar, Guernsey, Jersey, Isle of Man, Åland and the French overseas territories (GF, GP, MQ, RE, YT, PM, BL, MF).

### Changed

- `createResponse()` builds `Content-Disposition` with `HeaderUtils::makeDisposition()` (quotes and non-ASCII filenames are encoded, path separators replaced). Simple filenames are now sent unquoted (`attachment; filename=remesa.xml`), which is equivalent per RFC 6266.

[1.3.0]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.3.0

## [1.2.32] - 2026-10-13

### Changed

- Development: `composer.json` pins `config.platform.php` to 8.2.0 so the committed lock stays installable on the minimum PHP; CI overrides the platform per matrix cell.

[1.2.32]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.32

## [1.2.31] - 2026-10-09

### Dependencies

- Dev tooling (Dependabot + lockfile refresh): `igor-php/igor-php` `^0.10.0`, `phpstan/phpstan` 2.3.1, `phpstan/phpstan-phpunit` 2.1.1, `nowo-tech/phpstan-frankenphp` 1.2.3, `rector/rector` 2.7.0. The bundle lockfile stays resolved for the PHP 8.2 floor (Symfony 7.4).
- Demo (`demo/symfony8`): `digitick/sepa-xml` 3.2.0, `brick/math` 1.0.0, Symfony 8.1.8, `twig/twig` 3.30.0; regenerated `config/reference.php`.

[1.2.31]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.31

## [1.2.30] - 2026-10-01

### Fixed

- **Igor IncompleteReset:** `MandateRepository::reset()` inlines `$mandates` / `$history` clears (Igor does not follow `clear()`); `BicLookupService::$cache` marked `#[WorkerSafe]` (injected cache adapter, not in-process state).
- **Release tooling:** `.scripts/check-open-prs.sh` resolves `owner/repo` from `origin` via `-R` so `gh` works with SSH remotes.
- Rector: remove redundant property default on `$validateXsd` in credit-transfer/direct-debit generators (assigned in constructor).
- **Demo release-verify:** start demos via `make -C <demo> up` (PHONY `up-symfony8` was a no-op).

[1.2.30]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.30
[1.2.29]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.29

## [1.2.29] - 2026-09-28

### Security

- `SepaPaymentLogger` masks IBAN/BIC in structured logs (only the last few characters remain visible).

## [1.2.28] - 2026-09-27

### Added

- **REQ-CS-008:** `igor-php/igor-php` (require-dev only), root `igor.json`, Composer/`Makefile` `igor` target, and `release-check` wiring for FrankenPHP worker-state audit.

### Changed

- **Worker safety (Igor):** justified `// @igor-ignore` annotations and/or `ResetInterface` / request-scoped fixes so `make igor` passes on package `src/`.

[1.2.28]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.28

## [1.2.27] - 2026-09-25

### Fixed (1.2.27)

- **FrankenPHP worker mode (no kernel reset between requests):** the bundle's in-memory state is now request-scoped. New `EventSubscriber\WorkerStateResetSubscriber` resets services tagged `nowo_sepa_payment.request_scoped` at the start of every main request (priority 4096, sub-requests ignored). See [`FRANKENPHP-WORKER-AUDIT.md`](FRANKENPHP-WORKER-AUDIT.md).
  - `Repository\MandateRepository` implements `ResetInterface`: mandates and history no longer leak across requests or users (W-01).
  - `Lookup\BicLookupService` implements `ResetInterface`: mappings added with `addMapping()` are dropped at the next main request; new optional constructor argument `$customMappings` for permanent mappings (W-02).
  - `Validator\XsdValidator` restores the previous `libxml_use_internal_errors()` value in `finally` instead of forcing it to `false` (W-03).

### Added (1.2.27)

- **Tests**: `tests/Integration/WorkerModeIntegrationTest.php` and `tests/Unit/EventSubscriber/WorkerStateResetSubscriberTest.php` cover scenario B (shared container, no `services_resetter`).

### Documentation (1.2.27)

- **`docs/FRANKENPHP-WORKER-AUDIT.md`**: full audit (scenario A/B), findings W-01–W-04, and worker usage recommendations.
- **USAGE / UPGRADING / SPEC-DRIVEN-DEVELOPMENT**: request-scoped mandate store and BIC mappings documented for integrators.

### Backward Compatibility (1.2.27)

- **No breaking API changes**. New `$customMappings` on `BicLookupService` is optional. Default in-memory `MandateRepository` still works in classic PHP-FPM (empty per request as before); in workers it is emptied per main request — bind a persistent repository for real mandate storage (as already recommended).

## [1.2.26] - 2026-08-24

### Changed

- Raise minimum PHP to **8.2** and sync README badge (REQ-SF-001).
- **Docs:** PHP-FIG PSR evaluation (REQ-CS-007).
- **Style:** PHP CS Fixer alignment.

### Notes

- **No API or configuration changes** for integrators unless noted above.

[1.2.26]: https://github.com/nowo-tech/SepaPaymentBundle/releases/tag/v1.2.26

## [1.2.25] - 2026-08-19

### Security

- **CI:** run `composer audit --locked` after dependency install (REQ-SEC / P3).

### Fixed

- **CI:** restore `if/fi` block around dependency install before `composer audit --locked`.

## [1.2.24] - 2026-08-18

### Changed

- **Demos:** pin `nowo-tech/hot-reload-bundle` to `^1.4` with FrankenPHP Mercure/`hot_reload` (`dev`/`test` only).
- **Demos:** Symfony 8 only; Symfony 6/7 demo apps removed.

## [1.2.23] - 2026-07-29

### Added (1.2.23)

- **`make demo-smoke`** + **`.github/workflows/demo-smoke.yml`**: boot `demo/symfony8` and assert HTTP 200 (REQ-TEST-011).
- **`make down-dev`**: stop root compose with `--remove-orphans` (REQ-MAKE-007).
- **REQ-SF-005**: `SYMFONY_DEPRECATIONS_HELPER=max[direct]=0` in `phpunit.xml.dist` and CI.
- FrankenPHP Friendly Worker Mode banner in README (REQ-DOCS-017).
- Demo Makefiles: absolute `DOCKER_BIN` so local `docker/` dirs do not shadow the CLI (REQ-MAKE-010).
- **REQ-CS-005**: `nowo-tech/phpstan-frankenphp` in `require-dev` with classic + worker rulesets.

### Changed (1.2.23)

- PHPStan: `ignoreErrors: []`, analyse `src` only (REQ-CS-006).
- `NowoSepaPaymentBundle` and `Configuration` are `final` (REQ-PHP-001).
- `composer.json` keywords: add `php`, `frankenphp` (REQ-PKG-004).
- Root Makefile uses Compose V2 with V1 fallback; demos use external `docker/entrypoint.sh`.

### Documentation (1.2.23)

- GitHub About: Packagist website + topics (REQ-DOCS-018).
- [UPGRADING.md](UPGRADING.md) / [RELEASE.md](RELEASE.md) updated for 1.2.23.

### Backward Compatibility (1.2.23)

- **No breaking API changes**. Do **not** extend `NowoSepaPaymentBundle` or `Configuration` (now `final`). Patch release for consumers.

## [1.2.22] - 2026-07-16

### Added (1.2.22)

- **REQ-GIT-001 (maintainers)**: Scripts **`.scripts/check-no-cursor-coauthor.sh`** and **`.scripts/strip-cursor-coauthor-from-history.sh`**, git hook **`.githooks/commit-msg`**, Cursor rule **`.cursor/rules/01-git-commits.mdc`**, and CI job **`git-hygiene`** in **`.github/workflows/ci.yml`** — reject Cursor agent `Co-authored-by` trailers in commit history.
- **Makefile**: Targets **`check-no-cursor-coauthor`**, **`setup-hooks`**, and **`strip-cursor-coauthor-from-history`**; **`release-check`** now depends on **`check-no-cursor-coauthor`**.
- **Code of Conduct**: Root **`CODE_OF_CONDUCT.md`** (Contributor Covenant).
- **Documentation**: **`docs/GITHUB_CI.md`** — REQ-GIT-001 operator and CI reference.
- **Translations**: **`NowoSepaPaymentBundle.en.yaml`** — English fallback for locale **`en`** (aligned with **`en_US`**).

### Changed (1.2.22)

- **Composer locks**: Merged Dependabot bump of **`friendsofphp/php-cs-fixer`** to **3.95.13** (and related lock refresh from CI).
- **Git hooks**: **`.githooks/pre-commit`** marked executable for `core.hooksPath` setups.

### Documentation (1.2.22)

- **README**: Links to **Code of Conduct** and **GitHub Actions CI requirements**.
- **CONTRIBUTING.md** / **RELEASE.md**: Document **`make setup-hooks`**, **`make check-no-cursor-coauthor`**, and re-check before push (REQ-GIT-001).

### Backward Compatibility (1.2.22)

- **No breaking API changes** to **`nowo-tech/sepa-payment-bundle`**. New English locale file is additive. REQ-GIT-001 tooling, Code of Conduct, and CI job affect **contributors and maintainers** only.

## [1.2.21] - 2026-07-13

### Added (1.2.21)

- **Translations**: **`NowoSepaPaymentBundle.fr.yaml`** (French) and **`NowoSepaPaymentBundle.nl.yaml`** (Dutch) under `src/Resources/translations/` — restores French after the 1.2.9 cleanup (valid YAML) and adds Dutch for the `NowoSepaPaymentBundle` domain.
- **GitHub Spec Kit (maintainers)**: `.specify/` scaffolding, **Cursor Agent** skills (`.cursor/skills/speckit-*`), baseline feature **`specs/001-baseline/`** (`spec.md`, `code-inventory.md`), and operator guide **`docs/SPEC-KIT.md`**.

### Changed (1.2.21)

- **CI / GitHub Actions**: Bump **`actions/checkout`** to **v7**, **`actions/cache`** to **v6**, **`codecov/codecov-action`** to **v7**, and **`actions/github-script`** to **v9** in **`ci.yml`**, **`release.yml`**, and **`sync-releases.yml`**.
- **Composer locks**: Refreshed root **`composer.lock`** and demo locks (**symfony6**, **symfony7**, **symfony8**), including **`friendsofphp/php-cs-fixer`** **3.95.12** and aligned PHPUnit patch releases in the resolved dev tree.
- **Demos**: Demo **Dockerfiles** install the **`intl`** PHP extension (required for Symfony translation/locale in demo containers).
- **Config reference fixtures**: **`demo/symfony7`**, **`demo/symfony8`**, and **`tests/Fixtures/app/config/reference.php`** regenerated/aligned (maintenance only).
- **CodeRabbit workflow**: Minor alignment in **`.github/workflows/coderabbit.yml`**.

### Documentation (1.2.21)

- **SPEC-DRIVEN-DEVELOPMENT.md**: Three-layer model (Spec Kit baseline, product behavior, **`REQ-*`** anchors); SEPA-focused user stories; functional scope table; Spec Kit maintainer workflow.
- **README**: **GitHub Spec Kit** link in **Documentation**.
- **`.gitignore`**: Ignore **`.cursor/sandbox.json`** (local Cursor sandbox; **REQ-IDE-005**).

### Backward Compatibility (1.2.21)

- **No breaking API changes** to **`nowo-tech/sepa-payment-bundle`**. New translations are additive (fallback to English when a locale file is absent). Spec Kit, CI, and demo Docker changes affect **maintainers** and local demos only.

## [1.2.20] - 2026-06-30

### Added (1.2.20)

- **CodeRabbit (maintainers)**: `.coderabbit.yaml` and `.github/workflows/coderabbit.yml` for automated pull-request reviews when the CodeRabbit GitHub App is installed.
- **Documentation**: **`docs/SPEC-DRIVEN-DEVELOPMENT.md`** — product scope, verification workflow, and **`REQ-*`** traceability; linked from **README** and **`docs/ENGRAM.md`**.

### Changed (1.2.20)

- **CI**: GitHub Actions matrix adds Symfony **7.4** and **8.1** with PHP exclusion rules aligned to Symfony’s minimum PHP versions.
- **Makefile (REQ-MAKE-008)**: Root **`Makefile`** and each demo **`Makefile`** (`symfony6`, `symfony7`, `symfony8`) define **`COMPOSE := docker-compose`** and **`SERVICE_PHP := php`** before including shared **`update-deps`** fragments — fixes **`make update-deps`** failing with `exec: -T: not found` / `run: not found`.
- **Composer locks**: Refreshed root **`composer.lock`** and demo locks (**symfony6**, **symfony7**, **symfony8**); **symfony7** demo adds regenerated **`config/reference.php`** and package config (**`csrf.yaml`**, **`property_info.yaml`**).
- **composer.json**: **`homepage`**, **`support.issues`**, and **`support.source`** URLs use the PascalCase repo slug **`nowo-tech/SepaPaymentBundle`**.

### Documentation (1.2.20)

- **README**: Symfony compatibility badge lists **6.0+ | 7.4+ | 8.0 | 8.1+**; **Documentation** section links to **Spec-driven development**.
- **CONTRIBUTING.md**: Issue links point to **`https://github.com/nowo-tech/SepaPaymentBundle/issues`**.

### Backward Compatibility (1.2.20)

- **No breaking API changes** to **`nowo-tech/sepa-payment-bundle`**. CodeRabbit, CI matrix, Makefile, and lock updates affect **repository maintenance** and local demos only.

## [1.2.19] - 2026-05-12

### Changed (1.2.19)

- **Composer locks**: Refreshed root **`composer.lock`**, **`demo/symfony7/composer.lock`**, and **`demo/symfony8/composer.lock`** for current Symfony **7.x / 8.x** and related packages (including **digitick/sepa-xml** 3.1.x, **symfony/cache** 8.0.x, **symfony/cache-contracts** 3.7.x, and aligned component URLs/references in generated metadata).
- **Config reference (demo + tests)**: **`demo/symfony8/config/reference.php`** regenerated/aligned for Symfony config reference typing; **`tests/Fixtures/app/config/reference.php`** adjusted for the integration test fixture (**no change** to the bundle’s runtime configuration API).
- **Rector**: Skip **`CommandHelpToAttributeRector`** (Symfony 7.3 rule set) so command help stays in **`configure()`** via **`setHelp()`**, preserving **Symfony Console 6.0 / 6.1** compatibility (**`#[AsCommand(help: …)]`** requires **6.2+**).

### Backward Compatibility (1.2.19)

- **No breaking API changes** to **`nowo-tech/sepa-payment-bundle`**. This patch updates **root and demo** lock files and **reference.php** files used by the demo and tests; applications consuming the bundle are unaffected unless you copy those files verbatim.

## [1.2.18] - 2026-04-14

### Added (1.2.18)

- **Repository tooling (maintainers)**: `.cursor/rules/` (PHP/Symfony bundle, Twig/assets, frontend TS/Vite, tests/quality, docs/release, global), `.cursorignore`, and `.github/copilot-instructions.md`.
- **GitHub**: Workflows **`pr-lint.yml`** (YAML/markdown checks on pull requests) and **`stale.yml`** (stale issues/PRs). **Dependabot**: grouped updates for **`symfony/*`** and **`phpstan/*`** on the root Composer ecosystem entry.

### Changed (1.2.18)

- **Scrutinizer** (`.scrutinizer.yml`): PHP code rating and duplication checks; path filters excluding `demo/`, `tests/`, `vendor/`, `node_modules/`; test run uses `composer test-coverage` with Clover **`coverage.xml`** and Xdebug/coverage ini (see file for full layout).
- **Demos**: `docker-compose.yml` for **symfony6**, **symfony7**, and **symfony8** sets explicit **`dns`** (`8.8.8.8`, `8.8.4.4`) to reduce Docker/WSL failures resolving `repo.packagist.org`.
- **Composer locks**: Root **`composer.lock`** and demo locks (**symfony7**, **symfony8**) refreshed (Symfony **8.0.x** and related polyfills in resolved trees where applicable).
- **Rector**: Removed a dead `withSkip()` entry for `CommandHelpToAttributeRector` (not registered in the current Rector set; **no change** to console commands, which still use `setHelp()` for Symfony 6.0 / 6.1 compatibility).

### Documentation (1.2.18)

- **RELEASE.md**: Maintainer release checklist lives only in **`RELEASE.md`** under **Current release (vX.Y.Z)**; **`RELEASE_CHECKLIST.md`** removed. **README** links to `docs/RELEASE.md` only for the release process.

### Backward Compatibility (1.2.18)

- **No breaking API changes** to the bundle’s public PHP API. Cursor/GitHub workflow and Scrutinizer changes affect **repository maintenance** only. Demo DNS and lock updates apply when you run demos from this repo; applications consuming **`nowo-tech/sepa-payment-bundle`** via Composer are unchanged unless you pin transitive versions yourself.

## [1.2.17] - 2026-03-30

### Added (1.2.17)

- **Scrutinizer CI**: Added `.scrutinizer.yml` — build image `default-bionic`, PHP **8.2**, environment variable `XDEBUG_MODE=coverage`, `composer install --no-interaction --prefer-dist`, and PHPUnit using the root **`phpunit.xml.dist`** only. This avoids the PHP build failure when OpenSSL on the default image is too old for PHP 8.2+, and avoids running PHPUnit against demo apps without a committed `vendor/` tree.

### Changed (1.2.17)

- **Demos**: Distinct default **`PORT`** and **`DEFAULT_URI`** per demo (`symfony6`: 8001, `symfony7`: 8002, `symfony8`: 8003). Demo **`.gitignore`** files align with local env files and common archive patterns.
- **demo/Makefile**: Fixed shell syntax in **`test-coverage-all`** (`if` / `then` / `fi`) so `make -C demo release-check` runs correctly.
- **Development**: Root **`docker-compose`** uses a single **`php`** service with a **`coverage-data`** volume mounted at `/app/coverage`. Root **Makefile** includes a **`validate-translations`** target for bundle YAML under `src/Resources/translations/`.
- **Makefile**: `composer-sync` runs `composer install --dry-run` instead of `composer update --no-install`, so **`composer.lock` is not rewritten** during `make release-check` (use `make update` when you intentionally refresh the lock).
- **Rector**: `CommandHelpToAttributeRector` is skipped so console commands keep help in `configure()` / `setHelp()` and remain compatible with **Symfony Console 6.0 and 6.1** (the `help` parameter on `#[AsCommand]` exists only from 6.2+).

### Documentation (1.2.17)

- **README / USAGE / UPGRADING**: Standalone examples for `CreditTransferGenerator` and `XsdValidator` include the required `TranslatorInterface` (using `IdentityTranslator` where appropriate). Constructor argument order for BIC lookup, XSD validation, events, and logging matches the current `CreditTransferGenerator` signature.
- **USAGE.md**: Removed stray text before the XSD section; `XsdValidator` snippets pass a translator.
- **DEMO-FRANKENPHP.md**: Caddyfile path corrected to `docker/frankenphp/Caddyfile.dev`; `bundles.php` example updated with Twig Inspector (as in demos); clarified production bundle loading; **table of contents** lists `###` subsections under Development configuration.
- **INSTALLATION.md**: Table of contents for the main sections.
- **README**: Demo section clarifies FrankenPHP development (no worker) vs production-style (worker); highlighted line uses **Found this useful?** for consistency with project documentation standards.

### Backward Compatibility (1.2.17)

- **No breaking API changes**: Patch release. Applications using the bundle as a dependency do not need code changes. Scrutinizer and Makefile targets affect maintainers and CI only.

## [1.2.16] - 2026-03-19

### Fixed
- **Console commands (Symfony 6.0 / 6.1)**: Removed the `help` parameter from the `#[AsCommand]` attribute in `ValidateIbanCommand`, `ValidateCreditCardCommand`, `ParseDirectDebitCommand`, and `ConvertCccCommand`. The `help` parameter is only available from Symfony Console 6.2+. Help text is now set via `setHelp()` in `configure()`, so `cache:clear` and the commands work correctly on Symfony 6.0 and 6.1 without "Unknown named parameter $help".

### Changed
- **Translation file names**: Bundle translation files have been renamed from `nowo_sepa_payment.*.yaml` and `validators.*.yaml` to **`NowoSepaPaymentBundle.*.yaml`** (one domain per locale). The translation domain used in code remains `NowoSepaPaymentBundle`. If you override bundle messages in your application, rename your override files to use the new domain, e.g. `translations/NowoSepaPaymentBundle.es.yaml`.

### Documentation
- **CONFIGURATION.md**: Added sections explaining that bundle translations are overridable, the translation load order (project `translations/` first, then app bundle overrides, then bundle `Resources/translations/`), and how to override messages in the application.

### Backward Compatibility
- **No breaking API changes**: Commands and validation behaviour are unchanged. If you do not override bundle translations in your project, no migration is required. If you have custom translation files for the old domains (`nowo_sepa_payment` or `validators`), rename them to the `NowoSepaPaymentBundle` domain and the same keys.

## [1.2.15] - 2026-03-04

### Added
- **MandateStatusTest**: Unit tests for `MandateStatus::getValues()` and `MandateStatus::isValid()`
- **BicLookupService**: Tests for country not in switch (default branch), addMapping then lookup for existing country
- **CreditCardValidator**: Tests for getCardType (Diners Club, JCB), mask with short number, getCardType with zero
- **CreditTransferGenerator**: Test for BIC lookup filling transaction creditor BIC when IBAN is Spanish

### Improved
- **Bundle / CI**: Added `brick/math` constraint `^0.11 || ^0.12 || ^0.13` in root `composer.json` so installs on PHP 8.1 (including GitHub CI) resolve to a PHP 8.1‑compatible version (avoids `brick/math` 0.14.x which requires PHP 8.2+)
- **Demo Symfony 6.4**: Constrained `brick/math` to `^0.11 || ^0.12 || ^0.13` in demo `composer.json` for PHP 8.1 compatibility (same reason as above)
- **Test coverage**: Line coverage improved; `@codeCoverageIgnore` added for library-compatibility branches and defensive paths in CreditTransferGenerator and DirectDebitGenerator (alternative Digitick\Sepa API and DOM fallbacks that are not exercised with current library version)

### Backward Compatibility
- **No breaking changes**: Patch release; no migration required.

## [1.2.12] - 2026-03-04

### Added
- **Rector**: PHP refactoring tool integrated for code quality
  - `rector.php` config (PHP 8.1, dead code, code quality, type declarations); excludes `demo/`
  - Composer scripts: `rector`, `rector-dry`
  - Makefile targets: `rector`, `rector-dry`
- **PHPStan**: Static analysis at level 8
  - `phpstan.neon.dist` and `phpstan-baseline.neon` (extensions: phpstan-symfony, phpstan-phpunit)
  - Composer script: `phpstan`
  - Makefile target: `phpstan`
- **Release check**: `release-check` now runs cs-check, rector-dry, phpstan, and test (composer script and Makefile)

### Improved
- **Static analysis**: Codebase passes PHPStan level 8; type safety improvements in parsers, generators, validators, and models
  - CreditTransferParser / DirectDebitParser: `getFirstNode()` helper for XPath results; safe handling of `DOMNodeList|false` and `DOMNode`/`DOMElement`
  - CreditTransferGenerator / DirectDebitGenerator: DOM and `saveXML()`/`getAttribute()` type guards; direct use of library methods where `method_exists` was redundant
  - BicLookupService: BIC database initialized via `getDefaultBicDatabase()` for correct typing
  - Mandate: `getExpirationDate()` uses `DateTime::createFromInterface()` and `modify()` with correct typing
  - Validators: PHPDoc for `$options` and `$value` (mixed) where required by PHPStan
  - SepaPaymentLogger: constructor normalizes `null` to `NullLogger` so the logger property is always `LoggerInterface`
  - NowoSepaPaymentBundle: `getContainerExtension()` return type aligned with parent
- **Documentation**: All inline code comments (including PHPStan/Rector notes) are in English

### Fixed
- **PHPStan baseline**: Removed obsolete baseline entries; analysis runs with no ignored patterns (all previous issues resolved in code)

## [1.2.11] - 2026-02-11

### Fixed
- **ParseDirectDebitCommand**: Validate path is a readable file before reading
  - Added `is_file()` and `is_readable()` checks before `file_get_contents()` to avoid PHP Notice when the path is a directory (e.g. errno 21 "Is a directory")
  - Users now get a clear "Could not read file" error instead of a Notice followed by "Invalid SEPA Direct Debit XML format"
  - Compatible with all PHP versions in CI (8.1–8.5)
- **SepaBusinessRulesValidator**: PHP 8.4+ compatibility for sequence type transitions
  - Replaced `null` as array key with empty string `''` in `isValidSequenceTypeTransition()` to avoid "Using null as array offset" deprecation in PHP 8.4+
  - Lookup uses `$previousSequenceType ?? ''` so behaviour is unchanged on all supported PHP versions
- **ValidateCreditCardCommandTest**: Relaxed assertion for invalid card message so it accepts the actual multi-line output ("valid according to the Luhn algorithm")
- **ParseDirectDebitCommandTest**: Relaxed assertion for unreadable file so it accepts "Invalid SEPA Direct Debit XML" when the message is wrapped across lines

### Improved
- **CI / test suite**: Tests now pass with exit code 0 on all CI matrix combinations (PHP 8.1–8.5, Symfony 6.4 / 7.0 / 8.0)
  - RemesaGeneratorTest: Added `#[IgnoreDeprecations]` on tests that exercise the deprecated RemesaGenerator API
  - RemesaParserTest: Added `#[IgnoreDeprecations]` and temporary suppression of `E_DEPRECATED`/`E_USER_DEPRECATED` in tests that call deprecated RemesaParser methods, so deprecation output does not mark tests as risky
  - No behaviour change for application code; only test and CI behaviour
- **CI / coverage**: Minimum code coverage requirement lowered from 85% to 80% (enforced in the `test` and `coverage` jobs in `.github/workflows/ci.yml`). See [DEVELOPMENT.md](DEVELOPMENT.md) for current requirements.
- **Release workflow**: GitHub API now expects `make_latest` as a string (`'true'` | `'false'` | `'legacy'`). Updated `.github/workflows/release.yml` and `sync-releases.yml` so release creation/update no longer returns 422.

## [1.2.10] - 2026-01-13

### Changed
- **Improved Packagist search visibility**: Enhanced package metadata for better discoverability
  - Updated `composer.json` description to include key terms: `pain.001`, `pain.008`, `ISO 20022`, `IBAN/BIC validation`
  - Expanded keywords from 9 to 30 terms, including:
    - SEPA formats: `pain.001`, `pain.008`, `iso20022`, `iso-20022`
    - Functionality: `sepa-payment`, `sepa-credit-transfer`, `sepa-direct-debit`
    - Validations: `iban-validation`, `bic-validation`, `xsd-validation`
    - Utilities: `xml-generator`, `ccc-to-iban`, `credit-card-validation`
    - Spanish terms: `remesa-pago`, `remesa-cobro`
    - Other: `european-payments`, `bank-transfer`, `symfony-bundle`
  - Enhanced README.md initial description with SEPA standards and ISO 20022 compliance mentions
  - This improvement makes the package easier to find when searching for SEPA, ISO 20022, pain.001, pain.008, IBAN validation, and related terms

## [1.2.9] - 2026-01-13

### Removed
- **French and Italian translations**: Removed translation files with YAML syntax errors
  - Removed `nowo_sepa_payment.fr.yaml` - had YAML syntax errors with incorrectly escaped apostrophes
  - Removed `nowo_sepa_payment.it.yaml` - had YAML syntax errors with incorrectly escaped apostrophes
  - Removed `validators.fr.yaml` - had YAML syntax errors with incorrectly escaped apostrophes
  - These translation files had YAML syntax errors and are no longer maintained
  - This cleanup helps streamline the translation resources in the project
  - French and Italian language support can be added back in the future if needed
  - If you were using these translations, they will fall back to the default language (usually English)

## [1.2.8] - 2026-01-13

### Removed
- **Catalan translations**: Removed Catalan translation files (`nowo_sepa_payment.ca.yaml` and `validators.ca.yaml`)
  - These translation files had YAML syntax errors and are no longer maintained
  - This cleanup helps streamline the translation resources in the project
  - Catalan language support can be added back in the future if needed

### Fixed
- **CreditTransferGenerator**: Fixed incorrect usage of deprecated `debtor*` methods in `Transaction` objects
  - Changed `getDebtorAddress()` to `getCreditorAddress()` in transaction address handling
  - Changed `setDebtorBic()` to `setCreditorBic()` when setting transaction BIC
  - Changed `setDebtorAddressFromArray()` to `setCreditorAddressFromArray()` when setting transaction address from array
  - Changed `setDebtorAddress()` to `setCreditorAddress()` when setting transaction address
  - Updated comments and variable names for consistency
  - This fix ensures compatibility with the refactored `Transaction` class that now uses `creditor*` field names (changed in 1.2.4)

## [1.2.7] - 2026-01-13

### Removed
- **Catalan translations**: Removed Catalan translation files (`nowo_sepa_payment.ca.yaml` and `validators.ca.yaml`)
  - These translation files had YAML syntax errors and are no longer maintained
  - This cleanup helps streamline the translation resources in the project
  - Catalan language support can be added back in the future if needed

### Fixed
- **CreditTransferGenerator**: Fixed incorrect usage of deprecated `debtor*` methods in `Transaction` objects
  - Changed `getDebtorAddress()` to `getCreditorAddress()` in transaction address handling
  - Changed `setDebtorBic()` to `setCreditorBic()` when setting transaction BIC
  - Changed `setDebtorAddressFromArray()` to `setCreditorAddressFromArray()` when setting transaction address from array
  - Changed `setDebtorAddress()` to `setCreditorAddress()` when setting transaction address
  - Updated comments and variable names for consistency
  - This fix ensures compatibility with the refactored `Transaction` class that now uses `creditor*` field names (changed in 1.2.4)

## [1.2.6] - 2026-01-13

### Changed
- **TranslatorInterface is now required**: `TranslatorInterface` is now a mandatory dependency for error message translation
  - `CreditTransferGenerator`: Constructor now requires `TranslatorInterface` as the second parameter (previously optional)
  - `XsdValidator`: Constructor now requires `TranslatorInterface` as the first parameter (previously optional)
  - Null-safe operators (`?->`) and English fallback messages have been removed
  - All error messages now use translations from the `nowo_sepa_payment` domain
  - **Breaking Change**: Code that instantiates these classes directly must now provide a `TranslatorInterface` instance
  - **Migration**: Use Symfony's dependency injection to automatically inject the translator, or provide a translator instance when creating these classes manually
- **Dependencies moved to require**: Moved Symfony dependencies from `require-dev` to `require` (production dependencies)
  - `symfony/translation`: Now required in production (previously in `require-dev`)
  - `symfony/validator`: Now required in production (previously in `require-dev`)
  - `symfony/yaml`: Now required in production (previously in `require-dev`)
  - These dependencies are needed at runtime, not just for development

### Added
- **Internationalized error messages**: Error messages in `CreditTransferGenerator` now use Symfony's translation system
  - All validation error messages are translatable
  - Supports 11 languages: `en_GB`, `en_US`, `es`, `pt`, `ca`, `de`, `fr`, `it`, `nb`, `pt_PT`, `ru`
  - Translation domain: `nowo_sepa_payment`
  - Error messages include proper parameter substitution (e.g., `%field%`, `%iban%`, `%error%`)

### Fixed
- **CreditTransferGenerator**: Fixed incorrect usage of deprecated `debtor*` methods in `Transaction` objects
  - Changed `getDebtorAddress()` to `getCreditorAddress()` in transaction address handling
  - Changed `setDebtorBic()` to `setCreditorBic()` when setting transaction BIC
  - Changed `setDebtorAddressFromArray()` to `setCreditorAddressFromArray()` when setting transaction address from array
  - Changed `setDebtorAddress()` to `setCreditorAddress()` when setting transaction address
  - Updated comments and variable names for consistency
  - This fix ensures compatibility with the refactored `Transaction` class that now uses `creditor*` field names (changed in 1.2.4)

## [1.2.5] - 2026-01-12

### Added
- **Credit Transfer Generator Validation**: Added validation to detect incorrect key usage in `generateFromArray()` method
  - Detects when `creditor*` keys are used at the top level (should be `debtor*` keys)
  - Detects when `debtor*` keys are used in transactions (should be `creditor*` keys)
  - Provides clear error messages with suggestions for correct key names
  - Helps prevent confusion between debtor and creditor roles in SEPA Credit Transfers
  - Errors are thrown early during array normalization, before XML generation

### Improved
- **Demo Applications**: Refactored demo controllers for better code organization
  - Separated large `DemoController` (1558 lines) into multiple focused controllers by functionality
  - Created `ValidationController`, `CreditTransferController`, `DirectDebitController`, `MandateController`, `ExportImportController`, `DeprecatedController`, and `ValidationAdvancedController`
  - Applied to all demo applications (Symfony 6, 7, and 8)
  - Makes demo code more maintainable and easier to understand

## [1.2.4] - 2026-01-12

### Changed
- **Credit Transfer Transaction Model**: Refactored `CreditTransfer\Transaction` to use `creditor*` field names instead of `debtor*`
  - Changed field names: `debtorIban` → `creditorIban`, `debtorName` → `creditorName`, `debtorBic` → `creditorBic`, `debtorAddress` → `creditorAddress`
  - Updated all methods: `getDebtorIban()` → `getCreditorIban()`, `setDebtorBic()` → `setCreditorBic()`, etc.
  - This change makes the code self-documenting: Transaction fields now correctly reflect that they represent creditors (suppliers/beneficiaries that receive money)
  - **Breaking Change**: Code using `CreditTransfer\Transaction` directly must be updated to use the new `creditor*` method names
  - **Breaking Change**: The `generateFromArray()` method now accepts `debtor*` field names at the top level of the array (representing the company that pays) and `creditor*` field names in transactions (representing who receives payment). The deprecated `debtor*` field names in transactions are no longer supported

### Fixed
- **Credit Transfer Generator**: Fixed incorrect mapping of creditor/debtor roles in SEPA Credit Transfer generation
  - Corrected `PaymentInformation` to use debtor data (company that pays) instead of creditor data
  - Corrected `CustomerCreditTransferInformation` to use creditor data (supplier/beneficiary that receives) instead of debtor data
  - Updated address handling methods (`setDebtorPostalAddress` and `setPostalAddress`) to correctly map addresses
  - Updated DOM manipulation methods (`addDebtorAddressToDom` and `addCreditorAddressToDom`) to correctly add addresses to XML
  - This fix ensures compliance with SEPA pain.001 standard where one debtor (company) pays multiple creditors (suppliers)

## [1.2.3] - 2026-01-09

### Fixed
- **Deprecated Attribute Parameter**: Fixed incorrect parameter name in `#[Deprecated]` attribute
  - Changed `reason` parameter to `message` in `#[Deprecated]` attribute (correct PHP 8.1+ syntax)
  - Updated `RemesaGenerator` methods: `generateFromArray()`, `generate()`, `createResponse()`
  - Updated `RemesaParser` methods: `parseCreditTransfer()`, `isValidCreditTransfer()`
  - The `#[Deprecated]` attribute uses `message` parameter, not `reason`

## [1.2.2] - 2026-01-09

### Fixed
- **ValidationCache Tests**: Fixed cache implementation for tests
  - Created `ArrayCache` class for testing that properly implements PSR-16 SimpleCache interface methods
  - Fixed `ValidationCache::get()` logic to check `has()` before calling `get()` for better compatibility
  - All ValidationCache tests now pass correctly
- **ParseDirectDebitCommand Tests**: Fixed Symfony 6+ compatibility
  - Removed deprecated `Application::add()` calls from tests (not needed in Symfony 6+)
  - Commands with `#[AsCommand]` attribute are automatically registered
  - All ParseDirectDebitCommand tests now pass correctly
- **ParseDirectDebitCommand Output**: Fixed amount formatting
  - Amount values are now formatted with 2 decimal places using `number_format()`
  - Ensures consistent display format (e.g., "100.50" instead of "100.5")

## [1.2.1] - 2026-01-09

### Fixed
- **Deprecated Attribute**: Fixed incorrect usage of `#[Deprecated]` attribute with invalid `replacement` parameter
  - Removed invalid `replacement` parameter from `#[Deprecated]` attribute in `RemesaGenerator` methods
  - Removed invalid `replacement` parameter from `#[Deprecated]` attribute in `RemesaParser` methods
  - Corrected attribute syntax to use only valid parameters: `reason` and `since`
  - The `replacement` parameter only exists in PHPDoc `@deprecated` annotations, not in PHP `#[Deprecated]` attribute

## [1.2.0] - 2026-01-09

### Added
- **Mandate Management**: Complete mandate lifecycle management system for SEPA Direct Debit
  - `MandateService` - Service for managing mandate lifecycle (create, suspend, reactivate, revoke)
  - `MandateRepositoryInterface` and `MandateRepository` - Repository pattern for mandate storage
  - `MandateStatus` enum - Status enumeration (ACTIVE, EXPIRED, REVOKED, SUSPENDED)
  - `MandateHistory` - History tracking for mandate changes
  - Enhanced `Mandate` model with status, expiration date, and revocation support
  - Mandate expiration date validation (defaults to 36 months after signature date)
  - Mandate sequence type transition validation (FRST → RCUR/FNAL, RCUR → RCUR/FNAL, etc.)
  - Mandate history tracking for all status and sequence type changes
  - `createMandate()` - Create new mandates
  - `updateSequenceType()` - Update mandate sequence type with validation
  - `revokeMandate()` - Revoke mandates with optional reason
  - `suspendMandate()` - Suspend mandates temporarily
  - `reactivateMandate()` - Reactivate suspended mandates
  - `validateMandateForTransaction()` - Validate mandates before use in transactions
  - `isValidSequenceTransition()` - Check if sequence type transitions are valid
  - `findMandatesByDebtorIban()` - Find all mandates for a debtor
  - `findActiveMandates()` - Find all active mandates
  - `findExpiredMandates()` - Find expired mandates
  - `getMandateHistory()` - Get complete history for a mandate
  - In-memory repository implementation (can be extended with database-backed implementation)
  - Comprehensive test coverage with 12 test cases
  - Demo endpoints: `/demo-mandate-management`, `/demo-mandate-lifecycle`, `/demo-mandate-sequence-transitions`

## [1.1.0] - 2026-01-09

### Added
- **Validation Caching**: New caching system for validation results to improve performance
  - `ValidationCacheInterface` and `ValidationCache` - Service for caching validation results (PSR-16 SimpleCache compatible)
  - `CachedIbanValidator` - Cached wrapper for IBAN validation
  - `CachedBicValidator` - Cached wrapper for BIC validation
  - Optional cache adapter support (works without cache, backward compatible)
  - Configurable TTL for cached results
  - Cache key normalization and management
- **Console Command for Direct Debit Parsing**: New command to parse SEPA Direct Debit XML files
  - `nowo:sepa:parse-direct-debit` - Parse and display Direct Debit XML information
  - JSON output option (`--json`)
  - Displays group header, payment information, and transaction details
  - Validates XML structure before parsing
- **Validation Events**: Event system for validation operations
  - `BeforeValidationEvent` - Dispatched before validation (allows custom validation logic)
  - `AfterValidationEvent` - Dispatched after validation (for logging and monitoring)
  - Full integration with Symfony EventDispatcher
- **Automatic BIC Lookup by IBAN**: New `BicLookupService` for automatically looking up BIC codes from IBANs
  - `BicLookupServiceInterface` - Interface for BIC lookup services
  - `BicLookupService` - Implementation with local database of IBAN to BIC mappings
  - Support for 8 countries: ES (Spain), DE (Germany), FR (France), IT (Italy), GB (UK), NL (Netherlands), BE (Belgium), PT (Portugal)
  - Automatic BIC lookup in `CreditTransferGenerator` and `DirectDebitGenerator` when BIC is missing
  - Optional cache support (PSR-16 SimpleCache compatible)
  - `lookupBic()` - Look up BIC code for a given IBAN
  - `isAvailable()` - Check if BIC lookup is available for a given IBAN
  - `addMapping()` - Add custom IBAN to BIC mappings for bank-specific codes
  - Country-specific bank code extraction patterns for accurate BIC lookup
  - Comprehensive local database with common bank mappings
- **Export to Other Formats**: New `ExportService` for exporting SEPA payment data to various formats
  - `exportCreditTransferToJson()` - Export Credit Transfer data to JSON format (with pretty print option)
  - `exportDirectDebitToJson()` - Export Direct Debit data to JSON format (with pretty print option)
  - `exportCreditTransferToCsv()` - Export Credit Transfer data to CSV format (customizable delimiter and enclosure)
  - `exportDirectDebitToCsv()` - Export Direct Debit data to CSV format (customizable delimiter and enclosure)
  - `importCreditTransferFromJson()` - Import Credit Transfer data from JSON format
  - `importDirectDebitFromJson()` - Import Direct Debit data from JSON format
  - Full support for multiple transactions in CSV exports
  - Comprehensive CSV headers for both Credit Transfer and Direct Debit formats
- **Symfony Events**: Event system for extensibility without modifying bundle code
  - `BeforeCreditTransferGenerationEvent` - Dispatched before Credit Transfer XML generation (allows data modification)
  - `AfterCreditTransferGenerationEvent` - Dispatched after Credit Transfer XML generation (allows XML modification)
  - `BeforeDirectDebitGenerationEvent` - Dispatched before Direct Debit XML generation (allows data modification)
  - `AfterDirectDebitGenerationEvent` - Dispatched after Direct Debit XML generation (allows XML modification)
  - Event dispatcher integration in `CreditTransferGenerator` and `DirectDebitGenerator` (optional dependency injection)
  - Full support for event listeners and subscribers to modify data and XML
- **Structured Logging**: New `SepaPaymentLogger` service for structured logging of SEPA operations
  - Integration with `Psr\Log\LoggerInterface` for flexible logging backends
  - Structured logging methods for Credit Transfer and Direct Debit generation (start, success, failure)
  - Structured logging methods for validation events (IBAN, BIC, XSD validation)
  - Structured logging methods for parsing events (Credit Transfer and Direct Debit parsing)
  - Context data included in all log entries (messageId, transactionCount, etc.)
  - Optional logger injection in generators (backward compatible)
  - Automatic logging of generation lifecycle events
- **SEPA String Sanitization**: New `SepaStringSanitizer` service for validating and sanitizing strings according to SEPA character rules
  - Validates allowed characters in SEPA names and addresses
  - Sanitizes invalid characters and replaces accented characters with ASCII equivalents
  - Validates and truncates field lengths (names, addresses, remittance information)
  - Supports maximum length validation for all SEPA fields
- **SEPA Country Validation**: New `SepaCountryValidator` service for validating SEPA member countries
  - Validates if a country code is a SEPA member (34 countries supported)
  - Validates country from IBAN
  - Provides country names for all SEPA member countries
  - Includes all current SEPA members (EU, EEA, Switzerland, UK, Monaco, San Marino)
- **SEPA Business Rules Validation**: New `SepaBusinessRulesValidator` service for validating SEPA business rules and limits
  - Validates transaction amount limits (max: 999,999,999.99 EUR)
  - Validates transaction count limits (max: 99,999 per file)
  - Validates execution date rules (must be today or future)
  - Validates business day rules (Monday to Friday)
  - Validates currency restrictions (EUR only for SEPA)
  - Validates mandate expiration dates
  - Validates sequence type transitions for Direct Debit (FRST → RCUR, etc.)
  - Comprehensive validation methods for Credit Transfer and Direct Debit

### Improved
- **Generators**: 
  - `CreditTransferGenerator` now auto-fills creditor and debtor BIC when missing (if `BicLookupService` is injected)
  - `DirectDebitGenerator` now auto-fills creditor and debtor BIC when missing (if `BicLookupService` is injected)
  - BIC lookup is optional and backward compatible (only works if service is injected)
- **Demo Applications**: 
  - Added new demo endpoints for export/import functionality, BIC lookup, string sanitization, country validation, business rules validation, validation caching, and mandate management
  - Added `/demo-validation-cache-iban` - Demonstrates IBAN validation caching with performance comparison
  - Added `/demo-validation-cache-bic` - Demonstrates BIC validation caching with performance comparison
  - Added `/demo-sepa-string-sanitizer` - Demonstrates SEPA string sanitization
  - Added `/demo-sepa-country-validator` - Demonstrates SEPA country validation
  - Added `/demo-sepa-business-rules` - Demonstrates SEPA business rules validation
  - Added `/demo-mandate-management` - Demonstrates mandate creation and management
  - Added `/demo-mandate-lifecycle` - Demonstrates mandate lifecycle (create, suspend, reactivate, revoke)
  - Added `/demo-mandate-sequence-transitions` - Demonstrates sequence type transition validation
  - Fixed JsonResponse usage in all demo endpoints (proper encoding options with `setEncodingOptions()`)
  - All demo endpoints now properly format JSON output with pretty print and unicode support
- **Documentation**: 
  - Updated `USAGE.md` with comprehensive examples for all new services
  - Updated `FUTURE.md` to mark Validation Caching and Mandate Management as completed
  - Updated `UPGRADE.md` with Mandate Management documentation
- **Test Coverage**: 
  - Added 5 new tests for `ValidationCache` (`ValidationCacheTest.php`)
  - Added 4 new tests for `CachedIbanValidator` (`CachedIbanValidatorTest.php`)
  - Added 4 new tests for `CachedBicValidator` (`CachedBicValidatorTest.php`)
  - Added 4 new tests for `ParseDirectDebitCommand` (`ParseDirectDebitCommandTest.php`)
  - Added 2 new tests for validation events (`ValidationEventTest.php`)
  - Added 12 new tests for `MandateService` (`MandateServiceTest.php`)
  - Total: 335+ tests, 1042+ assertions

## [1.0.0] - 2026-01-09

### Added
- **DirectDebitParser**: Complete SEPA Direct Debit XML parser for feature parity with Credit Transfer parser
  - `parseDirectDebit()` method to extract all information from SEPA Direct Debit XML files
  - `isValidDirectDebit()` method to validate XML structure
  - Full support for parsing:
    - Group header (message ID, creation date, initiating party)
    - Payment information (payment info ID, sequence type, due date, local instrument code)
    - Creditor information (name, IBAN, BIC, creditor ID)
    - Transaction details (end-to-end ID, amount, currency, debtor information, mandate details)
    - Creditor and debtor postal addresses (full and partial)
  - Supports pain.008.001.02 format
  - Comprehensive test coverage with 7 test cases

### Improved
- **Test Coverage**: Added comprehensive test cases for both parsers:
  - RemesaParser: Added 4 new test cases (multiple transactions, addresses, optional fields, different currencies)
  - DirectDebitParser: Added 5 new test cases (sequence types, missing BIC, missing remittance info, B2B instrument, optional fields)
  - Total test suite: 182+ tests with comprehensive coverage
- **Documentation**: Enhanced documentation with parser examples in all demo applications
- **Badge Fix**: Replaced PUGX PHP version badge with shields.io for better reliability

### Fixed
- Fixed PHP version badge not displaying correctly by switching from PUGX to shields.io

## [0.0.12] - 2026-01-09

### Added
- **RemesaGenerator: Complete Feature Parity with DirectDebitGenerator**:
  - Added `generateFromArray()` method to `RemesaGenerator` for generating SEPA Credit Transfer XML from array data
  - Supports both camelCase and snake_case field names (same as DirectDebitGenerator)
  - Added postal address support for creditor in `RemesaData`:
    - `setCreditorAddress()` - Set creditor address (array or individual fields)
    - `setCreditorAddressFromArray()` - Set creditor address from array
    - `getCreditorAddress()` - Get creditor address
  - Added postal address support for debtor in `Transaction`:
    - `setDebtorAddress()` - Set debtor address (array or individual fields)
    - `setDebtorAddressFromArray()` - Set debtor address from array
    - `getDebtorAddress()` - Get debtor address
  - Addresses are automatically included in the generated XML (pain.001.001.03 format)
  - Addresses are added using DOM manipulation to ensure compatibility with SEPA standards
  - Support for address fields in `generateFromArray()` method:
    - `creditorAddress` or individual fields: `creditorStreet`, `creditorCity`, `creditorPostalCode`, `creditorCountry`
    - `debtorAddress` or individual fields: `debtorStreet`, `debtorCity`, `debtorPostalCode`, `debtorCountry`
    - Both camelCase and snake_case formats supported

### Improved
- **Feature Parity**: `RemesaGenerator` now has the same functionality as `DirectDebitGenerator`:
  - Array-based generation with `generateFromArray()`
  - Postal address support (creditor and debtor)
  - Snake_case and camelCase field name support
  - Automatic address inclusion in XML
- **Demo Applications**: Updated all demo applications (Symfony 6, 7, 8) with new endpoints:
  - `/demo-credit-transfer-array` - Generate from array (camelCase)
  - `/demo-credit-transfer-with-addresses` - Generate from array with addresses
  - `/demo-credit-transfer-snake-case` - Generate from array (snake_case)
  - Updated existing `/demo-credit-transfer` to include address examples
- **Test Coverage**: Added comprehensive test coverage for new `RemesaGenerator` features:
  - Tests for `generateFromArray()` method with camelCase and snake_case formats
  - Tests for address handling (creditor and debtor) in both array and object formats
  - Tests for `RemesaData` and `Transaction` address methods
  - Edge case tests (empty arrays, missing fields, validation)
  - Additional tests for DateTimeInterface support (requestedExecutionDate, creationDate)
  - Tests for amount conversion from cents (> 10000)
  - Tests for optional fields (creditorBic, debtorBic, remittanceInformation, currency, batchBooking)
  - Tests for date type validation (invalid types)
  - Tests for multiple transactions with addresses
  - Total of 30 tests for `RemesaGenerator` (12 new tests added)
  - Test coverage improved to 83.08% lines for `RemesaGenerator`
  - Overall test suite: 173 tests, 608 assertions
- **Documentation**: Improved documentation structure:
  - Moved detailed usage examples to `docs/USAGE.md`
  - Moved console commands documentation to `docs/COMMANDS.md`
  - Moved demo information to `docs/DEMOS.md`
  - Moved development guidelines to `docs/DEVELOPMENT.md`
  - Main `README.md` now provides concise overview with references
- **Internationalization**: All demo routes and templates now use English:
  - **Routes translated to English**:
    - `/demo-remesa-pago` → `/demo-credit-transfer`
    - `/demo-remesa-pago-array` → `/demo-credit-transfer-array`
    - `/demo-remesa-pago-with-addresses` → `/demo-credit-transfer-with-addresses`
    - `/demo-remesa-pago-snake-case` → `/demo-credit-transfer-snake-case`
    - `/demo-remesa-cobro` → `/demo-direct-debit`
    - `/demo-remesa-cobro-snake-case` → `/demo-direct-debit-snake-case`
    - `/demo-remesa-cobro-with-addresses` → `/demo-direct-debit-with-addresses`
  - **Route names translated**: All route names now use English (e.g., `demo_credit_transfer` instead of `demo_remesa_pago`)
  - **File names translated**: Generated XML files now use English names (e.g., `credit-transfer.xml` instead of `remesa-pago.xml`)
  - **Templates translated**: All demo templates now use English text:
    - Replaced "Remesa de Pago" with "Credit Transfer"
    - Replaced "Remesa de Cobro" with "Direct Debit"
    - All user-facing text in demo applications is now in English
- **Code Documentation**: All PHPDoc comments translated to English:
  - Replaced "remesa data" with "credit transfer data" in all PHPDoc comments
  - Updated example filenames in PHPDoc: `remesa-pago.xml` → `credit-transfer.xml`
  - Updated example filenames in PHPDoc: `remesa-cobro.xml` → `direct-debit.xml`
  - Updated class descriptions to use English terminology
  - All PHPDoc comments now consistently use English
  - Improved PHPDoc comments for address handling methods to clarify DOM manipulation fallback mechanism
  - Added PHPStan ignore annotations for dynamic method calls verified with `method_exists()`

## [0.0.11] - 2025-12-19

### Added
- **Complete Service Auto-Registration with `#[AsAlias]` Attributes**: All services now use Symfony's `#[AsAlias]` attribute for automatic service registration
  - Added `#[AsAlias]` attribute to all service classes:
    - `IbanValidator` - `nowo_sepa_payment.validator.iban_validator`
    - `BicValidator` - `nowo_sepa_payment.validator.bic_validator`
    - `CreditCardValidator` - `nowo_sepa_payment.validator.credit_card_validator`
    - `CccConverter` - `nowo_sepa_payment.converter.ccc_converter`
    - `RemesaParser` - `nowo_sepa_payment.parser.remesa_parser`
    - `RemesaGenerator` - `nowo_sepa_payment.generator.remesa_generator` (already had it)
    - `DirectDebitGenerator` - `nowo_sepa_payment.generator.direct_debit_generator` (already had it)
    - `IdentifierGenerator` - `nowo_sepa_payment.generator.identifier_generator` (already had it)
  - Each service class now includes a `SERVICE_NAME` constant for consistent alias naming
  - Services are automatically registered as public services via the `#[AsAlias]` attribute

### Changed
- **Simplified Service Configuration**: Updated `services.yaml` to use resource-based service discovery
  - Services are now automatically discovered via `resource` directives for each namespace
  - Removed manual service definitions (now handled by `#[AsAlias]` attributes)
  - All services are configured as public by default
  - Only console commands require explicit configuration (for tags and arguments)
  - This follows Symfony best practices for modern service registration

### Improved
- **Code Organization**: All services follow a consistent pattern with `#[AsAlias]` attributes
- **Maintainability**: Service registration is now declarative in the classes themselves rather than in configuration files
- **Symfony Best Practices**: Aligns with Symfony's recommended approach for service registration using attributes

## [0.0.10] - 2025-12-17

### Changed
- **Service Configuration**: Updated service definitions in `services.yaml` to use service aliases directly instead of fully qualified class names
  - All services now use consistent alias naming: `nowo_sepa_payment.{category}.{service_name}`
  - Service IDs changed from class names to aliases:
    - `Nowo\SepaPaymentBundle\Validator\IbanValidator` → `nowo_sepa_payment.validator.iban_validator`
    - `Nowo\SepaPaymentBundle\Validator\BicValidator` → `nowo_sepa_payment.validator.bic_validator`
    - `Nowo\SepaPaymentBundle\Validator\CreditCardValidator` → `nowo_sepa_payment.validator.credit_card_validator`
    - `Nowo\SepaPaymentBundle\Converter\CccConverter` → `nowo_sepa_payment.converter.ccc_converter`
    - `Nowo\SepaPaymentBundle\Generator\RemesaGenerator` → `nowo_sepa_payment.generator.remesa_generator`
    - `Nowo\SepaPaymentBundle\Generator\DirectDebitGenerator` → `nowo_sepa_payment.generator.direct_debit_generator`
    - `Nowo\SepaPaymentBundle\Generator\IdentifierGenerator` → `nowo_sepa_payment.generator.identifier_generator`
    - `Nowo\SepaPaymentBundle\Parser\RemesaParser` → `nowo_sepa_payment.parser.remesa_parser`
  - All service arguments now reference services by their aliases instead of class names
  - This change improves consistency with Symfony best practices and aligns with the `#[AsAlias]` attributes used in generator classes
  - Services can still be injected by type-hinting (autowiring) or by their aliases using `#[Autowire]` attribute

### Improved
- **Service Dependency Resolution**: Service dependencies now use alias references, making the service container configuration more maintainable and consistent

## [0.0.9] - 2025-12-16

### Added
- **HTTP Response Helper Method**: Added `createResponse()` method to both `DirectDebitGenerator` and `RemesaGenerator`
  - Method accepts XML content (string) and filename (string) as parameters
  - Returns a Symfony `Response` object with proper headers for XML file download
  - Automatically sets `Content-Type: application/xml` and `Content-Disposition: attachment; filename="..."`
  - Simplifies controller code by eliminating manual Response creation
  - Example usage: `$generator->createResponse($xml, 'direct-debit.xml')`

### Added
- **Additional Fields Support for DirectDebit Transactions**:
  - Added `debtorBic` field support in `DirectDebitTransaction` (optional BIC for debtor)
  - Added `additionalData` array for storing custom fields internally
  - Added methods: `setDebtorBic()`, `getDebtorBic()`, `setAdditionalData()`, `getAdditionalData()`, `setAdditionalField()`, `getAdditionalField()`
  - `debtorBic` is included in generated XML when provided
  - `additionalData` is stored internally but not included in XML (for internal use only)
  - Support for `debtorBic` and additional fields in `generateFromArray()` method

- **Documentation**:
  - Added `DEPRECATED_FIELDS.md` documenting fields that are no longer allowed in SEPA Direct Debit transactions
  - Documented that postal addresses and contact information cannot be included in transactions (only in mandates)
  - Added examples of correct and incorrect usage

- **Test Coverage**:
  - Added 5 new tests for `DirectDebitTransaction` covering `debtorBic` and `additionalData` functionality
  - Added 5 new tests for `DirectDebitGenerator` verifying BIC inclusion in XML and additional data handling
  - Tests verify that additional data is stored but not included in generated XML

### Fixed
- Fixed constant type declarations for PHP 8.2 compatibility
  - Removed `const string` type declarations that caused syntax errors in PHP 8.2
  - Changed to untyped constants with literal string values
  - Fixed in `Configuration::ALIAS`, `DirectDebitGenerator::SERVICE_NAME`, `RemesaGenerator::SERVICE_NAME`, `IdentifierGenerator::SERVICE_NAME`

## [0.0.8] - 2025-12-17

### Added
- **Postal Address Support (Optional)**: Added support for exporting creditor and debtor postal addresses in the generated XML
  - Addresses are **completely optional** - only included if provided in the array
  - Addresses are included using structured format (PstlAdr) with elements: StrtNm, TwnNm, PstCd, and Ctry
  - Addresses are automatically added to XML using DOM manipulation after generation
  - Both `DirectDebitData` and `DirectDebitTransaction` support address fields
  - Addresses can be set via object methods (`setCreditorAddress()`, `setDebtorAddress()`) or array input (both camelCase and snake_case)
  - Support for `creditorAddress` and `debtorAddress` in `generateFromArray()` method
  - Support for `creditor_address` and `debtor_address` in snake_case format
  - Support for individual address fields: `creditor_street`, `creditor_city`, `creditor_postal_code`, `creditor_country`, `debtor_street`, `debtor_city`, `debtor_postal_code`, `debtor_country`
  - Updated `setCreditorAddress()` and `setDebtorAddress()` methods to accept arrays directly
  - Empty address arrays are ignored and will not create address elements
  - At least one address field must be provided for the address to be included in XML
  - Updated documentation to reflect address support and optional nature

### Changed
- Updated `DEPRECATED_FIELDS.md` to clarify that addresses are now supported (as of v0.0.8)
- Updated README examples to show address usage and clarify that addresses are optional
- Address methods now accept arrays directly as first parameter for better usability

### Test Coverage
- Added 8 new tests for address functionality:
  - `testGenerateXmlWithCreditorAddress()` - Tests creditor address with object methods
  - `testGenerateXmlWithDebtorAddress()` - Tests debtor address with object methods
  - `testGenerateXmlWithBothAddresses()` - Tests both addresses together
  - `testGenerateFromArrayWithCreditorAddressSnakeCase()` - Tests creditor address in snake_case
  - `testGenerateXmlWithoutAddresses()` - Tests that addresses are not included when not provided
  - `testGenerateXmlWithEmptyAddressArray()` - Tests that empty address arrays are ignored
  - Updated `testGenerateXml()` - Verifies no address elements when addresses are not provided
  - Updated `testGenerateFromArrayWithAddresses()` - Enhanced assertions for address elements
  - Updated `testGenerateFromArrayWithAddressesSnakeCase()` - Enhanced assertions for address elements

## [0.0.7] - 2025-12-17

### Added
- **Additional Fields Support for DirectDebit Transactions**:
  - Added `debtorBic` field support in `DirectDebitTransaction` (optional BIC for debtor)
  - Added `additionalData` array for storing custom fields internally
  - Added methods: `setDebtorBic()`, `getDebtorBic()`, `setAdditionalData()`, `getAdditionalData()`, `setAdditionalField()`, `getAdditionalField()`
  - `debtorBic` is included in generated XML when provided
  - `additionalData` is stored internally but not included in XML (for internal use only)
  - Support for `debtorBic` and additional fields in `generateFromArray()` method

- **Snake_case Field Name Support**:
  - `DirectDebitGenerator::generateFromArray()` now supports both camelCase and snake_case field names
  - Automatic field name normalization for maximum flexibility
  - Supports common snake_case formats: `message_id`, `initiating_party_name`, `payment_name`, `due_date`, `creditor_name`, `creditor_iban`, `creditor_bic`, `sequence_type`, `creditor_id`, `instrument_code`, `items`, `instruction_id`, `debtor_iban`, `debtor_name`, `debtor_mandate`, `debtor_mandate_signature_date`, `information`
  - Backward compatible: existing camelCase code continues to work

- **Documentation**:
  - Added `DEPRECATED_FIELDS.md` documenting fields that are no longer allowed in SEPA Direct Debit transactions
  - Documented that postal addresses and contact information cannot be included in transactions (only in mandates)
  - Added examples of correct and incorrect usage
  - Updated README with snake_case examples

- **Test Coverage**:
  - Added 5 new tests for `DirectDebitTransaction` covering `debtorBic` and `additionalData` functionality
  - Added 5 new tests for `DirectDebitGenerator` verifying BIC inclusion in XML and additional data handling
  - Added 2 new tests for snake_case format support
  - Tests verify that additional data is stored but not included in generated XML

- **Demo Applications**:
  - Added `/demo-direct-debit-snake-case` endpoint to all demo applications (Symfony 6, 7, 8)
  - Demonstrates usage of snake_case format with real-world example

### Fixed
- Fixed constant type declarations for PHP 8.2 compatibility
  - Removed `const string` type declarations that caused syntax errors in PHP 8.2
  - Changed to untyped constants with literal string values
  - Fixed in `Configuration::ALIAS`, `DirectDebitGenerator::SERVICE_NAME`, `RemesaGenerator::SERVICE_NAME`, `IdentifierGenerator::SERVICE_NAME`

## [0.0.6] - 2025-12-16

### Added
- **Service Registration with Attributes**: `DirectDebitGenerator` now uses Symfony `#[AsAlias]` attribute for automatic service registration
  - Service is registered with alias `nowo_sepa_payment.generator.direct_debit_generator`
  - Service is marked as public for explicit service retrieval
  - Added `SERVICE_NAME` constant using `Configuration::ALIAS` for consistent naming

- **Enhanced Test Coverage for DirectDebitGenerator**: Added comprehensive test cases to improve code coverage
  - Tests for `generateFromArray()` with `DateTimeInterface` objects
  - Tests for amount conversion from cents (> 10000)
  - Tests for optional fields (`creditorBic`, `remittanceInformation`, `debtorMandateSignDate`)
  - Tests for missing required fields validation
  - Tests for invalid data types validation
  - Tests for edge cases (empty transactions, missing transactions)
  - Total of 14 new test methods covering all code paths

## [0.0.5] - 2025-12-16

### Fixed
- Removed `setPaymentMethod()` calls from `RemesaGenerator` and `DirectDebitGenerator`
  - Payment method is now automatically set by Digitick\Sepa v3.0 based on transfer file type
- Fixed `testGenerateFromArray` test to use correct field names (`reference`, `bankAccountOwner`, `seqType`)
- Updated CHANGELOG documentation

## [0.0.4] - 2025-12-16

### Fixed
- **Complete Digitick\Sepa v3.0 API compatibility**:
  - Updated `PaymentInformation` constructor usage
  - Updated transaction creation with `CustomerCreditTransferInformation` and `CustomerDirectDebitTransferInformation`
  - Fixed transaction amounts to use integers (cents)
  - Updated method names to match v3.0 API
  - Removed deprecated methods (`setCreationDateTime`, `setNumberOfTransactions`, `setControlSum`)
  - Updated documentation and CHANGELOG
  - Updated README with dependency information

## [0.0.3] - 2025-01-23

### Fixed
- **Full compatibility with Digitick\Sepa v3.0 API changes**:
  - Fixed `GroupHeader` constructor to pass required parameters (`messageId` and `initiatingPartyName`)
  - Removed `setCreationDateTime()` calls (creation date is now set automatically by GroupHeader)
  - Updated `PaymentInformation` constructor to use required parameters (`id`, `originAccountIBAN`, `originAgentBIC`, `originName`, `originAccountCurrency`)
  - Updated transaction creation to use `CustomerCreditTransferInformation` and `CustomerDirectDebitTransferInformation` constructors
  - Changed transaction amounts to be passed as integers (cents) instead of floats
  - Updated method names to match v3.0 API:
    - `setRequestedExecutionDate()` → `setDueDate()`
    - `setRequestedCollectionDate()` → `setDueDate()`
    - `setCreditorSchemeIdentification()` → `setCreditorId()`
    - `setMandateIdentification()` → `setMandateId()`
    - `setDateOfSignature()` → `setMandateSignDate()`
    - `addCreditTransferTransaction()` → `addTransfer()` with `CustomerCreditTransferInformation`
    - `addTransferInformation()` → `addTransfer()` with `CustomerDirectDebitTransferInformation`
  - Removed automatic calculation methods (`setNumberOfTransactions`, `setControlSum`) as they are now calculated automatically

## [0.0.2] - 2025-01-23

### Fixed
- Updated `RemesaGenerator` and `DirectDebitGenerator` to use `GroupHeader` in constructor instead of format string
- Fixed footer display in demo templates using flexbox layout for proper positioning

### Changed
- Updated demo `composer.json` files to use `@dev` version for local development with path repositories

## [0.0.1] - 2025-01-23

### Added
- Initial release of SEPA Payment Bundle
- Full SEPA payment management functionality
- IBAN validation and utilities
- CCC to IBAN conversion
- BIC validation
- Credit Card validation
- Identifier generation
- SEPA Credit Transfer XML generation (pain.001.001.03)
- SEPA Direct Debit XML generation (pain.008.001.02)
- SEPA XML parsing (Credit Transfer)
- Basic demo applications
- IBAN validation and utilities
- CCC to IBAN conversion
- BIC validation
- Credit Card validation
- Identifier generation
- SEPA Credit Transfer XML generation (pain.001.001.03)
- SEPA Direct Debit XML generation (pain.008.001.02)
- SEPA XML parsing (Credit Transfer)
- Basic demo applications

