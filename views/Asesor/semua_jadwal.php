<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course - Dashboard Assessor</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/pages/asesor-jadwal.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body>

    <div class="app">

        <main class="main">

            <header class="topbar">
                <div>
                    <span class="top-label">APLIKASI MANAJEMEN SERTIKOM</span>
                    <h2 id="pageTitle">Dashboard Assessor</h2>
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
                        <h1>Daftar Semua Jadwal Asesmen</h1>
                    </div>
                    <a type="button" class="secondary" href="index.php?action=dashboard_asesor">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card">

                <!-- jika data kosong -->
                    <?php if (empty($allJadwal)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="9" y1="15" x2="15" y2="15"></line>
                                </svg>
                            </div>
                            <h3>Jadwa Belum Tersedia</h3>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($allJadwal as $allJadwal): ?>
                        <div class="assessor-schedule">
                            <div class="schedule-row" style="display: flex; align-items: center; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <div class="schedule-date"><small><?= $allJadwal['tanggal'] ?></small></div>
                                    <div>
                                        <b><?= $allJadwal['nama_jadwal'] ?></b>
                                        <div><small style="color: #64748b;"><?= $allJadwal['waktu'] ?> · <?= $allJadwal['tempat'] ?> · <?= $allJadwal['nama_lengkap'] ?></small></div>
                                    </div>
                                </div>
                                <?php if ($allJadwal['status'] === 'terjadwal') { ?>
                                    <span class="status blue-status"><?= $allJadwal['status'] ?></span>
                                <?php } ?>

                                <?php if ($allJadwal['status'] === 'berlangsung') { ?>
                                    <span class="status yellow-status"><?= $allJadwal['status'] ?></span>
                                <?php } ?>

                                <?php if ($allJadwal['status'] === 'selesai') { ?>
                                    <span class="status green-status"><?= $allJadwal['status'] ?></span>
                                <?php } ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </section>

        </main>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>