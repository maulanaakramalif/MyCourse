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
    <link rel="stylesheet" href="assets/css/pages/asesor-penilaian.css">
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
                        <h1>Daftar Peserta</h1>
                    </div>
                    <a type="button" class="secondary" href="index.php?action=dashboard_asesor">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
                <div class="card assessor-table-card">
                    <div class="simple-table">
                        <div class="simple-row table-title">
                            <span>Peserta</span>
                            <span>Sertikom</span>
                            <span>Jadwal Asesmen</span>
                            <span>Nilai</span>
                            <span>status</span>
                            <span>Aksi</span>
                        </div>

                        <!-- jika data kosong -->
                        <?php if (empty($getNilai)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Peserta yang Dinilai</h3>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($getNilai as $getNilai): ?>
                            <div class="simple-row">
                                <span><?= $getNilai['peserta'] ?></span>
                                <span><?= $getNilai['nama_sertifikasi'] ?></span>
                                <span><?= $getNilai['tanggal']  ?></span>
                                <span><?= $getNilai['nilai'] ?></span>

                                <?php if ($getNilai['status'] === 'lulus'): ?>
                                    <span class="status-badge kompeten"><?= $getNilai['status']  ?></span>
                                <?php endif; ?>

                                <?php if ($getNilai['status'] === 'tidak_lulus'): ?>
                                    <span class="status-badge belum-kompeten"><?= $getNilai['status'] ?></span>
                                <?php endif; ?>

                                <div>
                                    <button type="button" class="table-btn btn-action btn-input-nilai" onclick="openScoreForm()"
                                        data-id-pendaftaran="<?= $getNilai['id_pendaftaran']; ?>"
                                        data-nama-peserta="<?= $getNilai['peserta']; ?>"
                                        data-nama-sertifikasi="<?= $getNilai['nama_sertifikasi']; ?>"
                                        data-nilai-peserta="<?= $getNilai['nilai']; ?>">
                                        Update Nilai
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- modal update nilai -->
                <div id="scorePanel" class="modal-panel">
                    <div class="modal-card">
                        <div class="modal-head">
                            <div>
                                <span class="label">FORM UPDATE PENILAIAN</span>
                                <h2 id="nama_peserta">Nama: </h2>
                                <h2 id="nama_sertifikasi">Sertifikasi: </h2>
                            </div>
                            <button type="button" class="close-btn" onclick="closeScoreForm()">&times;</button>
                        </div>

                        <form class="modal-body" style="margin-top: 15px;" action="index.php?action=semua_penilaian" method="POST">

                            <input type="hidden" id="modal_id_pendaftaran" name="id_pendaftaran" value="">
                            <input type="hidden" id="status" name="status" value="">

                            <div class="form-group" style="margin-bottom: 15px;">
                                <label for="nilai" style="display: block; margin-bottom: 5px; font-weight: 500;">Update Nilai</label>
                                <input name="nilai" id="nilai" type="number" min="0" max="100" placeholder="0 - 100" required style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </div>

                            <div class="form-group" style="margin-bottom: 20px;">
                                <label for="status_tampil" style="display: block; margin-bottom: 5px; font-weight: 500;">Hasil</label>
                                <input type="text" readonly id="status_tampil" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </div>

                            <button type="submit" class="primary btn-modal-close">Simpan</button>
                        </form>
                    </div>
                </div>

            </section>

        </main>
    </div>


    <script src="assets/js/pages/asesor-penilaian.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>