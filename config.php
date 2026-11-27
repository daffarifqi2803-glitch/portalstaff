<?php
/**
 * config.php — konfigurasi dasar aplikasi Portal Staff Gunadarma
 * (versi PHP native, tanpa framework)
 */

// ============================================================
// 1. KONFIGURASI DATABASE
// ============================================================
// Otomatis: hosting memakai nilai di bawah, XAMPP lokal tetap memakai
// 127.0.0.1 / root / portal_staff_native / kosong.
$hostSaatIni = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($hostSaatIni === 'localhost' || $hostSaatIni === '127.0.0.1'
    || str_starts_with($hostSaatIni, 'localhost:')
    || str_starts_with($hostSaatIni, '127.0.0.1:')) {
    // ---- LOKAL (XAMPP) ----
    define('DB_HOST', '127.0.0.1');
    define('DB_NAME', 'portal_staff_native');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('APP_IS_LOCAL', true);
} else {
    // ---- HOSTING (InfinityFree Akun Baru if0_43443616) ----
    define('DB_HOST', 'sql110.infinityfree.com');
    define('DB_NAME', 'if0_43443616_portalstaff');
    define('DB_USER', 'if0_43443616');
    define('DB_PASS', '08JuVTrYzX5p6f');
    define('APP_IS_LOCAL', false);
}

// ============================================================
// 2. KONFIGURASI APLIKASI
// ============================================================
define('APP_NAME', 'Portal Staff Gunadarma');
define('APP_URL', APP_IS_LOCAL ? 'http://localhost/fileportal' : ('http://' . $hostSaatIni));
define('APP_TIMEZONE', 'Asia/Jakarta');

// Interval polling realtime dashboard (milidetik)
define('REALTIME_POLL_MS', 5000);
// ============================================================
// 2b. LAYANAN EMAIL — SMTP GMAIL (tanpa Mailgun)
// ============================================================
// Pengirim : wakeupthecaracter@gmail.com  (Gmail asli, tampil di inbox pemohon)
// Penerima : email yang DIKETIK SENDIRI oleh pemohon saat mengajukan
//
// YANG PERLU DISIAPKAN (sekali saja):
//   1. Aktifkan 2-Step Verification di akun Gmail:
//      https://myaccount.google.com/security
//   2. Buat App Password (16 huruf, tanpa spasi):
//      https://myaccount.google.com/apppasswords
//   3. Tempel hasilnya ke SMTP_PASS di bawah (bukan password Gmail biasa).
//
// Catatan Gmail: maksimal ±500 email/hari, dan email masuk ke folder
// Inbox/Promotions — kalau tidak terlihat, cek folder Spam.
// Kalau SMTP_PASS masih placeholder, email TIDAK dikirim (dicatat Gagal).
//
// TIPS kalau muncul error 535 di Log Email:
//   - Yang diisi harus APP PASSWORD 16 huruf, bukan password login Gmail.
//   - Spasi otomatis dibuang, jadi "abcd efgh ijkl mnop" juga diterima.
//   - Kalau baru diganti, tunggu 1-2 menit; kalau tetap gagal buat App Password baru.
//   - Pastikan 2-Step Verification aktif, kalau tidak App Password tidak berlaku.

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 465);                       // 465 = SSL, 587 = STARTTLS
define('SMTP_SECURE', 'ssl');                   // 'ssl' atau 'tls'
define('SMTP_USER', 'wakeupthecaracter@gmail.com');
define('SMTP_PASS', 'pfcrrrtawknfsiuc');

// Alamat & nama pengirim yang dilihat penerima
define('MAIL_FROM', SMTP_USER);
define('MAIL_FROM_NAME', 'Portal Staff Gunadarma');

// Balasan pemohon masuk ke alamat ini juga (sama dengan pengirim)
define('MAIL_REPLY_TO', SMTP_USER);
define('MAIL_REPLY_TO_NAME', 'Admin Portal Staff');

// Penerima cadangan kalau email pemohon kosong (sebaiknya tidak dipakai
// karena formulir sudah mewajibkan email pemohon)
define('DEFAULT_RECIPIENTS', [
    SMTP_USER,
]);

date_default_timezone_set(APP_TIMEZONE);

