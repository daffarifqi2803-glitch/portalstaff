<?php
/**
 * views/kelola.php — KELOLA SELURUH PENGAJUAN STAF (admin)
 * Variabel: $page, $user, $stats, $flashes, $requests
 *
 * Semua pengajuan jenis apa pun (ruangan / merchandise) masuk ke halaman ini.
 * Setiap keputusan admin langsung memperbarui dashboard admin & staff (realtime)
 * dan mengirim notifikasi email ke pemohon.
 */
require __DIR__ . '/layout_header.php';

$filter = $_GET['status'] ?? '';
$rows   = $filter !== '' ? get_requests($filter) : $requests;
?>

<div data-realtime-box
     data-realtime-page="kelola"
     data-realtime-status="<?= e($filter) ?>"
     data-realtime-url="api_realtime.php"
     data-realtime-base="index.php"
     data-realtime-poll="<?= (int) REALTIME_POLL_MS ?>"
     data-realtime-since="<?= e(realtime_signature()) ?>">

<section class="card">
    <div class="card-head">
        <div>
            <h2>Kelola Seluruh Pengajuan Staf</h2>
            <p class="muted">Tinjau, setujui, tolak, dan kirimkan update konfirmasi email.</p>
        </div>
        <div class="head-actions">
            <a href="index.php?page=export" class="btn-outline">
                <svg viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M4 21h16"/></svg>
                Unduh Laporan
            </a>
            <a href="index.php?page=kelola<?= $filter ? '&status=' . e($filter) : '' ?>" class="text-button">🔄 Segarkan</a>
        </div>
    </div>

    <div class="filters">
        <span class="filter-label">Filter Status:</span>
        <a href="index.php?page=kelola" class="chip <?= $filter === '' ? 'active' : '' ?>">Semua</a>
        <a href="index.php?page=kelola&status=Menunggu"  class="chip <?= $filter === 'Menunggu'  ? 'active' : '' ?>">Menunggu (<?= (int) $stats['menunggu'] ?>)</a>
        <a href="index.php?page=kelola&status=Disetujui" class="chip <?= $filter === 'Disetujui' ? 'active' : '' ?>">Disetujui (<?= (int) $stats['disetujui'] ?>)</a>
        <a href="index.php?page=kelola&status=Ditolak"   class="chip <?= $filter === 'Ditolak'   ? 'active' : '' ?>">Ditolak (<?= (int) $stats['ditolak'] ?>)</a>
    </div>

    <div class="table-wrap">
        <table class="table-manage">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis &amp; Detail</th>
                    <th>Pemohon</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="6" class="empty">Tidak ada pengajuan ditemukan.</td></tr>
            <?php endif; ?>

            <?php foreach ($rows as $r): ?>
                <?php
                    $statusClass = strtolower($r['status']);
                    $isRoom      = $r['type'] === 'Peminjaman Ruangan';
                    $mulai       = $r['start_date'] ?: $r['event_date'];
                    $selesai     = $r['end_date']   ?: $r['event_date'];
                ?>
                <tr>
                    <td class="col-id">#<?= (int) $r['id'] ?></td>

                    <td>
                        <b><?= e($r['type']) ?></b>
                        <small><?= e($r['detail']) ?></small>

                        <?php if ($r['status'] === 'Disetujui' && $isRoom): ?>
                            <a class="ics-link" href="index.php?page=ics&amp;id=<?= (int) $r['id'] ?>">
                                📅 Unduh .ics
                            </a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <b><?= e($r['applicant']) ?></b>
                        <?php if (!empty($r['applicant_email'])): ?>
                            <small class="email-line">✉️ <?= e($r['applicant_email']) ?></small>
                        <?php endif; ?>
                        <small><?= e($r['unit_kerja'] ?: ($r['unit'] ?: '-')) ?></small>
                    </td>

                    <td>
                        <?= e(format_rentang_tanggal($mulai, $selesai)) ?>
                        <?php if (!empty($r['event_time'])): ?>
                            <small><?= e($r['event_time']) ?></small>
                        <?php endif; ?>
                    </td>

                    <td>
                        <span class="status <?= e($statusClass) ?>"><?= e($r['status']) ?></span>
                        <?php if (!empty($r['reviewer_name']) && $r['status'] !== 'Menunggu'): ?>
                            <small>oleh <?= e($r['reviewer_name']) ?></small>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($r['status'] === 'Menunggu'): ?>
                            <!-- Satu klik = keputusan final: status tersimpan, pemohon dapat email -->
                            <div class="verify-actions">
                                <form method="post" class="inline-form"
                                      onsubmit="return confirm('Setujui pengajuan ini? Notifikasi email akan langsung dikirim ke pemohon.');">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <input type="hidden" name="status" value="Disetujui">
                                    <input type="hidden" name="admin_note" value="">
                                    <button class="btn-sm approve" type="submit">Setujui</button>
                                </form>
                                <form method="post" class="inline-form"
                                      onsubmit="return confirm('Tolak pengajuan ini? Notifikasi email akan langsung dikirim ke pemohon.');">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <input type="hidden" name="status" value="Ditolak">
                                    <input type="hidden" name="admin_note" value="">
                                    <button class="btn-sm reject" type="submit">Tolak</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="done">✓ Selesai (<?= e($r['status']) ?>)</span>
                            <?php if (!empty($r['admin_note'])): ?>
                                <small class="note-line"><?= e($r['admin_note']) ?></small>
                            <?php endif; ?>
                            <?php if (!empty($r['reviewed_at'])): ?>
                                <small><?= e(date('d/m/Y H:i', strtotime($r['reviewed_at']))) ?></small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

</div><!-- /data-realtime-box -->


<?php require __DIR__ . '/layout_footer.php'; ?>
