#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

echo "============================================================"
echo "  InfoCOPS — MacBook Pro / MAMP Setup"
echo "============================================================"

# 1. Locate PHP >= 8.2 (check PATH, Homebrew, then MAMP PHP 8.x)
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
    # Add MAMP PHP 8.4 -> 8.3 -> 8.2 in descending order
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
    echo "[ERROR] ไม่พบ PHP >= 8.2 ในเครื่องนี้"
    echo "กรุณาติดตั้ง MAMP (เลือก PHP 8.2/8.3/8.4) หรือติดตั้งผ่าน Homebrew: brew install php"
    exit 1
fi

echo "[OK] ใช้ PHP: $PHP_BIN ($("$PHP_BIN" -r 'echo PHP_VERSION;'))"
export PATH="$(dirname "$PHP_BIN"):$PATH"

# 2. Ensure .env exists with valid APP_KEY
if [ ! -f ".env" ]; then
    echo "[INFO] สร้างไฟล์ .env จาก .env.example ..."
    cp .env.example .env
    NEED_KEY=1
else
    NEED_KEY=0
fi

# 3. Install vendor/ only if missing (e.g. fresh git clone)
if [ ! -d "vendor" ]; then
    COMPOSER_BIN="$(command -v composer 2>/dev/null || true)"
    if [ -z "$COMPOSER_BIN" ] && [ -x "/Applications/MAMP/bin/php/composer" ]; then
        COMPOSER_BIN="/Applications/MAMP/bin/php/composer"
    fi
    if [ -n "$COMPOSER_BIN" ]; then
        echo "[INFO] กำลังติดตั้งแพ็กเกจ PHP (composer install) ..."
        "$PHP_BIN" "$COMPOSER_BIN" install --no-interaction
    else
        echo "[ERROR] ไม่พบโฟลเดอร์ vendor/ และไม่พบคำสั่ง composer"
        echo "กรุณาติดตั้ง Composer (brew install composer) หรือใช้ไฟล์แพ็กเกจแบบรวม vendor/"
        exit 1
    fi
else
    echo "[OK] พบโฟลเดอร์ vendor/ พร้อมใช้งานแบบ Offline"
fi

if [ "$NEED_KEY" -eq 1 ] || ! grep -q '^APP_KEY=base64:' .env; then
    echo "[INFO] สร้าง APP_KEY ..."
    "$PHP_BIN" artisan key:generate --force
fi

# 4. Ensure database exists (SQLite file or MySQL schema) and upgrade legacy unprefixed SQLite tables to info_
if grep -q '^DB_CONNECTION=sqlite' .env; then
    mkdir -p database
    if [ ! -f "database/database.sqlite" ]; then
        echo "[INFO] สร้างฐานข้อมูล SQLite ใหม่ที่ database/database.sqlite ..."
        touch database/database.sqlite
    else
        echo "[OK] พบฐานข้อมูลเดิม database/database.sqlite (คงข้อมูลเดิมไว้ทั้งหมด)"
        "$PHP_BIN" -r '
            $pdo = new PDO("sqlite:database/database.sqlite");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type=\"table\" AND name NOT LIKE \"sqlite_%\"")->fetchAll(PDO::FETCH_COLUMN);
            $legacy = array_values(array_filter($tables, fn($t) => ! str_starts_with($t, "info_") && ! in_array("info_".$t, $tables, true)));
            if (! empty($legacy)) {
                $pdo->exec("PRAGMA foreign_keys = OFF;");
                $pdo->beginTransaction();
                foreach ($legacy as $t) {
                    $pdo->exec("ALTER TABLE \"$t\" RENAME TO \"info_$t\"");
                }
                $pdo->commit();
                $pdo->exec("PRAGMA foreign_keys = ON;");
                echo "[OK] อัปเกรดชื่อตารางเดิมเป็นคำนำหน้า info_ เรียบร้อย (" . count($legacy) . " ตาราง)\n";
            }
        '
    fi
