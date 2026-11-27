<?php
/**
 * functions.php — logika bisnis: login, pengajuan, persetujuan, notifikasi email
 */

require_once __DIR__ . '/config.php';

// ============================================================
// AUTENTIKASI
// ============================================================
// PENCARIAN PENGGUNA (ADMIN & STAFF TERPISAH)
// ============================================================
function find_user_by_login(string $login): ?array
{
    // 1. Cek di tabel admins (khusus administrator)
    try {
        $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'admin' AS role, unit, created_at FROM admins WHERE email = ? OR name = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        if ($user) {
            $user['role'] = 'admin';
            return $user;
        }
    } catch (\Throwable $e) {}

    // 2. Cek di tabel staff (khusus staff)
    try {
        $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'staff' AS role, unit, created_at FROM staff WHERE email = ? OR name = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        if ($user) {
            $user['role'] = 'staff';
            return $user;
        }
    } catch (\Throwable $e) {}

    // 3. Fallback tabel users
    try {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? OR name = ? LIMIT 1');
        $stmt->execute([$login, $login]);
        return $stmt->fetch() ?: null;
    } catch (\Throwable $e) {
        return null;
    }
}

function do_login(string $login, string $password): array
{
    $login = trim($login);
    if (strcasecmp($login, 'Gunadarma@admin123') === 0) {
        $login = 'admin@gunadarma.ac.id';
    }

    $user = find_user_by_login($login);

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Email atau password salah.'];
    }

    session_regenerate_id(true);
    $_SESSION['user_id']   = (int) $user['id'];
    $_SESSION['user_role'] = $user['role'] ?? 'staff';

    return ['success' => true, 'user' => $user];
}

function do_logout(): void
{
    $_SESSION = [];
    session_destroy();
    redirect('index.php?page=login');
}

// ============================================================
// DATA RUANGAN & KETERSEDIAAN
// ============================================================

/**
 * Master data ruangan. Satu sumber untuk form pengajuan DAN halaman ketersediaan
 * supaya keduanya selalu sinkron.
 * Format: [kode => ['nama' => ..., 'kampus' => ..., 'label' => ..., 'nilai' => ...]]
 */
function daftar_ruangan(): array
{
    $data = [
        'J1' => [
            'kampus' => 'Kampus J1 Kalimalang',
            'ruang'  => [
                'J133'  => ['Perpustakaan',                        'Ruangan Perpustakaan'],
                'J1201' => ['Lab Fisika',                          'Ruangan laboratorium fisika'],
                'J1303' => ['Ruang Rapat',                         'Ruangan rapat Pertemuan'],
                'J1401' => ['Lab Komputer',                        'Ruangan laboratorium Komputer dan bahasa'],
                'J1501' => ['Sidang Skripsi',                      'Ruangan sidang Skripsi/Pi'],
            ],
        ],
        'J3' => [
            'kampus' => 'Kampus J3 Tambun',
            'ruang'  => [
                'J3301' => ['Dosen Piket',                         'Ruangan dosen piket'],
                'J3412' => ['Lab Komputer',                        'Ruangan Laboratorium komputer'],
            ],
        ],
        'J5' => [
            'kampus' => 'Kampus J5 Cakung',
            'ruang'  => [
                'J5301' => ['Lab Komputasi',                       'Ruangan laboratorium komputer dan komputasi'],
                'J5505' => ['Sidang Skripsi',                      'Ruangan Sidang skripsi/Pi'],
            ],
        ],
        'J6' => [
            'kampus' => 'Kampus J6 Cikunir',
            'ruang'  => [
                'J6101' => ['Aula Utama',                          'Ruangan Aula Utama pemeriksaan Kesehatan'],
                'J6201' => ['Lab Terintegrasi',                    'Ruangan laboratorium komputer dan terintegrasi'],
                'J6301' => ['Ruang Rapat Dosen',                   'Ruangan rapat dosen'],
                'J6401' => ['Ruang Ujian Mandiri',                 'Ruangan Ujian Mandiri'],
            ],
        ],
    ];

    $hasil = [];
    foreach ($data as $kodeKampus => $kampus) {
        foreach ($kampus['ruang'] as $kodeRuang => $info) {
            $nilai = $kampus['kampus'] . ', Nomer ruang ' . $kodeRuang . ', ' . $info[1];

            $hasil[] = [
                'kode'   => $kodeRuang,
                'kampus' => $kampus['kampus'],
                'label'  => $kodeRuang . ' — ' . $info[0],
                'nilai'  => $nilai,   // nilai yang disimpan di kolom room
            ];
        }
    }

    return $hasil;
}

/** Kelompokkan daftar ruangan per kampus: [kampus => [ruangan, ...]] */
function ruangan_per_kampus(): array
{
    $hasil = [];
    foreach (daftar_ruangan() as $r) {
        $hasil[$r['kampus']][] = $r;
    }
    return $hasil;
}

/** Ambil kode ruang (J1303) dari teks panjang kolom `room`. */
function kode_ruang_dari(?string $room): string
{
    if (!$room) {
        return '';
    }

    if (preg_match('/Nomer ruang\s+([A-Za-z0-9]+)/i', $room, $m)) {
        return strtoupper($m[1]);
    }

    if (preg_match('/\b(J\d{3,4})\b/i', $room, $m)) {
        return strtoupper($m[1]);
    }

    return '';
}

/** Ubah "08:00 - 12:00" / "Sepanjang Hari (08:00 - 17:00)" jadi menit. */
function rentang_menit(?string $waktu): array
{
    if ($waktu && preg_match('/(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})/', $waktu, $m)) {
        $mulai   = ((int) $m[1]) * 60 + (int) $m[2];
        $selesai = ((int) $m[3]) * 60 + (int) $m[4];

        if ($selesai <= $mulai) {
            $selesai = $mulai + 60;
        }

        return [$mulai, $selesai];
    }

    return [8 * 60, 17 * 60];   // default sepanjang hari kerja
}

/**
 * Jadwal pemakaian ruangan dalam rentang tanggal tertentu.
 * $dari / $sampai format Y-m-d.
 */
function jadwal_ruangan(string $dari, string $sampai): array
{
    $stmt = db()->prepare(
        "SELECT id, room, activity, event_time, status, start_date, end_date,
                COALESCE(start_date, event_date) AS mulai,
                COALESCE(end_date, event_date)   AS selesai
           FROM staff_requests
          WHERE type = 'Peminjaman Ruangan'
            AND status IN ('Menunggu','Disetujui')
            AND COALESCE(start_date, event_date) <= ?
            AND COALESCE(end_date, event_date)   >= ?
          ORDER BY mulai, event_time"
    );
    $stmt->execute([$sampai, $dari]);

    return $stmt->fetchAll();
}

/**
 * Ruangan yang BENTROK pada tanggal + jam tertentu.
 * Hasil: [kodeRuang => detail pengajuan]
 */
function ruangan_terpakai(string $tanggal, string $waktu, int $kecualiId = 0): array
{
    [$mulaiBaru, $selesaiBaru] = rentang_menit($waktu);

    $stmt = db()->prepare(
        "SELECT id, room, activity, event_time, status
           FROM staff_requests
          WHERE type = 'Peminjaman Ruangan'
            AND status IN ('Menunggu','Disetujui')
            AND id <> ?
            AND COALESCE(start_date, event_date) <= ?
            AND COALESCE(end_date, event_date)   >= ?"
    );
    $stmt->execute([$kecualiId, $tanggal, $tanggal]);

    $terpakai = [];

    foreach ($stmt->fetchAll() as $row) {
        [$m, $s] = rentang_menit($row['event_time']);

        // bentrok kalau jamnya bersinggungan
        if ($m < $selesaiBaru && $s > $mulaiBaru) {
            $kode = kode_ruang_dari($row['room']);
            if ($kode !== '') {
                $terpakai[$kode] = $row;
            }
        }
    }

    return $terpakai;
}

