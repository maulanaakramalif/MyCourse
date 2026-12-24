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
    <link rel="stylesheet" href="assets/css/pages/operator-validasi.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/pagination.css">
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

                <?php
                $riwayatPaged = $riwayat ?? [];
                $perPage      = $pagination['perPage'] ?? 10;
                $totalData    = $pagination['totalData'] ?? count($riwayatPaged);
                $totalPages   = $pagination['totalPages'] ?? 1;
                $currentPage  = $pagination['currentPage'] ?? 1;
                $offset       = $pagination['offset'] ?? 0;
                $search       = $pagination['search'] ?? '';
                $filterStatus = $pagination['status'] ?? '';
                $queryParams  = $_GET;
                ?>

                <div class="card assessor-table-card">
                    <form method="GET" action="index.php" class="table-toolbar">
                        <input type="hidden" name="action" value="semua_validasi">
                        <input type="text" name="search" class="search-input" placeholder="Cari nama, NIM, atau skema sertikom..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                        <select name="status" class="filter-select" aria-label="Filter status">
                            <option value="">Semua Status</option>
                            <option value="terverifikasi" <?= $filterStatus === 'terverifikasi' ? 'selected' : ''; ?>>Terverifikasi</option>
                            <option value="ditolak" <?= $filterStatus === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                        </select>
                        <button type="submit" class="btn-filter"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                        <?php if ($search !== '' || $filterStatus !== ''): ?>
                            <a href="index.php?action=semua_validasi" class="btn-reset">Reset</a>
                        <?php endif; ?>
                    </form>

                    <div class="simple-table">

                        <!-- jika data kosong -->
                        <?php if (empty($riwayatPaged)): ?>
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

                            <?php $no = $offset + 1; ?>
                            <?php foreach ($riwayatPaged as $row): ?>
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
                    <?php if ($totalData > 0 && $totalPages > 1): ?>
                        <nav class="pagination-nav" aria-label="Navigasi halaman">
                            <span class="pagination-info">
                                Menampilkan <?= $offset + 1; ?>–<?= min($offset + $perPage, $totalData); ?> dari <?= $totalData; ?> data
                            </span>
                            <div class="pagination-links">
                                <?php if ($currentPage > 1): ?>
                                    <?php $queryParams['page'] = $currentPage - 1; ?>
                                    <a class="page-btn" href="index.php?<?= htmlspecialchars(http_build_query($queryParams), ENT_QUOTES, 'UTF-8'); ?>">&laquo; Prev</a>
                                <?php else: ?>
                                    <span class="page-btn disabled">&laquo; Prev</span>
                                <?php endif; ?>

                                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                    <?php $queryParams['page'] = $p; ?>
                                    <a class="page-btn <?= $p === $currentPage ? 'active' : ''; ?>" href="index.php?<?= htmlspecialchars(http_build_query($queryParams), ENT_QUOTES, 'UTF-8'); ?>"><?= $p; ?></a>
                                <?php endfor; ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <?php $queryParams['page'] = $currentPage + 1; ?>
                                    <a class="page-btn" href="index.php?<?= htmlspecialchars(http_build_query($queryParams), ENT_QUOTES, 'UTF-8'); ?>">Next &raquo;</a>
                                <?php else: ?>
                                    <span class="page-btn disabled">Next &raquo;</span>
                                <?php endif; ?>
                            </div>
                        </nav>
                    <?php endif; ?>
                </div>
            </section>

        </main>
    </div>

    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>