<?php
/**
 * index.php — router utama Portal Staff Gunadarma (PHP native)
 *
 * Semua request masuk ke file ini. Halaman dipilih lewat ?page=...
 */

require_once __DIR__ . '/functions.php';

$page = $_GET['page'] ?? 'dashboard';

// ------------------------------------------------------------
// PROSES FORM (POST)
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    switch ($action) {
        // ---- Login ----
        case 'login':
            $result = do_login($_POST['login_id'] ?? '', $_POST['password'] ?? '');
            if ($result['success']) {
                flash('success', 'Selamat datang, ' . $result['user']['name'] . '!');
                redirect('index.php?page=dashboard');
            }
            flash('error', $result['message']);
            redirect('index.php?page=login');

        // ---- Logout ----
        case 'logout':
            do_logout();

        // ---- Buat pengajuan ----
        case 'create_request':
            require_login();
            $result = create_request($_POST);
            flash($result['success'] ? 'success' : 'error', $result['message']);

            // Kalau gagal karena email, kembalikan ke formulir yang tadi dipakai
            $kembali = (($_POST['type'] ?? '') === 'Merchandise') ? 'merch' : 'pengajuan';
            redirect('index.php?page=' . ($result['success'] ? 'riwayat' : $kembali));

        // ---- Ubah status (admin) ----
        case 'update_status':
            require_login();
            $result = update_status(
                (int) ($_POST['id'] ?? 0),
                $_POST['status'] ?? '',
                trim($_POST['admin_note'] ?? '')
            );
            flash($result['success'] ? 'success' : 'error', $result['message']);
            redirect('index.php?page=' . (is_admin() ? 'kelola' : 'dashboard'));

        // ---- Kelola akun (admin: buat / ubah / hapus / reset password) ----
        case 'create_account':
            require_login();
            $rAccount = save_account(null, $_POST);
            flash($rAccount['success'] ? 'success' : 'error', $rAccount['message']);
            redirect('index.php?page=' . (is_admin() ? 'akun' : 'dashboard'));

        case 'update_account':
            require_login();
            $info = save_account((int) ($_POST['user_id'] ?? 0), $_POST);
            flash($info['success'] ? 'success' : 'error', $info['message']);
            redirect('index.php?page=' . (is_admin() ? 'akun' : 'dashboard'));

        case 'delete_account':
            require_login();
            $del = delete_account((int) ($_POST['user_id'] ?? 0));
            flash($del['success'] ? 'success' : 'error', $del['message']);
            redirect('index.php?page=' . (is_admin() ? 'akun' : 'dashboard'));

        // ---- Simpan profil ----
        case 'update_profile':
            require_login();
            $name  = trim($_POST['name'] ?? '');
            $unit  = trim($_POST['unit'] ?? '');
            $email = trim($_POST['contact_email'] ?? '');
            $me    = current_user();

            if ($name === '') {
                flash('error', 'Nama tidak boleh kosong.');
            } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'Email pemohon tidak valid.');
            } elseif (empty($_SESSION['user_id'])) {
                flash('error', 'Sesi berakhir, silakan login ulang.');
            } else {
                $uid = (int) $_SESSION['user_id'];
                update_contact_email($uid, $email, $me['role'] ?? null);

                // Update ke tabel admins atau staff
                if (($me['role'] ?? '') === 'admin') {
                    try {
                        db()->prepare('UPDATE admins SET name = ?, unit = ? WHERE id = ?')->execute([$name, $unit, $uid]);
                    } catch (\Throwable $e) {}
                } else {
                    try {
                        db()->prepare('UPDATE staff SET name = ?, unit = ? WHERE id = ?')->execute([$name, $unit, $uid]);
                    } catch (\Throwable $e) {}
                }
                try {
                    db()->prepare('UPDATE users SET name = ?, unit = ? WHERE id = ?')->execute([$name, $unit, $uid]);
                } catch (\Throwable $e) {}

                flash('success', 'Profil berhasil diperbarui.');
            }
            redirect('index.php?page=pengaturan');

        // ---- Ganti password ----
        case 'change_password':
            require_login();
            $old  = $_POST['old_password'] ?? '';
            $new  = $_POST['new_password'] ?? '';
            $conf = $_POST['confirm_password'] ?? '';
            $me   = current_user();

            if (!password_verify($old, $me['password'])) {
                flash('error', 'Password lama salah.');
            } elseif (strlen($new) < 6) {
                flash('error', 'Password baru minimal 6 karakter.');
            } elseif ($new !== $conf) {
                flash('error', 'Konfirmasi password tidak sama.');
            } else {
                $uid = (int) $me['id'];
                $hash = password_hash($new, PASSWORD_BCRYPT);
                if (($me['role'] ?? '') === 'admin') {
                    try {
                        db()->prepare('UPDATE admins SET password = ? WHERE id = ?')->execute([$hash, $uid]);
                    } catch (\Throwable $e) {}
                } else {
                    try {
                        db()->prepare('UPDATE staff SET password = ? WHERE id = ?')->execute([$hash, $uid]);
                    } catch (\Throwable $e) {}
                }
                try {
                    db()->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hash, $uid]);
                } catch (\Throwable $e) {}

                flash('success', 'Password berhasil diganti.');
            }
            redirect('index.php?page=pengaturan');
    }
}

