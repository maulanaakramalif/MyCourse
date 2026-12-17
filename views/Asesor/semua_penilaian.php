<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course - Dashboard Assessor</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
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



        .btn-modal-close {
            display: block;
            width: 100%;
            max-width: 120px;
            /* Batasi lebar maksimal tombol */
            margin: 20px auto 0 auto;
            /* Posisi di tengah */
            padding: 8px 16px;
            font-size: 14px;
            text-align: center;
        }

        .view-score-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .detail-item {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        .detail-item small {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }

        .detail-item strong {
            font-size: 24px;
            color: #0f172a;
            margin-top: 4px;
        }

        /* Tombol Tutup Memanjang di Bawah */
        .btn-full-close {
            width: 100% !important;
            max-width: 100% !important;
            padding: 10px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .profil-user {
            display: flex;
            flex-direction: column;
            gap: 2px;
            /* Jarak tipis antara nama dan pangkat */
        }

        .nama {
            font-size: 16px;
            font-weight: 600;
            /* Agak tebal agar kontras */
            color: #111827;
        }

        .role {
            font-size: 12px;
            /* Ukuran lebih kecil */
            font-weight: 300;
            /* Tipis (bisa pakai 300 atau 400) */
            color: #6b7280;
            /* Warna abu-abu lembut khas sub-label */
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background-color: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            max-width: 480px;
            margin: 40px auto;
        }

        .empty-icon {
            margin-bottom: 16px;
        }

        .empty-state h3 {
            margin: 0 0 8px;
            font-size: 1.25rem;
            color: #1e293b;
        }

        .empty-state p {
            margin: 0 0 24px;
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.5;
        }

        .btn-daftar {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .btn-daftar:hover {
            background-color: #1d4ed8;
        }

        /* Perbaikan Tabel Daftar Peserta agar melebar penuh dan sejajar rapi sampai kanan */
        .assessor-table-card .simple-table {
            width: 100% !important;
            overflow-x: auto;
        }

        .assessor-table-card .simple-row {
            display: grid !important;
            grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
            align-items: center !important;
            justify-items: center !important;
            column-gap: 16px !important;
            width: 100% !important;
            padding: 16px 20px !important;
            box-sizing: border-box !important;
            border-bottom: 1px solid #e2e8f0;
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
        }

        .assessor-table-card .simple-row .btn-input-nilai {
            margin: 0 auto !important;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .assessor-table-card .simple-row {
                grid-template-columns: repeat(6, minmax(105px, 1fr)) !important;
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

    <script>
        const labelNamaPeserta = document.getElementById('nama_peserta');
        const labelSertifikasi = document.getElementById('nama_sertifikasi');
        const modalIdPendaftaran = document.getElementById('modal_id_pendaftaran');
        const nilai = document.getElementById('nilai');

        const inputNilai = document.getElementById('nilai');
        const inputStatus = document.getElementById('status');
        const inputStatusTampil = document.getElementById('status_tampil');

        const prefixNama = labelNamaPeserta.textContent;
        const prefixSertifikasi = labelSertifikasi.textContent;

        function updateStatusOtomatis() {
            const nilai = inputNilai.value.trim();

            if (nilai === '') {
                inputStatus.value = '';
                return;
            }

            inputStatus.value = nilai >= 70 ? 'lulus' : 'tidak_lulus';
            inputStatusTampil.value = nilai >= 70 ? 'Lulus' : 'Tidak lulus';
        }

        inputNilai.addEventListener('input', updateStatusOtomatis);
        inputNilai.addEventListener('change', updateStatusOtomatis);

        document.querySelectorAll('.btn-input-nilai').forEach((button) => {
            button.addEventListener('click', () => {
                modalIdPendaftaran.value = button.dataset.idPendaftaran || '';
                labelNamaPeserta.textContent = prefixNama + (button.dataset.namaPeserta || '');
                labelSertifikasi.textContent = prefixSertifikasi + (button.dataset.namaSertifikasi || '');
                nilai.value = button.dataset.nilaiPeserta || '';
            });
        })

        function openScoreForm() {
            document.getElementById('scorePanel').classList.add('active');

        }

        function closeScoreForm() {
            document.getElementById('scorePanel').classList.remove('active');
        }
    </script>

</body>

</html>