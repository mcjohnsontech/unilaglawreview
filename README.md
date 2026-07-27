# UNILAG Law Review

Custom WordPress child theme for the University of Lagos Law Review, built on
Twenty Twenty-Four.

## Tracked source

The owned theme is located at:

```text
wp-content/themes/twentytwentyfour-unilaglaw/
```

ACF Local JSON is tracked as part of the journal schema. WordPress core,
third-party plugins, uploads, credentials, caches, and database exports are not
part of this repository.

## Requirements

- WordPress 6.4 or later
- PHP 7.4 or later
- Twenty Twenty-Four parent theme
- Advanced Custom Fields
- Forminator for online submissions

Administrators select the active Forminator form and journal identity values
under **Settings → Journal Settings**. Form ID 91 is a legacy fallback only
until that structured setting is saved.

## Quality checks

With PHP CLI, Node.js, and Python 3 installed:

```bash
bash scripts/quality-check.sh
```

GitHub Actions runs the same check with PHP 7.4, 8.1, and 8.2 on pull requests
and branch pushes.

After publishing release `1.9.0` to EasyWP:

```bash
bash scripts/verify-deployment.sh https://unilaglawreview.com 1.9.0
```

See [quality and deployment](docs/quality-and-deployment.md) for the complete
deployment and runtime acceptance checklist. The
[final stabilization report](docs/final-stabilization-report.md) records the
release status, residual risks, and owner actions.

Routine dashboard tasks are documented in the
[journal administrator guide](docs/journal-administrator-guide.md). Runtime
verification before release is covered by the
[manual editorial test checklist](docs/manual-editorial-test-checklist.md).
