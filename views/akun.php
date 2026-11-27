<?php
/**
 * views/akun.php — KELOLA AKUN PENGGUNA (admin)
 *
 * Tambah akun (staff/admin), ubah, reset password, hapus.
 * Status realtime: dashboard admin & staff ikut ter-update.
 */
require __DIR__ . '/layout_header.php';
?>

<div data-realtime-box
     data-realtime-page="akun"
     data-realtime-url="api_realtime.php"
     data-realtime-base="index.php"
     data-realtime-poll="<?= (int) REALTIME_POLL_MS ?>"
     data-realtime-since="<?= e(realtime_signature()) ?>">

<section class="card">
    <div class="card-head">
        <div>
            <h2>Kelola Akun</h2>
            <p class="muted">Tambah, ubah, reset password, atau hapus akun staff &amp; administrator.</p>
        </div>
        <span class="muted"><?= count($daftarAkun) ?> akun</span>
    </div>

    <div class="table-wrap">
        <table class="table-manage">
            <thead>
                <tr>
                    <th>Akun</th>
                    <th>Email &amp; Unit</th>
                    <th>Peran</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($daftarAkun as $a): ?>
                <tr>
                    <td>
                        <b><?= e($a['name']) ?></b>
                        <small>ID #<?= (int) $a['id'] ?><?= $a['id'] == $user['id'] ? ' · (ini Anda)' : '' ?></small>
                    </td>
                    <td>
                        <b><?= e($a['email']) ?></b>
                        <small><?= e($a['unit'] ?: '-') ?></small>
                        <?php if (!empty($a['contact_email'])): ?>
                            <small class="email-line">✉️ <?= e($a['contact_email']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status <?= $a['role'] === 'admin' ? 'disetujui' : 'menunggu' ?>">
                            <?= e($a['role']) ?>
                        </span>
                    </td>
                    <td><?= e(!empty($a['created_at']) ? date('d/m/Y H:i', strtotime($a['created_at'])) : '-') ?></td>
                    <td>
                        <div class="verify-actions">
                            <button type="button" class="btn-sm approve"
                                    onclick="isiFormAkun(<?= (int) $a['id'] ?>)">Ubah</button>
                            <?php if ($a['id'] != $user['id']): ?>
                                <form method="post" class="inline-form"
                                      onsubmit="return confirm('Hapus akun <?= e(addslashes($a['name'])) ?> (<?= e($a['email']) ?>)? Tindakan ini tidak bisa dibatalkan.');">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete_account">
                                    <input type="hidden" name="user_id" value="<?= (int) $a['id'] ?>">
                                    <button class="btn-sm reject" type="submit">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card form-card" id="formAkun">
    <div class="card-head">
        <h2 id="judulFormAkun">Tambah Akun Baru</h2>
        <span class="muted">Password baru wajib diisi saat tambah akun.</span>
    </div>

    <form method="post" class="form-grid" id="formSimpanAkun">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create_account" id="aksiAkun">
        <input type="hidden" name="user_id" value="" id="idAkun">

        <label>
            <span>Nama Lengkap *</span>
            <input type="text" name="name" id="namaAkun" required placeholder="cth. Sutresnawati">
        </label>

        <label>
            <span>Email Login *</span>
            <input type="email" name="email" id="emailAkun" required placeholder="nama@staffgunadarma.co.id">
        </label>

        <label>
            <span>Peran *</span>
            <select name="role" id="peranAkun" required>
                <option value="staff">staff</option>
                <option value="admin">admin</option>
            </select>
        </label>

        <label>
            <span>Unit Kerja</span>
            <input type="text" name="unit" id="unitAkun" placeholder="cth. Fakultas Ilmu Komputer & TI">
        </label>

        <label class="full">
            <span id="labelPassword">Password * <small class="muted">(minimal 6 karakter)</small></span>
            <input type="password" name="password" id="passwordAkun"
                   placeholder="kosongkan = password lama tetap dipakai (mode ubah)">
        </label>

        <div class="full" style="display:flex;gap:10px;flex-wrap:wrap">
            <button type="submit" class="btn-primary" id="tombolSimpan">Buat Akun</button>
            <button type="button" class="btn-ruangan" id="tombolBatal" hidden>Batal / Tambah Baru</button>
        </div>
    </form>
</section>

</div><!-- /data-realtime-box -->

<script>
// daftar akun untuk mengisi form ubah (tanpa reload)
var DATA_AKUN = <?= json_encode($daftarAkun, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

function isiFormAkun(id) {
    var a = DATA_AKUN.find(function (x) { return +x.id === +id; });
    if (!a) return;

    document.getElementById('aksiAkun').value = 'update_account';
    document.getElementById('idAkun').value   = a.id;
    document.getElementById('namaAkun').value = a.name || '';
    document.getElementById('emailAkun').value = a.email || '';
    document.getElementById('peranAkun').value = a.role || 'staff';
    document.getElementById('unitAkun').value  = a.unit || '';
    document.getElementById('passwordAkun').value = '';
    document.getElementById('passwordAkun').required = false;

    document.getElementById('judulFormAkun').textContent = 'Ubah Akun #' + a.id + ' — ' + (a.name || '');
    document.getElementById('tombolSimpan').textContent = 'Simpan Perubahan';
    document.getElementById('labelPassword').innerHTML =
        'Password <span class="muted">(kosongkan = tidak diubah / isi = reset password)</span>';
    document.getElementById('tombolBatal').hidden = false;

    document.getElementById('formAkun').scrollIntoView({ behavior: 'smooth' });
}

document.getElementById('tombolBatal').addEventListener('click', function () {
    document.getElementById('formSimpanAkun').reset();
    document.getElementById('aksiAkun').value = 'create_account';
    document.getElementById('idAkun').value = '';
    document.getElementById('judulFormAkun').textContent = 'Tambah Akun Baru';
    document.getElementById('tombolSimpan').textContent = 'Buat Akun';
    document.getElementById('labelPassword').innerHTML =
        'Password * <small class="muted">(minimal 6 karakter)</small>';
    document.getElementById('passwordAkun').required = true;
    this.hidden = true;
});

// tambah akun: password wajib. ubah akun: opsional.
document.getElementById('passwordAkun').required = true;
</script>

<section class="card">
    <div class="card-head">
        <h2>Catatan Keamanan</h2>
    </div>
    <p class="note">
        • Email tidak boleh sama dengan akun lain.<br>
        • Mode <b>ubah</b>: kosongkan password kalau tidak ingin menggantinya;
        isi untuk mereset password akun tersebut.<br>
        • Akun Anda sendiri tidak bisa dihapus atau diturunkan perannya,
        dan administrator terakhir tidak bisa dihapus.
    </p>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
