<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Saya - Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages/peserta-hasil-asesmen.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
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
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="Tidak bisa mendownload dikarenakan tidak lulus"></div>
        <?php unset($_SESSION['tidak lulus']) ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['emptySertifikat'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="info" data-title="Maaf sertifikat anda belum diterbitkan"></div>
        <?php unset($_SESSION['emptySertifikat']) ?>
    <?php endif; ?>
    <script src="assets/js/flash.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>