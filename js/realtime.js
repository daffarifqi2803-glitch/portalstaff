/**
 * realtime.js — update otomatis dashboard admin & staff.
 *
 * Cara kerja: setiap REALTIME_POLL_MS milidetik halaman memanggil
 * api_realtime.php. Kalau data berubah (admin menyetujui / menolak /
 * ada pengajuan baru), halaman memuat ulang isi area data saja
 * (tanpa reload penuh), lalu menampilkan toast.
 */
(function () {
    'use strict';

    var box = document.querySelector('[data-realtime-box]');
    if (!box) { return; }

    var pollMs  = parseInt(box.dataset.realtimePoll || '5000', 10);
    var apiUrl  = box.dataset.realtimeUrl || 'api_realtime.php';
    var baseUrl = box.dataset.realtimeBase || 'index.php';
    var page    = box.dataset.realtimePage || 'dashboard';
    var since   = box.dataset.realtimeSince || '';
    var busy    = false;

    function parseHtml(html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var fresh = doc.querySelector('[data-realtime-box]');
        if (!fresh) { return; }

        // Ganti isi area data + indikator badge di topbar
        box.innerHTML = fresh.innerHTML;

        var badgeLama = document.querySelector('[data-live-badge]');
        var badgeBaru = doc.querySelector('[data-live-badge]');
        if (badgeLama && badgeBaru) {
            badgeLama.innerHTML = badgeBaru.innerHTML;
        }
    }

    function toast(message) {
        var el = document.createElement('div');
        el.className = 'rt-toast';
        el.textContent = message;
        document.body.appendChild(el);
        setTimeout(function () { el.classList.add('show'); }, 20);
        setTimeout(function () {
            el.classList.remove('show');
            setTimeout(function () { el.remove(); }, 350);
        }, 4500);
    }

    function refresh(signature, info) {
        var url = baseUrl + '?page=' + encodeURIComponent(page) + '&rt=1';
        if (page === 'kelola' && box.dataset.realtimeStatus) {
            url += '&status=' + encodeURIComponent(box.dataset.realtimeStatus);
        }

        fetch(url, { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                parseHtml(html);
                since = signature;
                box.dataset.realtimeSince = signature;

                var pesan = 'Data pengajuan diperbarui (realtime).';
                if (info && info.request) {
                    pesan = 'Pengajuan #' + info.request + ' diperbarui — status terbaru sudah tampil.';
                }
                toast(pesan);

                var badge = document.querySelector('[data-live-badge]');
                if (badge) {
                    badge.classList.add('flash');
                    setTimeout(function () { badge.classList.remove('flash'); }, 1200);
                }
            })
            .catch(function () { /* jaringan putus — coba lagi di polling berikutnya */ });
    }

    function poll() {
        if (busy || document.hidden) { return; }
        busy = true;

        fetch(apiUrl + '?since=' + encodeURIComponent(since) + '&page=' + encodeURIComponent(page),
              { credentials: 'same-origin', cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                busy = false;
                if (!data || !data.ok) { return; }

                if (!since) {                 // polling pertama: simpan baseline
                    since = data.signature;
                    box.dataset.realtimeSince = since;
                    return;
                }

                if (data.changed) {
                    refresh(data.signature, data);
                } else {
                    since = data.signature;
                }
            })
            .catch(function () { busy = false; });
    }

    setInterval(poll, pollMs);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) { poll(); }
    });
})();
