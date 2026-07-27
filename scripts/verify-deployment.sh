#!/usr/bin/env bash
set -euo pipefail

base_url="${1:-https://unilaglawreview.com}"
expected_release="${2:-1.9.0}"
base_url="${base_url%/}"
temp_dir="$(mktemp -d)"
trap 'rm -rf "$temp_dir"' EXIT

fetch_page() {
  local route="$1"
  local name="$2"
  local output="$temp_dir/$name.html"
  local status

  status="$(
    curl \
      --location \
      --silent \
      --show-error \
      --connect-timeout 15 \
      --max-time 45 \
      --retry 2 \
      --retry-all-errors \
      --output "$output" \
      --write-out '%{http_code}' \
      "$base_url$route"
  )"

  if [[ "$status" != "200" ]]; then
    echo "$route returned HTTP $status" >&2
    return 1
  fi

  if ! grep -Eiq '<html|<!doctype html' "$output"; then
    echo "$route did not return an HTML document" >&2
    return 1
  fi

  echo "$route: HTTP 200"
}

fetch_page "/" "home"
fetch_page "/issues/" "issues"
fetch_page "/about/" "about"
fetch_page "/submissions/" "submissions"

release_pattern="<meta[[:space:]]+name=[\"']unilaglaw-release[\"'][[:space:]]+content=[\"']${expected_release}[\"']"
if ! grep -Eiq "$release_pattern" "$temp_dir/home.html"; then
  echo "Expected release marker $expected_release was not found on the homepage." >&2
  exit 1
fi

echo "Release marker: $expected_release"
echo "Deployment verification passed for $base_url."