// ------------------------------------------------------------
// EXPORT CSV (GET)
// ------------------------------------------------------------
if ($page === 'export') {
    require_login();
    export_csv();
}

// ------------------------------------------------------------
// UNDUH UNDANGAN KALENDER .ICS (GET)
// ------------------------------------------------------------
if ($page === 'ics') {
    require_login();

    $req = get_request((int) ($_GET['id'] ?? 0));
    if (!$req) {
        http_response_code(404);
        die('Pengajuan tidak ditemukan.');
    }

    header('Content-Type: text/calendar; charset=UTF-8; method=REQUEST');
    header('Content-Disposition: attachment; filename="undangan-' . (int) $req['id'] . '.ics"');
    echo generate_ics($req);
    exit;
}

// ------------------------------------------------------------
// HALAMAN KETERSEDIAAN RUANGAN (publik, tanpa login)
// ------------------------------------------------------------
if ($page === 'ketersediaan') {
    require __DIR__ . '/views/ketersediaan.php';
    exit;
}

// ------------------------------------------------------------
// HALAMAN LOGIN
// ------------------------------------------------------------
if ($page === 'login') {
    if (current_user()) {
        redirect('index.php?page=dashboard');
    }
    require __DIR__ . '/views/login.php';
    exit;
}

// ------------------------------------------------------------
// SEMUA HALAMAN LAIN WAJIB LOGIN
// ------------------------------------------------------------
require_login();

$flashes = take_flashes();
$user    = current_user();
$stats   = get_stats();

// Halaman khusus admin
$halamanAdmin = ['kelola', 'akun', 'laporan', 'email_log'];
if (in_array($page, $halamanAdmin, true) && !is_admin()) {
    $page = 'dashboard';
}

switch ($page) {
    // ---- Admin ----
    case 'kelola':
        $requests = get_requests();
        require __DIR__ . '/views/kelola.php';
        break;

    case 'akun':
        $daftarAkun = get_accounts();
        require __DIR__ . '/views/akun.php';
        break;

    case 'laporan':
        require __DIR__ . '/views/laporan.php';
        break;

    case 'email_log':
        $logs = get_email_logs();
        require __DIR__ . '/views/email_log.php';
        break;

    // ---- Bersama ----
    case 'pengaturan':
        require __DIR__ . '/views/pengaturan.php';
        break;

    case 'pengajuan':
        require __DIR__ . '/views/pengajuan.php';
        break;

    case 'merch':
        require __DIR__ . '/views/merch.php';
        break;

    case 'riwayat':
        $requests = get_requests();
        require __DIR__ . '/views/riwayat.php';
        break;

    // ---- Dashboard (admin & staff) ----
    case 'dashboard':
    default:
        $requests = get_requests();
        $page = 'dashboard';
        require __DIR__ . '/views/dashboard.php';
        break;
}
