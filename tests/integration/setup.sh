#!/usr/bin/env bash
# Download WordPress from the official release archive; run only in disposable CI.
set -euo pipefail
: "${CI:?CI required}" "${RUNNER_TEMP:?Runner temp required}" "${WP_VERSION:?WP version required}" "${WP_DB_PORT:?DB port required}"
[[ "$CI" == true && "$WP_VERSION" =~ ^[0-9]+\.[0-9]+(\.[0-9]+)?$ && "$WP_DB_PORT" =~ ^[0-9]+$ ]]
export LBP_TEST_WP_ROOT="$RUNNER_TEMP/lbp-wordpress-$WP_VERSION"
mkdir -p "$LBP_TEST_WP_ROOT"
archive="$RUNNER_TEMP/wordpress-$WP_VERSION.tar.gz"
curl --fail --show-error --silent --location --proto '=https' "https://wordpress.org/wordpress-$WP_VERSION.tar.gz" -o "$archive"
# Compare the official release checksum (published SHA-1); transport is HTTPS.
checksum="$(curl --fail --show-error --silent --location --proto '=https' "https://wordpress.org/wordpress-$WP_VERSION.tar.gz.sha1" | awk '{print $1}')"
[[ "$checksum" =~ ^[a-fA-F0-9]{40}$ ]]
printf '%s  %s\n' "$checksum" "$archive" | sha1sum --check -
tar xzf "$archive" -C "$LBP_TEST_WP_ROOT" --strip-components=1
# Fixture-only credentials for the job-local MySQL service, never reused in any real site.
cat > "$LBP_TEST_WP_ROOT/wp-config.php" <<PHP
<?php
define('DB_NAME','lbp_ci');
define('DB_USER','lbp_ci');
define('DB_PASSWORD','lbp-ci-fixture-only');
define('DB_HOST','127.0.0.1:$WP_DB_PORT');
define('DB_CHARSET','utf8mb4');
define('DB_COLLATE','');
define('WP_HOME','http://127.0.0.1:18765');
define('WP_SITEURL','http://127.0.0.1:18765');
define('WP_DEBUG',true);
define('WP_DEBUG_DISPLAY',false);
define('DISABLE_WP_CRON',true);
define('WP_HTTP_BLOCK_EXTERNAL',true);
\$table_prefix='wp_';
if (!defined('ABSPATH')) { define('ABSPATH',__DIR__.'/'); }
require_once ABSPATH.'wp-settings.php';
PHP
php -m | grep -qi '^mysqli$'
mkdir -p "$LBP_TEST_WP_ROOT/wp-content/plugins/image-popup"
# Install only actual plugin runtime files, including translations.
cp image-popup.php "$LBP_TEST_WP_ROOT/wp-content/plugins/image-popup/"
cp -r includes templates assets languages "$LBP_TEST_WP_ROOT/wp-content/plugins/image-popup/"
php tests/integration/install.php
export LBP_HTTP_FIXTURE="$RUNNER_TEMP/lbp-http-fixture-$WP_VERSION.json"
php tests/integration/roles.php
for locale in en_US es_ES pt_BR pt_PT; do
  LBP_TEST_LOCALE="$locale" php tests/integration/translations.php
done
php -S 127.0.0.1:18765 -t "$LBP_TEST_WP_ROOT" > "$RUNNER_TEMP/lbp-wp-http-$WP_VERSION.log" 2>&1 &
server=$!
trap 'kill "$server" 2>/dev/null || true; rm -f "$LBP_HTTP_FIXTURE"' EXIT
for attempt in {1..20}; do
  if curl --fail --silent http://127.0.0.1:18765/wp-login.php >/dev/null; then break; fi
  sleep 1
done
python3 tests/integration/http-roles.py
