# Journal administrator guide

This guide covers routine journal administration. All tasks below use the
WordPress dashboard; none requires editing PHP, `wp-config.php`, templates, or
database records.

## Journal Settings

Open **Settings > Journal Settings**. Only administrators, or users granted the
site's filtered Journal Settings capability, can open and save this page.

The page controls:

- the Current Issue;
- the Forminator submission form ID;
- establishment year, institutional subtitle, publisher/faculty label, contact
  email, Print ISSN, and Online ISSN;
- allowed external PDF hosts and the optional public R2 host;
- separate Article, Issue, Volume, and Author archive sizes; and
- the default policy for displaying Author email addresses.

Archive sizes accept 6–48 records per page and default to 12. Empty identity
fields use appropriate WordPress Site Title, Tagline, or Administration Email
fallbacks where available. The option is first written when an authorized user
saves this screen; activating the theme does not write defaults.

The status table below the form summarizes the active Issue, form availability,
archive sizes, email policy, and PDF hosts. Correct invalid values and save
again. A frontend fallback never silently replaces the saved selection.

## Current Issue

Choose a published Issue under **Current Issue**, then save. The homepage and
navigation use that Issue even when another Issue has a newer publication date.

If the selection is deleted, invalid, or unpublished, visitors receive the
latest published Issue as a temporary fallback. Administrators receive an
actionable warning. If no published Issue exists, Current Issue links are
omitted and the homepage shows an honest empty state.

## Lead Article and ordering

Edit the Issue and use **Lead Article** to search for one Article assigned to
that Issue. Save the Issue. The theme validates the Article type, publication
status, and Issue relationship every time it renders. It never changes the
Article's Issue automatically.

If the selection is empty or invalid, the first Article in this order becomes
the display lead:

1. WordPress Order value;
2. publication date;
3. post ID.

To reorder Articles, edit each Article and change **Order** in Page Attributes.
The lead remains first; the other Articles follow the ordering above. CPT UI
continues to own Article registration. Site Health reports if expected support
is unavailable.

## Authors and co-authors

Create each contributor under **Authors**, then edit an Article and select one
or more records in **Authors**. Drag selections into byline order and update the
Article. Existing one-Author Articles remain valid.

Author pages, Article bylines, Issue/archive cards, citations, and structured
metadata use the selected order. An Article without an Author remains readable
but is reported in Journal Health.

The field and lookup details, storage verification, performance limits, and
rollback procedure are in [Multi-author transition](multi-author-transition.md).
Never reduce co-authored records to one Author through a bulk conversion without
an approved export and editorial decision.

## Author contact privacy

Journal Settings defines the global public email policy and defaults to hidden.
Each Author can override it with **Public email visibility**:

- **Use global setting**
- **Show**
- **Hide**

When hidden, the address is not included in public page HTML. When shown, the
profile displays a contact link. Any publicly displayed address can still be
collected by automated systems; hiding it is the safer default.

## Submissions

Find the form ID in Forminator, enter it under **Submission Form ID**, and save.
The legacy ID 91 is used only when no structured setting has ever been saved.
Future form changes belong on this screen, not in `wp-config.php`.

If Forminator or the selected form is unavailable, visitors receive an honest
unavailable message instead of a fake or broken form. Administrators receive a
link back to Journal Settings. Forminator, not the theme, stores submissions.

## PDFs and R2

Prefer PDFs selected from the WordPress Media Library. Add only approved public
hostnames under **PDF allowed hosts**, one per line. Enter the public R2/CDN
hostname separately when offloaded media uses it. Never enter credentials,
secret keys, bucket tokens, or private endpoints.

Invalid or disallowed PDFs are omitted from public pages and reported to
administrators. See [PDF storage](pdf-storage.md) for the validation model.

## Identity, logo, and fonts

Use **Settings > General** for Site Title and Tagline. Use Journal Settings for
the institutional subtitle, establishment year, contact email, ISSNs, and
publisher/faculty label.

Use **Appearance > Customize > Site Identity** for the Custom Logo when that
screen is available. The text Site Title remains the accessible fallback.

The theme uses system fonts by default and makes no Google Fonts request.
Approved locally hosted fonts can be added in a later design change after
licensing and performance review; see [Journal identity and fonts](journal-identity-and-fonts.md).

## Journal Health

Open **Tools > Site Health > Status** and look for tests labelled **Journal**.
Global notices point to Journal Settings or Plugins. Record-level problems are
aggregated in Site Health and shown contextually while editing the affected
Article or Issue.

Diagnostics never repair or rewrite records. Follow the supplied link, correct
the field, update the record, and rerun Site Health. See
[Journal Health](journal-health.md) for every check.

## Plugin responsibilities

Advanced Custom Fields is required for Article, Issue, Volume, Author, editor,
PDF, lead, and privacy fields. The committed `acf-json/` definitions are the
field-schema source of truth.

CPT UI owns custom post type registration. The theme does not replace it.
Forminator is required only for online form rendering and submission storage.

## Recovery

For an invalid setting, open Journal Settings, select or enter a valid value,
save, and confirm the status summary. For an invalid Article or Issue
relationship, use the linked edit screen and correct the relevant ACF field.

Do not edit option rows, post metadata, or serialized values directly. Do not
change post dates merely to select a Current Issue or lead Article. If a bulk
data change is ever proposed, require an export, written migration plan,
approval, dry run, verification queries, and rollback copy before execution.

## Tasks editors can complete

Authorized editors can select the Current Issue and lead Article, order
Articles, assign ordered co-authors, choose the submission form, control Author
email exposure, set archive sizes, manage PDF hosts, update journal identity,
replace the Custom Logo, and diagnose configuration through Site Health without
developer assistance.
