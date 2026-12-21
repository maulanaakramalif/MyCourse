<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pendaftaran - Manajemen Sertikom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .info-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            margin-bottom: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            padding: 14px 10px;
            vertical-align: top;
            font-size: 0.9rem;
        }

        .label-col {
            width: 30%;
            font-weight: 600;
            color: #475569;
        }

        .value-col {
            width: 70%;
            color: #1e293b;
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

        .btn-daftar:hover {
            background-color: #1d4ed8;
        }

        .card-footer-btn {
            display: flex;
            justify-content: flex-end;
            /* Memindahkan tombol ke pojok kanan */
            align-items: center;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-aksi {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            border-radius: 9px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-aksi:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.32);
        }

        .btn-aksi:active {
            transform: translateY(0);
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
                <h2 id="pageTitle">Riwayat Pendaftaran</h2>
            </div>
            <div class="top-right">
                <div class="top-user">
                    <div class="avatar small"><?= $inisial; ?></div>
                    <span><?= $_SESSION['nama_lengkap']; ?></span>
                </div>
            </div>
        </header>

        <div class="container">
            <?php if (empty($cardHistory)): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <h3>Belum Ada Riwayat Pendaftaran</h3>
                    <p>Kamu belum mendaftar pada skema sertifikasi apa pun. Yuk, pilih jadwal dan mulai pendaftaran pertama anda!</p>
                    <a href="/index.php?action=pendaftaran" class="btn-daftar">
                        + Daftar Sertifikasi Sekarang
                    </a>
                </div>
            <?php endif; ?>
            <!--  -->
            <!-- Kartu Data Pendaftaran & Jadwal -->
            <?php foreach ($cardHistory as $card): ?>
                <div class="info-card">
                    <h3 class="section-title" style="font-size: 1.1rem; margin-bottom: 16px; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                        <i class="fa-solid fa-address-card"></i> Detail Pendaftaran Peserta
                    </h3>

                    <table class="data-table">
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-user" style="margin-right: 8px; color: #64748b;"></i>Nama Peserta</td>
                            <td class="value-col" style="font-weight: 600;"><?= $_SESSION['nama_lengkap'] ?></td>
                        </tr>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-certificate" style="margin-right: 8px; color: #64748b;"></i>Sertifikasi Dipilih</td>
                            <td class="value-col" style="font-weight: 600; color: #2563eb;"><?= $card['nama_sertifikasi'] ?></td>
                        </tr>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-calendar-day" style="margin-right: 8px; color: #64748b;"></i>Tanggal Mendaftar</td>
                            <td class="value-col" style="font-weight:1000;"><?= $card['tgl_mendaftar'] ?></td>
                        </tr>
                        <?php if ($card['status'] !== 'ditolak'): ?>
                            <tr>
                                <td class="label-col"><i class="fa-solid fa-clock" style="margin-right: 8px; color: #64748b;"></i>Jadwal Asesmen</td>
                                <td class="value-col">
                                    <?php switch ($card['status']):
                                    case 'pending': ?>
                                        <!-- Kondisi Default: Belum Terjadwal (Muncul setelah operator memvalidasi) -->
                                        <div class="schedule-box schedule-active">
                                            <p style="margin:2px 0;"><strong>Tanggal: </strong><?= $card['tanggal'] ?></p>
                                            <p style="margin:2px 0;"><strong>Waktu: </strong><?= date('H:i', strtotime($card['waktu'])) . ' WIB'; ?></p>
                                            <p style="margin:2px 0;"><strong>Tempat: </strong>-</p>
                                        </div>
                                        <?php break; ?>
                                    <?php case 'terverifikasi': ?>
                                        <!-- Contoh Tampilan Jika Sudah Terjadwal (Opsional untuk testing/demo): -->
                                        <div class="schedule-box schedule-active">
                                            <p style="margin:2px 0;"><strong>Tanggal: </strong><?= $card['tanggal'] ?></p>
                                            <p style="margin:2px 0;"><strong>Waktu: </strong><?= date('H:i', strtotime($card['waktu'])) . ' WIB'; ?></p>
                                            <p style="margin:2px 0;"><strong>Tempat: </strong><?= $card['tempat'] ?></p>
                                        </div>
                                         <?php break; ?>
                                    <?php endswitch; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td class="label-col"><i class="fa-solid fa-list-check" style="margin-right: 8px; color: #64748b;"></i>Status Pendaftaran</td>
                            <td class="value-col">
                                <?php switch ($card['status']):
                                    case 'pending': ?>
                                        <span class="badge-status badge-pending">
                                            <i class="fa-solid fa-hourglass-half"></i>Menunggu Validasi
                                        </span>
                                        <?php break; ?>
                                    <?php
                                    case 'terverifikasi': ?>
                                        <span class="badge-status badge-terdaftar">
                                            <i class="fa-solid fa-circle-check"></i> Terdaftar
                                        </span>
                                        <?php break; ?>
                                    <?php
                                    case 'ditolak': ?>
                                        <span class="badge-status badge-gagal">
                                            <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                        </span>
                                        <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                        </tr>
                        <?php if ($card['status'] === 'ditolak'): ?>
                            <tr>
                                <td class="label-col">
                                    <i class="fa-solid fa-note-sticky" style="margin-right: 8px; color: #64748b;"></i>Catatan
                                </td>
                                <td class="value-col note-text">
                                    <?= !empty($card['catatan']) ? htmlspecialchars($card['catatan']) : '-'; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                    <?php if ($card['status'] === 'ditolak'): ?>
                        <div class="card-footer-btn">
                            <a href="/index.php?action=pendaftaran&id=<?= $card['id_sertifikasi'] ?? ''; ?>" class="btn-aksi">
                                <i class="fa-solid fa-arrow-right"></i> Daftar Ulang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <!--  -->
        </div>
    </div>

    <!-- <script>
     fetch('sidebar.html')
    .then(res => res.text())
    .then(data => {
        document.getElementById('sidebar-container').innerHTML = data;
        
        // Tandai menu aktif hasil seleksi
        const activeMenu = document.getElementById('menu-hasil');
        if (activeMenu) activeMenu.classList.add('active');

        initSidebarToggle();
    });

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