<?php
/**
 * views/pengajuan.php — form Peminjaman Ruangan
 *
 * Daftar ruangan di sini SINKRON dengan halaman Ketersediaan Ruangan:
 * ruangan yang sudah dipakai (Menunggu/Disetujui) pada tanggal & jam yang
 * dipilih otomatis TIDAK muncul, jadi pemohon hanya bisa memilih yang kosong.
 */
require __DIR__ . '/layout_header.php';

$tglAwal   = $_GET['tgl'] ?? date('Y-m-d');
$waktuAwal = $_GET['waktu'] ?? '08:00 - 12:00';

$terpakaiAwal = ruangan_terpakai($tglAwal, $waktuAwal);
$bebasAwal    = ruangan_tersedia($tglAwal, $waktuAwal);

// data untuk JavaScript (sinkronisasi saat tanggal/jam diganti)
$ruanganJs = [];
foreach (ruangan_per_kampus() as $kampus => $list) {
    foreach ($list as $r) {
        $ruanganJs[] = ['kode' => $r['kode'], 'kampus' => $kampus, 'label' => $r['label'], 'nilai' => $r['nilai']];
    }
}

$jadwalJs = [];
foreach (jadwal_ruangan(date('Y-m-d'), date('Y-m-d', strtotime('+90 days'))) as $j) {
    $jadwalJs[] = [
        'kode'    => kode_ruang_dari($j['room']),
        'mulai'   => $j['mulai'],
        'selesai' => $j['selesai'],
        'waktu'   => $j['event_time'],
        'status'  => $j['status'],
    ];
}
?>