// Tampilkan error saat development (lokal), matikan saat hosting
define('APP_DEBUG', (defined('APP_IS_LOCAL') && APP_IS_LOCAL));
if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ============================================================
// 3. KONEKSI DATABASE (PDO)
// ============================================================
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        // Catatan: DB_PASS dipakai APA ADANYA. Jangan pernah mengosongkan
        // password secara otomatis — di hosting hal itu membuat error
        // "Access denied ... (using password: NO)" yang membingungkan.
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Hosting: coba alternatif nama database jika belum sesuai
            if (str_contains($e->getMessage(), 'Unknown database') && defined('DB_USER')) {
                foreach ([DB_USER . '_portalstaff', DB_USER . '_portal', DB_USER . '_portal_staff_native', DB_USER . '_fileportal', DB_USER . '_db'] as $alternatif) {
                    try {
                        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . $alternatif . ';charset=utf8mb4',
                                       DB_USER, DB_PASS, [
                            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES   => false,
                        ]);
                        return $pdo;
                    } catch (PDOException $ignore) {
                        // coba nama berikutnya
                    }
                }
            }

            http_response_code(500);
            die('Koneksi database gagal: ' . ($e->getMessage()) .
                '<br><br>Periksa pengaturan DB_HOST / DB_NAME / DB_USER / DB_PASS di bagian atas config.php');
        }
    }

    return $pdo;
}

// ============================================================
// 4. SESSION & HELPER
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $cache = [];
    $id = (int) $_SESSION['user_id'];
    $role = $_SESSION['user_role'] ?? null;
    $cacheKey = $id . '_' . ($role ?? '');

    if (!array_key_exists($cacheKey, $cache)) {
        $user = null;

        // 1. Cek berdasarkan role jika ada di session
        if ($role === 'admin') {
            try {
                $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'admin' AS role, unit, created_at FROM admins WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
                $user = $stmt->fetch() ?: null;
            } catch (\Throwable $e) {}
        } elseif ($role === 'staff') {
            try {
                $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'staff' AS role, unit, created_at FROM staff WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
                $user = $stmt->fetch() ?: null;
            } catch (\Throwable $e) {}
        }

        // 2. Jika belum ketemu, cek tabel admins
        if (!$user) {
            try {
                $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'admin' AS role, unit, created_at FROM admins WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
                $user = $stmt->fetch() ?: null;
                if ($user) {
                    $user['role'] = 'admin';
                }
            } catch (\Throwable $e) {}
        }

        // 3. Jika belum ketemu, cek tabel staff
        if (!$user) {
            try {
                $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'staff' AS role, unit, created_at FROM staff WHERE id = ? LIMIT 1");
                $stmt->execute([$id]);
                $user = $stmt->fetch() ?: null;
                if ($user) {
                    $user['role'] = 'staff';
                }
            } catch (\Throwable $e) {}
        }

        // 4. Fallback ke tabel users jika ada
        if (!$user) {
            try {
                $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
                $stmt->execute([$id]);
                $user = $stmt->fetch() ?: null;
            } catch (\Throwable $e) {}
        }

        if ($user) {
            $_SESSION['user_role'] = $user['role'] ?? ($role ?? 'staff');
        }

        $cache[$cacheKey] = $user;
    }

    return $cache[$cacheKey];
}

function is_admin(): bool
{
    $u = current_user();
    return $u !== null && $u['role'] === 'admin';
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: index.php?page=login');
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419);
        die('Token keamanan tidak valid. Muat ulang halaman.');
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function nama_hari_indonesia(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $ts   = strtotime($date);
    return $hari[(int) date('w', $ts)] ?? '';
}

function format_hari_tanggal(?string $date): string
{
    if (!$date) {
        return '-';
    }
    return nama_hari_indonesia($date) . ', ' . format_tanggal($date);
}

function format_tanggal(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $bulan = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
              7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $ts = strtotime($date);
    return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Tanggal + jam dalam format Indonesia: "23 Oktober 2026 16:08". */
function tanggal_indonesia(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    return format_tanggal($datetime) . ' ' . date('H:i', strtotime($datetime));
}

/** Rentang tanggal pengajuan dalam format Indonesia: "23 Oktober 2026 s/d 24 Oktober 2026". */
function format_rentang_tanggal(?string $mulai, ?string $selesai): string
{
    if (!$mulai && !$selesai) {
        return '-';
    }
    if (!$selesai) {
        return format_tanggal($mulai);
    }
    return format_tanggal($mulai ?: $selesai) . ' s/d ' . format_tanggal($selesai);
}
