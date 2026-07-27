# Page ownership and routing

The child theme uses editor-managed WordPress content wherever practical while
retaining custom journal layouts.

## Slug-specific pages

WordPress selects these files automatically by page slug. They intentionally do
not contain `Template Name` headers.

| Page slug | Theme file | Editor-owned content |
| --- | --- | --- |
| `about` | `page-about.php` | Excerpt supplies the page introduction; page content appears after the hero |
| `submissions` | `page-submissions.php` | Excerpt supplies the page introduction; page content appears before the submission guidance |
| `issues` | `page-issues.php` | The theme owns the grouped Issue listing |

The site front page uses `front-page.php`. Its structured journal sections remain
theme-owned, while the assigned front-page content appears immediately after the
hero. Editors should leave the content empty when no additional introduction is
needed.

## Fallbacks

- `page.php` renders ordinary Pages and their block-editor content.
- `single.php` renders post types without a more specific singular template.
- `archive.php` renders archives without a more specific archive template.
- `index.php` is the final WordPress fallback.

The journal CPT templates (`single-article.php`, `single-issue.php`,
`single-volume.php`, `single-article_author.php`, and their archive equivalents)
remain specialized theme-owned layouts.

## Editing guidance

Do not place the Forminator shortcode in the Submissions page body. The theme
renders the configured Forminator form in the dedicated form section. Page
content should contain supporting editorial copy, policies, or notices.
