#!/usr/bin/env python3
"""Dependency-free structural checks for the UNILAG Law Review theme."""

from __future__ import annotations

import json
import re
import sys
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
THEME = ROOT / "wp-content/themes/twentytwentyfour-unilaglaw"
ERRORS: list[str] = []


def fail(message: str) -> None:
    ERRORS.append(message)


def read(path: Path) -> str:
    try:
        return path.read_text(encoding="utf-8")
    except (OSError, UnicodeError) as error:
        fail(f"{path.relative_to(ROOT)}: cannot read as UTF-8 ({error})")
        return ""


def check_json() -> None:
    for path in sorted(THEME.rglob("*.json")):
        try:
            json.loads(read(path))
        except json.JSONDecodeError as error:
            fail(f"{path.relative_to(ROOT)}: invalid JSON ({error})")


def check_css() -> None:
    path = THEME / "style.css"
    css = read(path)
    without_comments = re.sub(r"/\*.*?\*/", "", css, flags=re.S)

    if without_comments.count("{") != without_comments.count("}"):
        fail("style.css: unbalanced braces")
    if len(re.findall(r"(?m)^\s*:root\s*\{", without_comments)) != 1:
        fail("style.css: expected exactly one :root token block")

    definitions = set(re.findall(r"(--[\w-]+)\s*:", without_comments))
    references = set(re.findall(r"var\(\s*(--[\w-]+)", without_comments))
    for name in sorted(references - definitions):
        fail(f"style.css: undefined custom property {name}")


def check_javascript() -> None:
    for path in sorted((THEME / "assets/js").glob("*.js")):
        source = read(path)
        if "javascript:" in source.lower():
            fail(f"{path.relative_to(ROOT)}: javascript: URL found")


def check_php_regressions() -> None:
    php_files = sorted(THEME.rglob("*.php"))
    combined = "\n".join(read(path) for path in php_files)

    forbidden = {
        'href="#"': "placeholder link",
        "target=\"_blank\"": "forced new tab",
        "footnote_count": "removed field reference",
    }
    for needle, label in forbidden.items():
        if needle in combined:
            fail(f"PHP regression: {label} ({needle})")

    required = {
        "unilaglaw_get_article_relationships": "canonical relationship resolver",
        "unilaglaw_get_pdf_file": "PDF validator",
        "unilaglaw_output_release_marker": "deployment release marker",
    }
    for needle, label in required.items():
        if needle not in combined:
            fail(f"PHP contract missing: {label}")

    functions_php = read(THEME / "functions.php")
    if "'posts_per_page', 12" in functions_php:
        fail("Archive regression: journal archives use a hard-coded page size")

    author_helper = read(THEME / "inc/template-tags.php")
    author_function = re.search(
        r"function unilaglaw_get_articles_by_author\b.*?\n}\n",
        author_helper,
        flags=re.S,
    )
    if not author_function:
        fail("Author archive contract missing: Article lookup helper")
    elif "'posts_per_page' => -1" in author_function.group(0):
        fail("Author archive regression: unbounded Article query")

    author_template = read(
        THEME / "template-parts/article-author/content-article-author.php"
    )
    for needle, label in {
        "author_archive_page_size": "configured Author page size",
        "paginate_links(": "Author pagination",
        "aria-label=": "accessible Author pagination label",
    }.items():
        if needle not in author_helper + author_template:
            fail(f"Author archive contract missing: {label}")

    submissions = read(THEME / "inc/submissions.php")
    if "UNILAGLAW_FORMINATOR_FORM_ID" in submissions:
        fail("Submission regression: wp-config constant controls the form ID")
    for needle, label in {
        "submission_form_id": "Journal Settings form ID",
        "unilaglaw_forminator_form_id": "advanced form ID filter",
        "unilaglaw_get_journal_settings_url": "actionable settings link",
        "shortcode_exists( 'forminator_form' )": "Forminator availability check",
    }.items():
        if needle not in submissions:
            fail(f"Submission contract missing: {label}")

    header = read(THEME / "header.php")
    if "Est. 1968" in header or "Faculty of Law, University of Lagos" in header:
        fail("Identity regression: hard-coded institutional subtitle in header.php")

    functions_php = read(THEME / "functions.php")
    for needle, label in {
        "add_theme_support(": "Custom Logo theme support",
        "'custom-logo'": "Custom Logo declaration",
        "unilaglaw_enable_external_fonts": "opt-in external font filter",
    }.items():
        if needle not in functions_php:
            fail(f"Theme identity contract missing: {label}")
    if "apply_filters( 'unilaglaw_enable_external_fonts', false )" not in functions_php:
        fail("Font privacy regression: external fonts are not disabled by default")


