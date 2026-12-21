<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pendaftaran - Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages/peserta-riwayat.css">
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

    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>