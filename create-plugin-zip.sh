#!/usr/bin/env bash
# LTWD zip hygiene: no ._*, .DS_Store, .git, node_modules, .cursor*, backups or secrets in any zip built here.
[ -r "$HOME/wordpress-plugins/_shared/zip-hygiene.sh" ] && . "$HOME/wordpress-plugins/_shared/zip-hygiene.sh"
# Build kennelflow-groom.zip for WordPress.org / manual install. Run from this directory: ./create-plugin-zip.sh
set -euo pipefail
cd "$(dirname "$0")"

zip -r kennelflow-groom.zip . \
	-x "*/.cursorrules" -x "*/.cursor/*" \
	-x "*/.wordpress-org/*" \
	-x "*/.git/*" -x "*/.github/*" -x "*/.gitignore" -x "*/.gitattributes" \
	-x "*/node_modules/*" -x "*/.DS_Store" \
	-x "*/vendor/*" -x "*/assets/src/*" \
	-x "*/tests/*" -x "*/phpunit.xml" -x "*/phpunit.xml.dist" \
	-x "*/phpcs.xml" -x "*/phpcs.xml.dist" -x "*/phpcs-security.xml" \
	-x "extras/*" -x "*/extras/*" \
	-x "*/.deploy-trigger" -x "*/.deploy-test" \
	-x "*.zip" -x "*.sh" -x "*.md" \
	-x "create-plugin-zip.sh"

echo "Created kennelflow-groom.zip"
