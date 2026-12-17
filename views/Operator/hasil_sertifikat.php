<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course - Dashboard Operator</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        body {
            display: block;
            background: #f8fafc;
            color: #0f172a;
        }

        .app,
        .main {
            padding-top: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin: 0 !important;
            width: 100% !important;
        }

        .main {
            min-height: 100vh;
            background: #f8fafc;
        }

        .page {
            padding: 24px clamp(16px, 3vw, 40px);
        }

        .topbar {
            min-height: 80px;
            margin: 0 !important;
            border-radius: 0 !important;
            width: 100% !important;
            padding: 14px clamp(16px, 3vw, 40px);
            gap: 16px;
        }

        @media (max-width: 650px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding-top: 14px;
                padding-bottom: 14px;
            }

            .top-right {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Modal Update Sertifikat */
        .modal-panel {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-panel.active {
            display: flex;
        }

        .modal-card {
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 22px 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.18);
            border: 1px solid #e2e8f0;
            animation: modalFadeIn 0.16s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-head .label {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #2563eb;
            margin-bottom: 4px;
        }

        .modal-head h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
        }

        .close-btn {
            background: #f1f5f9;
            border: none;
            color: #475569;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .close-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            width: 100%;
            padding: 9px 11px;
            font-size: 14px;
            color: #0f172a;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .form-control[readonly] {
            background-color: #f8fafc;
            color: #475569;
        }

        input[type="file"].form-control {
            padding: 6px;
            font-size: 12px;
            border-style: dashed;
            background-color: #f8fafc;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .btn-cancel-modal {
            padding: 9px 16px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #475569;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .btn-save-modal {
            padding: 9px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            background-color: #2563eb;
            color: #ffffff;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-save-modal:hover {
            background-color: #1d4ed8;
        }

        .profil-user {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .nama {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .role {
            font-size: 12px;
            font-weight: 400;
            color: #6b7280;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background-color: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            max-width: 480px;
            margin: 32px auto;
        }

        .empty-icon {
            margin-bottom: 16px;
        }

        .empty-state h3 {
            margin: 0 0 8px;
            font-size: 1.25rem;
            color: #1e293b;
        }

        /* Badge Lulus */
        .badge-lulus {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            border-radius: 999px;
            text-transform: capitalize;
            letter-spacing: 0.01em;
            white-space: nowrap;
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            box-shadow: 0 1px 2px rgba(4, 120, 87, 0.08);
        }


        /* Tabel 7 kolom sejajar rapi */
        .assessor-table-card {
            overflow: hidden;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        .assessor-table-card .simple-table {
            width: 100% !important;
            overflow-x: auto;
        }

        .assessor-table-card .simple-row {
            display: grid !important;
            grid-template-columns: minmax(170px, 1.4fr) minmax(160px, 1.3fr) 85px 120px minmax(160px, 1.2fr) minmax(130px, 1fr) 125px !important;
            align-items: center !important;
            justify-items: center !important;
            column-gap: 14px !important;
            width: 100% !important;
            min-width: 980px;
            padding: 15px 20px !important;
            border-bottom: 1px solid #e2e8f0;
        }

        .assessor-table-card .simple-row:last-child {
            border-bottom: none;
        }

        .assessor-table-card .simple-row.table-title {
            font-weight: 600;
            font-size: 13px;
            color: #475569;
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            padding-top: 14px !important;
            padding-bottom: 14px !important;
        }

        .assessor-table-card .simple-row.table-title>span {
            text-transform: capitalize;
            letter-spacing: 0.02em;
        }

        .assessor-table-card .simple-row>span,
        .assessor-table-card .simple-row>div {
            text-align: center !important;
            justify-self: center !important;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .btn-update-data {
            margin: 0 auto !important;
            white-space: nowrap;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid #bfdbfe;
            background-color: #eff6ff;
            color: #1d4ed8;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .btn-update-data:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .file-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            text-decoration: none;
        }

        .file-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .assessor-table-card .simple-row {
                grid-template-columns: minmax(150px, 1.3fr) minmax(140px, 1.2fr) 75px 110px minmax(140px, 1.1fr) 115px 115px !important;
                column-gap: 10px !important;
                min-width: 900px;
                padding: 12px 14px !important;
                font-size: 13px;
            }
        }
    </style>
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

    <script>
        const updateModal = document.getElementById('updateSertifikatModal');
        const updateForm = document.getElementById('formUpdateSertifikat');

        function openUpdateModal(button) {
            if (!updateModal || !button) return;

            if (updateForm) {
                updateForm.reset();
            }

            const {
                id = '',
                nama = '',
                nim = '',
                sertifikasi = '',
                nilai = '',
                status = '',
                nomor = ''
            } = button.dataset;

            document.getElementById('edit_id_pendaftaran').value = id;
            document.getElementById('edit_nama_peserta').value = nama;
            document.getElementById('edit_nim_peserta').value = nim;
            document.getElementById('edit_nama_sertifikasi').value = sertifikasi;
            document.getElementById('edit_nilai').value = nilai;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_nomor_sertifikat').value = nomor;

            updateModal.classList.add('active');
            updateModal.setAttribute('aria-hidden', 'false');
        }

        function closeUpdateModal() {
            if (!updateModal) return;

            updateModal.classList.remove('active');
            updateModal.setAttribute('aria-hidden', 'true');
        }

        document.addEventListener('click', function(event) {
            const btn = event.target.closest('.btn-update-data');
            if (btn) {
                openUpdateModal(btn);
                return;
            }

            if (event.target === updateModal) {
                closeUpdateModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && updateModal && updateModal.getAttribute('aria-hidden') === 'false') {
                closeUpdateModal();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($_SESSION['sertifikasi_success'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            Toast.fire({
                icon: 'success',
                title: '<?= htmlspecialchars($_SESSION['sertifikasi_success'], ENT_QUOTES, 'UTF-8'); ?>'
            });
        </script>
        <?php unset($_SESSION['sertifikasi_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sertifikasi_error'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            Toast.fire({
                icon: 'error',
                title: '<?= htmlspecialchars($_SESSION['sertifikasi_error'], ENT_QUOTES, 'UTF-8'); ?>'
            });
        </script>
        <?php unset($_SESSION['sertifikasi_error']); ?>
    <?php endif; ?>
</body>

</html>