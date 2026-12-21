/*
 * Penanda area yang bisa digeser horizontal (tabel lebar di layar kecil).
 * Menambahkan kelas:
 *   .hscroll     -> elemen memang bisa digeser
 *   .can-left    -> masih ada konten di sisi kiri
 *   .can-right   -> masih ada konten di sisi kanan
 * Tampilan (efek pudar di tepi) diatur di css/responsive.css.
 */
(function () {
    'use strict';

    var TOLERANCE = 4;
    var bound = new WeakSet();

    function update(el) {
        var max = el.scrollWidth - el.clientWidth;
        el.classList.toggle('can-left', el.scrollLeft > TOLERANCE);
        el.classList.toggle('can-right', el.scrollLeft < max - TOLERANCE);
    }

    function scan() {
        var all = document.body.querySelectorAll('*');
        for (var i = 0; i < all.length; i++) {
            var el = all[i];
            if (el.closest('.sidebar') || el.closest('.swal2-container')) continue;
            var ox = getComputedStyle(el).overflowX;
            var scrollable = (ox === 'auto' || ox === 'scroll') && el.scrollWidth > el.clientWidth + TOLERANCE;

            if (scrollable) {
                el.classList.add('hscroll');
                update(el);
                if (!bound.has(el)) {
                    bound.add(el);
                    el.addEventListener('scroll', function () { update(this); }, { passive: true });
                }
            } else if (el.classList.contains('hscroll')) {
                el.classList.remove('hscroll', 'can-left', 'can-right');
            }
        }
    }

    var timer;
    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(scan, 120);
    }

    window.addEventListener('load', scan);
    window.addEventListener('resize', schedule);
    window.addEventListener('orientationchange', schedule);
    if (document.readyState !== 'loading') scan();
    else document.addEventListener('DOMContentLoaded', scan);
})();
