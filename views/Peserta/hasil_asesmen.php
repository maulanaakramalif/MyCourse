<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Saya - Manajemen Sertikom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .cert-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }

        /* Tampilan Pratinjau Sertifikat (Lulus) */
        .cert-preview-container {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 32px 20px;
            background: #fafafa;
            text-align: center;
            margin-bottom: 24px;
        }

        .cert-border-inner {
            border: 3px double #2563eb;
            padding: 32px 24px;
            border-radius: 8px;
            background: #ffffff;
            max-width: 650px;
            margin: 0 auto;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Tampilan Sertifikat Tidak Tersedia (Gagal) */
        .cert-unavailable-box {
            border: 2px dashed #fca5a5;
            background-color: #fef2f2;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            color: #991b1b;
            margin-bottom: 24px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            padding: 12px 8px;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .label-col {
            width: 35%;
            font-weight: 600;
            color: #475569;
        }

        .value-col {
            width: 65%;
            color: #1e293b;
        }

        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-lulus {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .badge-gagal {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .btn-download {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-download:hover {
            background-color: #1d4ed8;
        }

        .btn-disabled {
            background-color: #8f8f8f;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        /* Status Badges */
        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .badge-terdaftar {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .badge-gagal {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .schedule-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 4px;
            font-size: 0.875rem;
            color: #64748b;
        }

        .schedule-active {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background-color: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            max-width: 480px;
            margin: 40px auto;
        }

        .empty-icon {
            margin-bottom: 16px;
        }

        .empty-state h3 {
            margin: 0 0 8px;
            font-size: 1.25rem;
            color: #1e293b;
        }

        .empty-state p {
            margin: 0 0 24px;
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.5;
        }

        .btn-daftar {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.2s;
        }
    </style>
</head>

<body>
    <?php
    include __DIR__ . '/../Layouts/sidebar.php';
    ?>

    <div id="sidebar-container"></div>

    <div class="main-content">
        <header class="topbar">
            <div>
                <span class="top-label">APLIKASI MANAJEMEN SERTIKOM</span>
                <h2 id="pageTitle">Hasil Asesmen</h2>
            </div>
            <div class="top-right">
                <div class="top-user">
                    <div class="avatar small"><?= $inisial; ?></div>
                    <span><?= $_SESSION['nama_lengkap']; ?></span>
                </div>
            </div>
        </header>

        <div class="container">
        <?php if(empty($card)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="9" y1="15" x2="15" y2="15"></line>
                    </svg>
                </div>
                <h3>Belum Ada Hasil Asesmen</h3>
                <p>Kamu belum menyelesaikan sertifikasi apa pun. Yuk, pilih jadwal dan mulai pendaftaran pertama anda!</p>
                <a href="/index.php?action=pendaftaran" class="btn-daftar">
                    + Daftar Sertifikasi Sekarang
                </a>
            </div>
        <?php endif; ?>

            <!-- Kartu Utama 1 Kolom -->
            <?php foreach ($card as $card): ?>
                <div class="cert-card">

                    <!-- 2. DETAIL INFORMASI PESERTA & NILAI -->
                    <h3 class="section-title" style="font-size: 1.1rem; margin-bottom: 16px; color: #1e293b; padding-top: 16px;">
                        <i class="fa-solid fa-circle-info"></i> Rincian Hasil Sertifikasi
                    </h3>

                    <table class="data-table">
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-user" style="margin-right: 8px; color: #64748b;"></i>Nama Peserta</td>
                            <td class="value-col" style="font-weight: 600;"><?= $card['nama_lengkap'] ?></td>
                        </tr>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-certificate" style="margin-right: 8px; color: #64748b;"></i>Nama Sertifikasi</td>
                            <td class="value-col" style="font-weight: 600; color: #2563eb;"><?= $card['nama_sertifikasi'] ?></td>
                        </tr>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-square-poll-vertical" style="margin-right: 8px; color: #64748b;"></i>Nilai Akhir</td>
                            <td class="value-col" style="font-weight: 700; font-size: 1rem;"><?= $card['nilai'] ?></td>
                        </tr>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-shield-halved" style="margin-right: 8px; color: #64748b;"></i>Status Hasil Ujian</td>
                            <td class="value-col">
                                <?php if ($card['status'] === 'lulus'): ?>
                                    <!-- Status Lulus -->
                                    <span id="statusBadge" class="badge-status badge-lulus">
                                        <i class="fa-solid fa-circle-check"></i> LULUS
                                    </span>
                                <?php else: ?>
                                    <!-- Status Gagal (Contoh) -->
                                    <span class="badge-status badge-gagal">
                                        <i class="fa-solid fa-circle-xmark"></i> TIDAK LULUS
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <!-- 3. TEMPAT UNDUH SERTIFIKAT -->
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h4 style="margin: 0; font-size: 0.95rem; color: #1e293b;">Unduh Dokumen Sertifikat Resmi</h4>
                            <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: #64748b;">File dalam format PDF lengkap dengan tanda tangan digital terverifikasi.</p>
                        </div>
                        <?php if ($card['status'] === 'lulus'): ?>
                            <!-- Tombol Unduh (Aktif jika Lulus) -->
                            <a href="index.php?action=download_sertifikat&id_pendaftaran=<?= $card['id_pendaftaran']; ?>" id="btnDownload" class="btn-download">
                                <i class="fa-solid fa-file-pdf" style="font-size: 1.1rem;"></i> Unduh Sertifikat (PDF)
                            </a>
                        <?php else: ?>
                            <!-- tombol unduh (jika tidak lulus) -->
                            <a href="index.php?action=download_disabled" id="btnDownload" class="btn-disabled" data-tooltip="Tidak bisa mendownload dikarenakan tidak lulus">
                                <i class="fa-solid fa-file-pdf" style="font-size: 1.1rem;"></i> Unduh Sertifikat (PDF)
                            </a>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($_SESSION['tidak lulus'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end', // Pojok kanan atas ('top-start', 'bottom-end', 'bottom-start')
                showConfirmButton: false,
                timer: 2000, // Nutup otomatis dalam 3 detik
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            // Tinggal panggil ini untuk menampilkan:
            Toast.fire({
                icon: 'error', // bisa diganti: 'error', 'warning', 'info'
                title: 'Tidak bisa mendownload dikarenakan tidak lulus'
            });
        </script>
        <?php unset($_SESSION['tidak lulus']) ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['emptySertifikat'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end', // Pojok kanan atas ('top-start', 'bottom-end', 'bottom-start')
                showConfirmButton: false,
                timer: 2000, // Nutup otomatis dalam 3 detik
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            // Tinggal panggil ini untuk menampilkan:
            Toast.fire({
                icon: 'info', // bisa diganti: 'error', 'warning', 'info'
                title: 'Maaf sertifikat anda belum diterbitkan'
            });
        </script>
        <?php unset($_SESSION['emptySertifikat']) ?>
    <?php endif; ?>
    <!-- <script>
    fetch('sidebar.html')
    .then(res => res.text())
    .then(data => {
        document.getElementById('sidebar-container').innerHTML = data;
        
        // Tandai menu aktif sertifikat
        const activeMenu = document.getElementById('menu-sertifikat');
        if (activeMenu) activeMenu.classList.add('active');

        initSidebarToggle();
    });

function setCertificateStatus(isLulus) {
    const previewSuccess = document.getElementById('previewSuccess');
    const previewFailed = document.getElementById('previewFailed');
    const statusBadge = document.getElementById('statusBadge');
    const btnDownload = document.getElementById('btnDownload');

    if (isLulus) {
        previewSuccess.style.display = 'block';
        previewFailed.style.display = 'none';
        statusBadge.className = 'badge-status badge-lulus';
        statusBadge.innerHTML = '<i class="fa-solid fa-circle-check"></i> LULUS (Kompeten)';
        btnDownload.classList.remove('btn-disabled');
        btnDownload.removeAttribute('onclick');
    } else {
        previewSuccess.style.display = 'none';
        previewFailed.style.display = 'block';
        statusBadge.className = 'badge-status badge-gagal';
        statusBadge.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> GAGAL (Belum Kompeten)';
        btnDownload.classList.add('btn-disabled');
        btnDownload.setAttribute('onclick', 'event.preventDefault(); alert("Sertifikat tidak dapat diunduh karena status GAGAL.");');
    }
}

setCertificateStatus(true);

function initSidebarToggle() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('sidebar-collapsed');
        });
    }
}
    </script> -->
</body>

</html>