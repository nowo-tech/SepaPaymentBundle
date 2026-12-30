# Release

Maintainers: follow this process before creating a new tag.

## Table of contents

- [Pre-release checklist](#pre-release-checklist)
- [Tag and publish](#tag-and-publish)
- [Current release (v1.2.30)](#current-release-v1230)
  - [Documentation reviewed for this release](#documentation-reviewed-for-this-release)
  - [Example commands for this version](#example-commands-for-this-version)
  - [Verify on GitHub](#verify-on-github)
  - [If the tag already exists but the release failed](#if-the-tag-already-exists-but-the-release-failed)
  - [Notes](#notes)

## Pre-release checklist

1. **Update documentation**
   - Ensure [CHANGELOG.md](CHANGELOG.md) has an entry for the new version (e.g. `[1.2.19] - YYYY-MM-DD`) and that `[Unreleased]` is updated or empty.
   - Update [UPGRADING.md](UPGRADING.md) if there are behaviour changes or breaking changes for that version.

2. **Run quality checks**

   From the bundle root (with Docker up):

   ```bash
   make release-check
   ```

   This runs composer-sync, cs-fix, cs-check, rector-dry, phpstan, test-coverage, and demo verification (if present).

3. **Commit** any pending changes. Ensure the tree is clean and pushed:

   ```bash
   git status
   git add -A && git commit -m "Release vX.Y.Z"   # if needed
   git push origin main
   ```

## Tag and publish

4. **Create an annotated tag** (replace with the version you are releasing):

   ```bash
   git tag -a v1.2.19 -m "Release v1.2.19"
   git push origin v1.2.19
   ```

   If the bundle is released from a separate clone (e.g. `nowo-tech/sepa-payment-bundle`), run these commands in the clone that is pushed to the release remote.

5. **GitHub release**  
   The [release workflow](../.github/workflows/release.yml) runs on tag push and creates the GitHub Release. The release body is typically taken from the tag message and/or [CHANGELOG.md](CHANGELOG.md).

6. **Packagist**  
   If the package is on [Packagist](https://packagist.org/packages/nowo-tech/sepa-payment-bundle), the new tag is picked up automatically (or use “Update” there).

## Current release (v1.2.30)

> **Renew this block on each release:** update the version in the heading, the bullets under “Documentation reviewed”, and the example commands below.

### Documentation reviewed for this release

- **CHANGELOG.md**: `[1.2.30] - 2026-10-01` with Igor IncompleteReset / `#[WorkerSafe]` fixes for `MandateRepository` and `BicLookupService`.
- **UPGRADING.md**: “To 1.2.30”.
- **FRANKENPHP-WORKER-AUDIT.md**: inline `reset()` clears and WorkerSafe on injected BIC cache.
- **USAGE / SPEC-DRIVEN-DEVELOPMENT / specs**: unchanged request-scoped mandate store and BIC mappings.

### Example commands for this version

```bash
make release-check
git status
git add -A
git commit -m "Release v1.2.30: Igor IncompleteReset / WorkerSafe for mandate and BIC lookup"
git tag -a v1.2.30 -m "Release v1.2.30"
make check-no-cursor-coauthor
git push origin main
git push origin v1.2.30
```

### Verify on GitHub

- *Actions* → “Create Release” workflow green; *Releases* → **v1.2.30** with body aligned to `docs/CHANGELOG.md` (`## [1.2.30]`).

### If the tag already exists but the release failed

- Re-run the “Create GitHub Release” job from *Actions* (Re-run jobs), or delete the tag on the remote and recreate and push `v1.2.30`.

### Notes

- `.github/workflows/release.yml` runs when pushing a tag `v*`.
- The release body is generated from the `## [1.2.27]` section of `docs/CHANGELOG.md`.

After creating the release commit and tag, run `make check-no-cursor-coauthor` again **before** `git push` (REQ-GIT-001). The release commit itself is not covered by an earlier `release-check` run.