<section class="card form-card">
    <div class="card-head">
        <h2>Peminjaman Ruangan</h2>
        <span class="muted">Ruangan yang sudah terpakai otomatis tidak muncul di daftar</span>
    </div>

    <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create_request">
        <input type="hidden" name="type" value="Peminjaman Ruangan">

        <label>
            <span>Jenis Kegiatan *</span>
            <input type="text" name="activity" placeholder="Ketik jenis kegiatan, mis. Sidang Skripsi, Rapat koordinasi..." required>
        </label>

        <label>
            <span>Ruangan *</span>
            <select name="room" id="pilihRuangan" required>
                <?php if (empty($bebasAwal)): ?>
                    <option value="">— Tidak ada ruangan kosong pada tanggal &amp; jam ini —</option>
                <?php else: ?>
                    <?php foreach (ruangan_per_kampus() as $kampus => $list): ?>
                        <?php
                        $bebasKampus = array_values(array_filter($list, fn ($r) => !isset($terpakaiAwal[$r['kode']])));
                        if (empty($bebasKampus)) {
                            continue;
                        }
                        ?>
                        <optgroup label="<?= e($kampus) ?>">
                            <?php foreach ($bebasKampus as $r): ?>
                                <option value="<?= e($r['nilai']) ?>"><?= e($r['label']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <small class="field-hint" id="infoRuangan">
                <?php if ($terpakaiAwal): ?>
                    Tidak tersedia (sudah terpakai):
                    <?= e(implode(', ', array_keys($terpakaiAwal))) ?>
                <?php else: ?>
                    Semua ruangan kosong pada tanggal &amp; jam ini.
                <?php endif; ?>
            </small>
        </label>

        <label>
            <span>Tanggal Mulai *</span>
            <input type="date" name="start_date" id="tglMulai" value="<?= e($tglAwal) ?>" required>
        </label>

        <label>
            <span>Tanggal Selesai *</span>
            <input type="date" name="end_date" id="tglSelesai" value="<?= e($tglAwal) ?>" required>
        </label>

        <label>
            <span>Waktu *</span>
            <select name="event_time" id="pilihWaktu" required>
                <option value="08:00 - 12:00">08:00 - 12:00</option>
                <option value="13:00 - 16:00">13:00 - 16:00</option>
                <option value="16:00 - 19:00">16:00 - 19:00</option>
                <option value="Sepanjang Hari (08:00 - 17:00)">Sepanjang Hari (08:00 - 17:00)</option>
            </select>
        </label>

        <label>
            <span>Jumlah Peserta</span>
            <input type="number" name="participants" min="1" value="25">
        </label>

        <label>
            <span>Penanggung Jawab</span>
            <input type="text" name="pic" value="<?= e($user['name']) ?>">
        </label>

        <label class="full">
            <span>Email Pemohon (notifikasi dikirim ke alamat ini) *</span>
            <input type="email" name="applicant_email"
                   value="<?= e($user['contact_email'] ?? '') ?>"
                   placeholder="tulis email aktif Anda, mis. nama@gmail.com"
                   autocomplete="email" required>
            <small class="field-hint">Ketik email yang benar-benar Anda gunakan — hasil persetujuan / penolakan dikirim ke alamat ini.</small>
        </label>

        <label class="full">
            <span>Tujuan Kegiatan &amp; Deskripsi *</span>
            <textarea name="purpose" rows="3" placeholder="Jelaskan tujuan kegiatan secara lengkap..." required></textarea>
        </label>

        <div class="full">
            <button type="submit" class="btn-primary">Kirim Permohonan</button>
        </div>
    </form>
</section>

<script>
// ---- Sinkronisasi ruangan dengan halaman Ketersediaan ----
(function () {
    var RUANGAN = <?= json_encode($ruanganJs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    var JADWAL  = <?= json_encode($jadwalJs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

    var elRuangan = document.getElementById('pilihRuangan');
    var elInfo    = document.getElementById('infoRuangan');
    var elMulai   = document.getElementById('tglMulai');
    var elSelesai = document.getElementById('tglSelesai');
    var elWaktu   = document.getElementById('pilihWaktu');

    function menit(teks) {
        var m = /(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})/.exec(teks || '');
        if (!m) { return [480, 1020]; }
        var a = parseInt(m[1], 10) * 60 + parseInt(m[2], 10);
        var b = parseInt(m[3], 10) * 60 + parseInt(m[4], 10);
        return [a, b <= a ? a + 60 : b];
    }

    function tanggalCocok(tgl, mulai, selesai) {
        if (!tgl) { return false; }
        if (mulai && tgl < mulai) { return false; }
        if (selesai && tgl > selesai) { return false; }
        return true;
    }

    function perbarui() {
        var tgl  = elMulai.value || '';
        var jam  = elWaktu.value || '';
        var w    = menit(jam);
        var terpakai = {};

        JADWAL.forEach(function (j) {
            if (!j.kode) { return; }
            // cek setiap tanggal dalam rentang (cukup bandingkan rentang)
            if (!tanggalCocok(tgl, j.mulai, j.selesai)) { return; }

            var jw = menit(j.waktu);
            if (jw[0] < w[1] && jw[1] > w[0]) {
                terpakai[j.kode] = true;
            }
        });

        var nilaiLama = elRuangan.value;
        elRuangan.innerHTML = '';

        var jumlah = 0;
        var grup = {};

        RUANGAN.forEach(function (r) {
            if (terpakai[r.kode]) { return; }
            (grup[r.kampus] = grup[r.kampus] || []).push(r);
            jumlah++;
        });

        if (jumlah === 0) {
            var opt0 = document.createElement('option');
            opt0.value = '';
            opt0.textContent = '— Tidak ada ruangan kosong pada tanggal & jam ini —';
            elRuangan.appendChild(opt0);
            elRuangan.required = false;
        } else {
            elRuangan.required = true;
            Object.keys(grup).forEach(function (kampus) {
                var og = document.createElement('optgroup');
                og.label = kampus;

                grup[kampus].forEach(function (r) {
                    var o = document.createElement('option');
                    o.value = r.nilai;
                    o.textContent = r.label;
                    if (r.nilai === nilaiLama) { o.selected = true; }
                    og.appendChild(o);
                });

                elRuangan.appendChild(og);
            });
        }

        var dipakai = Object.keys(terpakai);
        elInfo.textContent = dipakai.length
            ? 'Tidak tersedia (sudah terpakai): ' + dipakai.join(', ')
            : 'Semua ruangan kosong pada tanggal & jam ini.';
    }

    [elMulai, elWaktu].forEach(function (el) {
        if (el) { el.addEventListener('change', perbarui); }
    });

    if (elMulai && elSelesai) {
        elMulai.addEventListener('change', function () {
            if (elSelesai.value < elMulai.value) {
                elSelesai.value = elMulai.value;
            }
        });
    }
})();
</script>

<?php require __DIR__ . '/layout_footer.php'; ?>
