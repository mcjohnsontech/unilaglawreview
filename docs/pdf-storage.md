# PDF storage and validation

The theme supports separate PDF downloads for:

- an Article's publication-ready PDF (`Article.pdf_file`); and
- an Issue's complete PDF (`Issue.pdf_file`).

Both ACF fields accept PDF files only and return a WordPress attachment ID. The
theme verifies that the selected post is an attachment, its stored MIME type is
`application/pdf`, and its filename has a `.pdf` extension before rendering a
public download link. Invalid values are hidden from visitors and produce an
editor-only warning on the affected Article or Issue.

## Cloudflare R2

R2 support is attachment-based and does not embed R2 credentials or implement a
second upload pipeline in the theme. Configure a WordPress media-offload plugin
to upload Media Library files to R2 and rewrite `wp_get_attachment_url()`. The
theme resolves that function at render time, so existing attachment IDs continue
to work when the public URL changes from local storage to R2.

Keep the R2 access key, secret, bucket, endpoint, and account ID outside Git and
configure them through the offload plugin or environment-specific WordPress
configuration.

Recommended deployment checks:

1. Upload one Article PDF and one full-Issue PDF through the Media Library.
2. Confirm both ACF fields store attachment IDs.
3. Confirm the Media Library reports `application/pdf`.
4. Open both public pages while logged out and follow each download link.
5. Confirm the resulting URL uses the intended R2 custom domain and returns
   `Content-Type: application/pdf`.
6. Confirm the origin or CDN supplies a safe `Content-Disposition` value and
   that private bucket objects are not directly enumerable.

The HTML `download` attribute supplies the attachment filename where browsers
and cross-origin policy permit it. R2/CDN response headers remain authoritative.

## Legacy URL values

Earlier Article fields returned URL strings. A legacy URL remains usable only
when it has an HTTP(S) scheme, a `.pdf` path, and an approved hostname. The site
hostname is approved automatically.

For a legacy R2 or custom CDN URL, define one or both constants in the
environment-specific `wp-config.php`:

```php
define( 'UNILAGLAW_R2_PUBLIC_HOST', 'media.example.org' );
define( 'UNILAGLAW_PDF_ALLOWED_HOSTS', 'media.example.org,example.r2.dev' );
```

`UNILAGLAW_PDF_ALLOWED_HOSTS` may also be an array. Integrations can use the
`unilaglaw_pdf_allowed_hosts` filter. These settings affect URL-only legacy
values; attachment-backed PDFs do not require hostname configuration.

Editors should reselect legacy files in ACF so the fields store attachment IDs.
No automatic metadata migration is performed.
