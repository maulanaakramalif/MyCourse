/* operator-dashboard - dipindahkan dari views/Operator/dashboard_operator.php */

document.addEventListener('change', function(e) {
    if (!e.target.matches('.form-verifikasi-berkas .status-select')) return;
    const group = e.target.closest('.action-group');
    const input = group ? group.querySelector('.catatan-ditolak') : null;
    if (!input) return;

    const isDitolak = e.target.value === 'ditolak';
    input.style.display = isDitolak ? '' : 'none';
    input.required = isDitolak;
    if (!isDitolak) input.value = '';
    if (isDitolak) input.focus();
});

       function formatStatusNilai(rawStatus) {
    const normalized = (rawStatus || '').trim().toLowerCase();
    if (normalized === 'lulus') {
        return { text: 'Lulus', bg: '#dcfce7', color: '#166534', border: '#86efac' };
    }
    if (normalized === 'tidak_lulus' || normalized === 'tidak lulus' || normalized === 'gagal') {
        return { text: 'Tidak Lulus', bg: '#fee2e2', color: '#991b1b', border: '#fca5a5' };
    }
    return { text: 'Belum Dinilai', bg: '#f1f5f9', color: '#475569', border: '#cbd5e1' };
}

function exportRekapRow(button) {
    const row = button.closest('.simple-row');
    const table = document.getElementById('table-rekap-pendaftaran');
    if (!row || !table) {
        alert('Baris atau tabel rekapitulasi tidak ditemukan.');
        return;
    }

    if (typeof html2pdf === 'undefined') {
        alert('Library ekspor PDF belum dimuat. Periksa koneksi internet lalu coba lagi.');
        return;
    }

    const cells = Array.from(row.children);
    const escapeHtml = function (value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            };
            return entities[character];
        });
    };

    const namaSertifikasi = cells[0].textContent.trim();
    const jumlahPendaftar = cells[1].textContent.trim();
    const jumlahLulus = cells[2].textContent.trim();
    const jumlahGagal = cells[3].textContent.trim();

    const now = new Date();
    const tanggalCetak = now.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });
    const safeFileName = 'Rekap_' + namaSertifikasi.replace(/[^a-zA-Z0-9_-]+/g, '_') + '_' + now.toISOString().slice(0, 10) + '.pdf';

    // Daftar peserta: format tiap item -> "nama|nim|nilai|status"
    const rawPeserta = (row.getAttribute('data-peserta') || '').trim();
    const pesertaList = rawPeserta ? rawPeserta.split('||') : [];

    const daftarPesertaRows = pesertaList.length > 0
        ? pesertaList.map(function (item, idx) {
            const parts = item.split('|').map(function (p) { return p.trim(); });
            const nama = parts[0] || '-';
            const nim = parts[1] || '-';
            const nilai = parts[2] || '-';
            const status = formatStatusNilai(parts[3]);
            const rowBg = idx % 2 === 1 ? '#f8fafc' : '#ffffff';

            return '<tr style="background:' + rowBg + ';">' +
                '<td style="border:1px solid #cbd5e1;padding:8px 10px;text-align:center;font-size:12px;">' + (idx + 1) + '</td>' +
                '<td style="border:1px solid #cbd5e1;padding:8px 10px;font-size:12px;color:#0f172a;">' + escapeHtml(nama) + '</td>' +
                '<td style="border:1px solid #cbd5e1;padding:8px 10px;text-align:center;font-family:Consolas,monospace;font-size:11.5px;white-space:nowrap;">' + escapeHtml(nim) + '</td>' +
                '<td style="border:1px solid #cbd5e1;padding:8px 10px;text-align:center;font-weight:600;font-size:12px;">' + escapeHtml(nilai) + '</td>' +
                '<td style="border:1px solid #cbd5e1;padding:8px 10px;text-align:center;">' +
                '<span style="display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:' + status.bg + ';color:' + status.color + ';border:1px solid ' + status.border + ';white-space:nowrap;">' +
                escapeHtml(status.text) +
                '</span>' +
                '</td>' +
                '</tr>';
        }).join('')
        : '<tr><td colspan="5" style="border:1px solid #cbd5e1;padding:16px;text-align:center;color:#64748b;font-size:12px;">Belum ada data peserta terverifikasi.</td></tr>';

    const htmlContent =
        '<div style="font-family:\'Segoe UI\',Arial,sans-serif;color:#0f172a;padding:24px 28px;background:#ffffff;width:100%;box-sizing:border-box;">' +
        '<div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #1e293b;padding-bottom:14px;margin-bottom:20px;">' +
        '  <div>' +
        '    <div style="font-size:10px;font-weight:700;letter-spacing:1px;color:#2563eb;text-transform:uppercase;margin-bottom:4px;">Aplikasi Manajemen Sertikom</div>' +
        '    <h1 style="font-size:20px;font-weight:700;margin:0 0 4px;color:#0f172a;">Rekapitulasi Pendaftaran Sertifikasi</h1>' +
        '    <p style="font-size:13px;color:#334155;margin:0;">Nama Sertifikasi: <strong>' + escapeHtml(namaSertifikasi) + '</strong></p>' +
        '  </div>' +
        '  <div style="text-align:right;font-size:11.5px;color:#64748b;white-space:nowrap;">' +
        '    Tanggal Cetak:<br><strong style="color:#0f172a;">' + escapeHtml(tanggalCetak) + '</strong>' +
        '  </div>' +
        '</div>' +
        '<div style="display:flex;gap:12px;margin-bottom:22px;">' +
        '  <div style="flex:1;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 14px;">' +
        '    <div style="font-size:11px;color:#1e40af;font-weight:600;margin-bottom:4px;">Jumlah Pendaftar (Terverifikasi)</div>' +
        '    <div style="font-size:22px;font-weight:700;color:#1e3a8a;">' + escapeHtml(jumlahPendaftar) + '</div>' +
        '  </div>' +
        '  <div style="flex:1;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 14px;">' +
        '    <div style="font-size:11px;color:#166534;font-weight:600;margin-bottom:4px;">Jumlah Lulus</div>' +
        '    <div style="font-size:22px;font-weight:700;color:#14532d;">' + escapeHtml(jumlahLulus) + '</div>' +
        '  </div>' +
        '  <div style="flex:1;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 14px;">' +
        '    <div style="font-size:11px;color:#991b1b;font-weight:600;margin-bottom:4px;">Jumlah Gagal</div>' +
        '    <div style="font-size:22px;font-weight:700;color:#7f1d1d;">' + escapeHtml(jumlahGagal) + '</div>' +
        '  </div>' +
        '</div>' +
        '<h2 style="font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#1e293b;margin:0 0 10px;">Data Peserta Terverifikasi</h2>' +
        '<table style="width:100%;border-collapse:collapse;">' +
        '<thead><tr style="background:#1e293b;color:#ffffff;">' +
        '<th style="border:1px solid #1e293b;padding:9px 10px;width:6%;text-align:center;font-size:12px;">No</th>' +
        '<th style="border:1px solid #1e293b;padding:9px 10px;text-align:left;font-size:12px;">Nama Peserta</th>' +
        '<th style="border:1px solid #1e293b;padding:9px 10px;width:20%;text-align:center;font-size:12px;">NIM</th>' +
        '<th style="border:1px solid #1e293b;padding:9px 10px;width:12%;text-align:center;font-size:12px;">Nilai</th>' +
        '<th style="border:1px solid #1e293b;padding:9px 10px;width:18%;text-align:center;font-size:12px;">Status</th>' +
        '</tr></thead>' +
        '<tbody>' + daftarPesertaRows + '</tbody>' +
        '</table>' +
        '<div style="margin-top:22px;font-size:10.5px;color:#94a3b8;border-top:1px solid #e2e8f0;padding-top:10px;display:flex;justify-content:space-between;">' +
        '  <span>Dokumen ini dihasilkan otomatis dari Aplikasi Manajemen Sertikom.</span>' +
        '  <span>Dicetak: ' + escapeHtml(tanggalCetak) + '</span>' +
        '</div>' +
        '</div>';

    const originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengunduh...';

    html2pdf()
        .set({
            margin: 8,
            filename: safeFileName,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 2,
                useCORS: true,
                logging: false,
                scrollX: 0,
                scrollY: 0
            },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        })
        .from(htmlContent, 'string')
        .save()
        .finally(function () {
            button.disabled = false;
            button.innerHTML = originalText;
        });
}
