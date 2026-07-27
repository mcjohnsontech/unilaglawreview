# Manual editorial controls test checklist

Use a local or staging WordPress site with the child theme active. Activate ACF,
CPT UI, and Forminator for the full checklist. Never use production records for
schema or submission tests.

## Journal Settings

1. Open **Settings > Journal Settings** as an administrator.
2. Save the page with optional text fields empty and confirm existing unrelated
   settings remain unchanged.
3. Enter archive sizes below 6 and above 48; confirm saved values are clamped to
   the accepted range.
4. Confirm the status summary names the Current Issue, Forminator availability,
   archive sizes, email policy, and PDF hosts.
5. Confirm a user without the filtered settings capability cannot access or save
   the page.

## Current Issue and lead Article

1. Select a published Issue, save, and confirm the homepage and navigation link
   to it regardless of another Issue's newer publication date.
2. Unpublish the selected Issue. Confirm the frontend falls back to the latest
   published Issue and the saved setting is not overwritten.
3. Select a lead Article assigned to that Issue and confirm it appears first.
4. Change the Article's Issue relationship. Confirm it is no longer treated as
   lead and the Issue editor shows a contextual warning.
5. Create a new unsaved Issue and confirm the lead search remains usable without
   PHP or JavaScript errors.

## Article order and Authors

1. Confirm Article supports **Page Attributes** and the Order field.
2. Give Articles different Order values and confirm ordering is lead Article,
   Order, publication date, then ID.
3. Edit an Article, select two Authors, reorder them, save, and reload the editor.
4. Inspect `get_post_meta( $article_id, 'authors', true )` and confirm both IDs
   remain in editor order.
5. Save a draft, autosave, preview, and publish; confirm ACF retains both Authors.
6. Confirm bylines, Issue/archive cards, citations, and structured metadata show
   the same ordered Authors.
7. Confirm an Article with no Author renders a neutral empty state and produces
   no warning.

## Archives and privacy

1. Create enough records to exceed each configured archive size.
2. Confirm Article, Issue, Volume, and Author archives paginate without duplicate
   or missing records and expose accessible pagination labels.
3. Set public Author emails to hidden globally and confirm the address is absent
   from page HTML, not merely visually hidden.
4. Test each Author override: use global, show, and hide.
5. When enabled, confirm the contact link uses the saved Author email and explain
   to editors that any public address can still be harvested.

## PDFs and submissions

1. Test a valid Media Library PDF, an invalid attachment, an allowed external
   host, and a disallowed host. Confirm invalid links are omitted.
2. Configure the R2 public host and confirm a valid offloaded PDF resolves.
3. Select an existing Forminator form and submit one local test entry.
4. Disable Forminator and use a missing form ID. Confirm visitors see an honest
   unavailable message and administrators receive an actionable settings link.
5. Confirm no fake HTML form is rendered and the theme stores no submission data.

## Diagnostics and incomplete data

1. Open **Tools > Site Health > Status** and review Journal configuration and
   record-integrity results.
2. Confirm global problems link to Journal Settings or the plugin screen.
3. Confirm record problems are aggregated in Site Health and contextual on the
   affected Article or Issue screen, not repeated site-wide.
4. Test no Current Issue, an empty Issue, an Issue without a Volume, a Volume
   without Issues, an Author without Articles, and missing settings.
5. Confirm public pages show truthful empty states, no broken links, no empty jump
   links, no administrative warnings, and no PHP warnings.
