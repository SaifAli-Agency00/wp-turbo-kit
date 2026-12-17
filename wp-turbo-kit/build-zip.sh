#!/usr/bin/env bash
# Builds the WordPress.org submission zip (plugin folder at the zip's root).
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"
SLUG="$(basename "$HERE")"
OUT="${1:-$HERE/../$SLUG.zip}"
TMP="$(mktemp -d)"
mkdir -p "$TMP/$SLUG"
tar -C "$HERE" --exclude-from="$HERE/.distignore" -cf - . | tar -C "$TMP/$SLUG" -xf -
( cd "$TMP" && rm -f "$OUT" && zip -qr "$OUT" "$SLUG" )
rm -rf "$TMP"
echo "Built $OUT"
