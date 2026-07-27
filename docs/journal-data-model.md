# Journal data model

This document records the data contract confirmed by the ACF Local JSON files in
`wp-content/themes/twentytwentyfour-unilaglaw/acf-json/`. Those JSON files are the
source of truth for field names, types, return formats, cardinality, and location
rules. The production database remains the source of truth for field values.

## Content types

The journal uses these custom post type slugs:

| Slug | Purpose |
| --- | --- |
| `article` | A published journal article |
| `issue` | An issue containing Articles |
| `volume` | A volume containing Issues |
| `article_author` | The current single Author record linked to an Article |
| `paper_submissions` | An editorial submission record |

The custom post types are registered through CPT UI. Their labels, rewrite rules,
archive settings, and capabilities therefore live in WordPress configuration, not
in this theme. Do not change a slug in the theme without coordinating the CPT UI
configuration and checking production URLs.

## Canonical hierarchy

The canonical publication hierarchy is:

```text
Article -> Issue -> Volume
```

An Article's canonical Volume is derived from its `issue`, followed by the Issue's
`related_volume`. The direct Article `volume` field is retained temporarily for
backward compatibility and diagnostics; it is not a competing source of truth.
Rendering must never repair or rewrite metadata.

## Confirmed ACF fields

### Article Metadata

Location: `post_type == article`

| Field | Type | Return format / cardinality | Notes |
| --- | --- | --- | --- |
| `abstract` | Textarea | String | Plain editorial abstract |
| `citation` | Textarea | String | Citation text |
| `pdf_file` | File | URL, single | Currently not restricted to PDF in Local JSON |
| `page_count` | Number | Scalar | Total printed pages for citation metadata |
| `keywords` | Text | String | Stored as one text value |
| `publication_year` | Number | Scalar | Article publication year |
| `doi` | Text | String | DOI text |
| `volume` | Post Object | Object, single | Compatibility field; targets `volume` |
| `issue` | Post Object | Object, single | Canonical parent; targets `issue` |
| `authors` | Post Object | Object, single | Targets `article_author`; despite its plural name, `multiple` is false |

### Issue Details

Location: `post_type == issue`

| Field | Type | Return format / cardinality | Notes |
| --- | --- | --- | --- |
| `issue_number` | Number | Scalar | Structured issue number |
| `month_published` | Text | String | Publication month text |
| `related_volume` | Post Object | Object, single | Canonical parent; targets `volume` |
| `pdf_file` | File | Attachment ID, single | PDF-only full-Issue download |

Issue `pdf_file` supports complete-Issue downloads separately from individual
Article PDFs.

### Volume Details

Location: `post_type == volume`

| Field | Type | Return format / cardinality |
| --- | --- | --- |
| `volume_number` | Number | Scalar |
| `publication_year` | Number | Scalar |
| `cover_image` | Image | URL, single |

The existing `publication_year` is the structured journal-year field and should be
preferred over the WordPress post publication date.

### Author Information

Location: `post_type == article_author`

| Field | Type | Return format / cardinality |
| --- | --- | --- |
| `author_bio` | Textarea | String |
| `institution` | Text | String |
| `email` | Email | String |
| `profile_picture` | Image | Array, single |

Author emails are intentionally public by owner decision. Templates must still
validate and escape them.

### Submitted Paper Details

The `paper_submissions` fields include submitter identity, paper information, file
URL, and submission type. The Local JSON location is limited to
`paper_submissions`; these fields no longer leak into Article edit screens.

## Raw metadata representation

Single ACF Post Object fields are stored in WordPress post meta as one referenced
post ID. ACF may return a `WP_Post` object because the JSON declares
`return_format: object`, but low-level reads such as:

```php
get_post_meta( $post_id, 'issue', true );
```

return the scalar stored ID (commonly represented as a numeric string). Code must
normalize either form to one valid post ID. Queries against these scalar fields
must use exact equality (`=`), never `LIKE`.

File and image storage also differs from the configured ACF return value:

- `Article.pdf_file` currently returns a URL through ACF.
- `Volume.cover_image` currently returns a URL through ACF.
- `Author.profile_picture` currently returns an array through ACF.

Future safety helpers should prefer attachment IDs internally where possible while
remaining compatible with legitimate existing records.

## Confirmed schema gaps and deprecated template assumptions

The following decisions close previously identified schema gaps and deprecated
template assumptions:

| Field | Current decision |
| --- | --- |
| Issue `pdf_file` | Added as a PDF-only attachment-ID field |
| Article `page_count` | Added as useful citation metadata |
| Article `article_type` | Remove the absent ACF fallback; use the existing taxonomy |
| Article `footnote_count` | Remove decorative UI and dead code |

The Article `authors` field remains singular until a separately approved,
reversible multi-author schema and data migration is prepared.

## Ownership boundaries

- **CPT UI** owns custom post type and taxonomy registration.
- **ACF Local JSON** owns the field schema and must be committed whenever an
  approved field definition changes.
- **WordPress database** owns content and field values.
- **The theme** reads and presents the contract. It must not silently invent
  fields, change slugs, or mutate metadata during rendering.
