# Journal identity and fonts

## Identity settings

Administrators manage the public journal identity under **Settings → Journal
Settings**:

- the journal name comes from the WordPress Site Title;
- the institutional subtitle falls back to the WordPress Tagline;
- the contact address falls back to the WordPress Administration Email;
- establishment year, publisher or faculty label, Print ISSN, and Online ISSN
  are optional.

Empty optional values are omitted from the masthead and footer. The theme does
not invent an establishment year, ISSN, or publisher label.

## Author contact privacy

Public Author email links are hidden by default. To change the journal-wide
policy, open **Settings → Journal Settings**, select **Public Author emails**,
and save.

Each Author can override that policy:

1. Open **Authors** in WordPress and edit the Author.
2. Find **Public Email Visibility**.
3. Choose **Use global setting**, **Show**, or **Hide**.
4. Update the Author.

Existing Authors automatically use the global policy until an override is
saved. **Hide** always suppresses the address. **Show** permits a contact link
even when the global policy is hidden. When hidden, the address is not included
in the public page HTML.

Publishing an address always makes it available to visitors and automated
harvesters. The contact link does not provide secrecy or spam protection.

The logo is managed through WordPress **Site Identity → Logo**. When no Custom
Logo is configured, the existing text mark remains as an accessible visual
fallback. Replacing the logo does not require editing the theme.

## Fonts

The default typography uses system serif, sans-serif, and monospace stacks.
The site makes no Google Fonts request by default and remains readable when
third-party font services are unavailable.

An integration may explicitly enable an approved external stylesheet:

```php
add_filter( 'unilaglaw_enable_external_fonts', '__return_true' );
```

The `unilaglaw_external_fonts_url` filter can replace the compatibility URL.
External font loading should be enabled only after privacy, licensing, and
availability review.

For long-term local hosting, place properly licensed webfont files in an owned
theme asset directory, declare them with `@font-face`, and update the three font
custom properties in `style.css`. Record the licence and source alongside the
files. Do not copy fonts from a hosted service without permission.
