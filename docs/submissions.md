# Manuscript submissions

The public Submissions page uses Forminator as its only submission system. There
is no native or fallback HTML form in the theme.

## Configuration

The default form is ID `91`, rendered as:

```text
[forminator_form id="91"]
```

To use a different form in another environment, define the following in
`wp-config.php`:

```php
define( 'UNILAGLAW_FORMINATOR_FORM_ID', 91 );
```

The `unilaglaw_forminator_form_id` filter may also override the ID.

When Forminator is inactive, the form does not exist, or the shortcode returns no
form:

- administrators see a warning naming the configured form ID;
- public visitors see an honest temporary-unavailability message;
- no form that merely looks functional is displayed.

## Data handling

Form fields, uploads, notifications, spam protection, retention, and deletion are
owned by Forminator. Before production use, an administrator should verify:

1. accepted file extensions and MIME types;
2. upload-size limits;
3. notification recipients and delivery;
4. anti-spam and duplicate-submission controls;
5. the privacy notice and consent language;
6. submission retention and deletion periods;
7. a complete test submission on EasyWP.

Do not add a second native handler without replacing and removing this
integration.
