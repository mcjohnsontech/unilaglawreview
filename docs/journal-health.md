# Journal Health

Journal diagnostics are available under **Tools → Site Health → Status**. Look
for results carrying the **Journal** badge.

## Global configuration

The Dashboard and Journal Settings screen show critical global notices for:

- Advanced Custom Fields or Custom Post Type UI being inactive;
- Forminator being inactive or the selected form being unavailable;
- an invalid Current Issue selection; and
- archive page sizes outside the supported range.

Each notice links to Journal Settings or the Plugins screen. Notices do not
activate plugins, replace settings, or repair data.

## Article and Issue editors

Warnings tied to one record appear only while editing that Article or Issue.
They cover:

- a published Article without a valid Issue or Author;
- a published Issue without a valid Volume;
- a lead Article assigned to another Issue or otherwise invalid;
- an invalid Article or Issue PDF; and
- missing Article ordering support.

Correct the relevant field and update the record. The theme never changes an
Article relationship, lead selection, PDF, or publication status automatically.

## Aggregated record report

The **Journal record integrity** Site Health test scans published Articles and
Issues in batches of 100. It reports counts rather than creating one persistent
notice per record and links to the first affected record in each category.

The report checks required relationships, configured lead Articles, and
non-empty PDF fields. An empty optional PDF field is not an error.

## Dependencies

Advanced Custom Fields owns the editorial field schema in `acf-json/`. Custom
Post Type UI owns the custom post type registration. The theme safely adds the
standard `page-attributes` support after Article registration when it is absent,
so editors can use the WordPress Order field without changing PHP.

If a dependency is intentionally replaced, verify the Journal Site Health
results and the Article, Issue, Volume, and Author edit screens before removing
the old plugin.
