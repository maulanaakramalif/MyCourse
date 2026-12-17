function previewFile(filename) {
  alert("Membuka berkas: " + filename);
}

function verifyDoc(id, result) {
  const statusElement = document.getElementById("status-" + id);
  if (!statusElement) {
    throw new Error("Status berkas tidak ditemukan: " + id);
  }

  if (result === "Disetujui") {
    statusElement.className = "badge-approved";
    statusElement.innerText = "Disetujui";
    alert("Berkas peserta berhasil disetujui!");
  } else {
    statusElement.className = "badge-rejected";
    statusElement.innerText = "Ditolak";
    alert("Berkas peserta ditolak!");
  }
}

function exportDataData(format) {
  alert(
    "Sistem mengunduh Rekap Data Peserta Sertikom dalam format " +
      format.toUpperCase() +
      "...",
  );
}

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
        '<style>' +
        '* { box-sizing: border-box; }' +
        'body { font-family: "Segoe UI", Arial, sans-serif; color: #0f172a; margin: 28px 36px; line-height: 1.45; }' +
        '.doc-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1e293b; padding-bottom: 12px; margin-bottom: 20px; }' +
        '.doc-title { font-size: 20px; font-weight: 700; margin: 0 0 4px; }' +
        '.doc-subtitle { font-size: 13px; color: #334155; margin: 0; }' +
        '.doc-meta { text-align: right; font-size: 11.5px; color: #64748b; }' +
        'h2 { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #1e293b; margin: 22px 0 10px; }' +
        'table { width: 100%; border-collapse: collapse; }' +
        'th, td { border: 1px solid #cbd5e1; padding: 8px 11px; font-size: 12.5px; vertical-align: middle; }' +
        '.summary-table { max-width: 520px; }' +
        '.summary-table th { width: 55%; background: #f8fafc; text-align: left; font-weight: 600; color: #334155; }' +
        '.summary-table td.num { text-align: right; font-weight: 600; }' +
        '.peserta-table thead th { background: #f1f5f9; font-weight: 700; }' +
        '.peserta-table tbody tr:nth-child(even) { background: #fcfcfd; }' +
        '.center { text-align: center; }' +
        '.bold { font-weight: 600; }' +
        '.muted { color: #64748b; }' +
        '.mono { font-family: Consolas, "Courier New", monospace; font-size: 12px; white-space: nowrap; }' +
        '.nama { text-transform: capitalize; }' +
        '.status-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; border: 1px solid transparent; white-space: nowrap; }' +
        '.doc-footer { margin-top: 24px; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }' +
        '@page { size: A4 portrait; margin: 16mm; }' +
        '@media print {' +
        '  body { margin: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }' +
        '  tr { page-break-inside: avoid; }' +
        '}' +
        '</style></head><body>' +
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

function openCourseForm() {
  alert("Membuka formulir tambah Sertikom...");
}

function addDataRow(tableType) {
  const tableConfig = {
    sertifikasi: {
      id: "table-sertifikasi",
      fields: [
        { label: "Sertifikasi", type: "text" },
        { label: "Deskripsi", type: "text" },
        { label: "Persyaratan", type: "text" },
        { label: "Kuota", type: "number", min: "0" },
      ],
    },
    jadwal: {
      id: "table-jadwal",
      fields: [
        { label: "Nama Jadwal", type: "text" },
        { label: "Waktu", type: "time" },
        { label: "Tempat", type: "text" },
        { label: "Tanggal", type: "date" },
        { label: "Asesor", type: "text" },
      ],
    },
    sertifikat: {
      id: "table-sertifikat",
      fields: [
        {
          label: "File Sertifikat",
          type: "file",
          accept: ".pdf,.jpg,.jpeg,.png",
        },
        { label: "Nama Sertifikat", type: "text" },
      ],
    },
  };
  const config = tableConfig[tableType];
  if (!config) {
    throw new Error("Jenis tabel tidak dikenal: " + tableType);
  }

  const table = document.getElementById(config.id);
  if (!table) {
    throw new Error("Tabel tidak ditemukan: " + config.id);
  }

  const row = document.createElement("div");
  row.className = "simple-row";
  config.fields.forEach(function (field) {
    const cell = document.createElement("span");
    const input = document.createElement("input");
    input.type = field.type;
    input.setAttribute("aria-label", field.label);
    if (field.min !== undefined) {
      input.min = field.min;
    }
    if (field.accept) {
      input.accept = field.accept;
    }
    cell.appendChild(input);
    row.appendChild(cell);
  });
  const actionCell = document.createElement("span");
  const submitButton = document.createElement("button");
  submitButton.className = "btn-secondary";
  submitButton.type = "button";
  submitButton.textContent = "Submit";
  submitButton.onclick = function () {
    submitDataRow(submitButton);
  };
  actionCell.appendChild(submitButton);
  row.appendChild(actionCell);
  table.appendChild(row);
}

