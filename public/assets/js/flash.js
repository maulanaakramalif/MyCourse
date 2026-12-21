/*
 * Notifikasi flash (SweetAlert2).
 * Server (PHP) hanya mencetak elemen data, contoh:
 *   <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="Tersimpan"></div>
 *   <div class="js-flash" hidden data-mode="dialog" data-icon="success" data-title="Berhasil" data-text="..." data-timer="1500"></div>
 * Semua logika tampilannya ada di file ini.
 */
(function () {
    'use strict';

    function run() {
        if (typeof Swal === 'undefined') return;

        document.querySelectorAll('.js-flash').forEach(function (el) {
            var d = el.dataset;
            var icon = d.icon || 'info';

            if (d.mode === 'toast') {
                var Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: function (toast) {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({ icon: icon, titleText: d.title || '' });
                return;
            }

            Swal.fire({
                icon: icon,
                title: d.title || '',
                text: d.text || '',
                timer: parseInt(d.timer, 10) || 1500,
                showConfirmButton: false
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', run);
    } else {
        run();
    }
})();
