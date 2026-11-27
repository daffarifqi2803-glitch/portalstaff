<?php
/**
 * views/laporan.php — Laporan Pengajuan (admin): unduh CSV + ringkasan
 */
require __DIR__ . '/layout_header.php';
?>

<section class="report-grid">

    <div class="card report-panel">
        <svg class="icon-big" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M4 21h16"/></svg>
        <h3>Laporan Pengajuan</h3>
        <p>Unduh seluruh data pengajuan dan status dalam format CSV, siap dibuka di Excel.</p>

        <div class="report-count">
            <b><?= $stats['total'] ?></b>
            <span>Total data pengajuan</span>
        </div>

        <a href="index.php?page=export" class="btn-primary wide">Unduh Laporan CSV</a>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Ringkasan Status</h2>
            <span class="muted">Per <?= e(date('d/m/Y H:i')) ?> WIB</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Status</th><th>Jumlah</th><th>Persentase</th></tr>
                </thead>
                <tbody>
                    <?php
                    $total = max(1, $stats['total']);
                    $baris = [
                        'Menunggu'  => [$stats['menunggu'],  'menunggu'],
                        'Disetujui' => [$stats['disetujui'], 'disetujui'],
                        'Ditolak'   => [$stats['ditolak'],   'ditolak'],
                    ];
                    foreach ($baris as $label => [$jml, $cls]):
                        $pct = round($jml / $total * 100);
                    ?>
                    <tr>
                        <td><span class="status <?= $cls ?>"><?= $label ?></span></td>
                        <td><b><?= $jml ?></b></td>
                        <td>
                            <div class="bar"><i class="<?= $cls ?>" style="width: <?= $pct ?>%"></i></div>
                            <small><?= $pct ?>%</small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="row-total">
                        <td><b>Total</b></td>
                        <td><b><?= $stats['total'] ?></b></td>
                        <td><small>100%</small></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
