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

        /* Badge Status */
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
            white-space: nowrap;
            border: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            color: #334155;
        }



        /* Terjadwal: Biru */
        .badge.badge-terjadwal,
        .badge-terjadwal {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        /* Berlangsung: Amber / Kuning */
        .badge.badge-berlangsung,
        .badge-berlangsung {
            background-color: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        /* Selesai: Hijau */
        .badge.badge-selesai,
        .badge-selesai {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        /* Tabel 8 kolom sejajar rapi */
        .assessor-table-card {
            width: 100%;
            padding: 0 !important;
            overflow: hidden;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .assessor-table-card .table-scroll {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .jadwal-table {
            width: 100%;
            min-width: 1020px;
            border-collapse: collapse;
            table-layout: auto;
            background: #ffffff;
        }

        .jadwal-table thead {
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
        }

        .jadwal-table th {
            padding: 14px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            text-align: center;
            white-space: nowrap;
            letter-spacing: 0.02em;
        }

        .jadwal-table td {
            padding: 14px 16px;
            font-size: 14px;
            color: #0f172a;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0;
            line-height: 1.45;
        }

        .jadwal-table tbody tr:last-child td {
            border-bottom: none;
        }

        .jadwal-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .aksi-dash {
            color: #94a3b8;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-update-data {
            display: inline-flex;
            align-items: center;
            justify-content: center;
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

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }

            .jadwal-table {
                min-width: 920px;
            }

            .jadwal-table th,
            .jadwal-table td {
                padding: 12px 12px;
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
                        <h3>Semua Riwayat Jadwal</h3>
                    </div>
                    <a class="btn-secondary" href="index.php?action=dashboard_operator">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card assessor-table-card">
                    <div class="table-scroll">
                        <?php if (empty($jadwalList)): ?>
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
                            <table class="jadwal-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Jadwal</th>
                                        <th>Waktu</th>
                                        <th>Tanggal</th>
                                        <th>Tempat</th>
                                        <th>Asesor</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($jadwalList as $row): ?>
                                        <?php
                                        $rawStatus = trim((string) ($row['status'] ?? ''));
                                        $statusKey = strtolower($rawStatus);
                                        $badgeClass = match ($statusKey) {
                                            'terjadwal' => 'badge-terjadwal',
                                            'berlangsung' => 'badge-berlangsung',
                                            'selesai' => 'badge-selesai',
                                            default => '',
                                        };
                                        ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($row['nama_jadwal'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($row['waktu'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($row['tanggal'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($row['tempat'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? ''); ?></td>
                                            <td>
                                                <span class="badge <?= $badgeClass; ?>">
                                                    <?= htmlspecialchars($rawStatus !== '' ? $rawStatus : '-'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($statusKey === 'terjadwal'): ?>
                                                    <button
                                                        type="button"
                                                        class="btn-update-data"
                                                        data-id="<?= htmlspecialchars($row['id_jadwal'] ?? ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-nama-jadwal="<?= htmlspecialchars($row['nama_jadwal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-waktu="<?= htmlspecialchars($row['waktu'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-tanggal="<?= htmlspecialchars($row['tanggal'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-tempat="<?= htmlspecialchars($row['tempat'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-id-user="<?= htmlspecialchars($row['id_user'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                                        data-status="<?= htmlspecialchars($row['status'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                        Update Data
                                                    </button>
                                                <?php else: ?>
                                                    <span class="aksi-dash">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
                            <h2>Update Jadwal</h2>
                        </div>
                        <button type="button" class="close-btn" onclick="closeUpdateModal()" aria-label="Tutup">&times;</button>
                    </div>

                    <form id="formUpdateJadwal" action="index.php?action=hasil_jadwal" method="POST" style="margin-top: 16px;">
                        <input type="hidden" name="form_type" value="updateJadwal">
                        <input type="hidden" id="edit_id_jadwal" name="id_jadwal" value="">

                        <div class="form-group">
                            <label for="edit_nama_jadwal">Nama Jadwal</label>
                            <input type="text" id="edit_nama_jadwal" name="nama_jadwal" class="form-control" required>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="edit_tanggal">Tanggal</label>
                                <input type="date" id="edit_tanggal" name="tanggal" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="edit_waktu">Waktu</label>
                                <input type="time" id="edit_waktu" name="waktu" class="form-control" step="1" required>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="edit_tempat">Tempat</label>
                                <input type="text" id="edit_tempat" name="tempat" class="form-control" required>
                            </div>


                            <div class="form-group">
                                <label for="input_asesor_jadwal">Asesor</label>
                                <select id="input_asesor_jadwal" name="id_user" class="form-control" required>
                                    <option value="" disabled selected>Pilih Asesor</option>
                                    <?php foreach ($asesor ?? [] as $itemAsesor): ?>
                                        <option value="<?= (int) $itemAsesor['id_user']; ?>">
                                            <?= htmlspecialchars($itemAsesor['nama_lengkap'] ?? ''); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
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
        const updateForm = document.getElementById('formUpdateJadwal');

        function normalizeTimeValue(rawTime) {
            if (!rawTime) return '';
            const trimmed = rawTime.trim();
            const match = trimmed.match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?/);
            if (!match) return trimmed;
            const hh = match[1].padStart(2, '0');
            const mm = match[2];
            const ss = match[3] ?? '00';
            return `${hh}:${mm}:${ss}`;
        }

        function normalizeDateValue(rawDate) {
            if (!rawDate) return '';
            const trimmed = rawDate.trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(trimmed)) return trimmed;
            const parsed = new Date(trimmed);
            if (Number.isNaN(parsed.getTime())) return '';
            const year = parsed.getFullYear();
            const month = String(parsed.getMonth() + 1).padStart(2, '0');
            const day = String(parsed.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function selectAssessorOption(selectEl, idUser, namaLengkap) {
            if (!selectEl) return;

            if (idUser && Array.from(selectEl.options).some((opt) => opt.value === String(idUser))) {
                selectEl.value = String(idUser);
                return;
            }

            const cleanName = (namaLengkap || '').trim().toLowerCase();
            if (cleanName) {
                const matched = Array.from(selectEl.options).find(
                    (opt) => opt.textContent.trim().toLowerCase() === cleanName
                );
                if (matched) {
                    selectEl.value = matched.value;
                    return;
                }
            }

            selectEl.selectedIndex = 0;
        }

        function openUpdateModal(button) {
            if (!updateModal || !button) return;

            if (updateForm) {
                updateForm.reset();
            }

            const {
                id = '',
                    idUser = '',
                    namaJadwal = '',
                    waktu = '',
                    tanggal = '',
                    tempat = '',
                    namaLengkap = '',
                    status = ''
            } = button.dataset;

            const idInput = document.getElementById('edit_id_jadwal');
            const namaJadwalInput = document.getElementById('edit_nama_jadwal');
            const waktuInput = document.getElementById('edit_waktu');
            const tanggalInput = document.getElementById('edit_tanggal');
            const tempatInput = document.getElementById('edit_tempat');
            const asesorSelect = document.getElementById('input_asesor_jadwal');
            const statusSelect = document.getElementById('edit_status');

            if (idInput) idInput.value = id;
            if (namaJadwalInput) namaJadwalInput.value = namaJadwal;
            if (waktuInput) waktuInput.value = normalizeTimeValue(waktu);
            if (tanggalInput) tanggalInput.value = normalizeDateValue(tanggal);
            if (tempatInput) tempatInput.value = tempat;

            selectAssessorOption(asesorSelect, idUser, namaLengkap);

            if (statusSelect) {
                Array.from(statusSelect.options).forEach((opt) => {
                    if (opt.dataset.customOption === 'true') {
                        opt.remove();
                    }
                });

                const cleanStatus = status.trim();
                const matchedOption = Array.from(statusSelect.options).find(
                    (opt) => opt.value.toLowerCase() === cleanStatus.toLowerCase()
                );

                if (matchedOption) {
                    statusSelect.value = matchedOption.value;
                } else if (cleanStatus !== '') {
                    const customOption = new Option(cleanStatus, cleanStatus, true, true);
                    customOption.dataset.customOption = 'true';
                    statusSelect.add(customOption);
                } else {
                    statusSelect.selectedIndex = 0;
                }
            }

            updateModal.classList.add('is-open', 'active', 'show');
            updateModal.setAttribute('aria-hidden', 'false');
        }

        function closeUpdateModal() {
            if (!updateModal) return;

            updateModal.classList.remove('is-open', 'active', 'show');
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
        <?php unset($_SESSION['sertifikasi_success']) ?>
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
        <?php unset($_SESSION['sertifikasi_error']) ?>
    <?php endif; ?>
</body>

</html>