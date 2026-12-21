/*
 * Sidebar peserta
 *  - Desktop (> 900px): tombol di dalam sidebar menciutkan / melebarkan sidebar.
 *  - Tablet & HP (<= 900px): sidebar menjadi drawer. Tombol hamburger disuntik
 *    ke topbar, ada backdrop, dan drawer menutup lewat backdrop, tombol Esc,
 *    atau saat salah satu menu ditekan.
 */
(function () {
    'use strict';

    function init() {
    var sidebar = document.getElementById('sidebar');
    var toggleBtn = document.getElementById('sidebar-toggle');
    if (!sidebar) return;

    var mq = window.matchMedia('(max-width: 900px)');
    var topbar = document.querySelector('.topbar');

    /* ---------- Elemen bantu untuk mobile ---------- */
    var backdrop = document.createElement('div');
    backdrop.className = 'sidebar-backdrop';
    backdrop.setAttribute('aria-hidden', 'true');
    document.body.appendChild(backdrop);

    var menuBtn = null;
    if (topbar) {
        menuBtn = document.createElement('button');
        menuBtn.type = 'button';
        menuBtn.className = 'mobile-menu-btn';
        menuBtn.setAttribute('aria-label', 'Buka menu');
        menuBtn.setAttribute('aria-controls', 'sidebar');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
        topbar.insertBefore(menuBtn, topbar.firstChild);
    }

    function isOpen() {
        return sidebar.classList.contains('open-mobile');
    }

    function openDrawer() {
        sidebar.classList.add('open-mobile');
        backdrop.classList.add('show');
        document.body.classList.add('sidebar-open');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
    }

    function closeDrawer() {
        sidebar.classList.remove('open-mobile');
        backdrop.classList.remove('show');
        document.body.classList.remove('sidebar-open');
        if (menuBtn) {
            menuBtn.setAttribute('aria-expanded', 'false');
        }
    }

    /* ---------- Interaksi ---------- */
    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            if (isOpen()) closeDrawer(); else openDrawer();
        });
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (mq.matches) {
                closeDrawer();            // di HP tombol ini berfungsi sebagai "tutup"
                return;
            }
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('sidebar-collapsed');
        });
    }

    backdrop.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen()) {
            closeDrawer();
            if (menuBtn) menuBtn.focus();
        }
    });

    sidebar.addEventListener('click', function (e) {
        if (mq.matches && e.target.closest('.menu-item a')) closeDrawer();
    });

    /* ---------- Saat ukuran layar berubah ---------- */
    function onChange() {
        closeDrawer();
        if (mq.matches) {
            // mode ciut hanya untuk desktop
            sidebar.classList.remove('collapsed');
            document.body.classList.remove('sidebar-collapsed');
        }
    }

    if (mq.addEventListener) mq.addEventListener('change', onChange);
    else if (mq.addListener) mq.addListener(onChange);

    onChange();
    }

    // sidebar.php di-include sebelum .topbar dibuat, jadi tunggu DOM selesai dibaca
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