elif grep -qE '^DB_CONNECTION=(mysql|mariadb)' .env; then
    echo "[INFO] ตรวจสอบการเชื่อมต่อฐานข้อมูล MySQL ..."
    "$PHP_BIN" -r '
        $env = [];
        foreach (file(".env", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === "" || str_starts_with($line, "#") || !str_contains($line, "=")) continue;
            [$k, $v] = explode("=", $line, 2);
            $env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'\''");
        }
        $host = $env["DB_HOST"] ?? "127.0.0.1";
        $port = $env["DB_PORT"] ?? "3306";
        $db   = $env["DB_DATABASE"] ?? "infocops";
        $user = $env["DB_USERNAME"] ?? "root";
        $pass = $env["DB_PASSWORD"] ?? "";
        $sock = $env["DB_SOCKET"] ?? "";
        $dsn  = $sock !== "" ? "mysql:unix_socket={$sock};charset=utf8mb4" : "mysql:host={$host};port={$port};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $safeDb = str_replace("`", "``", $db);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            echo "[OK] เชื่อมต่อ MySQL ({$host}:{$port}) และเตรียมฐานข้อมูล {$db} เรียบร้อยแล้ว\n";
        } catch (Throwable $e) {
            fwrite(STDERR, "[ERROR] ไม่สามารถเชื่อมต่อ MySQL ({$host}:{$port}): " . $e->getMessage() . "\n");
            fwrite(STDERR, "กรุณาเปิด MAMP MySQL Server และตรวจสอบค่า DB_* ในไฟล์ .env\n");
            exit(1);
        }
    '
fi

# 5. Ensure storage & cache directories exist and are writable
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app/public bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# 6. Clear stale config cache from previous machine before migrating
echo "[INFO] ล้างแคช config เดิมและตรวจสอบ Database Migrations ..."
"$PHP_BIN" artisan config:clear

# 7. Run pending migrations safely (never wipes existing data)
"$PHP_BIN" artisan migrate --force

# 8. Clear all remaining caches & rebuild relative storage symlink
echo "[INFO] ล้างแคชทั้งหมดและเชื่อม public/storage ..."
"$PHP_BIN" artisan optimize:clear
rm -rf public/storage
ln -sfn ../storage/app/public public/storage

# 9. Seed initial users & 70 drug templates ONLY if users table is empty
USER_COUNT="$("$PHP_BIN" -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo App\Models\User::count();
')"

if [ "$USER_COUNT" -eq 0 ]; then
    echo "[INFO] ไม่พบข้อมูลผู้ใช้เริ่มต้น กำลังรัน Database Seeder (บัญชี 6 สิทธิ์ + ยา 70 รายการ + เอกสารตัวอย่าง) ..."
    "$PHP_BIN" artisan db:seed --force
else
    echo "[OK] พบข้อมูลผู้ใช้งานในฐานข้อมูลแล้ว ($USER_COUNT บัญชี) — ข้ามการ seed ซ้ำ"
fi

echo ""
echo "============================================================"
echo "  ติดตั้งบน MacBook Pro เรียบร้อยแล้ว!"
echo "============================================================"
echo "วิธีเปิดใช้งาน:"
echo "  1) รันผ่าน Antigravity / Terminal:  ./start-infocops.sh"
echo "     แล้วเปิดเบราว์เซอร์ที่:           http://127.0.0.1:8000"
echo "  2) หรือเปิดผ่าน MAMP Apache:"
echo "     ตั้ง PHP Version >= 8.2 และตั้ง Document Root เป็น:"
echo "     $PROJECT_DIR/public"
echo "     แล้วเปิดเบราว์เซอร์ที่:           http://localhost:8888"
echo ""
echo "บัญชีทดสอบเริ่มต้น (รหัสผ่านทุกบัญชี: password123):"
echo "  - superadmin  (Superadmin)"
echo "  - admin       (Admin)"
echo "  - physician   (Physician / Doctor)"
echo "  - committee1  (Physician / Committee)"
echo "  - committee2  (Pharmacist / Committee)"
echo "  - pharassist  (Phar Assist)"
echo "============================================================"
