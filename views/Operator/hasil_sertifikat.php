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
    <link rel="stylesheet" href="assets/css/pages/operator-sertifikat.css">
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

            <section id="schedulePage" class="page">

                <div class="page-head" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h3>Riwayat & Data Sertifikat</h3>
                    </div>
                    <a class="btn-secondary" href="index.php?action=dashboard_operator">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <?php $rowsSertifikat = is_array($cert ?? null) ? $cert : []; ?>

                <div class="card assessor-table-card">
                    <div class="simple-table">

                        <?php if (empty($rowsSertifikat)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <h3>Belum Ada Riwayat</h3>
                            </div>
                        <?php else: ?>
                            <div class="simple-row table-title">
                                <span>Nama & NIM</span>
                                <span>Sertifikasi</span>
                                <span>Nilai</span>
                                <span>Keterangan</span>
                                <span>Nomor Sertifikat</span>
                                <span>File</span>
                                <span>Aksi</span>
                            </div>

                            <?php foreach ($rowsSertifikat as $row): ?>
                                <?php
                                    $rawStatus = trim((string) ($row['status'] ?? ''));
                                    $isLulus = in_array(strtolower($rawStatus), ['lulus', 'kompeten', 'passed'], true);
                                    $fileSertifikat = trim((string) ($row['file_sertifikat'] ?? ($row['berkas_sertifikat'] ?? '')));
                                ?>
                                <div class="simple-row">
                                    <div>
                                        <b><?= htmlspecialchars($row['nama_lengkap'] ?? ''); ?></b><br>
                                        <small style="color:#64748b;"><?= htmlspecialchars($row['nim'] ?? '-'); ?></small>
                                    </div>
                                    <span><?= htmlspecialchars($row['nama_sertifikasi'] ?? ''); ?></span>
                                    <span><?= htmlspecialchars($row['nilai'] ?? '-'); ?></span>
                                    <span>
                                        <?php if ($isLulus): ?>
                                            <span class="badge-lulus"><?= htmlspecialchars($rawStatus); ?></span>
                                        <?php else: ?>
                                            <?= htmlspecialchars($rawStatus !== '' ? $rawStatus : '-'); ?>
                                        <?php endif; ?>
                                    </span>
                                    <span><?= htmlspecialchars($row['nomor_sertifikat'] ?? '-'); ?></span>
                                    <span>
                                        <?php if ($fileSertifikat !== ''): ?>
                                            <a href="sertifikat/<?= htmlspecialchars($fileSertifikat, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="file-link">
                                                <i class="fa-solid fa-file-pdf"></i> Lihat File
                                            </a>
                                        <?php else: ?>
                                            <span style="color:#94a3b8;">-</span>
                                        <?php endif; ?>
                                    </span>
                                    <div>
                                        <button
                                            type="button"
                                            class="btn-update-data"
                                            data-id="<?= htmlspecialchars($row['id_pendaftaran'] ?? ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_lengkap'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            data-nim="<?= htmlspecialchars($row['nim'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            data-sertifikasi="<?= htmlspecialchars($row['nama_sertifikasi'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            data-nilai="<?= htmlspecialchars($row['nilai'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            data-status="<?= htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                            data-nomor="<?= htmlspecialchars($row['nomor_sertifikat'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            Update Data
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

            <!-- Modal Update Data Sertifikat -->
            <div id="updateSertifikatModal" class="modal-panel" aria-hidden="true">
                <div class="modal-card">
                    <div class="modal-head">
                        <div>
                            <span class="label">FORM UPDATE SERTIFIKAT</span>
                            <h2>Update Data Sertifikat</h2>
                        </div>
                        <button type="button" class="close-btn" onclick="closeUpdateModal()" aria-label="Tutup">&times;</button>
                    </div>

                    <form id="formUpdateSertifikat" action="index.php?action=hasil_sertifikat" method="POST" enctype="multipart/form-data" style="margin-top: 16px;">
                        <input type="hidden" id="edit_id_pendaftaran" name="id_pendaftaran" value="">

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="edit_nama_peserta">Nama Peserta</label>
                                <input type="text" id="edit_nama_peserta" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                                <label for="edit_nim_peserta">NIM</label>
                                <input type="text" id="edit_nim_peserta" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="edit_nama_sertifikasi">Skema Sertifikasi</label>
                            <input type="text" id="edit_nama_sertifikasi" class="form-control" readonly>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="edit_nilai">Nilai</label>
                                <input type="text" id="edit_nilai" name="nilai" class="form-control" readonly>
                            </div>

                            <div class="form-group">
                                <label for="edit_status">Keterangan</label>
                                <input type="text" id="edit_status" name="status" class="form-control" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="edit_nomor_sertifikat">Nomor Sertifikat</label>
                            <input type="text" id="edit_nomor_sertifikat" name="nomor_sertifikat" class="form-control" placeholder="Masukkan nomor sertifikat" required>
                        </div>

                        <div class="form-group">
                            <label for="edit_file_sertifikat">File Sertifikat (PDF)</label>
                            <input type="file" id="edit_file_sertifikat" name="file_sertifikat" class="form-control" accept=".pdf">
                        </div>

                        <div class="modal-actions">
                            <button type="button" class="btn-cancel-modal" onclick="closeUpdateModal()">Batal</button>
                            <button type="submit" class="btn-save-modal">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($_SESSION['sertifikasi_success'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_success'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sertifikasi_error'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_error'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_error']); ?>
    <?php endif; ?>
    <script src="assets/js/flash.js"></script>
    <script src="assets/js/pages/operator-sertifikat.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>