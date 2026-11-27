<?php
/**
 * views/dashboard.php — Dashboard (admin & staff)
 */
require __DIR__ . '/layout_header.php';

$ikon = [
    'total'     => 'M4 5h16v16H4zM8 3v4M16 3v4M4 10h16',
    'menunggu'  => 'M12 7v5l3 2M3 12a9 9 0 1 0 9-9 9 9 0 0 0-9 9Z',
    'disetujui' => 'M20 6 9 17l-5-5',
    'ditolak'   => 'M18 6 6 18M6 6l12 12',
];
?>

<section class="welcome">
    <div>
        <p>Selamat datang kembali,</p>
        <h2><?= e($user['name']) ?></h2>
        <span><?= e(is_admin()
            ? 'Koordinator Layanan Kampus & Administrator Portal'
            : ($user['unit'] ?? 'Unit Kerja Gunadarma')) ?></span>
    </div>
</section>

<div data-realtime-box
     data-realtime-page="dashboard"
     data-realtime-url="api_realtime.php"
     data-realtime-base="index.php"
     data-realtime-poll="<?= (int) REALTIME_POLL_MS ?>"
     data-realtime-since="<?= e(realtime_signature()) ?>">

<div class="stats">
    <div class="stat purple">
        <span class="stat-icon"><svg viewBox="0 0 24 24"><path d="<?= e($ikon['total']) ?>"/></svg></span>
        <div><strong><?= $stats['total'] ?></strong><span>Total Pengajuan</span></div>
    </div>
    <div class="stat amber">
        <span class="stat-icon"><svg viewBox="0 0 24 24"><path d="<?= e($ikon['menunggu']) ?>"/></svg></span>
        <div><strong><?= $stats['menunggu'] ?></strong><span>Menunggu</span></div>
    </div>
    <div class="stat green">
        <span class="stat-icon"><svg viewBox="0 0 24 24"><path d="<?= e($ikon['disetujui']) ?>"/></svg></span>
        <div><strong><?= $stats['disetujui'] ?></strong><span>Disetujui</span></div>
    </div>
    <div class="stat red">
        <span class="stat-icon"><svg viewBox="0 0 24 24"><path d="<?= e($ikon['ditolak']) ?>"/></svg></span>
        <div><strong><?= $stats['ditolak'] ?></strong><span>Ditolak</span></div>
    </div>
</div>

<h3 class="section-title">Akses Cepat</h3>

<div class="quick-grid-4">
<?php if (is_admin()): ?>
    <a href="index.php?page=kelola" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M4 21v-2a4 4 0 0 1 4-4h3M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM15 12l2 2 4-5"/></svg>
        <b>Kelola Pengajuan</b>
        <span>Setujui atau tolak permohonan</span>
    </a>
    <a href="index.php?page=laporan" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M4 21h16"/></svg>
        <b>Laporan Pengajuan</b>
        <span>Unduh rekap CSV</span>
    </a>
    <a href="index.php?page=email_log" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
        <b>Notifikasi Email</b>
        <span>Riwayat pengiriman email</span>
    </a>
    <a href="index.php?page=pengaturan" class="quick-card">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14v-4h.1a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3h4a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4h-.2a1.7 1.7 0 0 0-1.6 1Z"/></svg>
        <b>Pengaturan</b>
        <span>Profil dan password</span>
    </a>
<?php else: ?>
    <a href="index.php?page=pengajuan" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/></svg>
        <b>Ajukan Ruangan</b>
        <span>Pesan ruang kegiatan</span>
    </a>
    <a href="index.php?page=merch" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8ZM9 9V6a3 3 0 0 1 6 0v3"/></svg>
        <b>Ajukan Merchandise</b>
        <span>Keperluan unit kerja</span>
    </a>
    <a href="index.php?page=riwayat" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M4 5h16v16H4zM8 3v4M16 3v4M4 10h16"/></svg>
        <b>Lihat Riwayat</b>
        <span>Pantau status terbaru</span>
    </a>
    <a href="index.php?page=pengaturan" class="quick-card">
        <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
        <b>Notifikasi Email</b>
        <span>Informasi pengajuan</span>
    </a>
<?php endif; ?>
</div>

<div class="campus-banner">
    <div>
        <b>Mudah, Cepat, dan Terintegrasi</b>
    </div>
    <div class="banner-pill">Portal Staff Terpadu</div>
</div>
<div class="campus-sub">Layanan Ruangan &amp; Merchandise Universitas Gunadarma</div>

<section class="card">
    <div class="card-head">
        <h2><?= is_admin() ? 'Pengajuan Terbaru' : 'Status &amp; Riwayat Pengajuan' ?></h2>
        <a href="index.php?page=<?= is_admin() ? 'kelola' : 'riwayat' ?>" class="text-button">Lihat semua</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis &amp; Detail</th>
                    <th>Pemohon</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($requests)): ?>
                <tr><td colspan="5" class="empty">Belum ada pengajuan.</td></tr>
            <?php endif; ?>

            <?php foreach (array_slice($requests, 0, 8) as $r): ?>
                <tr>
                    <td class="col-id">#<?= (int) $r['id'] ?></td>
                    <td>
                        <b><?= e($r['type']) ?></b>
                        <small><?= e($r['detail']) ?></small>
                    </td>
                    <td>
                        <b><?= e($r['applicant']) ?></b>
                        <small><?= e($r['unit_kerja'] ?: '-') ?></small>
                    </td>
                    <td><?= e(format_rentang_tanggal($r['start_date'] ?: $r['event_date'], $r['end_date'] ?: $r['event_date'])) ?></td>
                    <td><span class="status <?= e(strtolower($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

</div><!-- /data-realtime-box -->

<?php require __DIR__ . '/layout_footer.php'; ?>
