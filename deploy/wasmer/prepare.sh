#!/usr/bin/env bash
# Menyusun paket Wasmer di direktori staging (default: .wasmer-package) dari
# hasil `composer install --no-dev` dan `npm run build` yang sudah dijalankan.
# Tidak memakai jaringan dan tidak memerlukan token.
#
# Variabel: OWNER, APP_NAME (wajib), PACKAGE_VERSION (default 0.0.0),
# RUN_MIGRATIONS=1 untuk menambah job post-deployment `php artisan migrate --force`,
# STAGING_DIR (default .wasmer-package).
set -euo pipefail

: "${OWNER:?OWNER wajib diisi}"
: "${APP_NAME:?APP_NAME wajib diisi}"
PACKAGE_VERSION="${PACKAGE_VERSION:-0.0.0}"
STAGING_DIR="${STAGING_DIR:-.wasmer-package}"
RUN_MIGRATIONS="${RUN_MIGRATIONS:-0}"
ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"

for required in vendor/autoload.php public/build/manifest.json; do
  [ -e "$ROOT_DIR/$required" ] || { echo "Tidak ditemukan: $required (jalankan composer install --no-dev dan npm run build dulu)" >&2; exit 1; }
done

rm -rf "${ROOT_DIR:?}/$STAGING_DIR"
mkdir -p "$ROOT_DIR/$STAGING_DIR"
cd "$ROOT_DIR"

tar --exclude='./.git' --exclude='./.github' --exclude='./node_modules' \
  --exclude='./tests' --exclude='./deploy' --exclude='./docs' \
  --exclude="./$STAGING_DIR" --exclude='./.env' --exclude='./.env.*' \
  --exclude='./storage/logs/*' --exclude='./storage/framework/*/*' \
  --exclude='./bootstrap/cache/*.php' --exclude='./public/hot' \
  -cf - . | tar -xf - -C "$STAGING_DIR"

for dir in storage/logs storage/app/public storage/framework/sessions storage/framework/views storage/framework/cache/data storage/framework/testing bootstrap/cache; do
  mkdir -p "$STAGING_DIR/$dir"
  touch "$STAGING_DIR/$dir/.gitkeep"
done

sed -e "s#^name = \"OWNER/APP_NAME\"#name = \"$OWNER/$APP_NAME\"#" \
    -e "s#^version = \"0.0.0\"#version = \"$PACKAGE_VERSION\"#" \
    deploy/wasmer/wasmer.toml > "$STAGING_DIR/wasmer.toml"
cp deploy/wasmer/app.yaml "$STAGING_DIR/app.yaml"

if [ "$RUN_MIGRATIONS" = "1" ]; then
  cat >> "$STAGING_DIR/wasmer.toml" <<'TOML'

[[command]]
name = "after_deploy"
module = "phpix/phpix-84-64bit:phpix"
runner = "wasi"

[command.annotations.wasi]
cwd = "/app"
main-args = ["artisan", "migrate", "--force"]
TOML
  cat >> "$STAGING_DIR/app.yaml" <<'YAML'
jobs:
  - name: after_deploy
    trigger: post-deployment
    action:
      execute:
        command: after_deploy
YAML
fi

echo "Paket disiapkan di $STAGING_DIR untuk $OWNER/$APP_NAME@$PACKAGE_VERSION"
