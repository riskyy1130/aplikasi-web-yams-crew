<?php

declare(strict_types=1);

/**
 * Fast, non-blocking database preflight check for Render + Supabase deployments.
 * Prints clear diagnostics (never prints passwords) and returns exit code 0 if
 * the default database connection succeeds, or 1 if it fails.
 */

$basePath = is_file('/var/www/html/vendor/autoload.php') ? '/var/www/html' : dirname(__DIR__);

require $basePath . '/vendor/autoload.php';

$app = require $basePath . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$default = (string) config('database.default', 'sqlite');
$cfg = (array) config("database.connections.{$default}", []);

$driver   = (string) ($cfg['driver'] ?? $default);
$host     = (string) ($cfg['host'] ?? '');
$port     = (string) ($cfg['port'] ?? '');
$database = (string) ($cfg['database'] ?? '');
$username = (string) ($cfg['username'] ?? '');
$sslmode  = (string) ($cfg['sslmode'] ?? '');
$rawUrl   = (string) ($cfg['url'] ?? '');
$hasUrl   = $rawUrl !== '';

if ($hasUrl) {
    $parsed = parse_url($rawUrl);
    if (is_array($parsed)) {
        $host     = (string) ($parsed['host'] ?? $host);
        $port     = isset($parsed['port']) ? (string) $parsed['port'] : $port;
        $username = isset($parsed['user']) ? rawurldecode((string) $parsed['user']) : $username;
        if (! empty($parsed['path'])) {
            $database = ltrim((string) $parsed['path'], '/');
        }
    }
}

echo sprintf(
    " [SIPINJAM DB Check] connection=%s driver=%s host=%s port=%s db=%s user=%s sslmode=%s via_url=%s\n",
    $default,
    $driver,
    $host !== '' ? $host : '(none)',
    $port !== '' ? $port : '(default)',
    $database !== '' ? $database : '(none)',
    $username !== '' ? $username : '(none)',
    $sslmode !== '' ? $sslmode : '(default)',
    $hasUrl ? 'YES (DB_URL/DATABASE_URL aktif)' : 'NO'
);

// Detect common Render + Supabase misconfigurations upfront
if ($default === 'sqlite' && ! is_file($database)) {
    echo " [DIAGNOSA ENV] DB_CONNECTION masih 'sqlite'! Di Render Environment, set DB_CONNECTION=pgsql.\n";
}

if ($hasUrl && getenv('DB_HOST')) {
    echo " [DIAGNOSA ENV] DB_URL / DATABASE_URL sedang aktif dan MENIMPA DB_HOST. Hapus DB_URL & DATABASE_URL di Render jika ingin memakai DB_HOST terpisah.\n";
}

if (preg_match('/^db\.[a-z0-9]+\.supabase\.co$/i', $host)) {
    echo " [DIAGNOSA ENV] Host '{$host}' adalah Direct Connection Supabase (IPv6-only). Render TIDAK mendukung outbound IPv6!\n";
    echo "                Ganti DB_HOST ke host Session Pooler IPv4: aws-0-<region>.pooler.supabase.com (atau aws-1-...) port 5432.\n";
}

if (str_contains(strtolower($host), 'pooler.supabase.com')) {
    if ($username === 'postgres' || ! str_contains($username, '.')) {
        echo " [DIAGNOSA ENV] Host memakai Supabase Pooler tetapi DB_USERNAME='{$username}' belum menyertakan project ref!\n";
        echo "                Format wajib: DB_USERNAME=postgres.<project_ref> (contoh: postgres.kvpbeizkdudqulzwftfx).\n";
    }
    if ($port === '6543') {
        echo " [DIAGNOSA ENV] DB_PORT=6543 adalah Transaction Pooler (tidak kompatibel dengan prepared statement Laravel). Ganti ke DB_PORT=5432 (Session Pooler).\n";
    }
}

if (in_array($host, ['127.0.0.1', 'localhost', ''], true) && $driver !== 'sqlite') {
    echo " [DIAGNOSA ENV] DB_HOST masih '{$host}' (mengarah ke dalam container sendiri). Isi DB_HOST dengan host Session Pooler Supabase.\n";
}

$maxAttempts = 2;
for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
    try {
        $pdo = Illuminate\Support\Facades\DB::connection()->getPdo();
        $pdo->query('SELECT 1');
        echo " [SIPINJAM DB Check] Koneksi database BERHASIL pada percobaan ke-{$attempt}.\n";
        exit(0);
    } catch (Throwable $e) {
        $msg = $e->getMessage();
        $secret = (string) ($cfg['password'] ?? '');
        if ($secret !== '') {
            $msg = str_replace($secret, '***', $msg);
        }
        $msg = preg_replace('#(postgres(?:ql)?://[^:\s/]+:)([^@\s]+)(@)#i', '$1***$3', $msg) ?? $msg;

        echo " [SIPINJAM DB ERROR] Percobaan {$attempt}/{$maxAttempts} gagal: {$msg}\n";
        if ($attempt < $maxAttempts) {
            sleep(2);
        }
    }
}

exit(1);
