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


def main() -> int:
    read(ROOT / "README.md")
    check_json()
    check_css()
    check_javascript()
    check_php_regressions()
    check_acf_pdf_fields()

    if ERRORS:
        print("Static checks failed:", file=sys.stderr)
        for error in ERRORS:
            print(f"  - {error}", file=sys.stderr)
        return 1

    print("Static checks passed.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
