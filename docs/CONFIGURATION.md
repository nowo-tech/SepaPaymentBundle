# Configuration Guide

This document describes the configuration options available for the SEPA Payment Bundle.

## Table of contents

- [Overview](#overview)
- [Configuration File](#configuration-file)
  - [Location](#location)
  - [Structure](#structure)
- [Configuration Options](#configuration-options)
  - [`default_currency`](#default_currency)
  - [`validation_cache`](#validation_cache)
  - [`direct_debit`](#direct_debit)
  - [`reports`](#reports)
- [How Configuration Works](#how-configuration-works)
- [Accessing Configuration in Code](#accessing-configuration-in-code)
- [Environment-Specific Configuration](#environment-specific-configuration)
- [Validation](#validation)
- [Translations](#translations)
  - [Are bundle translations overridable?](#are-bundle-translations-overridable)
  - [Load order (priority, highest first)](#load-order-priority-highest-first)
  - [How to override in your application](#how-to-override-in-your-application)
- [Examples](#examples)
  - [Basic Configuration](#basic-configuration)
  - [Multi-Currency Setup](#multi-currency-setup)
- [Runtime settings (REQ-RUNTIME-004)](#runtime-settings-req-runtime-004)

## Overview

The bundle works out of the box with default settings. **No configuration file is required** - the bundle uses sensible defaults defined in `Configuration.php`.

**Important**: The configuration file (`nowo_sepa_payment.yaml`) is **optional**. You only need to create it if you want to customize the default behavior.

## Configuration File

### Location

Create the configuration file at:

```
config/packages/nowo_sepa_payment.yaml
```

### Structure

```yaml
nowo_sepa_payment:
    default_currency: EUR  # Default currency code (ISO 4217)
```

## Configuration Options

### `default_currency`

- **Type**: `string`
- **Default**: `EUR`
- **Description**: Currency (ISO 4217, 3 uppercase letters) used by `CreditTransferGenerator` and `DirectDebitGenerator` for transactions that do not set their own `currency`.
- **SEPA constraint**: the SEPA credit transfer and direct debit schemes only support euro. The configuration accepts any well-formed code, but the generators throw an `InvalidArgumentException` when the effective currency (per transaction or this default) is not `EUR`. Keep the default unless you have a specific reason.

```yaml
nowo_sepa_payment:
    default_currency: EUR
```

### `direct_debit`

Defaults of `DirectDebitGenerator` (since 2.2). Each one can be overridden for a single call with
`Nowo\SepaPaymentBundle\Model\DirectDebit\DirectDebitGenerationOptions`, so a host can expose them as a runtime
setting; nothing is stored on the service between calls (FrankenPHP worker mode safe).

| Key | Values | Default | Effect |
| --- | --- | --- | --- |
| `pain_version` | `pain.008.001.02`, `pain.008.001.08`, `pain.008.001.09` | `pain.008.001.09` | ISO 20022 version written. `.08` is the EPC 2023 implementation-guidelines format. |
| `sequence_type_mode` | `per_transaction`, `always_rcur`, `omit` | `per_transaction` | `per_transaction`: `SeqTp` from the block, or from each transaction (`setSequenceType()`; mixed types split the block into `<id>-FRST`, `<id>-RCUR`, …). `always_rcur`: FRST, FNAL and missing types become RCUR; OOFF stays OOFF (a block with both is split into `<id>-RCUR` and `<id>-OOFF`). `omit`: no `SeqTp` element — valid against the ISO schemas but **not EPC-conformant** (the rulebook makes AT-21 mandatory); use it only if your bank's own guide requires it. |
| `validate_xsd` | `true`, `false` | `false` | Validate every generated file against the XSD of its version (shipped in `src/Resources/schemas`). |

```yaml
nowo_sepa_payment:
    direct_debit:
        pain_version: pain.008.001.08
        sequence_type_mode: omit
        validate_xsd: true
```

```php
$xml = $generator->generate($data, new DirectDebitGenerationOptions(
    painVersion: $settings->painVersion(),          // e.g. 'pain.008.001.08'
    sequenceTypeMode: $settings->sequenceTypeMode(), // e.g. 'omit'
));
```

### `reports`

Bank report parsers (since 2.3): `PaymentStatusReportParser` (pain.002) and `DebitCreditNotificationParser` (camt.054).

| Key | Default | Effect |
| --- | --- | --- |
| `max_size` | `20971520` (20 MiB) | Largest accepted document in bytes; larger reports are refused before parsing. |

```yaml
nowo_sepa_payment:
    reports:
        max_size: 5242880
```

### `validation_cache`

- **Type**: `array` with `service` (`string|null`, default `null`) and `ttl` (`int`, seconds, default `3600`)
- **Description**: Caches IBAN/BIC validation results used by `CachedIbanValidator` and `CachedBicValidator` in a PSR-16 cache (`Psr\SimpleCache\CacheInterface`). With `service: null` (default) caching is disabled and the cached validators simply delegate to the plain validators.
- **Note**: `ValidationCache::clear()` clears the whole PSR-16 pool, so use a dedicated pool. In FrankenPHP worker mode prefer a shared pool (APCu/Redis/filesystem) over an in-memory `ArrayAdapter`.

```yaml
services:
    app.sepa_validation_cache:
        class: Symfony\Component\Cache\Psr16Cache
        arguments: ['@cache.app']   # better: a dedicated pool

nowo_sepa_payment:
    validation_cache:
        service: app.sepa_validation_cache
        ttl: 86400
```

## How Configuration Works

1. **Default Values**: The bundle uses default values from `Configuration.php` if no config file exists
2. **YAML Merging**: If a YAML file exists, Symfony automatically merges it with default values
3. **No Auto-Deletion**: When uninstalling the bundle, the YAML file is **not** automatically deleted (you may want to keep your custom configuration)

## Accessing Configuration in Code

Configuration values are available as container parameters:

```php
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class MyService
{
    public function __construct(
        private ParameterBagInterface $parameterBag
    ) {
    }

    public function getDefaultCurrency(): string
    {
        return $this->parameterBag->get('nowo_sepa_payment.default_currency');
    }
}
```

## Environment-Specific Configuration

You can override configuration per environment:

```yaml
# config/packages/dev/nowo_sepa_payment.yaml
nowo_sepa_payment:
    default_currency: EUR

# config/packages/prod/nowo_sepa_payment.yaml
nowo_sepa_payment:
    default_currency: EUR
```

## Validation

The bundle validates configuration values:

- `default_currency` must be 3 uppercase letters (ISO 4217 format, e.g. `EUR`)
- Invalid values (e.g. `eur`, `EURO`) cause a configuration exception during container compilation
- Non-EUR values pass configuration but are rejected by the generators at generation time (SEPA is EUR-only)

## Translations

The bundle uses the translation domain **`NowoSepaPaymentBundle`** (CamelCase with `Bundle` suffix). All validation messages and constraint messages (IBAN, BIC, SEPA Creditor Identifier, Credit Card, SEPA Country) are loaded from this domain.

### Are bundle translations overridable?

**Yes.** You can override any message by placing a file with the same domain and locale in your application. Symfony merges catalogues so that your keys take precedence.

### Load order (priority, highest first)

Symfony loads translation files in this order:

1. **`translations/`** at the root of your project (configurable via `framework.translator.default_path`, usually `%kernel.project_dir%/translations`).
2. **`src/Resources/<BundleName>/translations/`** in your application (if you mirror the bundle structure to override only that bundle).
3. **`Resources/translations/`** inside each bundle (this bundle’s messages live here).

So anything you define in your project’s `translations/` for the domain `NowoSepaPaymentBundle` overrides the same keys from the bundle. You only need to define the keys you want to change; the rest fall back to the bundle defaults.

### How to override in your application

Create YAML (or XLIFF) files in your project’s `translations/` directory with the same domain name and locale, for example:

- `translations/NowoSepaPaymentBundle.es.yaml` — overrides Spanish messages
- `translations/NowoSepaPaymentBundle.en_US.yaml` — overrides US English messages

Keys match the bundle’s structure: `validation.*` for validation errors (e.g. `validation.invalid_iban`, `validation.missing_required_field`) and `iban.invalid`, `bic.invalid`, `sepa_creditor_identifier.invalid`, `credit_card.invalid`, `sepa_country.invalid` for constraint messages. Only define the keys you want to override; Symfony will fall back to the bundle’s defaults for the rest.

## Examples

### Basic Configuration

```yaml
# config/packages/nowo_sepa_payment.yaml
nowo_sepa_payment:
    default_currency: EUR
```

### Multi-Currency Setup

SEPA schemes are EUR-only, so the generators reject any non-EUR currency. A per-transaction currency can still be set explicitly (it must be `EUR`):

```php
$transaction = new Transaction(
    'E2E-001',
    100.50,
    'EUR',  // Currency specified per transaction (SEPA: EUR only; other codes throw when generating)
    'ES9121000418450200051332',
    'John Doe'
);
```

## Runtime settings (REQ-RUNTIME-004)

**None DB-capable; every setting is env-only, so the bundle has no settings port, no Instance Settings section and no
`runtime_settings` option.** This is the documentation-only path of REQ-RUNTIME-004 (rule 6).

The bundle is a library of generators, parsers and validators that the host calls with its own data; it reads no
database of its own. Every value below is either the default of an option the calling code can pass on each call
(`DirectDebitGenerationOptions`, an explicit currency, the `$ttl` of `ValidationCacheInterface::set()`), a bound or
check that protects the parsers and the generated files (**security controls**, fail-closed), or service wiring. None
is a value a host would put in `.env` (no endpoint, credential, retention or sender): the format of a SEPA file is
agreed with the bank and belongs with the code that builds it. A host that wants these values in an admin screen reads
them itself and passes them per call. The bundle configuration holds no banking identifier (IBAN, BIC, creditor id):
those always come from the calling code.

| Key | Type | Default | Secret | Env-only | Why env-only |
| --- | --- | --- | --- | --- | --- |
| `default_currency` | string (ISO 4217) | `EUR` | no | yes | default of the per-call currency; SEPA generators accept only `EUR`, validated when the container is built |
| `direct_debit.pain_version` | enum | `pain.008.001.09` | no | yes | default of `DirectDebitGenerationOptions` (per call); the message version is agreed with the bank |
| `direct_debit.sequence_type_mode` | enum | `per_transaction` | no | yes | default of `DirectDebitGenerationOptions` (per call) |
| `direct_debit.validate_xsd` | bool | `false` | no | yes | **security control**: XSD validation of every generated file (a stored value must never switch it off); per-call option |
| `reports.max_size` | int (≥ 1) | `20971520` | no | yes | **security control**: largest bank report accepted before parsing (fail-closed bound on untrusted XML) |
| `validation_cache.service` | string\|null | `null` | no | yes | compile-time wiring: the PSR-16 cache service, or no cache |
| `validation_cache.ttl` | int (≥ 1) | `3600` | no | yes | default lifetime of a cached IBAN/BIC result, used only with `validation_cache.service` (cache wiring); per-call `$ttl` |

The bundle owns no secret, stores nothing and makes no outbound request.
