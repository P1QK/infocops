#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PORT="${1:-8000}"

find_php() {
    local candidates=()
    if command -v php >/dev/null 2>&1; then
        candidates+=("$(command -v php)")
    fi
    if [ -x "/opt/homebrew/bin/php" ]; then
        candidates+=("/opt/homebrew/bin/php")
    fi
    if [ -x "/usr/local/bin/php" ]; then
        candidates+=("/usr/local/bin/php")
    fi
    for mamp_php in $(ls -dr /Applications/MAMP/bin/php/php8.*/bin/php 2>/dev/null || true); do
        if [ -x "$mamp_php" ]; then
            candidates+=("$mamp_php")
        fi
    done

    for bin in "${candidates[@]}"; do
        local ver
        ver="$("$bin" -r 'echo PHP_VERSION_ID;' 2>/dev/null || echo 0)"
        if [ "$ver" -ge 80200 ] 2>/dev/null; then
            echo "$bin"
            return 0
        fi
    done
    return 1
}

PHP_BIN="$(find_php || true)"
if [ -z "$PHP_BIN" ]; then
    echo "[ERROR] ไม่พบ PHP >= 8.2 กรุณาติดตั้ง MAMP (PHP 8.2+) หรือ brew install php"
    exit 1
fi

echo "กำลังเปิด InfoCOPS ด้วย $PHP_BIN ($("$PHP_BIN" -r 'echo PHP_VERSION;'))"
echo "เปิดเบราว์เซอร์ไปที่: http://127.0.0.1:${PORT}"
echo "กด Ctrl+C เพื่อหยุดเซิร์ฟเวอร์"
echo ""

cd "$PROJECT_DIR/public"
exec "$PHP_BIN" \
    -d upload_max_filesize=25M \
    -d post_max_size=30M \
    -d memory_limit=256M \
    -S "127.0.0.1:${PORT}" \
    ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