function submitDataRow(button) {
  const row = button.closest(".simple-row");
  if (!row) {
    throw new Error("Baris data yang akan disubmit tidak ditemukan.");
  }

  alert(
    "Data belum tersimpan. Halaman ini belum terhubung ke database; data input akan hilang jika halaman di-refresh.",
  );
}

const MAX_VISIBLE_ROWS = 5;
const rowScrollObserver = new MutationObserver(function (mutations) {
  mutations.forEach(function (mutation) {
    const table = mutation.target;
    const dataRowCount = Array.from(table.children).filter(function (child) {
      return (
        child.classList.contains("simple-row") &&
        !child.classList.contains("table-title")
      );
    }).length;
    table.classList.toggle("has-row-scroll", dataRowCount > MAX_VISIBLE_ROWS);
  });
});

document
  .querySelectorAll("#table-sertifikasi, #table-jadwal, #table-sertifikat")
  .forEach(function (table) {
    const dataRowCount = Array.from(table.children).filter(function (child) {
      return (
        child.classList.contains("simple-row") &&
        !child.classList.contains("table-title")
      );
    }).length;
    table.classList.toggle("has-row-scroll", dataRowCount > MAX_VISIBLE_ROWS);
    rowScrollObserver.observe(table, { childList: true });
  });

function exportDataData(format) {
  alert(
    "Sistem mengunduh Rekap Data Peserta Sertikom dalam format " +
      format.toUpperCase() +
      "...",
  );
}

function exportDataData(format) {
  alert(
    "Sistem mengunduh Rekap Data Peserta Sertikom dalam format " +
      format.toUpperCase() +
      "...",
  );
}

function exportDataRow(button) {
  const row = button.closest(".simple-row");
  // Cari kontainer tabel terdekat (menggunakan class .table-verifikasi)
  const table = button.closest(".table-verifikasi");

  if (!row || !table) {
    alert("Baris atau tabel verifikasi tidak ditemukan.");
    return;
  }

  const headings = Array.from(table.querySelector(".table-title").children);
  const cells = Array.from(row.children);

  const escapeHtml = function (value) {
    return String(value).replace(/[&<>"']/g, function (character) {
      const entities = {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
      };
      return entities[character];
    });
  };

  // Mengambil nilai teks yang bersih (menangani elemen <select> dan teks biasa)
  const getCleanValue = function (cell) {
    const select = cell.querySelector("select");
    if (select) {
      const selectedOption = select.options[select.selectedIndex];
      return selectedOption ? selectedOption.text : "-";
    }
    return cell.textContent.trim().replace(/\s+/g, " ");
  };

  // Ambil hanya kolom data (mengabaikan kolom tombol Submit dan Ekspor PDF)
  const printableCells = [];
  const maxColumns = 5; // NIM & Nama, Skema, Berkas, Jadwal, Status

  for (let i = 0; i < maxColumns; i++) {
    if (headings[i] && cells[i]) {
      const headerText = escapeHtml(headings[i].textContent.trim());
      const cellValue = escapeHtml(getCleanValue(cells[i]));
      printableCells.push(
        "<tr><th>" + headerText + "</th><td>" + cellValue + "</td></tr>",
      );
    }
  }

  const printWindow = window.open("", "_blank", "width=800,height=600");

  if (!printWindow) {
    alert(
      "Jendela ekspor diblokir browser. Izinkan pop-up untuk menyimpan rekap sebagai PDF.",
    );
    return;
  }

  const nameText = cells[0] ? getCleanValue(cells[0]) : "Peserta";

  printWindow.document.open();
  printWindow.document.write(
    '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">' +
      "<title>Rekap Pendaftaran - " +
      escapeHtml(nameText) +
      "</title>" +
      "<style>" +
      "body{font-family:Arial,sans-serif;color:#0f172a;margin:40px}" +
      "h1{font-size:20px;margin:0 0 8px;color:#1e293b}" +
      "p{font-size:12px;color:#64748b;margin:0 0 24px}" +
      "table{width:100%;border-collapse:collapse;margin-top:10px}" +
      "th,td{text-align:left;padding:12px 14px;border:1px solid #cbd5e1;font-size:14px}" +
      "th{width:35%;background:#f1f5f9;color:#334155}" +
      "@media print{body{margin:15mm}}" +
      "</style></head><body>" +
      "<h1>Detail Pendaftaran Peserta Sertikom</h1>" +
      "<p>Ringkasan berkas dan status pendaftaran peserta.</p>" +
      "<table>" +
      printableCells.join("") +
      "</table>" +
      "</body></html>",
  );
  printWindow.document.close();

  // Trigger cetak setelah konten dokumen selesai dimuat
  printWindow.onload = function () {
    printWindow.focus();
    printWindow.print();
  };
}
