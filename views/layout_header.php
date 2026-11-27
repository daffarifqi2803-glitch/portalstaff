<?php
/**
 * views/layout_header.php — kerangka atas (sidebar + header)
 * Variabel yang dipakai: $page, $user, $stats, $flashes
 */

$navAdmin = [
    'dashboard' => ['label' => 'Ringkasan',        'icon' => 'M3 12h7V3H3v9Zm11 9h7v-9h-7v9ZM3 21h7v-6H3v6ZM14 3v6h7V3h-7Z'],
    'kelola'    => ['label' => 'Kelola Pengajuan', 'icon' => 'M4 21v-2a4 4 0 0 1 4-4h3M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM15 12l2 2 4-5'],
    'akun'      => ['label' => 'Kelola Akun',      'icon' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8'],
    'laporan'   => ['label' => 'Laporan Pengajuan','icon' => 'M3 5h18v14H3zM3 7l9 6 9-6'],
    'email_log' => ['label' => 'Log Email Gmail',  'icon' => 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4'],
    'pengaturan'=> ['label' => 'Pengaturan',       'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14v-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3h4a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4h-.2a1.7 1.7 0 0 0-1.6 1Z'],
];

$navStaff = [
    'dashboard' => ['label' => 'Dashboard',           'icon' => 'M3 12h7V3H3v9Zm11 9h7v-9h-7v9ZM3 21h7v-6H3v6ZM14 3v6h7V3h-7Z'],
    'pengajuan' => ['label' => 'Peminjaman Ruangan',  'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5'],
    'merch'     => ['label' => 'Merchandise',         'icon' => 'M6 8h12l1 13H5L6 8ZM9 9V6a3 3 0 0 1 6 0v3'],
    'riwayat'   => ['label' => 'Riwayat Pengajuan',   'icon' => 'M4 5h16v16H4zM8 3v4M16 3v4M4 10h16'],
    'pengaturan'=> ['label' => 'Pengaturan',          'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14v-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3h4a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4h-.2a1.7 1.7 0 0 0-1.6 1Z'],
];

$nav   = is_admin() ? $navAdmin : $navStaff;
$judul = $nav[$page]['label'] ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> — <?= e(APP_NAME) ?></title>
    <link rel="icon" href="css/logo-gunadarma.jpg" type="image/jpeg">
    <link rel="stylesheet" href="css/style.css">
    
    <script defer src="js/realtime.js"></script>
</head>
<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <img src="css/logo-gunadarma.jpg" alt="Logo">
            <div>
                <span>UNIVERSITAS</span>
                <b>GUNADARMA</b>
            </div>
        </div>

        <nav>
            <?php foreach ($nav as $key => $item): ?>
                <a href="index.php?page=<?= e($key) ?>" class="<?= $page === $key ? 'active' : '' ?>">
                    <svg viewBox="0 0 24 24"><path d="<?= e($item['icon']) ?>"/></svg>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (is_admin()): ?>
            <!-- Unit kerja administrator (di bawah menu, tanpa logo) -->
            <div class="sidebar-unit">
                <b>Koordinator Layanan Kampus</b>
                <span>&amp; Administrator Portal</span>
            </div>
        <?php endif; ?>

        <form method="post" class="logout-form">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="logout">
            <button type="submit">
                <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </aside>

    <!-- KONTEN -->
    <main class="main">
        <header class="topbar">
            <div>
                <p>Portal Staff / <?= e($user['role'] === 'admin' ? 'Administrator' : 'Staff') ?></p>
                <h1><?= e($judul) ?></h1>
            </div>
            <div class="user-chip">
                <span class="live-badge" data-live-badge>
                    <?= is_admin()
                        ? 'Realtime · ' . $stats['menunggu'] . ' menunggu verifikasi'
                        : 'Realtime · ' . $stats['disetujui'] . ' disetujui / ' . $stats['ditolak'] . ' ditolak' ?>
                </span>
                <span><?= e($user['email']) ?></span>
                <div class="avatar"><?= e(strtoupper(substr($user['name'], 0, 2))) ?></div>
            </div>
        </header>

        <div class="content">
            <?php foreach ($flashes as $f): ?>
                <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
            <?php endforeach; ?>
