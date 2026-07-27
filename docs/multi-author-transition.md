# Multi-author transition

## What editors can do

The **Authors** field on an Article accepts one or more Author records. Select
Authors in the order their names should appear in the byline. Saving an Article
does not alter the selected Authors' profiles or the Article's Issue.

Create each contributor as an **Author** record before assigning them to an
Article. An Article may be saved without an Author, but Site Health and
editorial diagnostics may report the missing relationship.

## Existing Articles

Older Articles store one Author ID. The theme wraps that value in memory when
ACF loads the exact Authors field, so the existing Author remains selected in
the editor. No activation task or bulk database migration rewrites old records.

When an editor normally saves an older Article, ACF may replace its scalar value
with an ordered serialized array. Both formats are supported by frontend
bylines and Author lookups.

## Verified storage and lookup

The storage experiment used WordPress 7.0.2, PHP 8.2.29, and ACF 6.8.6. Two
Authors were stored as serialized string IDs:

```text
a:2:{i:0;s:3:"131";i:1;s:3:"132";}
```

Author lookup supports:

- exact numeric equality for a legacy scalar ID; and
- a quoted serialized fragment such as `"12"` for an array.

The quoted fragment does not match Author 112. Serialized post-meta lookup has
performance limits, so public Author results are paginated rather than loaded
all at once.

## Rollback

Reverting the field to single selection does not safely reduce co-authored
Articles to one Author. Before any rollback:

1. export every Article ID and its raw `authors` metadata;
2. identify Articles with more than one Author;
3. decide editorially which Author, if any, would remain in a single field;
4. obtain approval for that destructive conversion; and
5. verify bylines and Author archives after conversion.

Do not run a bulk scalar conversion automatically. Keeping the multi-value
schema and restoring the previous theme code is safer than silently discarding
co-authors.
