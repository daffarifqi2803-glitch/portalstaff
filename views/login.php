<?php
/**
 * views/login.php — halaman login (Staff / Administrator)
 */
$flashes = take_flashes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — <?= e(APP_NAME) ?></title>
    <link rel="icon" href="css/logo-gunadarma.jpg" type="image/jpeg">
    <link rel="stylesheet" href="css/style.css">
    
</head>
<body class="login-body">

<div class="login-wrap">

    <!-- Panel kiri (visual) -->
    <div class="login-visual">
        <div class="brand-row">
            <img src="css/logo-gunadarma.jpg" alt="Logo">
            <div>
                <span>UNIVERSITAS</span>
                <b>GUNADARMA</b>
            </div>
        </div>

        <div class="visual-copy">
            <p class="eyebrow">PORTAL STAFF TERPADU</p>
            <h1>Satu portal untuk<br>kebutuhan staff<br>Gunadarma.</h1>
            <p>Akses peminjaman ruangan, permohonan merchandise, dan pantau
               setiap pengajuan dalam satu tempat.</p>
        </div>

        <small>Universitas Gunadarma &middot; <?= date('Y') ?></small>
    </div>

    <!-- Panel kanan (form) -->
    <div class="login-panel">
        <form class="login-card" method="post" action="index.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="login">

            <div class="login-brand">
                <img src="css/logo-gunadarma.jpg" alt="Universitas Gunadarma">
                <h2>UG Space</h2>
                <p>Masuk ke akun Anda</p>
            </div>

            <?php foreach ($flashes as $f): ?>
                <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
            <?php endforeach; ?>

            <label>
                <span>Email atau ID login</span>
                <input type="text" name="login_id" id="loginId"
                       placeholder="contoh: admin@gunadarma.ac.id"
                       required autocomplete="username" autofocus>
            </label>

            <label>
                <span>Password</span>
                <div class="password-wrap">
                    <input type="password" name="password" id="loginPassword"
                           placeholder="••••••••••••" required autocomplete="current-password">
                    <button type="button" class="eye-btn" onclick="togglePassword()" aria-label="Tampilkan password">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </label>

            <button type="submit" class="btn-masuk">Masuk</button>

            <a href="index.php?page=ketersediaan" class="btn-ruangan">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/>
                </svg>
                Lihat Ketersediaan Ruangan
            </a>
        </form>
    </div>

</div>

<script>
function togglePassword() {
    var inp = document.getElementById('loginPassword');
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
