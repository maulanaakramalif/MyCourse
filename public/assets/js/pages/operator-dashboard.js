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
        throw new Error('Baris atau tabel rekapitulasi tidak ditemukan.');
    }

    const headings = Array.from(table.querySelector('.table-title').children);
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
    const tanggalCetak = new Date().toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });

    // Ringkasan rekap (tanpa kolom Aksi)
    const printableSummaryCells = cells.slice(0, headings.length - 1).map(function (cell, index) {
        const label = headings[index].textContent.trim();
        const val = cell.textContent.trim();
        const isNumber = index > 0;
        return '<tr>' +
            '<th>' + escapeHtml(label) + '</th>' +
            '<td' + (isNumber ? ' class="num"' : '') + '>' + escapeHtml(val) + '</td>' +
            '</tr>';
    }).join('');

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

            return '<tr>' +
                '<td class="center">' + (idx + 1) + '</td>' +
                '<td class="nama">' + escapeHtml(nama) + '</td>' +
                '<td class="mono center">' + escapeHtml(nim) + '</td>' +
                '<td class="center bold">' + escapeHtml(nilai) + '</td>' +
                '<td class="center">' +
                '<span class="status-badge" style="background:' + status.bg + ';color:' + status.color + ';border-color:' + status.border + ';">' +
                escapeHtml(status.text) +
                '</span>' +
                '</td>' +
                '</tr>';
        }).join('')
        : '<tr><td colspan="5" class="center muted" style="padding:16px;">Belum ada data peserta.</td></tr>';

    const printWindow = window.open('', '_blank', 'width=900,height=700');

    if (!printWindow) {
        alert('Jendela ekspor diblokir browser. Izinkan pop-up untuk menyimpan rekap sebagai PDF.');
        return;
    }

    printWindow.addEventListener('load', function () {
        printWindow.focus();
        printWindow.print();
    });

    printWindow.document.open();
    printWindow.document.write(
        '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">' +
        '<title>Rekap Pendaftaran - ' + escapeHtml(namaSertifikasi) + '</title>' +
        '</head><body>' +
        '<div class="doc-header">' +
        '  <div>' +
        '    <h1 class="doc-title">Rekapitulasi Pendaftaran Sertifikasi</h1>' +
        '    <p class="doc-subtitle">Jenis Sertifikasi: <strong>' + escapeHtml(namaSertifikasi) + '</strong></p>' +
        '  </div>' +
        '  <div class="doc-meta">Dicetak pada:<br><strong>' + escapeHtml(tanggalCetak) + '</strong></div>' +
        '</div>' +
        '<h2>Ringkasan Rekapitulasi</h2>' +
        '<table class="summary-table"><tbody>' + printableSummaryCells + '</tbody></table>' +
        '<h2>Daftar Peserta</h2>' +
        '<table class="peserta-table">' +
        '<thead><tr>' +
        '<th style="width:6%;" class="center">No</th>' +
        '<th>Nama Peserta</th>' +
        '<th style="width:20%;" class="center">NIM</th>' +
        '<th style="width:12%;" class="center">Nilai</th>' +
        '<th style="width:18%;" class="center">Status Nilai</th>' +
        '</tr></thead>' +
        '<tbody>' + daftarPesertaRows + '</tbody>' +
        '</table>' +
        '<div class="doc-footer">Dokumen ini dihasilkan otomatis dari sistem rekapitulasi pendaftaran sertifikasi.</div>' +
        '</body></html>'
    );
    printWindow.document.close();
}
