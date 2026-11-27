<?php
/**
 * views/ketersediaan.php — Lihat ketersediaan ruangan & pencarian jadwal (publik)
 */

// Filter dari URL (GET)
$filterTanggal = $_GET['tanggal'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterTanggal)) {
    $filterTanggal = date('Y-m-d');
}

$filterWaktu   = trim($_GET['waktu'] ?? '');
$filterKeyword = trim($_GET['q'] ?? '');
$filterStatus  = trim($_GET['status'] ?? '');

// Master data ruangan
$ruanganPerKampus = ruangan_per_kampus();
$semuaRuangan     = daftar_ruangan();
$totalSemuaRuang  = count($semuaRuangan);

// Cek ruangan terpakai pada tanggal & waktu yang dipilih
$waktuCek = $filterWaktu !== '' ? $filterWaktu : '00:00 - 23:59';
$terpakaiPadaFilter = ruangan_terpakai($filterTanggal, $waktuCek);

// Ambil jadwal terpakai dalam rentang tanggal
$rentangDari   = min(date('Y-m-d'), $filterTanggal);
$rentangSampai = max(
    date('Y-m-d', strtotime('+30 days')),
    date('Y-m-d', strtotime($filterTanggal . ' +30 days'))
);
$rawJadwal = jadwal_ruangan($rentangDari, $rentangSampai);

// Filter jadwal sesuai kriteria pencarian
$jadwalFiltered = [];
foreach ($rawJadwal as $j) {
    // Filter status
    if ($filterStatus === 'Menunggu' && $j['status'] !== 'Menunggu') {
        continue;
    }
    if ($filterStatus === 'Disetujui' && $j['status'] !== 'Disetujui') {
        continue;
    }
    if ($filterStatus === 'available') {
        // Jika filter "Hanya Available", jadwal terpakai tidak ditampilkan
        continue;
    }

    // Filter waktu / jam
    if ($filterWaktu !== '') {
        [$m1, $s1] = rentang_menit($filterWaktu);
        [$m2, $s2] = rentang_menit($j['event_time']);
        if ($m2 >= $s1 || $s2 <= $m1) {
            continue;
        }
    }

    // Filter tanggal (jika difilter spesifik)
    if (!empty($_GET['hanya_tanggal_ini'])) {
        if ($j['mulai'] > $filterTanggal || $j['selesai'] < $filterTanggal) {
            continue;
        }
    }

    // Filter keyword (nama ruangan, kegiatan, status, kode)
    if ($filterKeyword !== '') {
        $searchHaystack = $j['activity'] . ' ' . $j['room'] . ' ' . $j['status'] . ' ' . $j['event_time'] . ' ' . format_hari_tanggal($j['mulai']);
        if (stripos($searchHaystack, $filterKeyword) === false) {
            continue;
        }
    }

    $jadwalFiltered[] = $j;
}

// Hitung ketersediaan ruangan
$jumlahTerpakai = count($terpakaiPadaFilter);
$jumlahKosong   = max(0, $totalSemuaRuang - $jumlahTerpakai);

