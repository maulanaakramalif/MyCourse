<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Dashboard Operator - Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="stylesheet" href="assets/css/pages/operator-dashboard.css">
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
                        <div class="avatar small"><?= htmlspecialchars($inisial ?? ''); ?></div>
                        <div class="profil-user">
                            <span class="nama"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?></span>
                            <span class="role"><?= htmlspecialchars($_SESSION['role'] ?? ''); ?></span>
                        </div>
                    </div>
                    <a href="/index.php?action=logout" class="btn-logout">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar
                    </a>
                </div>
            </header>

            <section id="admin" class="page role-page operator-page active">

                <!-- TABEL VERIFIKASI BERKAS PESERTA -->
                <div class="card admin-table-card" id="verifikasi">
                    <div class="card-head">
                        <div>
                            <h3>Daftar Berkas Pendaftaran Peserta</h3>
                        </div>
                        <div class="card-actions">
                            <a class="btn-secondary" href="index.php?action=semua_validasi">
                                <i class="fa-solid fa-arrow-right"></i> Riwayat
                            </a>
                        </div>
                    </div>

                    <div class="simple-table table-verifikasi">
                        <?php if (empty($pendaftaran)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Peserta Terbaru</h3>
                            </div>
                        <?php else: ?>
                            <div class="simple-row table-title">
                                <span>NIM & Nama</span>
                                <span>Skema Sertikom</span>
                                <span>Berkas Persyaratan</span>
                                <span>Status Pendaftaran</span>
                                <span>Update Data</span>
                            </div>

                            <?php foreach ($pendaftaran as $row): ?>
                                <form action="index.php?action=dashboard_operator" method="POST" class="form-verifikasi-berkas">
                                    <input type="hidden" name="form_type" value="validasi">
                                    <input type="hidden" name="id_pendaftaran" value="<?= (int) $row['id_pendaftaran']; ?>">
                                    <div class="simple-row">
                                        <div>
                                            <b><?= htmlspecialchars($row['nama_lengkap'] ?? ''); ?></b><br>
                                            <small style="color:#64748b;"><?= htmlspecialchars($row['nim'] ?? '-'); ?></small>
                                        </div>
                                        <span><?= htmlspecialchars($row['nama_sertifikasi'] ?? ''); ?></span>
                                        <div>
                                            <a href="uploads/<?= htmlspecialchars($row['berkas'] ?? ''); ?>" target="_blank" class="btn btn-action-view">
                                                <i class="fa-solid fa-file-pdf"></i> Berkas
                                            </a>
                                        </div>
                                        <div class="action-group">
                                            <select name="status" class="status-select" required>
                                                <option value="pending" <?= (($row['status'] ?? '') === 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                <option value="terverifikasi" <?= (($row['status'] ?? '') === 'terverifikasi') ? 'selected' : ''; ?>>Terverifikasi</option>
                                                <option value="ditolak" <?= (($row['status'] ?? '') === 'ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                                            </select>
                                            <input type="text" name="catatan" class="catatan-ditolak" placeholder="Alasan ditolak..." style="display: none; margin-top: 6px;">
                                        </div>
                                        <div class="action-group">
                                            <?php
                                            $sudahSelesai = (($row['status'] ?? '') === 'terverifikasi' && !empty($row['id_jadwal']));
                                            $kelasTombol  = $sudahSelesai ? 'btn-disabled' : 'btn-action-approve';
                                            $statusAtribut = $sudahSelesai ? 'disabled style="background-color: #63666a; cursor: not-allowed;"' : '';
                                            ?>
                                            <button type="submit" class="<?= $kelasTombol; ?>" <?= $statusAtribut; ?>>Submit</button>
                                        </div>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- REKAP JUMLAH DAN DAFTAR PESERTA -->
                <div class="card admin-table-card" id="rekap">
                    <div class="card-head">
                        <div>
                            <h3>Rekapitulasi Pendaftaran</h3>
                        </div>
                    </div>

                    <div class="simple-table table-rekap" id="table-rekap-pendaftaran">

                        <div class="simple-row table-title">
                            <span>Jenis Sertifikasi</span>
                            <span>Jumlah Pendaftar</span>
                            <span>Jumlah Yang Lulus</span>
                            <span>Jumlah Yang Gagal</span>
                            <span>Aksi</span>
                        </div>

                        <?php foreach ($rekapPendaftaran as $rekap): ?>
                            <?php if ((int) ($rekap['jumlah_pendaftar'] ?? 0) !== 0): ?>
                                <div class="simple-row">
                                    <span><?= htmlspecialchars($rekap['nama_sertifikasi'] ?? ''); ?></span>
                                    <span><?= (int) ($rekap['jumlah_pendaftar'] ?? 0); ?></span>
                                    <span><?= (int) ($rekap['jumlah_lulus'] ?? 0); ?></span>
                                    <span><?= (int) ($rekap['jumlah_gagal'] ?? 0); ?></span>
                                    <span>
                                        <a class="btn-secondary" href="index.php?action=export_rekap&id_sertifikasi=<?= (int) $rekap['id_sertifikasi']; ?>">
                                            <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> Ekspor PDF
                                        </a>
                                    </span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- TABEL INPUT JADWAL -->
                <div class="card admin-table-card" id="jadwal">
                    <div class="card-head">
                        <div>
                            <h3>Input Jadwal</h3>
                        </div>
                        <div class="card-actions">
                            <a class="btn-secondary" href="index.php?action=hasil_jadwal">
                                <i class="fa-solid fa-arrow-right"></i> Riwayat
                            </a>
                        </div>
                    </div>

                    <div class="simple-table table-rekap table-input-jadwal" id="table-jadwal">
                        <div class="simple-row table-title">
                            <span>Nama Jadwal</span>
                            <span>Waktu</span>
                            <span>Tempat</span>
                            <span>Tanggal</span>
                            <span>Asesor</span>
                            <span>Aksi</span>
                        </div>

                        <form action="index.php?action=dashboard_operator" method="POST">
                            <input type="hidden" name="form_type" value="jadwal">
                            <div class="simple-row">
                                <span><textarea type="text" aria-label="Nama Jadwal" name="nama_jadwal" required></textarea></span>
                                <span><input type="time" aria-label="Waktu" name="waktu" required></span>
                                <span><textarea type="text" aria-label="Tempat" name="tempat" required></textarea></span>
                                <?php
                                $tzJadwal = new \DateTimeZone('Asia/Jakarta');
                                // Pakai 'tomorrow' jika ingin melebihi hari ini (mulai besok), atau 'today' jika hari ini masih boleh dipilih
                                $minTanggalJadwal = (new \DateTimeImmutable('tomorrow', $tzJadwal))->format('Y-m-d');
                                ?>
                                <span>
                                    <input
                                        type="date"
                                        aria-label="Tanggal"
                                        name="tanggal"
                                        min="<?= htmlspecialchars($minTanggalJadwal, ENT_QUOTES, 'UTF-8'); ?>"
                                        required>
                                </span>
                                <span>
                                    <select id="input_asesor_jadwal" name="id_user" aria-label="Asesor" required>
                                        <option value="" disabled selected>Asesor</option>
                                        <?php foreach ($asesor ?? [] as $itemAsesor): ?>
                                            <option value="<?= (int) $itemAsesor['id_user']; ?>">
                                                <?= htmlspecialchars($itemAsesor['nama_lengkap'] ?? ''); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                                <span><button class="btn-action-approve" type="submit">Submit</button></span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- TABEL INPUT SERTIFIKASI -->
                <div class="card admin-table-card" id="sertifikasi">
                    <div class="card-head">
                        <div>
                            <h3>Input Sertifikasi</h3>
                        </div>
                        <div class="card-actions">
                            <a class="btn-secondary" href="index.php?action=hasil_sertifikasi">
                                <i class="fa-solid fa-arrow-right"></i> Riwayat
                            </a>
                        </div>
                    </div>

                    <div class="simple-table table-rekap table-input-sertifikasi" id="table-sertifikasi">
                        <div class="simple-row table-title">
                            <span>Nama Sertifikasi</span>
                            <span>Deskripsi</span>
                            <span>Persyaratan</span>
                            <span>Jadwal</span>
                            <span>Kuota</span>
                            <span>Aksi</span>
                        </div>

                        <form action="index.php?action=dashboard_operator" method="POST">
                            <input type="hidden" name="form_type" value="sertifikasi">
                            <div class="simple-row">
                                <span><textarea type="text" name="nama_sertifikasi" aria-label="Sertifikasi" required></textarea></span>
                                <span><textarea type="text" name="deskripsi" aria-label="Deskripsi" required></textarea></span>
                                <span><textarea type="text" name="persyaratan" aria-label="Persyaratan" required></textarea></span>
                                <span>
                                    <select name="id_jadwal" aria-label="Jadwal" required>
                                        <option value="" disabled selected>Pilih Jadwal</option>
                                        <?php foreach ($jadwalList ?? [] as $jadwal): ?>
                                            <?php if (($jadwal['status'] ?? '') === 'terjadwal'): ?>
                                                <option value="<?= (int) $jadwal['id_jadwal']; ?>">
                                                    <?= htmlspecialchars($jadwal['nama_jadwal'] ?? ''); ?> (<?= htmlspecialchars($jadwal['tanggal'] ?? ''); ?> <?= htmlspecialchars(substr($jadwal['waktu'] ?? '', 0, 5)); ?>)
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </span>
                                <span><input type="number" name="kuota" aria-label="Kuota" min="1" required></span>
                                <span><button class="btn-action-approve" type="submit">Submit</button></span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- TABEL INPUT SERTIFIKAT -->
                <div class="card admin-table-card" id="sertifikat">
                    <div class="card-head">
                        <div>
                            <h3>Sertifikat</h3>
                        </div>
                        <div class="card-actions">
                            <a class="btn-secondary" href="index.php?action=hasil_sertifikat">
                                <i class="fa-solid fa-arrow-right"></i> Riwayat
                            </a>
                        </div>
                    </div>

                    <div class="simple-table table-rekap table-input-sertifikat" id="table-sertifikat">

                        <?php if (empty($getPeserta)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Peserta Terbaru</h3>
                            </div>
                        <?php else: ?>

                            <div class="simple-row table-title">
                                <span>Nama & NIM</span>
                                <span>Sertifikasi</span>
                                <span>Nilai</span>
                                <span>Keterangan</span>
                                <span>File Sertifikat</span>
                                <span>Nomor Sertifikat</span>
                                <span>Aksi</span>
                            </div>

                            <?php foreach ($getPeserta as $cert): ?>
                                <form action="index.php?action=dashboard_operator" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="form_type" value="sertifikat">
                                    <input type="hidden" name="id_pendaftaran" value="<?= (int) ($cert['id_pendaftaran'] ?? 0); ?>">
                                    <div class="simple-row">
                                        <div>
                                            <b><?= htmlspecialchars($cert['nama_lengkap'] ?? ''); ?></b><br>
                                            <small style="color:#64748b;"><?= htmlspecialchars($cert['nim'] ?? '-'); ?></small>
                                        </div>
                                        <span><?= htmlspecialchars($cert['nama_sertifikasi'] ?? ''); ?></span>
                                        <span><?= htmlspecialchars($cert['nilai'] ?? '-'); ?></span>
                                        <span class="badge-lulus"><?= htmlspecialchars($cert['status'] ?? '-'); ?></span>
                                        <span>
                                            <input type="file" name="file_sertifikat" aria-label="File Sertifikat" accept=".pdf" required>
                                        </span>
                                        <span>
                                            <input type="text" name="nomor_sertifikat" value="<?= htmlspecialchars($cert['nomor_sertifikat'] ?? ''); ?>" placeholder="Nomor Sertifikat" aria-label="Nomor Sertifikat" required>
                                        </span>
                                        <span>
                                            <button class="btn-action-approve" type="submit">Submit</button>
                                        </span>
                                    </div>
                                </form>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($_SESSION['login_success'])): ?>
        <div class="js-flash" hidden data-mode="dialog" data-icon="success" data-title="Berhasil Login!" data-text="<?= htmlspecialchars($_SESSION['login_success'], ENT_QUOTES, 'UTF-8'); ?>" data-timer="1000"></div>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sertifikasi_success'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_success'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sertifikasi_error'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_error'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['input jadwal berhasil'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="<?= htmlspecialchars($_SESSION['input jadwal berhasil'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['input jadwal berhasil']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['input jadwal gagal'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="<?= htmlspecialchars($_SESSION['input jadwal gagal'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['input jadwal gagal']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['verifikasi_success'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="<?= htmlspecialchars($_SESSION['verifikasi_success'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['verifikasi_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['verifikasi_error'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="<?= htmlspecialchars($_SESSION['verifikasi_error'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['verifikasi_error']); ?>
    <?php endif; ?>

    <!-- memunculkan input alasan jika ditolak -->

    <script src="assets/js/flash.js"></script>
    <script src="assets/js/pages/operator-dashboard.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>