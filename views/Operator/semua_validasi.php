<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operator - Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/pages/operator-validasi.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body>

    <div class="app">

        <main class="main">

            <header class="topbar">
                <div>
                    <span class="top-label">APLIKASI MANAJEMEN SERTIKOM</span>
                    <h2 id="pageTitle">Dashboard Operator</h2>
                </div>

                <div class="top-right">
                    <div class="top-user">
                        <div class="avatar small"><?= $inisial; ?></div>
                        <div class="profil-user">
                            <span class="nama"><?= $_SESSION['nama_lengkap']; ?></span>
                            <span class="role"><?= $_SESSION['role']; ?></span>
                        </div>
                    </div>

                    <a href="/index.php?action=logout" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar
                    </a>
                </div>
            </header>

            <section id="schedulePage" class="page">

                <div class="page-head" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h3>Semua Riwayat Validasi Pendaftaran</h3>
                    </div>
                    <a class="btn-secondary" href="index.php?action=dashboard_operator">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card assessor-table-card">
                    <div class="simple-table">

                        <!-- jika data kosong -->
                        <?php if (empty($riwayat)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Riwayat</h3>
                            </div>


                        <?php else: ?>
                            <div class="simple-row table-title">
                                <span>No</span>
                                <span>NIM & Nama Peserta</span>
                                <span>Skema Sertikom</span>
                                <span>Berkas</span>
                                <span>Status Akhir</span>
                            </div>

                            <?php $no = 1; ?>
                            <?php foreach ($riwayat as $row): ?>
                                <?php
                                $statusRow = $row['status_pendaftaran'] ?? '';
                                $catatanPenolakan = trim((string) ($row['catatan'] ?? ''));
                                ?>
                                <div class="simple-row">
                                    <span><?= $no++; ?></span>
                                    <div>
                                        <b><?= htmlspecialchars($row['nama_lengkap']); ?></b><br>
                                        <small style="color:#64748b;"><?= htmlspecialchars($row['nim'] ?? '-'); ?></small>
                                    </div>
                                    <span><?= htmlspecialchars($row['nama_sertifikasi']); ?></span>
                                    <div>
                                        <a href="uploads/<?= htmlspecialchars($row['berkas']); ?>" class="btn btn-action-view">
                                            <i class="fa-solid fa-file-pdf"></i> Berkas
                                        </a>
                                    </div>
                                    <div>
                                        <?php if ($statusRow === 'terverifikasi'): ?>
                                            <span class="badge badge-success"><?= htmlspecialchars($statusRow); ?></span>
                                            <div class="catatan-kosong">-</div>
                                        <?php else: ?>
                                            <span class="badge badge-error"><?= htmlspecialchars($statusRow); ?></span>
                                            <?php if ($catatanPenolakan !== ''): ?>
                                                <div class="alasan-penolakan">
                                                    <?= htmlspecialchars($catatanPenolakan); ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="catatan-kosong">Tidak ada catatan</div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>