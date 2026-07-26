# Repository hygiene

## Tracked source policy

This repository intentionally tracks the custom journal theme at:

```text
wp-content/themes/twentytwentyfour-unilaglaw/
```

The theme includes its ACF Local JSON because those files define the journal's
field schema. WordPress core, third-party plugins, user uploads, runtime caches,
backups, database exports, credentials, and machine-specific configuration are
installed or generated outside version control.

No placeholder plugin exceptions are kept. If a custom plugin is introduced, add
it deliberately in the same change that adds the plugin, with its ownership and
deployment requirements documented.

## Relationship diagnostic policy

`tools/dev-audit-relationships.php` is a temporary, read-only diagnostic and is
not production theme source. The entire theme `tools/` directory and every
`relationship-audit.txt` output are ignored.

When the diagnostic is needed:

1. Copy the reviewed script into the local or staging theme.
2. Run it through WP-CLI against the intended environment.
3. Save the output outside version control.
4. Review exact affected post IDs before proposing a repair.
5. Remove the diagnostic source after use.

Diagnostics must not mutate metadata. A repair command must be separate,
explicit, record-specific, reviewable, and reversible.

## History review

The visible repository history through `853f15d` was reviewed before this policy
was written. No committed credentials, private keys, `wp-config.php`, database
exports, uploads, cache dumps, SFTP configuration, or premium plugin source were
found. Third-party plugins were not present as tracked source.

The root `index.php` and `license.txt` came from the initial WordPress import.
They do not expose secrets, but they are not required to develop the custom theme.
Removing tracked files is a separate owner decision; ignore rules do not untrack
files automatically.

No history rewrite is currently recommended. If a future scan finds a secret,
rotate it before considering history rewriting, and report the exact affected
paths and commits first.
