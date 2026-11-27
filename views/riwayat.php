<?php
/**
 * views/riwayat.php — tabel semua pengajuan + filter status
 */
require __DIR__ . '/layout_header.php';

$filter = $_GET['status'] ?? '';
$rows = $filter !== '' ? get_requests($filter) : $requests;
?>

<section class="card">
    <div class="card-head">
        <h2>Riwayat Pengajuan</h2>
        <a href="index.php?page=export" class="btn-outline">Unduh CSV</a>
    </div>

    <p class="note">
        Halaman ini memperbarui dirinya sendiri setiap beberapa detik — begitu admin
        menyetujui atau menolak, status di sini langsung berubah tanpa perlu refresh.
    </p>

    <div class="filters">
        <a href="index.php?page=riwayat" class="chip <?= $filter === '' ? 'active' : '' ?>">Semua</a>
        <a href="index.php?page=riwayat&status=Menunggu" class="chip <?= $filter === 'Menunggu' ? 'active' : '' ?>">Menunggu</a>
        <a href="index.php?page=riwayat&status=Disetujui" class="chip <?= $filter === 'Disetujui' ? 'active' : '' ?>">Disetujui</a>
        <a href="index.php?page=riwayat&status=Ditolak" class="chip <?= $filter === 'Ditolak' ? 'active' : '' ?>">Ditolak</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jenis</th>
                    <th>Detail</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Diverifikasi Oleh</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="7" class="empty">Tidak ada data.</td></tr>
            <?php endif; ?>

            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>#<?= (int) $r['id'] ?></td>
                    <td><?= e($r['type']) ?></td>
                    <td>
                        <b><?= e($r['detail']) ?></b>
                        <?php if (!empty($r['event_time'])): ?>
                            <small><?= e($r['event_time']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= e(format_rentang_tanggal($r['start_date'] ?: $r['event_date'], $r['end_date'] ?: $r['event_date'])) ?></td>
                    <td><span class="status <?= e(strtolower($r['status'])) ?>"><?= e($r['status']) ?></span></td>
                    <td>
                        <?= e($r['status'] === 'Menunggu' ? '-' : ($r['reviewer_name'] ?: 'Administrator')) ?>
                        <?php if (!empty($r['reviewed_at'])): ?>
                            <small><?= e(date('d/m/Y H:i', strtotime($r['reviewed_at']))) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= e($r['admin_note'] ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
