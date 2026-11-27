<?php
/**
 * setup-hosting.php — alat diagnosa + pemasang database untuk hosting.
 *
 * Buka: http://domain-anda/setup-hosting.php
 * Hapus file ini setelah semuanya berjalan.
 *
 * Halaman ini mengecek: PHP, koneksi database, tabel, jumlah user,
 * lalu menyediakan tombol "Pasang / Perbaiki database" sekali klik.
 */

$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true)
        || str_contains($_SERVER['HTTP_HOST'] ?? '', 'localhost');

if ($isLocal && ($_GET['force'] ?? '') !== '1') {
    http_response_code(403);
    exit('Halaman ini untuk hosting. Di lokal pakai phpMyAdmin + database.sql.');
}

header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/functions.php'; // memuat config.php + helper email

$aksi   = $_POST['aksi'] ?? '';
$log    = [];
$hasil  = null;

// ---------- Uji koneksi database ----------
$pdo = null;
$errKonek = null;
try {
    $pdo = db();
} catch (Throwable $e) {
    $errKonek = $e->getMessage();
}

// ---------- Pasang / perbaiki database ----------
if ($pdo && $aksi === 'install') {
    try {
        // Hapus sisa tabel mahasiswa jika ada
        $pdo->exec("DROP TABLE IF EXISTS `mahasiswa_dosen`");

        // 1. Tabel admins
        $pdo->exec("CREATE TABLE IF NOT EXISTS `admins` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(255) NOT NULL,
          `email` varchar(255) NOT NULL,
          `contact_email` varchar(255) DEFAULT NULL,
          `password` varchar(255) NOT NULL,
          `role` varchar(50) NOT NULL DEFAULT 'admin',
          `unit` varchar(255) DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `admins_email_unique` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel admins siap';

        // 2. Tabel staff
        $pdo->exec("CREATE TABLE IF NOT EXISTS `staff` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(255) NOT NULL,
          `email` varchar(255) NOT NULL,
          `contact_email` varchar(255) DEFAULT NULL,
          `password` varchar(255) NOT NULL,
          `role` varchar(50) NOT NULL DEFAULT 'staff',
          `unit` varchar(255) DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `staff_email_unique` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel staff siap';

        // 3. Tabel users (sinkronisasi / compatibility layer)
        $pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(255) NOT NULL,
          `email` varchar(255) NOT NULL,
          `contact_email` varchar(255) DEFAULT NULL,
          `password` varchar(255) NOT NULL,
          `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
          `unit` varchar(255) DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `users_email_unique` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel users siap';

        // 4. Tabel staff_requests
        $pdo->exec("CREATE TABLE IF NOT EXISTS `staff_requests` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `user_id` int(11) DEFAULT NULL,
          `applicant` varchar(255) NOT NULL,
          `applicant_email` varchar(255) DEFAULT NULL,
          `unit` varchar(255) DEFAULT NULL,
          `type` varchar(50) NOT NULL,
          `detail` varchar(255) DEFAULT NULL,
          `activity` varchar(255) DEFAULT NULL,
          `room` varchar(255) DEFAULT NULL,
          `event_date` date DEFAULT NULL,
          `start_date` date DEFAULT NULL,
          `end_date` date DEFAULT NULL,
          `event_time` varchar(100) DEFAULT NULL,
          `purpose` text DEFAULT NULL,
          `participants` int(11) DEFAULT NULL,
          `pic` varchar(255) DEFAULT NULL,
          `merch_item` varchar(255) DEFAULT NULL,
          `qty` int(11) DEFAULT NULL,
          `status` enum('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
          `admin_note` text DEFAULT NULL,
          `reviewed_by` int(11) DEFAULT NULL,
          `reviewed_at` timestamp NULL DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_status` (`status`),
          KEY `idx_user` (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel staff_requests siap';

        // 5. Tabel email_logs
        $pdo->exec("CREATE TABLE IF NOT EXISTS `email_logs` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `request_id` int(11) DEFAULT NULL,
          `user_id` int(11) DEFAULT NULL,
          `recipient_email` varchar(255) NOT NULL,
          `subject` varchar(255) NOT NULL,
          `message` text NOT NULL,
          `status` varchar(50) NOT NULL DEFAULT 'Terkirim',
          `error_message` text DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_request` (`request_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel email_logs siap';

        // 6. Tabel app_events
        $pdo->exec("CREATE TABLE IF NOT EXISTS `app_events` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `request_id` int(11) DEFAULT NULL,
          `event_type` varchar(50) NOT NULL DEFAULT 'status_changed',
          `message` text DEFAULT NULL,
          `actor_id` int(11) DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `idx_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel app_events siap';

        // 7. Tabel ruangan
        $pdo->exec("CREATE TABLE IF NOT EXISTS `ruangan` (
            `id_ruangan` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_ruangan` VARCHAR(100) NOT NULL,
            `gedung` VARCHAR(100) NOT NULL,
            `lantai` INT NOT NULL,
            `kapasitas` INT NOT NULL,
            `fasilitas` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel ruangan siap';

        // 8. Tabel merchandise
        $pdo->exec("CREATE TABLE IF NOT EXISTS `merchandise` (
            `id_merch` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_merch` VARCHAR(100) NOT NULL,
            `stok` INT NOT NULL DEFAULT 0,
            `deskripsi` TEXT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel merchandise siap';

        // 9. Tabel peminjaman
        $pdo->exec("CREATE TABLE IF NOT EXISTS `peminjaman` (
            `id_peminjaman` INT AUTO_INCREMENT PRIMARY KEY,
            `id_staff` INT NOT NULL,
            `id_admin` INT DEFAULT NULL,
            `tanggal_pengajuan` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `tanggal_pinjam` DATE NOT NULL,
            `tanggal_kembali` DATE NOT NULL,
            `keperluan` TEXT NOT NULL,
            `status` VARCHAR(50) NOT NULL DEFAULT 'Menunggu',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel peminjaman siap';

        // 10. Detail pinjam ruangan & merch
        $pdo->exec("CREATE TABLE IF NOT EXISTS `detail_pinjam_ruangan` (
            `id_detail_ruang` INT AUTO_INCREMENT PRIMARY KEY,
            `id_peminjaman` INT NOT NULL,
            `id_ruangan` INT NOT NULL,
            `jam_mulai` TIME NOT NULL,
            `jam_selesai` TIME NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $pdo->exec("CREATE TABLE IF NOT EXISTS `detail_pinjam_merch` (
            `id_detail_merch` INT AUTO_INCREMENT PRIMARY KEY,
            `id_peminjaman` INT NOT NULL,
            `id_merch` INT NOT NULL,
            `jumlah_pinjam` INT NOT NULL DEFAULT 1,
            `status_kembali` VARCHAR(50) NOT NULL DEFAULT 'Dipinjam',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $log[] = 'tabel detail peminjaman siap';

        // Akun Admin
        $cekAdm = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE email = ?');
        $cekAdm->execute(['admin@gunadarma.ac.id']);
        if ((int)$cekAdm->fetchColumn() === 0) {
            $pdo->prepare('INSERT INTO admins (id, name, email, password, role, unit) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([1, 'Administrator Gunadarma', 'admin@gunadarma.ac.id', password_hash('admingunadarma123', PASSWORD_BCRYPT), 'admin', 'Koordinator Layanan Kampus & Administrator Portal']);
            $log[] = 'akun admin@gunadarma.ac.id ditambahkan ke tabel admins';
        }

        // Akun Staff
        $staffUsers = [
            [2, 'Sutresnawati', 'sutresnawati@staffgunadarma.co.id', 'tresna.sw@gmail.com', 'sutresnastaff123', 'staff', 'Fakultas Ilmu Komputer & TI'],
            [3, 'Paramitha Ghaisani', 'ghaisani@staffgunadarma.co.id', 'paramithaghaisani@gmail.com', 'ghaisani123', 'staff', 'Biro Administrasi Umum'],
            [4, 'Puti Kelisyah', 'putikelisyah@staff.gunadarma.co.id', 'm.lutfiirvan@gmail.com', 'putikelisyah123', 'staff', 'Bagian Tata Usaha'],
        ];
        $cekStf = $pdo->prepare('SELECT COUNT(*) FROM staff WHERE email = ?');
        $insStf = $pdo->prepare('INSERT INTO staff (id, name, email, contact_email, password, role, unit) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($staffUsers as [$id, $nama, $email, $cemail, $pass, $role, $unit]) {
            $cekStf->execute([$email]);
            if ((int)$cekStf->fetchColumn() === 0) {
                $insStf->execute([$id, $nama, $email, $cemail, password_hash($pass, PASSWORD_BCRYPT), $role, $unit]);
                $log[] = "akun staff {$email} ditambahkan ke tabel staff";
            }
        }

        // Sinkronisasi ke tabel users
        $allUsers = array_merge(
            [[1, 'Administrator Gunadarma', 'admin@gunadarma.ac.id', null, 'admingunadarma123', 'admin', 'Koordinator Layanan Kampus & Administrator Portal']],
            $staffUsers
        );
        $cekUsr = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $insUsr = $pdo->prepare('INSERT INTO users (id, name, email, contact_email, password, role, unit) VALUES (?, ?, ?, ?, ?, ?, ?)');
        foreach ($allUsers as [$id, $nama, $email, $cemail, $pass, $role, $unit]) {
            $cekUsr->execute([$email]);
            if ((int)$cekUsr->fetchColumn() === 0) {
                $insUsr->execute([$id, $nama, $email, $cemail, password_hash($pass, PASSWORD_BCRYPT), $role, $unit]);
                $log[] = "akun {$email} disinkronkan ke tabel users";
            }
        }

        // Seed Master Ruangan (jika kosong)
        $cekRuang = (int) $pdo->query('SELECT COUNT(*) FROM ruangan')->fetchColumn();
        if ($cekRuang === 0) {
            $ruanganSeed = [
                [1, 'J1303 Ruang Rapat', 'Kampus J1 Kalimalang', 3, 30, 'Ruangan rapat Pertemuan, AC, Proyektor, Mic'],
                [2, 'J1201 Lab Fisika', 'Kampus J1 Kalimalang', 2, 40, 'Ruangan laboratorium fisika'],
                [3, 'J133 Perpustakaan', 'Kampus J1 Kalimalang', 1, 60, 'Ruangan Perpustakaan, Wi-Fi, Meja Baca'],
                [4, 'J1401 Lab Komputer', 'Kampus J1 Kalimalang', 4, 45, 'Ruangan laboratorium Komputer dan bahasa, PC Lengkap'],
                [5, 'J1501 Sidang Skripsi', 'Kampus J1 Kalimalang', 5, 25, 'Ruangan sidang Skripsi/Pi, AC, Layar Sidang'],
                [6, 'J3301 Dosen Piket', 'Kampus J3 Tambun', 3, 20, 'Ruangan dosen piket'],
                [7, 'J3412 Lab Komputer', 'Kampus J3 Tambun', 4, 40, 'Ruangan Laboratorium komputer'],
                [8, 'J5301 Lab Komputasi', 'Kampus J5 Cakung', 3, 40, 'Ruangan laboratorium komputer dan komputasi'],
                [9, 'J5505 Sidang Skripsi', 'Kampus J5 Cakung', 5, 25, 'Ruangan Sidang skripsi/Pi'],
                [10, 'J6101 Aula Utama', 'Kampus J6 Cikunir', 1, 200, 'Ruangan Aula Utama pemeriksaan Kesehatan / Acara Besar'],
                [11, 'J6201 Lab Terintegrasi', 'Kampus J6 Cikunir', 2, 50, 'Ruangan laboratorium komputer dan terintegrasi'],
                [12, 'J6301 Ruang Rapat Dosen', 'Kampus J6 Cikunir', 3, 30, 'Ruangan rapat dosen'],
                [13, 'J6401 Ruang Ujian Mandiri', 'Kampus J6 Cikunir', 4, 50, 'Ruangan Ujian Mandiri']
            ];
            $insR = $pdo->prepare('INSERT INTO ruangan (id_ruangan, nama_ruangan, gedung, lantai, kapasitas, fasilitas) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($ruanganSeed as $r) {
                $insR->execute($r);
            }
            $log[] = '13 master ruangan Gunadarma ditambahkan';
        }

        // Seed Master Merchandise (jika kosong)
        $cekMerch = (int) $pdo->query('SELECT COUNT(*) FROM merchandise')->fetchColumn();
        if ($cekMerch === 0) {
            $merchSeed = [
                [1, 'Goodie Bag Plakat', 100, 'Dalam satu Goodie Bag Plakat isinya paket lengkap atau pilihan acak'],
                [2, 'Jaket', 50, 'Jaket resmi universitas'],
                [3, 'Tumbler', 120, 'Tumbler minum stainless grafir logo Gunadarma'],
                [4, 'Kaos', 150, 'Kaos bahan katun combed warna ungu/hitam'],
                [5, 'Lanyard', 300, 'Tali id card universitas'],
                [6, 'Topi', 80, 'Topi bordir logo Gunadarma']
            ];
            $insM = $pdo->prepare('INSERT INTO merchandise (id_merch, nama_merch, stok, deskripsi) VALUES (?, ?, ?, ?)');
            foreach ($merchSeed as $m) {
                $insM->execute($m);
            }
            $log[] = '6 master merchandise ditambahkan';
        }

        $hasil = 'SELESAI — database siap dipakai (Admin & Staff terpisah, tanpa mahasiswa). HAPUS file setup-hosting.php setelah selesai.';
    } catch (Throwable $e) {
        $hasil = 'GAGAL: ' . $e->getMessage();
    }
}

// ---------- Info server & tabel ----------
$tabel = [];
$jumlah = [];
if ($pdo) {
    foreach (['admins', 'staff', 'users', 'staff_requests', 'ruangan', 'merchandise', 'peminjaman', 'detail_pinjam_ruangan', 'detail_pinjam_merch', 'email_logs', 'app_events'] as $t) {
        try {
            $jumlah[$t] = (int) $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
            $tabel[$t]  = true;
        } catch (Throwable $e) {
            $tabel[$t]  = false;
        }
    }
}

$cek = fn (bool $ok, string $teks) => ($ok ? '✅' : '❌') . ' ' . $teks;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup Portal Staff — Hosting</title>
    <style>
        body{font-family:Inter,system-ui,Segoe UI,sans-serif;background:#f7f5f9;color:#21152f;margin:0;padding:28px}
        .wrap{max-width:760px;margin:0 auto}
        h1{font-size:22px;margin:0 0 4px}
        p.sub{color:#8b8494;font-size:13px;margin:0 0 20px}
        .card{background:#fff;border:1px solid #ebe7ef;border-radius:12px;padding:20px 22px;margin-bottom:16px;box-shadow:0 6px 28px rgba(49,20,102,.07)}
        h2{font-size:15px;margin:0 0 12px}
        ul{margin:0;padding-left:20px;font-size:13.5px;line-height:1.9}
        code{background:#f2e9fb;color:#4a1b75;padding:2px 6px;border-radius:5px;font-size:12.5px}
        .btn{display:inline-block;border:0;border-radius:9px;padding:12px 24px;font:inherit;font-weight:700;cursor:pointer;color:#fff;background:linear-gradient(135deg,#642ab0,#472080);box-shadow:0 7px 18px rgba(83,33,151,.16)}
        .ok{background:#dff5e9;border:1px solid #a6dfc2;color:#1f7a4d;border-radius:10px;padding:13px 16px;font-size:13.5px;font-weight:600;margin-bottom:16px}
        .bad{background:#fde7ea;border:1px solid #f1bdc6;color:#ad3547;border-radius:10px;padding:13px 16px;font-size:13px;margin-bottom:16px;word-break:break-word}
        table{width:100%;border-collapse:collapse;font-size:13px}
        td{padding:7px 0;border-bottom:1px solid #f1eef4}
        td:first-child{color:#8b8494;width:150px}
        a{color:#642ab0;font-weight:700}
        .warn{background:#fff0ce;border:1px solid #f0d492;color:#a96d09;border-radius:10px;padding:13px 16px;font-size:13px}
    </style>
</head>
<body>
<div class="wrap">
    <h1>Setup Portal Staff — Hosting</h1>
    <p class="sub">Halaman bantu: cek konfigurasi, pasang database, lalu hapus file ini.</p>

    <?php if ($hasil): ?>
        <div class="<?= str_starts_with($hasil, 'SELESAI') ? 'ok' : 'bad' ?>"><?= htmlspecialchars($hasil) ?></div>
    <?php endif; ?>

    <?php if ($errKonek): ?>
        <div class="bad">
            <b>Database belum bisa dihubungi.</b><br>
            <?= htmlspecialchars($errKonek) ?><br><br>
            Perbaiki dua baris ini di <code>config.php</code>:<br>
            <code>DB_NAME</code> = <b><?= htmlspecialchars(DB_NAME) ?></b><br>
            <code>DB_PASS</code> = (password MySQL dari panel InfinityFree)
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>1. Informasi server &amp; konfigurasi</h2>
        <table>
            <tr><td>PHP</td><td><?= PHP_VERSION ?> <?= extension_loaded('curl') ? '(cURL ✅)' : '(cURL ❌)' ?></td></tr>
            <tr><td>Host / domain</td><td><?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? '-') ?></td></tr>
            <tr><td>Folder aplikasi</td><td><code><?= htmlspecialchars(__DIR__) ?></code></td></tr>
            <tr><td>DB_HOST</td><td><code><?= htmlspecialchars(DB_HOST) ?></code></td></tr>
            <tr><td>DB_NAME</td><td><code><?= htmlspecialchars(DB_NAME) ?></code></td></tr>
            <tr><td>DB_USER</td><td><code><?= htmlspecialchars(DB_USER) ?></code></td></tr>
            <tr><td>Koneksi database</td><td><?= $pdo ? '✅ tersambung' : '❌ gagal' ?></td></tr>
            <tr><td>Pengirim email</td><td><code><?= htmlspecialchars(SMTP_USER) ?></code></td></tr>
            <tr><td>SMTP</td><td><?= htmlspecialchars(SMTP_HOST) ?>:<?= (int) SMTP_PORT ?> (<?= htmlspecialchars(SMTP_SECURE) ?>)</td></tr>
            <tr><td>SMTP siap</td><td><?= smtp_configured() ? '✅ App Password terisi' : '❌ App Password belum diisi' ?></td></tr>
            <tr><td>Versi kode email</td><td><code><?= htmlspecialchars(mail_engine_version()) ?></code></td></tr>
        </table>
    </div>

    <div class="card">
        <h2>Diagnosa SMTP Gmail</h2>
        <?php
        $masalah = smtp_cek_kredensial();
        $panjang = strlen(normalisasi_app_password(SMTP_PASS));
        ?>
        <table>
            <tr><td>Pengirim (SMTP_USER)</td><td><code><?= htmlspecialchars(SMTP_USER) ?></code></td></tr>
            <tr><td>Server</td><td><code><?= htmlspecialchars(SMTP_HOST) ?>:<?= (int) SMTP_PORT ?></code> (<?= htmlspecialchars(SMTP_SECURE) ?>)</td></tr>
            <tr><td>App Password terbaca</td><td><b><?= (int) $panjang ?></b> karakter <?= $panjang === 16 ? '✅' : '❌ (harus 16)' ?></td></tr>
            <tr><td>Versi kode email</td><td><code><?= htmlspecialchars(mail_engine_version()) ?></code></td></tr>
        </table>
        <?php if ($masalah !== null): ?>
            <div class="bad" style="margin-top:14px"><?= htmlspecialchars($masalah) ?></div>
        <?php else: ?>
            <div class="ok" style="margin-top:14px">
                Format App Password terlihat benar (16 karakter). Kalau Gmail tetap menolak 535,
                berarti App Password itu sudah tidak berlaku — buat baru di
                https://myaccount.google.com/apppasswords lalu tempel ke <code>SMTP_PASS</code>.
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>2. Status tabel &amp; data (Khusus Staff &amp; Admin)</h2>
        <ul>
            <?= $cek((bool) ($tabel['admins'] ?? false), 'Tabel <code>admins</code> (Khusus Admin)' . (isset($jumlah['admins']) ? ' — ' . $jumlah['admins'] . ' akun' : '')) ?><br>
            <?= $cek((bool) ($tabel['staff'] ?? false), 'Tabel <code>staff</code> (Khusus Staff)' . (isset($jumlah['staff']) ? ' — ' . $jumlah['staff'] . ' akun' : '')) ?><br>
            <?= $cek((bool) ($tabel['users'] ?? false), 'Tabel <code>users</code> (Sinkronisasi)' . (isset($jumlah['users']) ? ' — ' . $jumlah['users'] . ' akun' : '')) ?><br>
            <?= $cek((bool) ($tabel['staff_requests'] ?? false), 'Tabel <code>staff_requests</code>' . (isset($jumlah['staff_requests']) ? ' — ' . $jumlah['staff_requests'] . ' pengajuan' : '')) ?><br>
            <?= $cek((bool) ($tabel['ruangan'] ?? false), 'Tabel <code>ruangan</code>' . (isset($jumlah['ruangan']) ? ' — ' . $jumlah['ruangan'] . ' ruangan' : '')) ?><br>
            <?= $cek((bool) ($tabel['merchandise'] ?? false), 'Tabel <code>merchandise</code>' . (isset($jumlah['merchandise']) ? ' — ' . $jumlah['merchandise'] . ' item' : '')) ?><br>
            <?= $cek((bool) ($tabel['peminjaman'] ?? false), 'Tabel <code>peminjaman</code> (ERD)') ?><br>
            <?= $cek((bool) ($tabel['email_logs'] ?? false), 'Tabel <code>email_logs</code>' . (isset($jumlah['email_logs']) ? ' — ' . $jumlah['email_logs'] . ' log' : '')) ?><br>
            <?= $cek((bool) ($tabel['app_events'] ?? false), 'Tabel <code>app_events</code> (realtime)') ?>
        </ul>
    </div>

    <?php if ($pdo): ?>
    <div class="card">
        <h2>3. Pasang / perbaiki database</h2>
        <p style="font-size:13px;color:#6f6777;margin:0 0 14px">
            Aman dijalankan berulang. Membuat tabel yang belum ada, menambah kolom baru,
            dan membuat akun bawaan (tidak menimpa akun yang sudah ada).
        </p>
        <form method="post">
            <input type="hidden" name="aksi" value="install">
            <button class="btn" type="submit">Pasang / Perbaiki database</button>
        </form>
        <?php if ($log): ?>
            <ul style="margin-top:16px">
                <?php foreach ($log as $l): ?>
                    <li><?= htmlspecialchars($l) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <?php if ($pdo && ($_GET['uji_email'] ?? '') !== ''): ?>
        <div class="card">
            <h2>Uji kirim email</h2>
            <?php
            $tujuan = trim((string) ($_GET['uji_email'] ?? ''));
            $hasilUji = send_mail($tujuan, 'Uji kirim dari Portal Staff',
                "Ini email uji dari Portal Staff Gunadarma.\n\nKalau Anda menerima pesan ini, "
                . "pengaturan SMTP Gmail sudah benar.\n\nTerima kasih.");
            ?>
            <div class="<?= $hasilUji[0] === 'Terkirim' ? 'ok' : 'bad' ?>">
                <b><?= htmlspecialchars($hasilUji[0]) ?></b>
                <?php if ($hasilUji[1]): ?><br><?= htmlspecialchars($hasilUji[1]) ?><?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>4. Uji kirim email</h2>
        <p style="font-size:13px;color:#6f6777;margin:0 0 14px">
            Kirim satu email percobaan untuk memastikan SMTP Gmail benar-benar bekerja.
        </p>
        <form method="get">
            <input type="email" name="uji_email" required placeholder="alamat-anda@gmail.com"
                   style="padding:10px 12px;border:1px solid #ddd8e3;border-radius:8px;font:inherit;font-size:13px;width:280px">
            <button class="btn" type="submit">Kirim email uji</button>
        </form>
    </div>

    <div class="card">
        <h2>5. Lanjut</h2>
        <ul>
            <li>Buka <a href="index.php">halaman login</a></li>
            <li>Login admin: <code>admin@gunadarma.ac.id</code> / <code>admingunadarma123</code></li>
            <li>Segera ganti password di menu <b>Pengaturan</b></li>
            <li><b>Setelah selesai, hapus file <code>setup-hosting.php</code></b></li>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card warn">
        Kalau halaman ini <b>404</b>, berarti file belum ada di folder yang dilayani domain.
        Pastikan isi ZIP di-extract langsung ke <code>htdocs/</code> (bukan <code>htdocs/fileportal/fileportal/</code>).
    </div>
</div>
</body>
</html>
