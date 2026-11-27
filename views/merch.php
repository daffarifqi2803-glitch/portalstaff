<?php
/**
 * views/merch.php — form permintaan Merchandise
 */
require __DIR__ . '/layout_header.php';
?>

<section class="card form-card">
    <div class="card-head">
        <h2>Permintaan Merchandise</h2>
        <span class="muted">Pilih jenis merchandise lalu isi jumlahnya</span>
    </div>

    <form method="post" class="form-grid" id="formMerch" onsubmit="return validateMerchForm(this)">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create_request">
        <input type="hidden" name="type" value="Merchandise">

        <div class="full">
            <label for="merchSelect">
                <span class="field-label">Jenis Merchandise *</span>
                <select name="merch_item" id="merchSelect" required onchange="handleMerchChange(this.value)">
                    <option value="Goodie Bag Plakat" selected>Goodie Bag Plakat</option>
                    <option value="Jaket">Jaket</option>
                    <option value="Tumbler">Tumbler</option>
                    <option value="Kaos">Kaos</option>
                    <option value="Lanyard">Lanyard</option>
                    <option value="Topi">Topi</option>
                </select>
            </label>
            <small class="field-hint" id="merchHint">Dalam satu Goodie Bag Plakat, isinya bisa paket lengkap atau dipilih acak/custom sesuai kebutuhan.</small>

            <!-- Panel Isi Goodie Bag Plakat -->
            <div id="goodieBagPanel" class="goodie-box">
                <div class="goodie-header">
                    <div>
                        <strong class="goodie-title">🎁 Kelengkapan Isi Goodie Bag Plakat</strong>
                        <div class="goodie-sub">Pilih item apa saja yang dimasukkan ke dalam Goodie Bag Plakat:</div>
                    </div>
                    <div class="goodie-actions">
                        <button type="button" class="goodie-btn active" id="btnLengkap" onclick="pilihSemuaGoodie()">✓ Paket Lengkap</button>
                        <button type="button" class="goodie-btn" id="btnAcak" onclick="pilihAcakGoodie()">🎲 Acak / Random</button>
                        <button type="button" class="goodie-btn" id="btnReset" onclick="resetGoodie()">✕ Kosongkan</button>
                    </div>
                </div>

                <div class="goodie-items-grid">
                    <?php
                    $goodieItems = ['Plakat', 'Tumbler', 'Kaos', 'Lanyard', 'Topi', 'Jaket'];
                    foreach ($goodieItems as $gItem):
                    ?>
                    <label class="goodie-checkbox-label checked" id="lbl_<?= e($gItem) ?>">
                        <input type="checkbox" name="goodie_contents[]" value="<?= e($gItem) ?>" class="goodie-item-cb" checked onchange="onGoodieItemChange(this)">
                        <span><?= e($gItem) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>

                <div class="goodie-custom-note-wrap">
                    <label>
                        <span style="font-size: 11.5px; font-weight: 600; color: #5a5266;">Catatan Tambahan Isi Goodie Bag (opsional):</span>
                        <input type="text" name="goodie_custom_note" placeholder="Contoh: Ditambah buku notes / pulpen, atau variasi ukuran..." style="font-size: 12px; padding: 7px 10px;">
                    </label>
                </div>

                <div class="goodie-summary" id="goodieSummary">
                    <span>✓ <b>Paket Lengkap</b> (6 dari 6 item terpilih)</span>
                </div>
            </div>
        </div>

        <label>
            <span>Jumlah *</span>
            <input type="number" name="qty" min="1" value="10" required>
        </label>

        <label>
            <span>Unit Kerja</span>
            <input type="text" name="unit" value="<?= e($user['unit'] ?? 'Bagian Tata Usaha') ?>">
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
            <span>Keperluan *</span>
            <textarea name="purpose" rows="3" placeholder="Jelaskan keperluan penggunaan merchandise..." required></textarea>
        </label>

        <div class="full">
            <button type="submit" class="btn-primary">Kirim Permohonan</button>
        </div>
    </form>
</section>

<script>
function handleMerchChange(val) {
    const panel = document.getElementById('goodieBagPanel');
    const hint = document.getElementById('merchHint');
    if (val === 'Goodie Bag Plakat') {
        panel.style.display = 'block';
        hint.textContent = 'Dalam satu Goodie Bag Plakat, isinya bisa paket lengkap atau dipilih acak/custom sesuai kebutuhan.';
    } else {
        panel.style.display = 'none';
        hint.textContent = 'Permohonan item satuan: ' + val + '. Silakan tentukan jumlah yang diperlukan.';
    }
}

function onGoodieItemChange(cb) {
    const lbl = cb.closest('.goodie-checkbox-label');
    if (cb.checked) {
        lbl.classList.add('checked');
    } else {
        lbl.classList.remove('checked');
    }
    updateGoodieSummary();
}

function updateGoodieSummary() {
    const cbs = Array.from(document.querySelectorAll('.goodie-item-cb'));
    const checked = cbs.filter(c => c.checked);
    const summary = document.getElementById('goodieSummary');
    const btnLengkap = document.getElementById('btnLengkap');

    if (checked.length === cbs.length) {
        summary.innerHTML = '<span style="color:#299167;">✓ <b>Paket Lengkap</b> (Semua ' + cbs.length + ' item terpilih)</span>';
        btnLengkap.classList.add('active');
    } else if (checked.length === 0) {
        summary.innerHTML = '<span style="color:#bd3f51;">⚠️ Belum ada isi item yang dipilih untuk goodie bag.</span>';
        btnLengkap.classList.remove('active');
    } else {
        const names = checked.map(c => c.value).join(', ');
        summary.innerHTML = '<span style="color:var(--purple-dark);">✓ <b>' + checked.length + ' item terpilih:</b> ' + names + '</span>';
        btnLengkap.classList.remove('active');
    }
}

function pilihSemuaGoodie() {
    document.querySelectorAll('.goodie-item-cb').forEach(cb => {
        cb.checked = true;
        cb.closest('.goodie-checkbox-label').classList.add('checked');
    });
    updateGoodieSummary();
}

function resetGoodie() {
    document.querySelectorAll('.goodie-item-cb').forEach(cb => {
        cb.checked = false;
        cb.closest('.goodie-checkbox-label').classList.remove('checked');
    });
    updateGoodieSummary();
}

function pilihAcakGoodie() {
    const cbs = Array.from(document.querySelectorAll('.goodie-item-cb'));
    // Acak minimal 2 item hingga (cbs.length - 1)
    const count = Math.floor(Math.random() * (cbs.length - 2)) + 2; // misal 2..5 item
    const shuffled = [...cbs].sort(() => 0.5 - Math.random());

    cbs.forEach(cb => {
        cb.checked = false;
        cb.closest('.goodie-checkbox-label').classList.remove('checked');
    });

    shuffled.slice(0, count).forEach(cb => {
        cb.checked = true;
        cb.closest('.goodie-checkbox-label').classList.add('checked');
    });

    updateGoodieSummary();
}

function validateMerchForm(form) {
    const merch = form.merch_item.value;
    if (merch === 'Goodie Bag Plakat') {
        const checked = form.querySelectorAll('.goodie-item-cb:checked');
        if (checked.length === 0) {
            alert('Silakan pilih minimal 1 item untuk isi Goodie Bag Plakat, atau klik tombol "Paket Lengkap".');
            return false;
        }
    }
    return true;
}
</script>

<?php require __DIR__ . '/layout_footer.php'; ?>
