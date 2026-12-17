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

        /* Modal Update Sertifikasi */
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

        textarea.form-control {
            min-height: 76px;
            resize: vertical;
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

        /* Badge */
        .badge {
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
            border: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            color: #334155;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
            flex-shrink: 0;
        }

        .badge.badge-success,
        .badge-success {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        .badge.badge-error,
        .badge-error {
            background-color: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        /* Tabel 7 kolom sejajar rapi */
        .assessor-table-card {
            overflow: hidden;
            border-radius: 12px;
        }

        .assessor-table-card .simple-table {
            width: 100% !important;
            overflow-x: auto;
        }

        .assessor-table-card .simple-row {
            display: grid !important;
            grid-template-columns: 56px minmax(150px, 1.3fr) minmax(160px, 1.5fr) minmax(150px, 1.4fr) minmax(180px, 1.5fr) 80px minmax(120px, 1fr) !important;
            align-items: center !important;
            justify-items: center !important;
            column-gap: 14px !important;
            width: 100% !important;
            min-width: 890px;
            padding: 16px 20px !important;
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
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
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
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-update-data:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .assessor-table-card .simple-row {
                grid-template-columns: 48px repeat(6, minmax(120px, 1fr)) !important;
                column-gap: 10px !important;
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
                        <h3>Semua Riwayat Sertifikasi</h3>
                    </div>
                    <a class="btn-secondary" href="index.php?action=dashboard_operator">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card assessor-table-card">
                    <div class="simple-table">

                        <?php if (empty($sertifikasi)): ?>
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
                                <span>No</span>
                                <span>Nama Sertifikasi</span>
                                <span>Deskripsi</span>
                                <span>Persyaratan</span>
                                <span>Jadwal</span>
                                <span>Kuota</span>
                                <span>Aksi</span>
                            </div>

                            <?php $no = 1; ?>
                            <?php foreach ($sertifikasi as $row): ?>
                                <div class="simple-row">
                                    <span><?= $no++; ?></span>
                                    <span><?= htmlspecialchars($row['nama_sertifikasi'] ?? ''); ?></span>
                                    <span><?= htmlspecialchars($row['deskripsi'] ?? ''); ?></span>
                                    <span><?= htmlspecialchars($row['persyaratan'] ?? ''); ?></span>
                                    <span><?= htmlspecialchars(($row['tanggal'] ?? '') . ' / ' . ($row['waktu'] ?? '') . ' / ' . ($row['tempat'] ?? '')); ?></span>
                                    <span><?= htmlspecialchars($row['kuota'] ?? ''); ?></span>
                                    <div>
                                        <button
                                            type="button"
                                            class="btn-update-data"
                                            data-id="<?= htmlspecialchars($row['id_sertifikasi'] ?? ($row['id'] ?? '')); ?>"
                                            data-id-jadwal="<?= htmlspecialchars($row['id_jadwal'] ?? ''); ?>"
                                            data-nama="<?= htmlspecialchars($row['nama_sertifikasi'] ?? ''); ?>"
                                            data-deskripsi="<?= htmlspecialchars($row['deskripsi'] ?? ''); ?>"
                                            data-persyaratan="<?= htmlspecialchars($row['persyaratan'] ?? ''); ?>"
                                            data-kuota="<?= htmlspecialchars($row['kuota'] ?? ''); ?>">
                                            Update Data
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

            <!-- Modal Update Data Sertifikasi -->
            <div id="updateSertifikasiModal" class="modal-panel" aria-hidden="true">
                <div class="modal-card">
                    <div class="modal-head">
                        <div>
                            <span class="label">FORM UPDATE DATA</span>
                            <h2>Update Sertifikasi</h2>
                        </div>
                        <button type="button" class="close-btn" onclick="closeUpdateModal()" aria-label="Tutup">&times;</button>
                    </div>

                    <form action="index.php?action=hasil_sertifikasi" method="POST" style="margin-top: 16px;">
                        <input type="hidden" id="edit_id_sertifikasi" name="id_sertifikasi" value="">

                        <div class="form-group">
                            <label for="edit_nama_sertifikasi">Nama Sertifikasi</label>
                            <input type="text" id="edit_nama_sertifikasi" name="nama_sertifikasi" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="edit_deskripsi">Deskripsi</label>
                            <textarea id="edit_deskripsi" name="deskripsi" class="form-control" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="edit_persyaratan">Persyaratan</label>
                            <textarea id="edit_persyaratan" name="persyaratan" class="form-control" required></textarea>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="edit_tempat">Jadwal</label>
                                <select id="edit_id_jadwal" name="id_jadwal" class="form-control" aria-label="Jadwal" required>
                                    <?php foreach ($jadwalList as $jadwal): ?>
                                        <?php if ($jadwal['status'] === 'terjadwal'): ?>
                                        <option value="<?= (int) $jadwal['id_jadwal']; ?>">
                                            <?= htmlspecialchars($jadwal['nama_jadwal']); ?> (<?= htmlspecialchars($jadwal['tanggal']); ?> <?= htmlspecialchars(substr($jadwal['waktu'], 0, 5)); ?>)
                                        </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="edit_kuota">Kuota</label>
                                <input type="number" id="edit_kuota" name="kuota" class="form-control" min="1" required>
                            </div>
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
        const updateModal = document.getElementById('updateSertifikasiModal');
        const editId = document.getElementById('edit_id_sertifikasi');
        const editNama = document.getElementById('edit_nama_sertifikasi');
        const editDeskripsi = document.getElementById('edit_deskripsi');
        const editPersyaratan = document.getElementById('edit_persyaratan');
        const editJadwal = document.getElementById('edit_id_jadwal');
        const editKuota = document.getElementById('edit_kuota');

        function openUpdateModal() {
            updateModal.classList.add('active');
            updateModal.setAttribute('aria-hidden', 'false');
        }

        function closeUpdateModal() {
            updateModal.classList.remove('active');
            updateModal.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('.btn-update-data').forEach((button) => {
            button.addEventListener('click', () => {
                editId.value = button.dataset.id || '';
                editNama.value = button.dataset.nama || '';
                editDeskripsi.value = button.dataset.deskripsi || '';
                editPersyaratan.value = button.dataset.persyaratan || '';
                editJadwal.value = button.dataset.idJadwal || '';
                editKuota.value = button.dataset.kuota || '';

                openUpdateModal();
            });
        });

        updateModal.addEventListener('click', (event) => {
            if (event.target === updateModal) {
                closeUpdateModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && updateModal.classList.contains('active')) {
                closeUpdateModal();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($_SESSION['sertifikasi_success'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end', // Pojok kanan atas ('top-start', 'bottom-end', 'bottom-start')
                showConfirmButton: false,
                timer: 2000, // Nutup otomatis dalam 3 detik
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            // Tinggal panggil ini untuk menampilkan:
            Toast.fire({
                icon: 'success', // bisa diganti: 'error', 'warning', 'info'
                title: '<?= htmlspecialchars($_SESSION['sertifikasi_success']); ?>'
            });
        </script>
        <?php unset($_SESSION['sertifikasi_success']) ?>
    <?php endif; ?>

<?php if (!empty($_SESSION['sertifikasi_error'])): ?>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end', // Pojok kanan atas ('top-start', 'bottom-end', 'bottom-start')
                showConfirmButton: false,
                timer: 2000, // Nutup otomatis dalam 3 detik
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            // Tinggal panggil ini untuk menampilkan:
            Toast.fire({
                icon: 'error', // bisa diganti: 'error', 'warning', 'info'
                title: '<?= htmlspecialchars($_SESSION['sertifikasi_error']); ?>'
            });
        </script>
        <?php unset($_SESSION['sertifikasi_error']) ?>
    <?php endif; ?>    
</body>

</html>