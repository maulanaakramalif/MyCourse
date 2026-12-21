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
    <link rel="stylesheet" href="assets/css/pages/asesor-dashboard.css">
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

            <section id="assessor" class="page active">
                <div class="page-head">
                    <div>
                        <h1>Dashboard Assessor</h1>
                        <p>Kelola dan input nilai hasil peserta</p>
                    </div>
                </div>

                <div class="role-stats">
                    <div class="role-stat">
                        <span>Jumlah Jadwal</span>
                        <strong><?= $countJadwal ?></strong>
                        <small>Asesmen</small>
                    </div>
                    <div class="role-stat">
                        <span>Total</span>
                        <strong><?= $countpeserta ?></strong>
                        <small>Peserta</small>
                    </div>
                    <div class="role-stat">
                        <span>Sudah Dinilai</span>
                        <strong><?= $countNotEmptyNilai  ?></strong>
                        <small>Peserta</small>
                    </div>
                    <div class="role-stat">
                        <span>Belum Dinilai</span>
                        <strong><?= $countEmptynilai  ?></strong>
                        <small>Peserta</small>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <div>
                            <h3>Jadwal Terdekat</h3>
                        </div>
                        <a type="button" class="secondary" href="index.php?action=semua_jadwal">Lihat Semua</a>
                    </div>
                    <!-- jika data kosong -->
                    <?php if (empty($getJadwal)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="9" y1="15" x2="15" y2="15"></line>
                                </svg>
                            </div>
                            <h3>Belum Ada Jadwal Terdekat Untuk Anda</h3>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($getJadwal as $getJadwal): ?>
                        <div class="assessor-schedule">
                            <div class="schedule-row">
                                <div class="schedule-date"><b></b><small><?= $getJadwal['tanggal'] ?></small></div>
                                <div>
                                    <b><?= $getJadwal['nama_jadwal'] ?></b>
                                    <span><?= $getJadwal['waktu'] ?> · <?= $getJadwal['tempat'] ?></span>
                                </div>
                                <?php if ($getJadwal['status'] === 'terjadwal') { ?>
                                    <span class="status blue-status"><?= $getJadwal['status'] ?></span>
                                <?php } ?>

                                <?php if ($getJadwal['status'] === 'berlangsung') { ?>
                                    <span class="status yellow-status"><?= $getJadwal['status'] ?></span>
                                <?php } ?>

                                <?php if ($getJadwal['status'] === 'selesai') { ?>
                                    <span class="status green-status"><?= $getJadwal['status'] ?></span>
                                <?php } ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="card assessor-table-card">
                    <div class="card-head">
                        <div>

                            <h3>Daftar Peserta </h3>
                        </div>
                        <a type="button" class="secondary" href="index.php?action=semua_penilaian">Riwayat Penilaian</a>
                    </div>
                    <div class="simple-table">
                        <div class="simple-row table-title">
                            <span>Peserta</span>
                            <span>Sertikom</span>
                            <span>Jadwal</span>
                            <span>Aksi</span>
                        </div>

                        <!-- jika data kosong -->
                        <?php if (empty($getInputNilai)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Peserta Terbaru</h3>
                            </div>
                        <?php endif; ?>

                        <?php foreach ($getInputNilai as $getInputNilai): ?>
                            <div class="simple-row">
                                <span><?= $getInputNilai['peserta'] ?></span>
                                <span><?= $getInputNilai['nama_sertifikasi'] ?></span>
                                <span><?= $getInputNilai['tanggal']  ?></span>
                                <div>
                                    <button type="button" class="table-btn btn-action btn-input-nilai" onclick="openScoreForm()"
                                        data-id-pendaftaran="<?= $getInputNilai['id_pendaftaran']; ?>"
                                        data-nama-peserta="<?= $getInputNilai['peserta']; ?>"
                                        data-nama-sertifikasi="<?= $getInputNilai['nama_sertifikasi']; ?>">
                                        Input Nilai
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>


                <!-- modal input nilai -->
                <div id="scorePanel" class="modal-panel">
                    <div class="modal-card">
                        <div class="modal-head">
                            <div>
                                <span class="label">FORM PENILAIAN</span>
                                <h2 id="nama_peserta">Nama: </h2>
                                <h2 id="nama_sertifikasi">Sertifikasi: </h2>
                            </div>
                            <button type="button" class="close-btn" onclick="closeScoreForm()">&times;</button>
                        </div>

                        <form class="modal-body" style="margin-top: 15px;" action="index.php?action=dashboard_asesor" method="POST">

                            <input type="hidden" id="modal_id_pendaftaran" name="id_pendaftaran" value="">
                            <input type="hidden" id="status" name="status" value="">

                            <div class="form-group" style="margin-bottom: 15px;">
                                <label for="nilai" style="display: block; margin-bottom: 5px; font-weight: 500;">Nilai Akhir</label>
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
                <!-- ================================== -->
            </section>

        </main>
    </div>


    <script src="assets/js/pages/asesor-dashboard.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>