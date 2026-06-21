#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PREVIEW_FILE="${ROOT_DIR}/preview/index.html"
OUTPUT_FILE="${ROOT_DIR}/theme/screenshot.png"

if [[ ! -f "${PREVIEW_FILE}" ]]; then
	echo "Preview not found: ${PREVIEW_FILE}" >&2
	exit 1
fi

if [[ -x "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" ]]; then
	CHROME="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
elif command -v google-chrome >/dev/null 2>&1; then
	CHROME="$(command -v google-chrome)"
elif command -v chromium >/dev/null 2>&1; then
	CHROME="$(command -v chromium)"
elif command -v chromium-browser >/dev/null 2>&1; then
	CHROME="$(command -v chromium-browser)"
else
	echo "Google Chrome or Chromium is required to generate screenshot.png." >&2
	exit 1
fi

"${CHROME}" \
	--headless=new \
	--disable-gpu \
	--hide-scrollbars \
	--force-device-scale-factor=1 \
	--window-size=1200,900 \
	--screenshot="${OUTPUT_FILE}" \
	"file://${PREVIEW_FILE}"

echo "Generated ${OUTPUT_FILE} (1200x900)."

