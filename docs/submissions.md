# Manuscript submissions

The public Submissions page uses Forminator as its only submission system. There
is no native or fallback HTML form in the theme.

## Configuration

An administrator can change the form without editing code:

1. Open **Settings → Journal Settings**.
2. Enter the positive Forminator form ID under **Submission Form ID**.
3. Save the settings.
4. Open the public Submissions page and complete a test submission.

Form ID `91` is retained only as a compatibility fallback when the structured
Journal Settings option has never contained a Submission Form ID. Once the
field has been saved, its value is respected. Integrations may use the
`unilaglaw_forminator_form_id` filter as an advanced runtime override.

Changing the setting does not move or alter submissions. Forminator continues
to own all form fields and submitted data.

When Forminator is inactive, the form does not exist, or the shortcode returns no
form:

- authorized journal administrators see a warning naming the configured form
  ID and a direct link to Journal Settings;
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
