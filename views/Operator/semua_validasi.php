<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course - Dashboard Assessor</title>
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

        .btn-modal-close {
            display: block;
            width: 100%;
            max-width: 120px;
            margin: 20px auto 0 auto;
            padding: 8px 16px;
            font-size: 14px;
            text-align: center;
        }

        .view-score-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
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

        /* badge */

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
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        

        /* Status: Terverifikasi / Berhasil */
        .badge.badge-success,
        .badge-success {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #a7f3d0;
        }

        /* Status: Ditolak / Error */
        .badge.badge-error,
        .badge-error {
            background-color: #fef2f2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .alasan-penolakan {
            margin-top: 6px;
            font-size: 12px;
            line-height: 1.4;
            color: #991b1b;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 6px;
            padding: 5px 8px;
            max-width: 240px;
        }

        .catatan-kosong {
            margin-top: 6px;
            font-size: 12px;
            color: #94a3b8;
        }

        /* Tabel 5 kolom sejajar rapi */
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
            grid-template-columns: 64px minmax(180px, 1.5fr) minmax(160px, 1.4fr) minmax(120px, 1fr) minmax(170px, 1.25fr) !important;
            align-items: center !important;
            justify-items: center !important;
            column-gap: 16px !important;
            width: 100% !important;
            min-width: 730px;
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

        .assessor-table-card .simple-row .btn-input-nilai {
            margin: 0 auto !important;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .view-score-grid {
                grid-template-columns: 1fr;
            }

            .assessor-table-card .simple-row {
                grid-template-columns: 52px repeat(3, minmax(115px, 1fr)) minmax(150px, 1.2fr) !important;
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
                        <h3>Semua Riwayat Validasi Pendaftaran</h3>
                    </div>
                    <a class="btn-secondary" href="index.php?action=dashboard_operator">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <div class="card assessor-table-card">
                    <div class="simple-table">

                        <!-- jika data kosong -->
                        <?php if (empty($riwayat)): ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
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
                                <span>NIM & Nama Peserta</span>
                                <span>Skema Sertikom</span>
                                <span>Berkas</span>
                                <span>Status Akhir</span>
                            </div>

                            <?php $no = 1; ?>
                            <?php foreach ($riwayat as $row): ?>
                                <?php
                                $statusRow = $row['status_pendaftaran'] ?? '';
                                $catatanPenolakan = trim((string) ($row['catatan'] ?? ''));
                                ?>
                                <div class="simple-row">
                                    <span><?= $no++; ?></span>
                                    <div>
                                        <b><?= htmlspecialchars($row['nama_lengkap']); ?></b><br>
                                        <small style="color:#64748b;"><?= htmlspecialchars($row['nim'] ?? '-'); ?></small>
                                    </div>
                                    <span><?= htmlspecialchars($row['nama_sertifikasi']); ?></span>
                                    <div>
                                        <a href="uploads/<?= htmlspecialchars($row['berkas']); ?>" class="btn btn-action-view">
                                            <i class="fa-solid fa-file-pdf"></i> Berkas
                                        </a>
                                    </div>
                                    <div>
                                        <?php if ($statusRow === 'terverifikasi'): ?>
                                            <span class="badge badge-success"><?= htmlspecialchars($statusRow); ?></span>
                                            <div class="catatan-kosong">-</div>
                                        <?php else: ?>
                                            <span class="badge badge-error"><?= htmlspecialchars($statusRow); ?></span>
                                            <?php if ($catatanPenolakan !== ''): ?>
                                                <div class="alasan-penolakan">
                                                    <?= htmlspecialchars($catatanPenolakan); ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="catatan-kosong">Tidak ada catatan</div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        </main>
    </div>

</body>

</html>