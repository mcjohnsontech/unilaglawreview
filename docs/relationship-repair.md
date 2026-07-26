# Relationship diagnostics and repair policy

## Canonical hierarchy

Journal navigation and counts use:

`Article.issue -> Issue.related_volume`

`Article.volume` remains a compatibility field. It is used only when an Article
has no valid Issue-derived Volume. A disagreement is exposed by
`unilaglaw_get_article_relationships()` and the Issue-derived value wins.
Frontend rendering never updates post metadata.

## Confirmed LocalWP audit

The read-only audit performed before stabilization found five published
Articles. After Article `77` was manually corrected, every Article had a valid
Issue, Volume and Author, and every direct Article Volume agreed with the
Volume derived through its Issue. Issue `45` contained four published Articles
and Issue `76` contained one.

These results describe the audited LocalWP/EasyWP content at that time. Run the
same read-only diagnostics again before considering any future repair.

## Explicit WP-CLI repair proposal

Do not run a bulk or speculative update. First produce a reviewed table
containing the exact Article ID, current direct Volume ID, Issue ID and derived
Volume ID for every mismatch.

For each approved record, a repair may then use:

```bash
wp post meta update <ARTICLE_ID> volume <DERIVED_VOLUME_ID>
```

Export the affected rows before the change and retain an inverse command for
each record:

```bash
wp post meta update <ARTICLE_ID> volume <PREVIOUS_VOLUME_ID>
```

No repair command should be executed merely because a page fallback succeeded.
Missing or invalid Issue relationships require an editorial decision, not an
automated guess.
