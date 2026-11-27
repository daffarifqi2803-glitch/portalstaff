<?php
/**
 * views/pengaturan.php — profil, ganti password, status SMTP
 */
require __DIR__ . '/layout_header.php';
?>

<section class="card settings-card">
    <div class="card-head">
        <h2>Profil Akun</h2>
    </div>

    <div class="profile-block">
        <div class="avatar large"><?= e(strtoupper(substr($user['name'], 0, 2))) ?></div>
        <div>
            <b><?= e($user['name']) ?></b>
            <span><?= e($user['email']) ?></span>
            <span><?= e($user['unit'] ?? '-') ?> · <?= e($user['role'] === 'admin' ? 'Administrator' : 'Staff') ?></span>
        </div>
    </div>

    <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="update_profile">

        <label>
            <span>Nama Lengkap</span>
            <input type="text" name="name" value="<?= e($user['name']) ?>" required>
        </label>

        <label>
            <span>Unit Kerja</span>
            <input type="text" name="unit" value="<?= e($user['unit'] ?? '') ?>">
        </label>

        <label class="full">
            <span>Email Pemohon (dipakai saat mengajukan) *</span>
            <input type="email" name="contact_email"
                   value="<?= e($user['contact_email'] ?? '') ?>"
                   placeholder="nama@gmail.com" autocomplete="email" required>
            <small class="field-hint">Isi email aktif Anda. Nilai ini otomatis muncul di formulir pengajuan.</small>
        </label>

        <div class="full">
            <button class="btn-primary" type="submit">Simpan Profil</button>
        </div>
    </form>
</section>

<section class="card settings-card">
    <div class="card-head">
        <h2>Ganti Password</h2>
    </div>

    <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="change_password">

        <label>
            <span>Password Lama *</span>
            <input type="password" name="old_password" required autocomplete="current-password">
        </label>

        <label>
            <span>Password Baru * (min. 6 karakter)</span>
            <input type="password" name="new_password" minlength="6" required autocomplete="new-password">
        </label>

        <label class="full">
            <span>Ulangi Password Baru *</span>
            <input type="password" name="confirm_password" minlength="6" required autocomplete="new-password">
        </label>

        <div class="full">
            <button class="btn-primary" type="submit">Ganti Password</button>
        </div>
    </form>
</section>

<section class="card settings-card">
    <div class="card-head">
        <h2>Status Pengiriman Email</h2>
    </div>

    <p class="note">
        Email notifikasi dikirim lewat <b>SMTP Gmail</b> (pengirim <b><?= e(SMTP_USER) ?></b>)
        dan <b>hanya ke email pemohon</b>
        yang Anda isi sendiri di formulir pengajuan. Jika alamat salah, pemohon tidak menerima
        notifikasi tetapi data pengajuan tetap tersimpan di sistem.
        Status tiap kiriman bisa dilihat di menu <a href="index.php?page=email_log">Log Email</a>.
    </p>
</section>

<?php require __DIR__ . '/layout_footer.php'; ?>
