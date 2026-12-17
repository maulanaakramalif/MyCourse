<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Dashboard Operator - Manajemen Sertikom</title>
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

        .topbar {
            min-height: 80px;
            margin: 0 !important;
            border-radius: 0 !important;
            width: 100% !important;
            padding: 14px clamp(16px, 3vw, 40px);
            gap: 16px;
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

        #admin.operator-page {
            display: flex !important;
            flex-direction: column;
            gap: 24px;
            width: 100%;
            max-width: 1480px;
            margin: 0 auto !important;
            padding: 28px clamp(16px, 3vw, 40px) 48px;
        }

        #admin.operator-page .admin-table-card {
            width: 100%;
            margin: 0 !important;
            padding: clamp(18px, 2vw, 28px);
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
        }

        #admin.operator-page .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        /* Base Simple Table & Grid Row */
        #admin.operator-page .simple-table {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }

        #admin.operator-page .simple-table form {
            display: contents;
        }

        #admin.operator-page .simple-table .simple-row {
            display: grid;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        #admin.operator-page .simple-table .simple-row:last-child,
        #admin.operator-page .simple-table form:last-child .simple-row {
            border-bottom: none;
        }

        #admin.operator-page .simple-table .simple-row.table-title {
            font-weight: 600;
            font-size: 13px;
            color: #475569;
            background: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
        }

        #admin.operator-page .simple-table .simple-row>div,
        #admin.operator-page .simple-table .simple-row>span {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        #admin.operator-page .simple-table input:not([type="file"]),
        #admin.operator-page .simple-table select {
            width: 100%;
            min-width: 0;
            padding: 8px 10px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }

        #admin.operator-page .simple-table input:focus,
        #admin.operator-page .simple-table select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        #admin.operator-page .simple-table input[type="file"] {
            width: 100%;
            max-width: 210px;
            font-size: 12px;
        }

        /* 1. Tabel Verifikasi Berkas (5 kolom) */
        #admin.operator-page .table-verifikasi .simple-row {
            grid-template-columns: minmax(180px, 1.5fr) minmax(180px, 1.5fr) minmax(130px, 1fr) minmax(165px, 1.1fr) minmax(120px, 0.9fr);
            justify-items: center;
            text-align: center;
            min-width: 820px;
        }

        #admin.operator-page .table-verifikasi .simple-row>div,
        #admin.operator-page .table-verifikasi .simple-row>span {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        #admin.operator-page .table-verifikasi .action-group {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* 2. Tabel Rekapitulasi Pendaftaran (5 kolom) */
        #admin.operator-page #table-rekap-pendaftaran .simple-row {
            grid-template-columns: minmax(190px, 1.6fr) repeat(3, minmax(120px, 1fr)) minmax(130px, 0.9fr);
            min-width: 740px;
        }

        #admin.operator-page #table-rekap-pendaftaran .simple-row>span:not(:first-child) {
            text-align: center;
        }

        #admin.operator-page #table-rekap-pendaftaran .simple-row>span:last-child {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* 3. Tabel Input Sertifikasi (6 kolom) */
        #admin.operator-page .table-input-sertifikasi .simple-row {
            grid-template-columns: minmax(160px, 1.2fr) minmax(180px, 1.3fr) minmax(180px, 1.3fr) minmax(180px, 1.3fr) minmax(90px, 0.7fr) minmax(110px, 0.8fr);
            min-width: 980px;
        }

        /* 4. Tabel Input Jadwal (6 kolom) */
        #admin.operator-page .table-input-jadwal .simple-row {
            grid-template-columns: minmax(160px, 1.3fr) minmax(120px, 0.9fr) minmax(160px, 1.2fr) minmax(145px, 1fr) minmax(160px, 1.1fr) minmax(110px, 0.8fr);
            min-width: 900px;
        }

        /* 5. Tabel Sertifikat (7 kolom sesuai header) */
        #admin.operator-page .table-input-sertifikat .simple-row {
            grid-template-columns: minmax(165px, 1.3fr) minmax(165px, 1.3fr) 85px 115px minmax(180px, 1.2fr) minmax(165px, 1.2fr) 110px;
            justify-items: center;
            text-align: center;
            min-width: 1040px;
        }

        #admin.operator-page .table-input-sertifikat .simple-row>div,
        #admin.operator-page .table-input-sertifikat .simple-row>span {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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
            margin-bottom: 14px;
        }

        .empty-state h3 {
            margin: 0 0 8px;
            font-size: 1.15rem;
            color: #1e293b;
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

            #admin.operator-page {
                gap: 16px;
                padding-top: 18px;
            }

            #admin.operator-page .card-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .card-actions {
                width: 100%;
            }

            .card-actions .btn-secondary {
                flex: 1;
            }
        }

        /* Badge khusus untuk status Lulus */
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

        input[type="file"] {
            width: 100%;
            max-width: 220px;
            padding: 5px;
            font-size: 12px;
            color: #475569;
            background-color: #f8fafc;
            border: 1px dashed #94a3b8;
            border-radius: 8px;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        input[type="file"]:hover {
            border-color: #2563eb;
            background-color: #eff6ff;
        }

        input[type="file"]:focus-visible {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        input[type="file"]::file-selector-button {
            margin-right: 8px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            background-color: #dbeafe;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #2563eb;
            color: #ffffff;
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

            <section id="admin" class="page role-page operator-page active">

                <!-- TABEL VERIFIKASI BERKAS PESERTA -->
                <div class="card admin-table-card">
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
                <div class="card admin-table-card">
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
                                <div class="simple-row" data-peserta="<?= htmlspecialchars($rekap['daftar_peserta'] ?? ''); ?>">
                                    <span><?= htmlspecialchars($rekap['nama_sertifikasi'] ?? ''); ?></span>
                                    <span><?= (int) ($rekap['jumlah_pendaftar'] ?? 0); ?></span>
                                    <span><?= (int) ($rekap['jumlah_lulus'] ?? 0); ?></span>
                                    <span><?= (int) ($rekap['jumlah_gagal'] ?? 0); ?></span>
                                    <span>
                                        <button class="btn-secondary" type="button" onclick="exportRekapRow(this)">
                                            <i class="fa-solid fa-file-pdf" style="color: #dc2626;"></i> Ekspor PDF
                                        </button>
                                    </span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>
                </div>

                <!-- TABEL INPUT JADWAL -->
                <div class="card admin-table-card">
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
                                <span><input type="text" aria-label="Nama Jadwal" name="nama_jadwal" required></span>
                                <span><input type="time" aria-label="Waktu" name="waktu" required></span>
                                <span><input type="text" aria-label="Tempat" name="tempat" required></span>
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
                <div class="card admin-table-card">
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
                                <span><input type="text" name="nama_sertifikasi" aria-label="Sertifikasi" required></span>
                                <span><input type="text" name="deskripsi" aria-label="Deskripsi" required></span>
                                <span><input type="text" name="persyaratan" aria-label="Persyaratan" required></span>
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
                <div class="card admin-table-card">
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
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Login!',
                text: <?= json_encode($_SESSION['login_success']); ?>,
                timer: 1000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>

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
                title: <?= json_encode($_SESSION['sertifikasi_success']); ?>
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
                title: <?= json_encode($_SESSION['sertifikasi_error']); ?>
            });
        </script>
        <?php unset($_SESSION['sertifikasi_error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['input jadwal berhasil'])): ?>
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
                title: <?= json_encode($_SESSION['input jadwal berhasil']); ?>
            });
        </script>
        <?php unset($_SESSION['input jadwal berhasil']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['input jadwal gagal'])): ?>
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
                title: <?= json_encode($_SESSION['input jadwal gagal']); ?>
            });
        </script>
        <?php unset($_SESSION['input jadwal gagal']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['verifikasi_success'])): ?>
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
                title: <?= json_encode($_SESSION['verifikasi_success']); ?>
            });
        </script>
        <?php unset($_SESSION['verifikasi_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['verifikasi_error'])): ?>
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
                title: <?= json_encode($_SESSION['verifikasi_error']); ?>
            });
        </script>
        <?php unset($_SESSION['verifikasi_error']); ?>
    <?php endif; ?>

    <!-- memunculkan input alasan jika ditolak -->
    <script>
        document.addEventListener('change', function(e) {
            if (!e.target.matches('.form-verifikasi-berkas .status-select')) return;
            const group = e.target.closest('.action-group');
            const input = group ? group.querySelector('.catatan-ditolak') : null;
            if (!input) return;

            const isDitolak = e.target.value === 'ditolak';
            input.style.display = isDitolak ? '' : 'none';
            input.required = isDitolak;
            if (!isDitolak) input.value = '';
            if (isDitolak) input.focus();
        });
    </script>
    <script>
       function formatStatusNilai(rawStatus) {
    const normalized = (rawStatus || '').trim().toLowerCase();
    if (normalized === 'lulus') {
        return { text: 'Lulus', bg: '#dcfce7', color: '#166534', border: '#86efac' };
    }
    if (normalized === 'tidak_lulus' || normalized === 'tidak lulus' || normalized === 'gagal') {
        return { text: 'Tidak Lulus', bg: '#fee2e2', color: '#991b1b', border: '#fca5a5' };
    }
    return { text: 'Belum Dinilai', bg: '#f1f5f9', color: '#475569', border: '#cbd5e1' };
}

