# Query performance

## Archive policy

The public Article, Issue, and Volume archives use the WordPress main query and
show 12 published records per page. Archive templates must not replace that
query with an unbounded `get_posts()` call.

Pagination is rendered with `the_posts_pagination()`, so canonical page URLs
and WordPress's global query state remain intact.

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