// Cek login user untuk tombol navigasi atas
$userLogin = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketersediaan Ruangan — <?= e(APP_NAME) ?></title>
    <link rel="icon" href="css/logo-gunadarma.jpg" type="image/jpeg">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="availability-page">

    <header class="avail-header">
        <div class="brand-row">
            <img src="css/logo-gunadarma.jpg" alt="Logo Gunadarma">
            <div>
                <span>UNIVERSITAS</span>
                <b>GUNADARMA</b>
            </div>
        </div>
        <div class="avail-actions">
            <?php if ($userLogin): ?>
                <a href="index.php?page=dashboard" class="btn-outline">Ke Dashboard</a>
                <a href="index.php?page=pengajuan" class="btn-primary">Ajukan Ruangan</a>
            <?php else: ?>
                <a href="index.php?page=login" class="btn-primary">Masuk</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="avail-banner">
        <h1 class="avail-title">Ketersediaan &amp; Jadwal Ruangan</h1>
        <p class="avail-sub">Cari ruangan yang <b>Available (Tersedia)</b> atau periksa jadwal peminjaman ruangan yang sedang <b>Terpakai</b> berdasarkan waktu, jam, hari, tanggal, kegiatan, dan status.</p>
    </div>

    <!-- ==================== FORM PENCARIAN & FILTER ==================== -->
    <section class="card search-card">
        <div class="search-head">
            <h3>🔍 Pencarian Ketersediaan &amp; Jadwal Ruangan</h3>
            <span class="search-date-badge">
                📅 <?= e(format_hari_tanggal($filterTanggal)) ?>
            </span>
        </div>

        <form method="get" action="index.php" class="filter-grid" id="formFilterRuangan">
            <input type="hidden" name="page" value="ketersediaan">

            <label>
                <span class="filter-label">📅 Hari &amp; Tanggal</span>
                <input type="date" name="tanggal" id="filterTanggal" value="<?= e($filterTanggal) ?>" onchange="onLiveFilter()">
                <small class="field-hint" id="labelHariTanggal"><?= e(format_hari_tanggal($filterTanggal)) ?></small>
            </label>

            <label>
                <span class="filter-label">⏰ Waktu / Jam</span>
                <select name="waktu" id="filterWaktu" onchange="onLiveFilter()">
                    <option value="">Semua Waktu / Jam</option>
                    <option value="08:00 - 12:00" <?= $filterWaktu === '08:00 - 12:00' ? 'selected' : '' ?>>08:00 - 12:00 (Pagi)</option>
                    <option value="13:00 - 16:00" <?= $filterWaktu === '13:00 - 16:00' ? 'selected' : '' ?>>13:00 - 16:00 (Siang)</option>
                    <option value="16:00 - 19:00" <?= $filterWaktu === '16:00 - 19:00' ? 'selected' : '' ?>>16:00 - 19:00 (Sore)</option>
                    <option value="Sepanjang Hari (08:00 - 17:00)" <?= $filterWaktu === 'Sepanjang Hari (08:00 - 17:00)' ? 'selected' : '' ?>>Sepanjang Hari (08:00 - 17:00)</option>
                </select>
                <small class="field-hint">Slot waktu penggunaan ruangan</small>
            </label>

            <label>
                <span class="filter-label">🔎 Cari Kegiatan / Ruangan</span>
                <input type="text" name="q" id="filterKeyword" value="<?= e($filterKeyword) ?>"
                       placeholder="mis. Sidang Skripsi, Rapat, J1303, D421..."
                       autocomplete="off" oninput="onLiveFilter()">
                <small class="field-hint">Ketik jenis kegiatan, nomor ruang, atau kampus</small>
            </label>

            <label>
                <span class="filter-label">📋 Filter Status</span>
                <select name="status" id="filterStatus" onchange="onLiveFilter()">
                    <option value="">Semua Status</option>
                    <option value="available" <?= $filterStatus === 'available' ? 'selected' : '' ?>>🟢 Tersedia (Available)</option>
                    <option value="terpakai" <?= $filterStatus === 'terpakai' ? 'selected' : '' ?>>🔴 Sedang Terpakai</option>
                    <option value="Disetujui" <?= $filterStatus === 'Disetujui' ? 'selected' : '' ?>>Disetujui</option>
                    <option value="Menunggu" <?= $filterStatus === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                </select>
                <small class="field-hint">Pilih status ketersediaan / peminjaman</small>
            </label>

            <div class="search-actions full">
                <button type="submit" class="btn-primary">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    Terapkan Pencarian
                </button>
                <a href="index.php?page=ketersediaan" class="btn-outline">✕ Reset Filter</a>
                <span class="live-status-indicator">⚡ Hasil pencarian otomatis diperbarui</span>
            </div>
        </form>
    </section>

    <!-- ==================== STATUS KETERSEDIAAN RUANGAN ==================== -->
    <section class="card" id="sectionKetersediaan">
        <div class="card-head">
            <div>
                <h2>Status Ketersediaan Ruangan</h2>
                <span class="muted">
                    Pengecekan: <b><?= e(format_hari_tanggal($filterTanggal)) ?></b>
                    <?= $filterWaktu !== '' ? '· Waktu: <b>' . e($filterWaktu) . '</b>' : '· (Semua Jam)' ?>
                </span>
            </div>
            <div class="avail-summary-pills">
                <span class="pill-stat pill-green" id="statBadgeKosong">🟢 <b><?= $jumlahKosong ?></b> Ruangan Available</span>
                <span class="pill-stat pill-red" id="statBadgeTerpakai">🔴 <b><?= $jumlahTerpakai ?></b> Terpakai</span>
            </div>
        </div>

        <div class="avail-filter-tabs">
            <span class="filter-label-inline">Tampilkan:</span>
            <button type="button" class="tab-pill active" data-filter="all" onclick="setRoomTab(this, 'all')">Semua Ruangan</button>
            <button type="button" class="tab-pill" data-filter="available" onclick="setRoomTab(this, 'available')">🟢 Hanya Available (<?= $jumlahKosong ?>)</button>
            <button type="button" class="tab-pill" data-filter="terpakai" onclick="setRoomTab(this, 'terpakai')">🔴 Terpakai (<?= $jumlahTerpakai ?>)</button>
        </div>

        <div class="room-list" id="roomContainer">
            <?php foreach ($ruanganPerKampus as $kampus => $list): ?>
                <div class="room-group" data-kampus="<?= e(strtolower($kampus)) ?>">
                    <h3><?= e($kampus) ?></h3>
                    <ul class="room-items-list">
                        <?php foreach ($list as $r): ?>
                            <?php
                            $dipakai = $terpakaiPadaFilter[$r['kode']] ?? null;
                            $statusItem = $dipakai ? 'terpakai' : 'kosong';
                            $statusKegiatan = $dipakai ? ($dipakai['activity'] ?: 'Peminjaman Ruangan') : '';
                            $statusPeminjaman = $dipakai ? $dipakai['status'] : '';
                            $waktuPemakaian = $dipakai ? ($dipakai['event_time'] ?: '-') : '';

                            $linkPinjam = 'index.php?page=pengajuan&tgl=' . urlencode($filterTanggal)
                                        . ($filterWaktu !== '' ? '&waktu=' . urlencode($filterWaktu) : '')
                                        . '&ruang=' . urlencode($r['nilai']);
                            ?>
                            <li class="room-item <?= $statusItem ?>"
                                data-kode="<?= e(strtolower($r['kode'])) ?>"
                                data-label="<?= e(strtolower($r['label'])) ?>"
                                data-kampus="<?= e(strtolower($kampus)) ?>"
                                data-status="<?= $statusItem ?>"
                                data-approval="<?= e(strtolower($statusPeminjaman)) ?>"
                                data-kegiatan="<?= e(strtolower($statusKegiatan)) ?>">
                                <div class="room-info-block">
                                    <span class="room-label"><?= e($r['label']) ?></span>
                                    <?php if ($dipakai): ?>
                                        <div class="room-booked-detail">
                                            <span class="badge-terpakai">🔴 Terpakai · <?= e($waktuPemakaian) ?></span>
                                            <span class="booked-activity">Kegiatan: <b><?= e($statusKegiatan) ?></b></span>
                                            <span class="booked-status-chip <?= e(strtolower($statusPeminjaman)) ?>"><?= e($statusPeminjaman) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <div class="room-avail-detail">
                                            <span class="badge-available">🟢 Available (Kosong)</span>
                                            <span class="avail-note">Bisa dipinjam pada hari &amp; jam ini</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="room-action-block">
                                    <?php if (!$dipakai): ?>
                                        <a href="<?= e($linkPinjam) ?>" class="btn-pinjam-sm" title="Ajukan peminjaman ruangan ini">
                                            Pinjam Ruangan ➜
                                        </a>
                                    <?php else: ?>
                                        <span class="btn-disabled-sm">Tidak Tersedia</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <div id="noRoomsFound" class="empty-state-box" style="display: none;">
            🔍 Tidak ada ruangan yang cocok dengan filter pencarian Anda.
        </div>
    </section>

    <!-- ==================== JADWAL PEMINJAMAN RUANGAN TERPAKAI ==================== -->
    <section class="card" id="sectionJadwal">
        <div class="card-head">
            <div>
                <h2>Jadwal Peminjaman Ruangan Terpakai</h2>
                <span class="muted">Daftar peminjaman ruangan yang diajukan dan disetujui</span>
            </div>
            <span class="muted" id="jadwalCount"><?= count($jadwalFiltered) ?> jadwal ditemukan</span>
        </div>

        <div class="table-wrap">
            <table class="table-ketersediaan" id="tabelJadwal">
                <thead>
                    <tr>
                        <th>Hari &amp; Tanggal</th>
                        <th>Ruangan</th>
                        <th>Waktu / Jam</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($jadwalFiltered)): ?>
                    <tr class="empty-row"><td colspan="5" class="empty">Tidak ada jadwal peminjaman ruangan yang cocok dengan filter pencarian.</td></tr>
                <?php endif; ?>

                <?php foreach ($jadwalFiltered as $j): ?>
                    <?php
                    $mulaiTgl = $j['mulai'];
                    $selesaiTgl = $j['selesai'];
                    $tglTeks = ($mulaiTgl === $selesaiTgl)
                        ? format_hari_tanggal($mulaiTgl)
                        : format_hari_tanggal($mulaiTgl) . ' s/d ' . format_hari_tanggal($selesaiTgl);

                    $isMatchTgl = ($mulaiTgl <= $filterTanggal && $selesaiTgl >= $filterTanggal);
                    ?>
                    <tr class="jadwal-row <?= $isMatchTgl ? 'row-highlight' : '' ?>"
                        data-mulai="<?= e($mulaiTgl) ?>"
                        data-selesai="<?= e($selesaiTgl) ?>"
                        data-room="<?= e(strtolower($j['room'])) ?>"
                        data-waktu="<?= e(strtolower($j['event_time'])) ?>"
                        data-kegiatan="<?= e(strtolower($j['activity'])) ?>"
                        data-status="<?= e(strtolower($j['status'])) ?>">
                        <td>
                            <b><?= e($tglTeks) ?></b>
                            <?php if ($isMatchTgl): ?>
                                <span class="tag-today">Hari Terpilih</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <b><?= e($j['room']) ?></b>
                        </td>
                        <td>
                            <span class="time-badge"><?= e($j['event_time'] ?: '-') ?></span>
                        </td>
                        <td>
                            <span class="activity-text"><?= e($j['activity'] ?: '-') ?></span>
                        </td>
                        <td>
                            <span class="status <?= e(strtolower($j['status'])) ?>"><?= e($j['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer class="avail-footer">
        <p>&copy; <?= date('Y') ?> Universitas Gunadarma — Portal Layanan Peminjaman Ruangan &amp; Merchandise</p>
    </footer>
</div>

<script>
var currentRoomTab = 'all';

function setRoomTab(el, tab) {
    document.querySelectorAll('.tab-pill').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    currentRoomTab = tab;
    onLiveFilter();
}

function onLiveFilter() {
    var keyword = (document.getElementById('filterKeyword').value || '').trim().toLowerCase();
    var status  = (document.getElementById('filterStatus').value || '').toLowerCase();
    var waktu   = (document.getElementById('filterWaktu').value || '').toLowerCase();
    var tgl     = document.getElementById('filterTanggal').value;

    // Perbarui label hari tanggal di bawah input tanggal
    if (tgl) {
        var d = new Date(tgl + 'T00:00:00');
        if (!isNaN(d.getTime())) {
            var hariArr = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            var bulanArr = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            var label = hariArr[d.getDay()] + ', ' + d.getDate() + ' ' + bulanArr[d.getMonth()] + ' ' + d.getFullYear();
            var elLabel = document.getElementById('labelHariTanggal');
            if (elLabel) elLabel.textContent = label;
        }
    }

    // 1. Filter item Ruangan (Available vs Terpakai)
    var roomItems = document.querySelectorAll('.room-item');
    var visibleRoomsCount = 0;
    var visibleAvailCount = 0;
    var visibleBookedCount = 0;

    roomItems.forEach(function (item) {
        var itemKode     = item.getAttribute('data-kode') || '';
        var itemLabel    = item.getAttribute('data-label') || '';
        var itemKampus   = item.getAttribute('data-kampus') || '';
        var itemStatus   = item.getAttribute('data-status') || ''; // 'kosong' atau 'terpakai'
        var itemApproval = item.getAttribute('data-approval') || ''; // 'menunggu' atau 'disetujui'
        var itemKegiatan = item.getAttribute('data-kegiatan') || '';

        var matchTab = true;
        if (currentRoomTab === 'available' && itemStatus !== 'kosong') matchTab = false;
        if (currentRoomTab === 'terpakai' && itemStatus !== 'terpakai') matchTab = false;

        var matchStatus = true;
        if (status === 'available' && itemStatus !== 'kosong') matchStatus = false;
        if (status === 'terpakai' && itemStatus !== 'terpakai') matchStatus = false;
        if (status === 'menunggu' && (itemStatus !== 'terpakai' || itemApproval !== 'menunggu')) matchStatus = false;
        if (status === 'disetujui' && (itemStatus !== 'terpakai' || itemApproval !== 'disetujui')) matchStatus = false;

        var matchKeyword = true;
        if (keyword !== '') {
            var fullText = itemKode + ' ' + itemLabel + ' ' + itemKampus + ' ' + itemKegiatan;
            if (fullText.indexOf(keyword) === -1) {
                matchKeyword = false;
            }
        }

        if (matchTab && matchStatus && matchKeyword) {
            item.style.display = 'flex';
            visibleRoomsCount++;
            if (itemStatus === 'kosong') visibleAvailCount++;
            if (itemStatus === 'terpakai') visibleBookedCount++;
        } else {
            item.style.display = 'none';
        }
    });

    // Sembunyikan grup kampus jika semua ruangannya tersembunyi
    document.querySelectorAll('.room-group').forEach(function (grp) {
        var visibleInGroup = grp.querySelectorAll('.room-item[style*="display: flex"]').length;
        grp.style.display = (visibleInGroup > 0 || visibleRoomsCount === 0) ? 'block' : 'none';
    });

    var noRoomsBox = document.getElementById('noRoomsFound');
    if (noRoomsBox) {
        noRoomsBox.style.display = visibleRoomsCount === 0 ? 'block' : 'none';
    }

    // 2. Filter Tabel Jadwal Terpakai
    var jadwalRows = document.querySelectorAll('.jadwal-row');
    var visibleJadwalCount = 0;

    jadwalRows.forEach(function (row) {
        var rRoom     = row.getAttribute('data-room') || '';
        var rWaktu    = row.getAttribute('data-waktu') || '';
        var rKegiatan = row.getAttribute('data-kegiatan') || '';
        var rStatus   = row.getAttribute('data-status') || '';

        var matchRowStatus = true;
        if (status === 'available') {
            matchRowStatus = false; // Jika user memilih filter Available saja, jadwal terpakai disembunyikan
        } else if (status === 'menunggu' && rStatus !== 'menunggu') {
            matchRowStatus = false;
        } else if (status === 'disetujui' && rStatus !== 'disetujui') {
            matchRowStatus = false;
        }

        var matchRowKeyword = true;
        if (keyword !== '') {
            var rowText = rRoom + ' ' + rWaktu + ' ' + rKegiatan + ' ' + rStatus;
            if (rowText.indexOf(keyword) === -1) {
                matchRowKeyword = false;
            }
        }

        var matchRowWaktu = true;
        if (waktu !== '' && rWaktu.indexOf(waktu) === -1) {
            matchRowWaktu = false;
        }

        if (matchRowStatus && matchRowKeyword && matchRowWaktu) {
            row.style.display = '';
            visibleJadwalCount++;
        } else {
            row.style.display = 'none';
        }
    });

    var jadwalCountEl = document.getElementById('jadwalCount');
    if (jadwalCountEl) {
        jadwalCountEl.textContent = visibleJadwalCount + ' jadwal ditemukan';
    }
}

// Inisialisasi saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function () {
    onLiveFilter();
});
</script>
</body>
</html>