def check_acf_pdf_fields() -> None:
    groups = []
    for path in sorted((THEME / "acf-json").glob("*.json")):
        try:
            groups.append(json.loads(read(path)))
        except json.JSONDecodeError:
            continue

    fields = [
        field
        for group in groups
        for field in group.get("fields", [])
        if isinstance(field, dict) and field.get("name") == "pdf_file"
    ]
    if len(fields) < 2:
        fail("ACF contract missing: Article and Issue pdf_file fields")
    for field in fields:
        if field.get("return_format") != "id":
            fail("ACF pdf_file: return_format must be id")
        if field.get("mime_types") != "pdf":
            fail("ACF pdf_file: mime_types must be pdf")


def check_author_email_privacy() -> None:
    path = THEME / "acf-json/group_6a13334f0fc6a.json"
    try:
        group = json.loads(read(path))
    except json.JSONDecodeError:
        return

    fields = {
        field.get("key"): field
        for field in group.get("fields", [])
        if isinstance(field, dict)
    }
    visibility = fields.get("field_6a4f100336ef3")
    if not visibility:
        fail("Author privacy contract missing: exact visibility field key")
    else:
        if visibility.get("name") != "public_email_visibility":
            fail("Author privacy field has the wrong name")
        if visibility.get("type") != "select":
            fail("Author privacy field must be a select")
        if visibility.get("default_value") != "global":
            fail("Author privacy field must default to the global policy")
        if set(visibility.get("choices", {})) != {"global", "show", "hide"}:
            fail("Author privacy field choices must be global, show, and hide")

    authors = read(THEME / "inc/authors.php")
    template = read(
        THEME / "template-parts/article-author/content-article-author.php"
    )
    settings = read(THEME / "inc/settings.php")
    for needle, label in {
        "unilaglaw_should_display_author_email": "email policy helper",
        "unilaglaw_get_public_author_email": "public email helper",
        "show_public_author_emails": "global privacy setting",
    }.items():
        if needle not in authors + template:
            fail(f"Author privacy contract missing: {label}")
    if "'show_public_author_emails'  => false" not in settings:
        fail("Author privacy regression: global email visibility is not hidden by default")
    if "get_field( 'email'" in template or "get_post_meta( $post_id, 'email'" in template:
        fail("Author privacy regression: template reads private email directly")


def check_journal_health() -> None:
    health = read(THEME / "inc/journal-health.php")
    functions_php = read(THEME / "functions.php")
    submissions = read(THEME / "inc/submissions.php")
    template_tags = read(THEME / "inc/template-tags.php")

    if "require_once get_stylesheet_directory() . '/inc/journal-health.php'" not in functions_php:
        fail("Journal Health contract missing: diagnostics module include")

    for needle, label in {
        "site_status_tests": "Site Health registration",
        "unilaglaw_site_health_configuration_test": "configuration test",
        "unilaglaw_site_health_records_test": "record integrity test",
        "'posts_per_page'         => 100": "bounded record scan",
        "get_edit_post_link": "actionable record links",
        "get_current_screen": "contextual edit-screen scoping",
        "post_type_supports( 'article', 'page-attributes' )": "Article order support check",
        "add_post_type_support( 'article', 'page-attributes' )": "safe Article order support",
    }.items():
        if needle not in health:
            fail(f"Journal Health contract missing: {label}")

    if "'posts_per_page'         => -1" in health:
        fail("Journal Health regression: unbounded record scan")
    if "update_post_meta(" in health or "update_option(" in health:
        fail("Journal Health regression: diagnostics repair data automatically")
    if "unilaglaw_is_forminator_form_available" not in submissions:
        fail("Journal Health contract missing: Forminator form validation")
    if "unilaglaw_get_setting( 'pdf_allowed_hosts'" not in template_tags:
        fail("PDF settings regression: dashboard host allowlist is ignored")


def main() -> int:
    read(ROOT / "README.md")
    check_json()
    check_css()
    check_javascript()
    check_php_regressions()
    check_acf_pdf_fields()
    check_author_email_privacy()
    check_journal_health()

    if ERRORS:
        print("Static checks failed:", file=sys.stderr)
        for error in ERRORS:
            print(f"  - {error}", file=sys.stderr)
        return 1

    print("Static checks passed.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