function exportRekapRow(button) {
    const row = button.closest('.simple-row');
    const table = document.getElementById('table-rekap-pendaftaran');
    if (!row || !table) {
        throw new Error('Baris atau tabel rekapitulasi tidak ditemukan.');
    }

    const headings = Array.from(table.querySelector('.table-title').children);
    const cells = Array.from(row.children);
    const escapeHtml = function (value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            };
            return entities[character];
        });
    };

    const namaSertifikasi = cells[0].textContent.trim();
    const tanggalCetak = new Date().toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });

    // Ringkasan rekap (tanpa kolom Aksi)
    const printableSummaryCells = cells.slice(0, headings.length - 1).map(function (cell, index) {
        const label = headings[index].textContent.trim();
        const val = cell.textContent.trim();
        const isNumber = index > 0;
        return '<tr>' +
            '<th>' + escapeHtml(label) + '</th>' +
            '<td' + (isNumber ? ' class="num"' : '') + '>' + escapeHtml(val) + '</td>' +
            '</tr>';
    }).join('');

    // Daftar peserta: format tiap item -> "nama|nim|nilai|status"
    const rawPeserta = (row.getAttribute('data-peserta') || '').trim();
    const pesertaList = rawPeserta ? rawPeserta.split('||') : [];

    const daftarPesertaRows = pesertaList.length > 0
        ? pesertaList.map(function (item, idx) {
            const parts = item.split('|').map(function (p) { return p.trim(); });
            const nama = parts[0] || '-';
            const nim = parts[1] || '-';
            const nilai = parts[2] || '-';
            const status = formatStatusNilai(parts[3]);

            return '<tr>' +
                '<td class="center">' + (idx + 1) + '</td>' +
                '<td class="nama">' + escapeHtml(nama) + '</td>' +
                '<td class="mono center">' + escapeHtml(nim) + '</td>' +
                '<td class="center bold">' + escapeHtml(nilai) + '</td>' +
                '<td class="center">' +
                '<span class="status-badge" style="background:' + status.bg + ';color:' + status.color + ';border-color:' + status.border + ';">' +
                escapeHtml(status.text) +
                '</span>' +
                '</td>' +
                '</tr>';
        }).join('')
        : '<tr><td colspan="5" class="center muted" style="padding:16px;">Belum ada data peserta.</td></tr>';

    const printWindow = window.open('', '_blank', 'width=900,height=700');

    if (!printWindow) {
        alert('Jendela ekspor diblokir browser. Izinkan pop-up untuk menyimpan rekap sebagai PDF.');
        return;
    }

    printWindow.addEventListener('load', function () {
        printWindow.focus();
        printWindow.print();
    });

    printWindow.document.open();
    printWindow.document.write(
        '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">' +
        '<title>Rekap Pendaftaran - ' + escapeHtml(namaSertifikasi) + '</title>' +
        '<style>' +
        '* { box-sizing: border-box; }' +
        'body { font-family: "Segoe UI", Arial, sans-serif; color: #0f172a; margin: 28px 36px; line-height: 1.45; }' +
        '.doc-header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1e293b; padding-bottom: 12px; margin-bottom: 20px; }' +
        '.doc-title { font-size: 20px; font-weight: 700; margin: 0 0 4px; }' +
        '.doc-subtitle { font-size: 13px; color: #334155; margin: 0; }' +
        '.doc-meta { text-align: right; font-size: 11.5px; color: #64748b; }' +
        'h2 { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; color: #1e293b; margin: 22px 0 10px; }' +
        'table { width: 100%; border-collapse: collapse; }' +
        'th, td { border: 1px solid #cbd5e1; padding: 8px 11px; font-size: 12.5px; vertical-align: middle; }' +
        '.summary-table { max-width: 520px; }' +
        '.summary-table th { width: 55%; background: #f8fafc; text-align: left; font-weight: 600; color: #334155; }' +
        '.summary-table td.num { text-align: right; font-weight: 600; }' +
        '.peserta-table thead th { background: #f1f5f9; font-weight: 700; }' +
        '.peserta-table tbody tr:nth-child(even) { background: #fcfcfd; }' +
        '.center { text-align: center; }' +
        '.bold { font-weight: 600; }' +
        '.muted { color: #64748b; }' +
        '.mono { font-family: Consolas, "Courier New", monospace; font-size: 12px; white-space: nowrap; }' +
        '.nama { text-transform: capitalize; }' +
        '.status-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; border: 1px solid transparent; white-space: nowrap; }' +
        '.doc-footer { margin-top: 24px; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }' +
        '@page { size: A4 portrait; margin: 16mm; }' +
        '@media print {' +
        '  body { margin: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }' +
        '  tr { page-break-inside: avoid; }' +
        '}' +
        '</style></head><body>' +
        '<div class="doc-header">' +
        '  <div>' +
        '    <h1 class="doc-title">Rekapitulasi Pendaftaran Sertifikasi</h1>' +
        '    <p class="doc-subtitle">Jenis Sertifikasi: <strong>' + escapeHtml(namaSertifikasi) + '</strong></p>' +
        '  </div>' +
        '  <div class="doc-meta">Dicetak pada:<br><strong>' + escapeHtml(tanggalCetak) + '</strong></div>' +
        '</div>' +
        '<h2>Ringkasan Rekapitulasi</h2>' +
        '<table class="summary-table"><tbody>' + printableSummaryCells + '</tbody></table>' +
        '<h2>Daftar Peserta</h2>' +
        '<table class="peserta-table">' +
        '<thead><tr>' +
        '<th style="width:6%;" class="center">No</th>' +
        '<th>Nama Peserta</th>' +
        '<th style="width:20%;" class="center">NIM</th>' +
        '<th style="width:12%;" class="center">Nilai</th>' +
        '<th style="width:18%;" class="center">Status Nilai</th>' +
        '</tr></thead>' +
        '<tbody>' + daftarPesertaRows + '</tbody>' +
        '</table>' +
        '<div class="doc-footer">Dokumen ini dihasilkan otomatis dari sistem rekapitulasi pendaftaran sertifikasi.</div>' +
        '</body></html>'
    );
    printWindow.document.close();
}
    </script>

</body>

</html>