/** Daftar ruangan yang masih BEBAS untuk tanggal + jam tertentu. */
function ruangan_tersedia(string $tanggal, string $waktu, int $kecualiId = 0): array
{
    $terpakai = ruangan_terpakai($tanggal, $waktu, $kecualiId);

    return array_values(array_filter(
        daftar_ruangan(),
        fn ($r) => !isset($terpakai[$r['kode']])
    ));
}

// ============================================================
// PENGAMBILAN DATA
// ============================================================
function get_requests(?string $status = null): array
{
    $sql = 'SELECT r.*, COALESCE(r.unit, s.unit, u.unit) AS unit_kerja,
                   COALESCE(s.name, u.name, r.applicant) AS user_name,
                   COALESCE(a.name, rv.name, \'Administrator\') AS reviewer_name
              FROM staff_requests r
              LEFT JOIN staff s  ON s.id  = r.user_id
              LEFT JOIN admins a ON a.id = r.reviewed_by
              LEFT JOIN users u  ON u.id  = r.user_id
              LEFT JOIN users rv ON rv.id = r.reviewed_by';
    $params = [];

    if ($status !== null && $status !== '') {
        $sql .= ' WHERE r.status = ?';
        $params[] = $status;
    }

    $sql .= ' ORDER BY r.id DESC';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function get_stats(): array
{
    $row = db()->query(
        "SELECT
            COUNT(*) AS total,
            SUM(status = 'Menunggu') AS menunggu,
            SUM(status = 'Disetujui') AS disetujui,
            SUM(status = 'Ditolak') AS ditolak
         FROM staff_requests"
    )->fetch();

    return [
        'total'     => (int) ($row['total'] ?? 0),
        'menunggu'  => (int) ($row['menunggu'] ?? 0),
        'disetujui' => (int) ($row['disetujui'] ?? 0),
        'ditolak'   => (int) ($row['ditolak'] ?? 0),
    ];
}

function get_email_logs(int $limit = 30): array
{
    $stmt = db()->prepare('SELECT * FROM email_logs ORDER BY id DESC LIMIT ' . (int) $limit);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ============================================================
// BUAT PENGAJUAN BARU
// ============================================================
/**
 * Kolom users.contact_email (email pemohon yang diisi sendiri).
 * Dibuat otomatis kalau database belum punya kolomnya.
 */
function contact_email_available(): bool
{
    static $ada = null;

    if ($ada === null) {
        try {
            $q = db()->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS
                                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
            $q->execute(['users', 'contact_email']);
            $ada = ((int) $q->fetchColumn()) > 0;

            if (!$ada) {
                db()->exec('ALTER TABLE `users` ADD COLUMN `contact_email` varchar(255) DEFAULT NULL AFTER `email`');
                $ada = true;
            }
        } catch (Throwable $e) {
            $ada = false;
        }
    }

    return $ada;
}

function update_contact_email(int $userId, string $email, ?string $role = null): void
{
    $val = $email !== '' ? $email : null;
    try { db()->prepare('UPDATE admins SET contact_email = ? WHERE id = ?')->execute([$val, $userId]); } catch (\Throwable $e) {}
    try { db()->prepare('UPDATE staff SET contact_email = ? WHERE id = ?')->execute([$val, $userId]); } catch (\Throwable $e) {}
    try {
        if (contact_email_available()) {
            $stmt = db()->prepare('UPDATE users SET contact_email = ? WHERE id = ?');
            $stmt->execute([$val, $userId]);
        }
    } catch (\Throwable $e) {}
}

function create_request(array $input): array
{
    $user = current_user();
    if (!$user) {
        return ['success' => false, 'message' => 'Anda harus login terlebih dahulu.'];
    }

    // Email pemohon WAJIB diisi sendiri (tidak lagi otomatis dari akun login)
    $emailPemohon = trim($input['applicant_email'] ?? '');
    if ($emailPemohon === '') {
        return ['success' => false, 'message' => 'Email pemohon wajib diisi — notifikasi dikirim ke alamat itu.'];
    }
    if (!filter_var($emailPemohon, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Format email pemohon tidak valid.'];
    }

    // Simpan supaya otomatis terisi lagi pada pengajuan berikutnya
    update_contact_email((int) $user['id'], $emailPemohon);

    $type = $input['type'] ?? '';

    if ($type === 'Peminjaman Ruangan') {
        $activity = trim($input['activity'] ?? '');
        $room     = trim($input['room'] ?? '');

        if ($activity === '' || $room === '') {
            return ['success' => false, 'message' => 'Jenis kegiatan dan ruangan wajib diisi.'];
        }

        // Ruangan harus masih kosong pada tanggal & jam yang dipilih.
        // Ini pengaman terakhir kalau dua orang mengajukan hampir bersamaan.
        $tglCek   = trim($input['start_date'] ?? '') ?: date('Y-m-d');
        $waktuCek = $input['event_time'] ?? '08:00 - 12:00';
        $kodeCek  = kode_ruang_dari($room);
        $bentrok  = ruangan_terpakai($tglCek, $waktuCek);

        if ($kodeCek !== '' && isset($bentrok[$kodeCek])) {
            return ['success' => false,
                    'message' => 'Ruangan ' . $kodeCek . ' sudah terpakai pada tanggal & jam tersebut. '
                               . 'Silakan pilih ruangan lain atau ganti waktu.'];
        }

        $detail = $activity . ' · ' . $room;

        // Rentang tanggal kegiatan (tanggal_mulai s/d tanggal_selesai)
        $mulai   = trim($input['start_date'] ?? '');
        $selesai = trim($input['end_date'] ?? '');
        $mulai   = $mulai !== '' ? $mulai : ($input['event_date'] ?? date('Y-m-d'));
        $selesai = $selesai !== '' ? $selesai : $mulai;

        if (strtotime($selesai) < strtotime($mulai)) {
            return ['success' => false, 'message' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.'];
        }

        $stmt = db()->prepare(
            'INSERT INTO staff_requests
             (user_id, applicant, applicant_email, unit, type, detail, activity, room,
              event_date, start_date, end_date, event_time, purpose, participants, pic, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "Menunggu")'
        );
        $stmt->execute([
            $user['id'],
            $user['name'],
            $emailPemohon,
            $user['unit'] ?? null,
            $type,
            $detail,
            $activity,
            $room,
            $mulai,
            $mulai,
            $selesai,
            $input['event_time'] ?? '08:00 - 12:00',
            trim($input['purpose'] ?? '-'),
            (int) ($input['participants'] ?? 0),
            trim($input['pic'] ?? $user['name']),
        ]);
    } else {
        $baseItem = trim($input['merch_item'] ?? 'Goodie Bag Plakat');
        $qty      = (int) ($input['qty'] ?? 1);
        $unit     = trim($input['unit'] ?? ($user['unit'] ?? '-'));

        if ($qty < 1) {
            return ['success' => false, 'message' => 'Jumlah merchandise minimal 1.'];
        }

        $item = $baseItem;
        if (stripos($baseItem, 'Goodie Bag') !== false) {
            $contents = $input['goodie_contents'] ?? [];
            if (!empty($contents) && is_array($contents)) {
                $cleanContents = array_values(array_filter(array_map('trim', $contents)));
                if (!empty($cleanContents)) {
                    $allOptions = ['Plakat', 'Tumbler', 'Kaos', 'Lanyard', 'Topi', 'Jaket'];
                    if (count($cleanContents) === count($allOptions) && empty(array_diff($allOptions, $cleanContents))) {
                        $item = 'Goodie Bag Plakat (Lengkap: ' . implode(', ', $cleanContents) . ')';
                    } else {
                        $item = 'Goodie Bag Plakat (Isi: ' . implode(', ', $cleanContents) . ')';
                    }
                }
            }
            if (!empty($input['goodie_custom_note'])) {
                $customNote = trim($input['goodie_custom_note']);
                $item .= ' [' . $customNote . ']';
            }
        }

        if (mb_strlen($item) > 250) {
            $item = mb_substr($item, 0, 247) . '...';
        }

        $type   = 'Merchandise';
        $detail = $qty . ' ' . $item . ' · ' . $unit;
        if (mb_strlen($detail) > 250) {
            $detail = mb_substr($detail, 0, 247) . '...';
        }

        $stmt = db()->prepare(
            'INSERT INTO staff_requests
             (user_id, applicant, applicant_email, unit, type, detail, purpose, pic,
              merch_item, qty, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "Menunggu")'
        );
        $stmt->execute([
            $user['id'],
            $user['name'],
            $emailPemohon,
            $unit,
            $type,
            $detail,
            trim($input['purpose'] ?? '-'),
            trim($input['pic'] ?? $user['name']),
            $item,
            $qty,
        ]);
    }

    $id = (int) db()->lastInsertId();

    // Setiap pengajuan (jenis apa pun) langsung masuk ke admin
    mark_realtime($id);

    // Notifikasi "pengajuan diterima" HANYA ke email yang diisi pemohon
    $request = get_request($id);
    $recipients = array_values(array_filter([$request['applicant_email'] ?? '']));

    $mail = send_request_notification($request, 'created', null, $recipients);

    return [
        'success' => true,
        'message' => 'Pengajuan #' . $id . ' berhasil dikirim.',
        'id'      => $id,
        'mail'    => $mail,
    ];
}

function get_request(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT r.*, COALESCE(r.unit, s.unit, u.unit) AS unit_kerja,
                COALESCE(s.name, u.name, r.applicant) AS user_name,
                COALESCE(a.name, rv.name, \'Administrator\') AS reviewer_name
           FROM staff_requests r
           LEFT JOIN staff s  ON s.id  = r.user_id
           LEFT JOIN admins a ON a.id = r.reviewed_by
           LEFT JOIN users u  ON u.id  = r.user_id
           LEFT JOIN users rv ON rv.id = r.reviewed_by
          WHERE r.id = ? LIMIT 1'
    );
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function get_user(int $id): ?array
{
    // Cek di tabel admins
    try {
        $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'admin' AS role, unit, created_at FROM admins WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['role'] = 'admin';
            return $row;
        }
    } catch (\Throwable $e) {}

    // Cek di tabel staff
    try {
        $stmt = db()->prepare("SELECT id, name, email, contact_email, password, 'staff' AS role, unit, created_at FROM staff WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['role'] = 'staff';
            return $row;
        }
    } catch (\Throwable $e) {}

    // Fallback tabel users
    try {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    } catch (\Throwable $e) {
        return null;
    }
}

function get_admin_emails(): array
{
    $emails = [];
    try {
        $rows = db()->query("SELECT email FROM admins")->fetchAll();
        $emails = array_merge($emails, array_column($rows, 'email'));
    } catch (\Throwable $e) {}

    if (empty($emails)) {
        try {
            $rows = db()->query("SELECT email FROM users WHERE role = 'admin'")->fetchAll();
            $emails = array_merge($emails, array_column($rows, 'email'));
        } catch (\Throwable $e) {}
    }
    return array_values(array_unique(array_filter($emails)));
}

// ============================================================
// KELOLA AKUN (ADMIN)
// ============================================================

/** Daftar seluruh akun — hanya untuk administrator. */
function get_accounts(): array
{
    $list = [];
    try {
        $adminRows = db()->query("SELECT id, name, email, contact_email, 'admin' AS role, unit, created_at FROM admins ORDER BY id ASC")->fetchAll();
        $staffRows = db()->query("SELECT id, name, email, contact_email, 'staff' AS role, unit, created_at FROM staff ORDER BY id ASC")->fetchAll();
        $list = array_merge($adminRows ?: [], $staffRows ?: []);
    } catch (\Throwable $e) {}

    if (empty($list)) {
        try {
            $rows = db()->query(
                "SELECT id, name, email, contact_email, role, unit, created_at
                   FROM users
                  ORDER BY role = 'admin' DESC, id ASC"
            )->fetchAll();
            $list = $rows ?: [];
        } catch (\Throwable $e) {}
    }

    return $list;
}

/**
 * Buat akun baru (userId null) atau ubah akun yang sudah ada.
 * Mendukung tabel admins dan staff yang dipisah.
 */
function save_account(?int $userId, array $input): array
{
    if (!is_admin()) {
        return ['success' => false, 'message' => 'Hanya Administrator yang dapat mengelola akun.'];
    }

    $name  = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $role  = ($input['role'] ?? 'staff') === 'admin' ? 'admin' : 'staff';
    $unit  = trim($input['unit'] ?? '');
    $pass  = (string) ($input['password'] ?? '');

    if ($name === '') {
        return ['success' => false, 'message' => 'Nama wajib diisi.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Email login tidak valid.'];
    }

    // Cek duplikasi email di kedua tabel (admins dan staff)
    $stmtA = db()->prepare('SELECT id FROM admins WHERE email = ? LIMIT 1');
    $stmtA->execute([$email]);
    $pemilikA = $stmtA->fetch();

    $stmtS = db()->prepare('SELECT id FROM staff WHERE email = ? LIMIT 1');
    $stmtS->execute([$email]);
    $pemilikS = $stmtS->fetch();

    $targetTable = $role === 'admin' ? 'admins' : 'staff';

    // ---- BUAT AKUN BARU ----
    if ($userId === null || $userId <= 0) {
        if ($pemilikA || $pemilikS) {
            return ['success' => false, 'message' => 'Email sudah dipakai akun lain.'];
        }

        if (strlen($pass) < 6) {
            return ['success' => false, 'message' => 'Password akun baru minimal 6 karakter.'];
        }

        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = db()->prepare(
            "INSERT INTO {$targetTable} (name, email, contact_email, password, role, unit)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $email, $email, $hash, $role, $unit ?: null]);
        $newId = (int) db()->lastInsertId();

        // Sinkronkan ke tabel users jika ada
        try {
            $stmtU = db()->prepare('INSERT INTO users (id, name, email, contact_email, password, role, unit) VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), contact_email=VALUES(contact_email), password=VALUES(password), role=VALUES(role), unit=VALUES(unit)');
            $stmtU->execute([$newId, $name, $email, $email, $hash, $role, $unit ?: null]);
        } catch (\Throwable $e) {}

        mark_realtime($newId);
        return ['success' => true, 'message' => 'Akun "' . $name . '" (' . ucfirst($role) . ') berhasil dibuat. Password awal sudah aktif.'];
    }

    // ---- UBAH AKUN LAMA ----
    $currentUser = current_user();
    if ((int) $userId === (int) ($currentUser['id'] ?? 0) && $currentUser['role'] === 'admin' && $role !== 'admin') {
        return ['success' => false, 'message' => 'Akun Anda sendiri tidak boleh diturunkan ke staff.'];
    }

    $existing = get_user($userId);
    if (!$existing) {
        return ['success' => false, 'message' => 'Akun tidak ditemukan.'];
    }

    $oldRole  = $existing['role'] ?? 'staff';
    $oldTable = $oldRole === 'admin' ? 'admins' : 'staff';

    // Cek apakah email bentrok dengan akun lain
    if (($pemilikA && ($oldRole !== 'admin' || (int)$pemilikA['id'] !== (int)$userId)) ||
        ($pemilikS && ($oldRole !== 'staff' || (int)$pemilikS['id'] !== (int)$userId))) {
        return ['success' => false, 'message' => 'Email sudah dipakai akun lain.'];
    }

    if ($oldRole !== $role) {
        // Pindah tabel peran (admins <-> staff)
        $hash = $pass !== '' ? password_hash($pass, PASSWORD_BCRYPT) : $existing['password'];
        try { db()->prepare("DELETE FROM {$oldTable} WHERE id = ?")->execute([$userId]); } catch (\Throwable $e) {}
        $stmt = db()->prepare("INSERT INTO {$targetTable} (id, name, email, contact_email, password, role, unit) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $name, $email, $existing['contact_email'] ?? $email, $hash, $role, $unit ?: null]);
    } else {
        if ($pass !== '') {
            if (strlen($pass) < 6) {
                return ['success' => false, 'message' => 'Password baru minimal 6 karakter.'];
            }
            $stmt = db()->prepare("UPDATE {$targetTable} SET name = ?, email = ?, unit = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $email, $unit ?: null, password_hash($pass, PASSWORD_BCRYPT), $userId]);
        } else {
            $stmt = db()->prepare("UPDATE {$targetTable} SET name = ?, email = ?, unit = ? WHERE id = ?");
            $stmt->execute([$name, $email, $unit ?: null, $userId]);
        }
    }

    // Sinkronkan ke users jika tabel users ada
    try {
        $hashNow = $pass !== '' ? password_hash($pass, PASSWORD_BCRYPT) : ($existing['password'] ?? '');
        $stmtU = db()->prepare('UPDATE users SET name = ?, email = ?, role = ?, unit = ?' . ($pass !== '' ? ', password = ?' : '') . ' WHERE id = ?');
        if ($pass !== '') {
            $stmtU->execute([$name, $email, $role, $unit ?: null, $hashNow, $userId]);
        } else {
            $stmtU->execute([$name, $email, $role, $unit ?: null, $userId]);
        }
    } catch (\Throwable $e) {}

    mark_realtime($userId);
    return ['success' => true, 'message' => 'Akun "' . $name . '" berhasil diperbarui.'];
}

/** Hapus akun (tidak boleh menghapus diri sendiri). */
function delete_account(int $userId): array
{
    if (!is_admin()) {
        return ['success' => false, 'message' => 'Hanya Administrator yang dapat mengelola akun.'];
    }

    if ($userId <= 0) {
        return ['success' => false, 'message' => 'Akun tidak ditemukan.'];
    }

    $currentUser = current_user();
    if ($userId === (int) ($currentUser['id'] ?? 0)) {
        return ['success' => false, 'message' => 'Akun Anda sendiri tidak boleh dihapus.'];
    }

    $target = get_user($userId);
    if (!$target) {
        return ['success' => false, 'message' => 'Akun tidak ditemukan.'];
    }

    if (($target['role'] ?? '') === 'admin') {
        $jumlah = 0;
        try {
            $jumlah = (int) db()->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        } catch (\Throwable $e) {
            $jumlah = (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
        }
        if ($jumlah <= 1) {
            return ['success' => false, 'message' => 'Akun administrator terakhir tidak boleh dihapus.'];
        }
    }

    // Hapus dari tabel admins, staff, dan users
    try { db()->prepare('DELETE FROM admins WHERE id = ?')->execute([$userId]); } catch (\Throwable $e) {}
    try { db()->prepare('DELETE FROM staff WHERE id = ?')->execute([$userId]); } catch (\Throwable $e) {}
    try { db()->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]); } catch (\Throwable $e) {}

    mark_realtime();
    return ['success' => true, 'message' => 'Akun "' . ($target['name'] ?? $userId) . '" berhasil dihapus.'];
}

// ============================================================
// UBAH STATUS (ADMIN)
// ============================================================
function update_status(int $id, string $status, string $note): array
{
    if (!is_admin()) {
        return ['success' => false, 'message' => 'Hanya Administrator yang dapat mengubah status.'];
    }

    if (!in_array($status, ['Disetujui', 'Ditolak', 'Menunggu'], true)) {
        return ['success' => false, 'message' => 'Status tidak valid.'];
    }

    $request = get_request($id);
    if (!$request) {
        return ['success' => false, 'message' => 'Pengajuan tidak ditemukan.'];
    }

    $user = current_user();

    $stmt = db()->prepare(
        'UPDATE staff_requests
            SET status = ?, admin_note = ?, reviewed_by = ?, reviewed_at = NOW()
          WHERE id = ?'
    );
    $stmt->execute([$status, $note, $user['id'], $id]);

    // Tandai perubahan → dashboard admin & staff langsung ter-update (polling)
    mark_realtime($id);

    $request = get_request($id);

    $action = $status === 'Disetujui' ? 'approved' : ($status === 'Ditolak' ? 'rejected' : 'custom');
    $recipients = !empty($request['applicant_email'])
        ? [$request['applicant_email']]
        : DEFAULT_RECIPIENTS;

    $mail = send_request_notification($request, $action, $note, $recipients);

    return [
        'success' => true,
        'message' => 'Pengajuan #' . $id . ' berhasil diubah menjadi ' . $status . '.',
        'mail'    => $mail,
    ];
}

// ============================================================
// REALTIME (polling)
// ============================================================
function mark_realtime(?int $requestId = null): void
{
    $_SESSION['realtime_stamp'] = microtime(true);

    if ($requestId) {
        $_SESSION['realtime_request'] = $requestId;
    }

    try {
        $stmt = db()->prepare(
            'INSERT INTO app_events (request_id, actor_id, created_at)
             VALUES (?, ?, NOW())'
        );
        $stmt->execute([$requestId, $_SESSION['user_id'] ?? null]);
    } catch (Throwable $e) {
        // tabel app_events belum ada → realtime tetap jalan lewat database polling
    }
}

/**
 * Signature ringkas data untuk mendeteksi perubahan (dipakai endpoint realtime).
 */
function realtime_signature(): string
{
    $user = current_user();
    $row  = db()->query(
        "SELECT COUNT(*) AS total,
                MAX(updated_at) AS updated,
                SUM(status = 'Menunggu') AS menunggu,
                SUM(status = 'Disetujui') AS disetujui,
                SUM(status = 'Ditolak') AS ditolak
           FROM staff_requests"
    )->fetch();

    $signature = md5(json_encode([
        $row['total'] ?? 0,
        $row['updated'] ?? '',
        $row['menunggu'] ?? 0,
        $row['disetujui'] ?? 0,
        $row['ditolak'] ?? 0,
    ]));

    return $user ? $signature . '-' . $user['id'] : $signature;
}

// ============================================================
// NOTIFIKASI EMAIL
// ============================================================

/**
 * Template email hasil verifikasi admin (sesuai format yang diminta).
 * Placeholder: {{nama}}, {{jenis_pengajuan}}, {{tanggal_pengajuan}},
 * {{tanggal_mulai}}, {{tanggal_selesai}}, {{nama_approver}}, {{catatan}},
 * {{alasan_penolakan}}.
 */
function email_template(string $actionType): array
{
    if ($actionType === 'approved') {
        return [
            'subject' => 'Pengajuan Anda Disetujui',
            'body'    => "Yth. {{nama}},\n\n"
                       . "Pengajuan {{jenis_pengajuan}} Anda yang diajukan pada {{tanggal_pengajuan}} telah DISETUJUI.\n\n"
                       . "Detail:\n"
                       . "- No. pengajuan    : {{nomor_pengajuan}}\n"
                       . "- Jenis pengajuan  : {{jenis_pengajuan}}\n"
                       . "- Rincian kegiatan : {{rincian_kegiatan}}\n"
                       . "- Lokasi / ruangan : {{lokasi}}\n"
                       . "- Tanggal          : {{tanggal_mulai}} s/d {{tanggal_selesai}}\n"
                       . "- Waktu            : {{waktu_mulai}} s/d {{waktu_selesai}}\n"
                       . "- Unit kerja       : {{unit_kerja}}\n"
                       . "- Email pemohon    : {{email_pemohon}}\n"
                       . "- Disetujui oleh   : {{nama_approver}}\n"
                       . "- Catatan          : {{catatan}}\n\n"
                       . "Silakan cek detailnya di portal staff.\n\n"
                       . "Terima kasih.\n"
                       . "Portal Staff",
        ];
    }

    return [
        'subject' => 'Pengajuan Anda Ditolak',
        'body'    => "Yth. {{nama}},\n\n"
                   . "Mohon maaf, pengajuan {{jenis_pengajuan}} Anda yang diajukan pada {{tanggal_pengajuan}} DITOLAK.\n\n"
                   . "Detail:\n"
                   . "- No. pengajuan    : {{nomor_pengajuan}}\n"
                   . "- Jenis pengajuan  : {{jenis_pengajuan}}\n"
                   . "- Rincian kegiatan : {{rincian_kegiatan}}\n"
                   . "- Lokasi / ruangan : {{lokasi}}\n"
                   . "- Tanggal          : {{tanggal_mulai}} s/d {{tanggal_selesai}}\n"
                   . "- Waktu            : {{waktu_mulai}} s/d {{waktu_selesai}}\n"
                   . "- Unit kerja       : {{unit_kerja}}\n"
                   . "- Email pemohon    : {{email_pemohon}}\n"
                   . "- Ditolak oleh     : {{nama_approver}}\n"
                   . "- Alasan           : {{alasan_penolakan}}\n\n"
                   . "Anda dapat mengajukan kembali dengan melakukan perbaikan sesuai alasan di atas, "
                   . "atau menghubungi atasan untuk penjelasan lebih lanjut.\n\n"
                   . "Terima kasih.\n"
                   . "Portal Staff",
    ];
}

/** Isi semua placeholder {{...}} pada template. */
function render_template(string $template, array $vars): string
{
    $pairs = [];
    foreach ($vars as $key => $value) {
        $pairs['{{' . $key . '}}'] = (string) $value;
    }
    return strtr($template, $pairs);
}

/**
 * Susun daftar isian (placeholder) email dari data pengajuan.
 * Semua tanggal/jam memakai zona waktu aplikasi (Asia/Jakarta / WIB).
 */
function data_email_pengajuan(array $request): array
{
    $namaJenis = ($request['type'] ?? '') === 'Merchandise' ? 'Merchandise' : 'Peminjaman Ruangan';

    // Waktu pengajuan (WIB)
    $waktuPengajuan = $request['created_at'] ?? date('Y-m-d H:i:s');
    $tanggalPengajuan = format_tanggal($waktuPengajuan) . ' pukul ' . date('H:i', strtotime($waktuPengajuan)) . ' WIB';

    // Rentang tanggal kegiatan
    $mulai   = $request['start_date'] ?? ($request['event_date'] ?? null);
    $selesai = $request['end_date']   ?? ($request['event_date'] ?? null);

    if (!$mulai && !$selesai) {
        $mulai = $selesai = $waktuPengajuan;
    }

    // Jam kegiatan (kalau ada)
    $jamKegiatan = trim((string) ($request['event_time'] ?? ''));
    $waktuMulai  = $jamKegiatan;
    $waktuSelesai = '-';

    if ($jamKegiatan !== '' && preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/', $jamKegiatan, $m)) {
        $waktuMulai   = $m[1] . ' WIB';
        $waktuSelesai = $m[2] . ' WIB';
    }

    // Rincian khusus per jenis pengajuan
    if ($namaJenis === 'Merchandise') {
        $jumlah = (int) ($request['qty'] ?? 0);
        $item   = trim((string) ($request['merch_item'] ?? ''));

        if ($item === '' && !empty($request['detail'])) {
            // detail lama: "10 Tote Bag · Biro Administrasi Umum"
            // (pemisah lama bisa "·", "┬À", "|", atau "-")
            $detail = (string) $request['detail'];
            $pecah  = preg_split('/\s*(?:[·•|]|┬À|\s-\s)\s*/u', $detail);
            $item   = trim(preg_replace('/^\d+\s*/u', '', (string) ($pecah[0] ?? '')));
        }

        $rincian = $jumlah > 0
            ? $jumlah . ' ' . ($item !== '' ? $item : 'item')
            : ($item !== '' ? $item : '-');

        $lokasi = '-';
    } else {
        $rincian = trim((string) ($request['activity'] ?? '-'));
        $lokasi  = trim((string) ($request['room'] ?? '-'));
    }

    $approver = trim((string) ($request['reviewer_name'] ?? ''));
    if ($approver === '') {
        $approver = 'Administrator';
    }

    $catatan = trim((string) ($request['admin_note'] ?? ''));
    if ($catatan === '') {
        $catatan = '-';
    }

    // Bersihkan sisa karakter mojibake dari data lama ("┬À" → "-")
    $pembersih = ['┬À' => '-', 'Â' => '', 'â€“' => '-', 'â€™' => "'"];
    $rincian = strtr($rincian, $pembersih);
    $lokasi  = strtr($lokasi, $pembersih);
    $catatan = strtr($catatan, $pembersih);

    return [
        'nama'               => $request['applicant'] ?? 'Staff Gunadarma',
        'jenis_pengajuan'    => $namaJenis,
        'tanggal_pengajuan'  => $tanggalPengajuan,
        'tanggal_mulai'      => format_tanggal($mulai),
        'tanggal_selesai'    => format_tanggal($selesai),
        'waktu_mulai'        => $waktuMulai !== '' ? $waktuMulai : '-',
        'waktu_selesai'      => $waktuSelesai,
        'rincian_kegiatan'   => $rincian !== '' ? $rincian : '-',
        'lokasi'             => $lokasi !== '' ? $lokasi : '-',
        'catatan'            => $catatan,
        'alasan_penolakan'   => $catatan,
        'nama_approver'      => $approver,
        'nomor_pengajuan'    => '#' . ($request['id'] ?? '-'),
        'email_pemohon'      => $request['applicant_email'] ?? '-',
        'unit_kerja'         => $request['unit_kerja'] ?? ($request['unit'] ?? '-'),
        'waktu_sekarang'     => format_tanggal(date('Y-m-d')) . ' pukul ' . date('H:i') . ' WIB',
        'tahun'              => date('Y'),
    ];
}

function send_request_notification(array $request, string $actionType, ?string $customMessage, array $recipients): array
{
    // Semua isian email disusun dari data formulir pengajuan (tanggal/jam WIB)
    $isian     = data_email_pengajuan($request);
    $namaJenis = $isian['jenis_pengajuan'];

    // ---- Subjek & isi email ----
    if ($actionType === 'approved' || $actionType === 'rejected') {
        $tpl     = email_template($actionType);
        $subject = $tpl['subject'];

        // Semua placeholder {{...}} diambil dari data formulir pengajuan
        $isian = data_email_pengajuan($request);
        $body  = render_template($tpl['body'], $isian);
    } else {
        if ($actionType === 'created') {
            $subject = '[Menunggu Konfirmasi] Pengajuan ' . $namaJenis . ' Anda';
            $body = "Yth. {$isian['nama']},\n\n"
                  . "Pengajuan {$namaJenis} Anda telah berhasil diajukan dan sedang menunggu "
                  . "peninjauan dari Administrator.\n\n"
                  . "Detail:\n"
                  . "- Jenis pengajuan : {$namaJenis}\n"
                  . "- Tanggal         : {$isian['tanggal_mulai']} s/d {$isian['tanggal_selesai']}\n"
                  . "- Diajukan pada   : {$isian['tanggal_pengajuan']}\n"
                  . "- Status          : Menunggu Konfirmasi\n\n"
                  . "Anda akan menerima notifikasi email setelah pengajuan Anda diverifikasi admin.\n\n"
                  . "Terima kasih.\n"
                  . "Portal Staff";
        } else {
            $subject = '[Notifikasi] Pengajuan ' . $namaJenis . ' Anda';
            $body = "Yth. {$isian['nama']},\n\n"
                  . "Informasi terkini mengenai pengajuan {$namaJenis} #{$request['id']}:\n\n"
                  . "Detail:\n"
                  . "- Jenis pengajuan : {$namaJenis}\n"
                  . "- Tanggal         : {$isian['tanggal_mulai']} s/d {$isian['tanggal_selesai']}\n"
                  . "- Status          : " . ($request['status'] ?? '-') . "\n"
                  . "- Catatan         : {$isian['catatan']}\n\n"
                  . "Terima kasih.\n"
                  . "Portal Staff";
        }
    }

    $results = [];

    foreach (array_unique($recipients) as $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }

        [$status, $error] = send_mail($email, $subject, $body);

        $stmt = db()->prepare(
            'INSERT INTO email_logs
             (request_id, user_id, recipient_email, subject, message, status, error_message)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $request['id'] ?? null,
            $_SESSION['user_id'] ?? null,
            $email,
            $subject,
            $body,
            $status,
            $error,
        ]);

        $results[] = ['email' => $email, 'status' => $status, 'error' => $error];
    }

    return [
        'subject' => $subject,
        'body'    => $body,
        'details' => $results,
        'sent'    => count(array_filter($results, fn ($r) => $r['status'] === 'Terkirim')),
        'failed'  => count(array_filter($results, fn ($r) => $r['status'] === 'Gagal')),
    ];
}

/**
 * Kirim email lewat SMTP Gmail (TLS/SSL) — pengirim: SMTP_USER (Gmail asli).
 *
 * Hasil: [status, error]
 *   ['Terkirim', null]          → server Gmail menerima pesan
 *   ['Gagal', 'alasan jelas']   → gagal koneksi / login / ditolak
 */
function send_mail(string $to, string $subject, string $body): array
{
    if (!smtp_configured()) {
        return ['Gagal', 'SMTP Gmail belum dikonfigurasi. Isi SMTP_PASS dengan 16 huruf '
                       . 'App Password Gmail di config.php (pesan TIDAK terkirim).'];
    }

    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return ['Gagal', 'Alamat penerima tidak valid: ' . $to];
    }

    try {
        return smtp_send($to, $subject, $body);
    } catch (Throwable $e) {
        return ['Gagal', 'SMTP: ' . $e->getMessage()];
    }
}

/** True kalau App Password Gmail sudah diisi. */
function smtp_configured(): bool
{
    return SMTP_USER !== ''
        && SMTP_PASS !== ''
        && strpos(SMTP_PASS, 'ISI-16-HURUF') === false;
}

/**
 * Implementasi SMTP minimal (tanpa library), cukup untuk Gmail.
 * Mendukung SSL langsung (port 465) dan STARTTLS (port 587).
 */
/** Versi kode pengiriman email — dipakai untuk memastikan file sudah ter-upload. */
function mail_engine_version(): string
{
    return 'gmail-smtp-v6 (LOGIN dulu + diagnosa App Password)';
}

/**
 * Rapikan App Password: buang spasi/tanda hubung, ambil 16 huruf/angka.
 * Contoh "abcd efgh ijkl mnop" → "abcdefghijklmnop".
 */
function normalisasi_app_password(string $pass): string
{
    $bersih = preg_replace('/[^A-Za-z0-9]/', '', $pass);
    return $bersih !== '' ? $bersih : trim($pass);
}

/**
 * Periksa bentuk App Password & data login sebelum dikirim ke Gmail.
 * Hasil: null kalau wajar, atau teks peringatan.
 */
function smtp_cek_kredensial(): ?string
{
    $mentah = (string) SMTP_PASS;

    if ($mentah === '' || stripos($mentah, 'ISI-16-HURUF') !== false) {
        return 'SMTP_PASS belum diisi di config.php.';
    }

    if (trim($mentah) !== $mentah) {
        return 'SMTP_PASS mengandung spasi di awal/akhir. Hapus spasinya.';
    }

    if (strpos($mentah, '@') !== false) {
        return 'SMTP_PASS berisi tanda "@" — sepertinya yang diisi ALAMAT EMAIL, bukan App Password.';
    }

    $bersih = normalisasi_app_password($mentah);

    if (strlen($bersih) !== 16) {
        return 'App Password harus 16 huruf/angka, yang terbaca: ' . strlen($bersih)
             . ' karakter. Buat App Password baru di https://myaccount.google.com/apppasswords';
    }

    if (strpos(SMTP_USER, '@gmail.com') === false && strpos(SMTP_USER, '@googlemail.com') === false) {
        return 'SMTP_USER bukan alamat Gmail biasa. Untuk akun Workspace, App Password bisa '
             . 'dimatikan oleh admin sekolah/kantor — cek di https://myaccount.google.com/apppasswords';
    }

    return null;
}

/** Terjemahkan kode/respond SMTP menjadi pesan yang bisa ditindaklanjuti. */
function smtp_jelaskan(int $kode, string $resp): string
{
    $asli = trim(preg_replace('/\s+/', ' ', $resp));

    switch ($kode) {
        case 235:
            return 'SMTP: autentikasi berhasil.';
        case 334:
            return 'SMTP: server meminta kredensial tambahan — ' . $asli;
        case 421:
            return 'SMTP: server menutup sesi (421). Coba lagi beberapa saat. ' . $asli;
        case 454:
            return 'SMTP: autentikasi sementara ditolak (454) — biasanya karena login terlalu sering. '
                 . 'Tunggu beberapa menit lalu coba lagi, atau buat App Password baru. ' . $asli;
        case 530:
            return 'SMTP: autentikasi wajib (530). Pastikan App Password dipakai. ' . $asli;
        case 504:
            return 'SMTP: tipe autentikasi tidak dikenali (504). Server hanya menerima '
                 . 'LOGIN/XOAUTH2 — kode akan mencoba metode berikutnya. ' . $asli;
        case 534:
            return 'SMTP: Gmail menolak login aplikasi (534). Aktifkan 2-Step Verification lalu buat App Password. ' . $asli;
        case 535:
            $hint = 'SMTP: username/password ditolak Gmail (535). ';

            $diag = smtp_cek_kredensial();
            if ($diag !== null) {
                $hint .= 'CEK: ' . $diag . ' ';
            } else {
                $hint .= 'Format App Password = 16 huruf (sudah sesuai). ';
            }
            if (stripos($asli, 'Username and Password not accepted') !== false) {
                $hint .= 'Penyebab paling sering: yang diisi masih password Gmail biasa atau '
                       . 'App Password salah/kadaluarsa. Buat App Password baru di '
                       . 'https://myaccount.google.com/apppasswords (16 huruf, tanpa spasi). ';
            }
            return $hint . $asli;
        case 550:
        case 553:
            return 'SMTP: alamat pengirim/penerima ditolak (550/553). Periksa SMTP_USER. ' . $asli;
        case 552:
            return 'SMTP: pesan terlalu besar. ' . $asli;
        default:
            return 'SMTP: kode ' . $kode . ' — ' . $asli;
    }
}

/**
 * Buka satu sesi SMTP: connect + sambutan + EHLO (+ STARTTLS bila port 587).
 * Hasil: [$fp, $ehloTeks]
 */
function smtp_connect(): array
{
    $host   = SMTP_HOST;
    $port   = (int) SMTP_PORT;
    $secure = strtolower(SMTP_SECURE);

    $target = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $fp = @stream_socket_client($target, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);

    if (!$fp) {
        throw new RuntimeException("SMTP: tidak bisa terhubung ke {$host}:{$port} ({$errstr}). "
            . "Kalau ini hosting gratis, kemungkinan besar port SMTP diblokir.");
    }

    stream_set_timeout($fp, 20);

    $bacaBaris = function () use ($fp): array {
        $line = fgets($fp, 2048);
        if ($line === false) {
            return ['kode' => 0, 'teks' => 'koneksi tertutup / timeout saat menunggu balasan server'];
        }
        $kode   = (int) substr($line, 0, 3);
        $teks   = rtrim($line, "\r\n");
        $lanjut = isset($line[3]) && $line[3] === '-';
        while ($lanjut && ($next = fgets($fp, 2048)) !== false) {
            $teks  .= "\n" . rtrim($next, "\r\n");
            $lanjut = isset($next[3]) && $next[3] === '-';
        }
        return ['kode' => $kode, 'teks' => $teks];
    };

    $greet = $bacaBaris();
    if ($greet['kode'] !== 220) {
        @fclose($fp);
        throw new RuntimeException('SMTP: sambutan server tidak wajar — ' . $greet['teks']);
    }

    $namaHost = 'localhost';
    if (defined('APP_URL')) {
        $h = parse_url(APP_URL, PHP_URL_HOST);
        if ($h) {
            $namaHost = $h;
        }
    }

    fwrite($fp, 'EHLO ' . $namaHost . "\r\n");
    $ehloTeks = $bacaBaris()['teks'];

    if ($secure === 'tls') {
        if (stripos($ehloTeks, 'STARTTLS') === false) {
            @fclose($fp);
            throw new RuntimeException('SMTP: server tidak menawarkan STARTTLS.');
        }
        fwrite($fp, "STARTTLS\r\n");
        $bacaBaris();

        if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            @fclose($fp);
            throw new RuntimeException('SMTP: gagal memulai TLS.');
        }

        fwrite($fp, 'EHLO ' . $namaHost . "\r\n");
        $ehloTeks = $bacaBaris()['teks'];
    }

    return [$fp, $ehloTeks];
}

/**
 * Kirim satu email lewat SMTP Gmail.
 * Tiap percobaan autentikasi memakai koneksi baru, karena Gmail menutup
 * sesi setelah kredensial ditolak.
 */
function smtp_send(string $to, string $subject, string $body): array
{
    $pass    = normalisasi_app_password(SMTP_PASS);
    $lastErr = '';
    $percobaan = [];   // catat semua kegagalan supaya bisa ditampilkan

    // Gmail: PLAIN sering ditolak (504), LOGIN paling diterima.
    // Urutan: LOGIN -> PLAIN -> CRAM-MD5, masing-masing dengan koneksi baru.
    foreach (['LOGIN', 'PLAIN', 'CRAM-MD5'] as $metode) {
        // ---- koneksi baru untuk setiap percobaan ----
        try {
            [$fp, $ehlo] = smtp_connect();
        } catch (Throwable $e) {
            $percobaan[] = 'koneksi gagal: ' . $e->getMessage();
            continue;
        }

        $bacaSatu = function () use ($fp): array {
            $line = fgets($fp, 2048);
            if ($line === false) {
                return ['kode' => 0, 'teks' => 'koneksi tertutup / timeout'];
            }
            $kode   = (int) substr($line, 0, 3);
            $teks   = rtrim($line, "\r\n");
            $lanjut = isset($line[3]) && $line[3] === '-';
            while ($lanjut && ($next = fgets($fp, 2048)) !== false) {
                $teks  .= "\n" . rtrim($next, "\r\n");
                $lanjut = isset($next[3]) && $next[3] === '-';
            }
            return ['kode' => $kode, 'teks' => $teks];
        };

        // ---- autentikasi ----
        $r = ['kode' => 0, 'teks' => ''];

        try {
            if ($metode === 'LOGIN') {
                @fwrite($fp, "AUTH LOGIN\r\n");
                $r = $bacaSatu();

                if ($r['kode'] === 334) {
                    @fwrite($fp, base64_encode(SMTP_USER) . "\r\n");
                    $r = $bacaSatu();
                }
                if ($r['kode'] === 334) {
                    @fwrite($fp, base64_encode($pass) . "\r\n");
                    $r = $bacaSatu();
                }
            } elseif ($metode === 'PLAIN') {
                @fwrite($fp, "AUTH PLAIN " . base64_encode("\0" . SMTP_USER . "\0" . $pass) . "\r\n");
                $r = $bacaSatu();
            } else {
                @fwrite($fp, "AUTH CRAM-MD5\r\n");
                $r = $bacaSatu();

                if ($r['kode'] === 334) {
                    $challenge = base64_decode(substr($r['teks'], 4));
                    @fwrite($fp, base64_encode(SMTP_USER . ' ' . hash_hmac('md5', $challenge, $pass)) . "\r\n");
                    $r = $bacaSatu();
                }
            }
        } catch (Throwable $eAuth) {
            $percobaan[] = $metode . ': ' . $eAuth->getMessage();
            @fclose($fp);
            continue;
        }

        if ($r['kode'] !== 235) {
            $percobaan[] = $metode . ': ' . smtp_jelaskan($r['kode'], $r['teks']);
            $lastErr = smtp_jelaskan($r['kode'], $r['teks']);
            @fwrite($fp, "QUIT\r\n");
            @fclose($fp);
            continue;   // coba metode berikutnya
        }

        // ---- autentikasi berhasil → kirim pesan ----
        try {
            $kirim = function (string $cmd, string $harapan = '2') use ($fp, $bacaSatu): string {
                if (@fwrite($fp, $cmd . "\r\n") === false) {
                    throw new RuntimeException('SMTP: gagal mengirim perintah (koneksi terputus).');
                }
                $r = $bacaSatu();
                if ((int) ($r['kode'] / 100) !== (int) $harapan) {
                    throw new RuntimeException(smtp_jelaskan($r['kode'], $r['teks']));
                }
                return $r['teks'];
            };

            $kirim('MAIL FROM:<' . MAIL_FROM . '>', '2');
            $kirim('RCPT TO:<' . $to . '>', '2');
            $kirim('DATA', '3');

            $headers = [
                'Date: ' . date('D, d M Y H:i:s O'),
                'From: ' . mb_encode_mimeheader(MAIL_FROM_NAME, 'UTF-8') . ' <' . MAIL_FROM . '>',
                'To: <' . $to . '>',
                'Reply-To: ' . mb_encode_mimeheader(MAIL_REPLY_TO_NAME, 'UTF-8') . ' <' . MAIL_REPLY_TO . '>',
                'Subject: ' . mb_encode_mimeheader($subject, 'UTF-8'),
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: 8bit',
                'Message-ID: <' . bin2hex(random_bytes(8)) . '@' . substr(strrchr(SMTP_USER, '@'), 1) . '>',
            ];

            $payload = implode("\r\n", $headers) . "\r\n\r\n" . $body;
            $payload = preg_replace("/\r\n|\r|\n/", "\r\n", $payload);
            $payload = preg_replace('/^\./m', '..', $payload);   // dot-stuffing

            @fwrite($fp, $payload . "\r\n.\r\n");
            $akhir = $bacaSatu();

            if ($akhir['kode'] !== 250) {
                @fwrite($fp, "QUIT\r\n");
                @fclose($fp);
                return ['Gagal', 'SMTP: pesan ditolak — ' . $akhir['teks']];
            }

            @fwrite($fp, "QUIT\r\n");
            @fclose($fp);
            return ['Terkirim', null];
        } catch (Throwable $eKirim) {
            @fwrite($fp, "QUIT\r\n");
            @fclose($fp);
            return ['Gagal', $eKirim->getMessage()];
        }
    }

    // Semua metode gagal — ambil pesan yang paling relevan:
    // utamakan error yang BUKAN 504 (kredensial ditolak), kalau tidak ada pakai yang pertama.
    $pilih = '';
    foreach ($percobaan as $p) {
        if (strpos($p, '504') === false && strpos($p, 'tidak dikenali') === false) {
            $pilih = $p;
            break;
        }
    }
    if ($pilih === '') {
        $pilih = $percobaan[0] ?? '';
    }

    // tampilkan nama metodenya saja di depan, tanpa menumpuk pesan panjang
    if ($pilih !== '' && strpos($pilih, ':') !== false) {
        [$metodeGagal, $pesanGagal] = explode(':', $pilih, 2);
        $ringkas = trim($pesanGagal) . ' (metode ' . trim($metodeGagal) . ')';
    } else {
        $ringkas = $lastErr !== '' ? $lastErr : 'SMTP: autentikasi gagal tanpa keterangan dari server.';
    }

    return ['Gagal', $ringkas];
}

// ============================================================
// EXPORT CSV
// ============================================================
function export_csv(): void
{
    $rows = get_requests();
    $filename = 'laporan-pengajuan-' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    $out = fopen('php://output', 'w');

    // BOM agar Excel membaca UTF-8 dengan benar
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

    fputcsv($out, ['ID', 'Jenis', 'Detail', 'Pemohon', 'Email', 'Tanggal Kegiatan',
                   'Status', 'Tujuan', 'Catatan Admin', 'Dibuat Pada']);

    foreach ($rows as $r) {
        fputcsv($out, [
            '#' . $r['id'],
            $r['type'],
            $r['detail'],
            $r['applicant'],
            $r['applicant_email'] ?: '-',
            $r['event_date'] ? date('d/m/Y', strtotime($r['event_date'])) : '-',
            $r['status'],
            $r['purpose'] ?: '-',
            $r['admin_note'] ?: '-',
            $r['created_at'] ? date('d/m/Y H:i', strtotime($r['created_at'])) : '-',
        ]);
    }

    fclose($out);
    exit;
}

// ============================================================
// KALENDER (.ics) — undangan rapat untuk Google Calendar / Outlook
// ============================================================
function generate_ics(array $req): string
{
    $date = !empty($req['event_date']) ? $req['event_date'] : date('Y-m-d');

    $start = '09:00';
    $end   = '10:00';

    if (!empty($req['event_time'])
        && preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/', $req['event_time'], $m)) {
        $start = $m[1];
        $end   = $m[2];
    }

    // Waktu lokal Asia/Jakarta (UTC+7) → UTC untuk format iCalendar
    $tz  = new DateTimeZone(APP_TIMEZONE);
    $utc = new DateTimeZone('UTC');

    try {
        $startLocal = new DateTime($date . ' ' . $start, $tz);
        $endLocal   = new DateTime($date . ' ' . $end, $tz);
    } catch (Exception $e) {
        $startLocal = new DateTime('now', $tz);
        $endLocal   = (clone $startLocal)->modify('+1 hour');
    }

    if ($endLocal <= $startLocal) {
        $endLocal = (clone $startLocal)->modify('+1 hour');
    }

    $dtStart = (clone $startLocal)->setTimezone($utc)->format('Ymd\THis\Z');
    $dtEnd   = (clone $endLocal)->setTimezone($utc)->format('Ymd\THis\Z');
    $dtStamp = (new DateTime('now', $utc))->format('Ymd\THis\Z');

    $uid     = 'portalstaff-' . $req['id'] . '-' . time() . '@gunadarma.ac.id';
    $summary = ics_escape($req['activity'] ?: ($req['detail'] ?: 'Peminjaman Ruangan'));
    $location = ics_escape($req['room'] ?: 'Universitas Gunadarma');

    $desc = "Keperluan: " . ($req['purpose'] ?: '-') . "\n"
          . "Pemohon: " . ($req['applicant'] ?: '-') . "\n"
          . "Ruangan: " . ($req['room'] ?: '-') . "\n"
          . "Status: " . ($req['status'] ?: '-');
    $description = ics_escape($desc);

    $organizer = MAIL_REPLY_TO !== '' ? MAIL_REPLY_TO : MAIL_FROM;

    $ics  = "BEGIN:VCALENDAR\r\n";
    $ics .= "PRODID:-//Universitas Gunadarma//Portal Staff//ID\r\n";
    $ics .= "VERSION:2.0\r\n";
    $ics .= "CALSCALE:GREGORIAN\r\n";
    $ics .= "METHOD:REQUEST\r\n";
    $ics .= "BEGIN:VEVENT\r\n";
    $ics .= "UID:{$uid}\r\n";
    $ics .= "DTSTAMP:{$dtStamp}\r\n";
    $ics .= "ORGANIZER;CN=" . ics_escape(MAIL_FROM_NAME) . ":mailto:{$organizer}\r\n";
    $ics .= "DTSTART:{$dtStart}\r\n";
    $ics .= "DTEND:{$dtEnd}\r\n";
    $ics .= "SUMMARY:{$summary}\r\n";
    $ics .= "DESCRIPTION:{$description}\r\n";
    $ics .= "LOCATION:{$location}\r\n";
    $ics .= "STATUS:CONFIRMED\r\n";
    $ics .= "SEQUENCE:0\r\n";
    $ics .= "TRANSP:OPAQUE\r\n";
    $ics .= "END:VEVENT\r\n";
    $ics .= "END:VCALENDAR\r\n";

    return $ics;
}

function ics_escape(string $str): string
{
    $str = str_replace('\\', '\\\\', $str);
    $str = str_replace(';', '\;', $str);
    $str = str_replace(',', '\,', $str);
    $str = str_replace("\r", '', $str);
    $str = str_replace("\n", '\n', $str);
    return $str;
}
