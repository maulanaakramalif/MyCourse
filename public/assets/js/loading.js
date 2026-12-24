/**
 * Tampilan loading global.
 * Muncul saat tombol/link/form ditekan dan halaman sedang memproses
 * (mengambil data dari database, menyimpan form, logout, dll).
 */
(function () {
    'use strict';

    var css = '' +
        '#app-loading{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;' +
        'flex-direction:column;gap:14px;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);cursor:progress}' +
        '#app-loading.show{display:flex}' +
        '#app-loading .al-spinner{width:54px;height:54px;border-radius:50%;border:5px solid rgba(255,255,255,.3);' +
        'border-top-color:#fff;animation:al-spin .8s linear infinite}' +
        '#app-loading .al-text{color:#fff;font:600 15px/1.4 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}' +
        '@keyframes al-spin{to{transform:rotate(360deg)}}';

    var style = document.createElement('style');
    style.textContent = css;
    document.head.appendChild(style);

    var overlay = document.createElement('div');
    overlay.id = 'app-loading';
    overlay.setAttribute('role', 'status');
    overlay.setAttribute('aria-live', 'polite');
    overlay.innerHTML = '<div class="al-spinner"></div><div class="al-text">Memproses...</div>';
    document.body.appendChild(overlay);

    var hideTimer = null;

    function show(autoHideMs) {
        overlay.classList.add('show');
        clearTimeout(hideTimer);
        // Untuk aksi unduh file, halaman tidak berpindah sehingga overlay harus dilepas sendiri.
        if (autoHideMs) {
            hideTimer = setTimeout(hide, autoHideMs);
        }
    }

    function hide() {
        clearTimeout(hideTimer);
        overlay.classList.remove('show');
    }

    // Saat kembali lewat tombol Back (halaman dari cache), pastikan overlay hilang.
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            hide();
        }
    });

    // Link / tombol navigasi
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
            return;
        }
        var link = e.target.closest ? e.target.closest('a[href]') : null;
        if (!link) {
            return;
        }

        var href = link.getAttribute('href') || '';
        if (href === '' || href.charAt(0) === '#' || /^(javascript:|mailto:|tel:)/i.test(href)) {
            return;
        }
        if ((link.target && link.target !== '_self') || link.hasAttribute('download')) {
            return;
        }
        if (link.origin && link.origin !== window.location.origin) {
            return;
        }

        var isDownload = href.indexOf('action=download_sertifikat') !== -1
            || href.indexOf('action=export_rekap') !== -1;
        show(isDownload ? 4000 : 0);
    });

    // Form (login, register, pendaftaran, simpan nilai, validasi, update jadwal, dll)
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) {
            return;
        }
        show(0);
    });
})();
