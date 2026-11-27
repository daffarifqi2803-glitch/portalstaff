<?php
/**
 * views/email_log.php — audit log pengiriman email
 */
require __DIR__ . '/layout_header.php';
?>

<section class="card">
    <div class="card-head">
        <h2>Log Pengiriman Email</h2>
        <span class="muted"><?= count($logs) ?> entri terakhir</span>
    </div>

    <p class="note">
        Email dikirim lewat <b>SMTP Gmail</b> dengan pengirim
        <b><?= e(SMTP_USER) ?></b>.
        Status <b>Terkirim</b> berarti server Gmail menerima pesan.
        Status <b>Gagal</b> berarti gagal koneksi/login/ditolak — alasannya ada di kolom
        keterangan (mis. App Password salah, atau kuota Gmail habis).
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Penerima</th>
                    <th>Subjek</th>
                    <th>Status</th>
                    <th>Keterangan / Respons SMTP</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="5" class="empty">Belum ada email tercatat.</td></tr>
            <?php endif; ?>

            <?php foreach ($logs as $l): ?>
                <tr>
                    <td><?= e(date('d/m/Y H:i', strtotime($l['created_at']))) ?></td>
                    <td><b><?= e($l['recipient_email']) ?></b></td>
                    <td><?= e($l['subject']) ?></td>
                    <td>
                        <span class="status <?= $l['status'] === 'Terkirim' ? 'disetujui' : 'ditolak' ?>">
                            <?= e($l['status']) ?>
                        </span>
                    </td>
                    <td><small><?= e($l['error_message'] ?: '-') ?></small></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
