# Query performance

## Archive policy

The public Article, Issue, and Volume archives use the WordPress main query.
Their page sizes come from the separate Journal Settings values and are clamped
to 6–48 records, with 12 as the default. Archive templates must not replace
that query with an unbounded `get_posts()` call.

Pagination is rendered with `the_posts_pagination()`, so canonical page URLs
and WordPress's global query state remain intact.

Author profile pages use a secondary paginated `WP_Query` because the profile
itself is the singular main query. The Author page size comes from Journal
Settings, and `paginate_links()` renders normal WordPress page URLs with an
accessible navigation label. Results support legacy scalar Author metadata and
the verified serialized multi-author representation without duplicates.

## Relationship batching

ACF Post Object fields are stored as scalar numeric metadata:

- `article.issue` links an Article to an Issue.
- `issue.related_volume` links an Issue to a Volume.

Archive pages batch these lookups for the posts on the current page:

1. `unilaglaw_get_issues_by_volume()` loads Issues for a bounded set of Volume
   IDs with one query and groups them in PHP.
2. `unilaglaw_get_article_counts_by_issue()` loads Article IDs for a bounded
   set of Issue IDs with one query and counts their already-primed `issue`
   metadata.
3. `unilaglaw_prime_related_post_caches()` primes linked Issue, Volume, and
   Author records once for each archive page, avoiding one object query per
   row when ACF resolves those Post Object fields.

This replaces per-card and nested per-Volume/per-Issue queries. Single Volume
pages use the same Article-count map for both the total and each Issue row.

## Expected query shape

| View | Previous relationship work | Current relationship work |
| --- | --- | --- |
| Issue archive | One Article query per Issue | One Article query per archive page |
| Volume archive | All Volumes, all Issues, all Articles, then nested Issue and Article queries | Main paginated Volume query, one Issue query, one Article-count query |
| Single Volume | Issue query, Volume Article query, then one Article query per Issue | One Issue query and one Article-count query |

The exact total query count depends on WordPress, ACF, navigation, and widgets.
Use Query Monitor on LocalWP and EasyWP with production-like content to confirm
the reduction and identify plugin-generated queries.

## Guardrails

- Relationship helpers query only published content.
- Batch inputs are normalized, unique numeric IDs.
- Count queries request IDs only and skip term-cache work.
- Secondary queries set `no_found_rows` because they are not paginated.
- Templates do not call `query_posts()` or replace the main query.
- Any loop that changes the global post must call `wp_reset_postdata()`.

## Remaining unbounded queries

| Location | Classification | Reason |
| --- | --- | --- |
| Journal Settings Current Issue selector | Acceptable bounded editorial selector | Loads published Issue IDs/titles only for an administrator choosing one Issue. |
| Issue Article helper | Acceptable internal relationship query | A single Issue page must render its complete table of contents and lead ordering. |
| Issue archive Article counts | Acceptable batched relationship query | Input is limited to Issues on the current archive page; IDs and metadata only. |
| Volume Issue helper | Acceptable internal relationship query | A single Volume must list all of its constituent Issues. |
| Volume archive Issue grouping | Acceptable batched relationship query | Input is limited to Volumes on the current archive page. |
| Volume Article helper | Acceptable internal relationship query | Used to derive records within one Volume, whose Issue set is bounded by that Volume. |
| Group-all-Issues helper | Needs replacement when next touched | Not used by a public archive template; retained for compatibility but unsuitable for a growing public collection. |
| About-page line editors | Acceptable bounded editorial roster | A deliberately complete staff roster, not a journal-record archive. |
