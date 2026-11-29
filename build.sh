#!/usr/bin/env bash
# CaptchaLa — Typecho plugin build script.
#
# Produces plugins/typecho/release/typecho-<version>.zip. The ZIP unpacks to
# a single top-level `Captchala/` directory (with vendor/ bundled), which is
# what Typecho operators drop into `<typecho>/usr/plugins/`. The folder name
# has to match the plugin's class prefix (`Captchala_*`) exactly.
#
# The SDK comes from Packagist, or from a local checkout when
# CAPTCHALA_SDK_PATH is set (composer path repository, for pre-release
# builds). The build refuses a captchala-php older than 1.2.8.
# Use Composer 2.2 or newer.
#
#   ./build.sh
#   CAPTCHALA_SDK_PATH=/path/to/captchala-php ./build.sh

set -euo pipefail

HERE="$(cd "$(dirname "$0")" && pwd)"
VERSION="${VERSION:-$(cat "$HERE/../VERSION" 2>/dev/null || sed -nE 's/.*@version +([0-9.]+).*/\1/p' "$HERE/Plugin.php" | head -n1)}"
OUT_DIR="$HERE/release"
STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT
PKG="$STAGE/Captchala"

echo "==> building Typecho plugin v$VERSION"
rm -rf "$OUT_DIR"
mkdir -p "$OUT_DIR" "$PKG"
cp -R "$HERE/Plugin.php" "$HERE/Bootstrap.php" "$HERE/lang" "$HERE/README.md" "$HERE/composer.json" "$PKG/"

(
    cd "$PKG"
    if [[ -n "${CAPTCHALA_SDK_PATH:-}" ]]; then
        composer config repositories.captchala-sdk \
            "{\"type\":\"path\",\"url\":\"${CAPTCHALA_SDK_PATH}\",\"options\":{\"symlink\":false,\"versions\":{\"captchala/captchala-php\":\"1.2.9\"}}}"
    fi
    composer update --no-dev --no-interaction --no-progress --no-scripts --optimize-autoloader
    # The release ships the plain package manifest, without the build-time repository.
    cp "$HERE/composer.json" composer.json
    rm -f composer.lock
)
VENDOR="$PKG/vendor"
# Require captchala/captchala-php 1.2.8 or newer in the bundled vendor/.
SDK_VERSION="$(php -r '$i = require $argv[1]; echo ltrim($i["versions"]["captchala/captchala-php"]["pretty_version"] ?? "", "v");' "$VENDOR/composer/installed.php")"
if ! php -r 'exit(version_compare($argv[1], "1.2.8", ">=") ? 0 : 1);' "$SDK_VERSION"; then
    echo "bundled captchala-php (${SDK_VERSION:-unknown}) is older than 1.2.8; aborting" >&2
    exit 1
fi
if ! grep -q "'type' =>" "$VENDOR/composer/installed.php"; then
    echo "vendor/composer/installed.php has no package type; build with Composer 2.2 or newer" >&2
    exit 1
fi
rm -f "$VENDOR/composer/installed.json"
# A local SDK checkout (CAPTCHALA_SDK_PATH) is mirrored whole: keep only the library.
rm -rf "$VENDOR/captchala/captchala-php/vendor" "$VENDOR/captchala/captchala-php/tests" "$VENDOR"/captchala/captchala-php/README*.md "$VENDOR"/captchala/captchala-php/CHANGELOG*.md
find "$VENDOR" -mindepth 3 -maxdepth 3 \
    \( -name tests -o -name phpunit.xml -o -name phpunit.xml.dist -o -name composer.lock \) \
    -exec rm -rf {} +
find "$PKG" -name '.*' -not -name '.' -prune -exec rm -rf {} +

( cd "$STAGE" && zip -qr "$OUT_DIR/typecho-${VERSION}.zip" Captchala )
echo "==> wrote $OUT_DIR/typecho-${VERSION}.zip"
ls -lh "$OUT_DIR/typecho-${VERSION}.zip"
