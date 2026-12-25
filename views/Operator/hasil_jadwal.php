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
    <link rel="stylesheet" href="assets/css/pages/operator-jadwal.css">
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
                    <a class="btn-secondary" href="index.php?action=dashboard_operator#jadwal">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>

                <?php
                $jadwalPaged  = $jadwalList ?? [];
                $perPage      = $pagination['perPage'] ?? 10;
                $totalData    = $pagination['totalData'] ?? count($jadwalPaged);
                $totalPages   = $pagination['totalPages'] ?? 1;
                $currentPage  = $pagination['currentPage'] ?? 1;
                $offset       = $pagination['offset'] ?? 0;
                $search       = $pagination['search'] ?? '';
                $filterStatus = $pagination['status'] ?? '';
                $filterTgl    = $pagination['tanggal'] ?? '';
                $queryParams  = $_GET;
                ?>

                <div class="card assessor-table-card">
                    <form method="GET" action="index.php" class="table-toolbar">
                        <input type="hidden" name="action" value="hasil_jadwal">
                        <input type="text" name="search" class="search-input" placeholder="Cari nama jadwal, tempat, atau asesor..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                        <select name="status" class="filter-select" aria-label="Filter status">
                            <option value="">Semua Status</option>
                            <option value="terjadwal" <?= $filterStatus === 'terjadwal' ? 'selected' : ''; ?>>Terjadwal</option>
                            <option value="berlangsung" <?= $filterStatus === 'berlangsung' ? 'selected' : ''; ?>>Berlangsung</option>
                            <option value="selesai" <?= $filterStatus === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                        <input type="date" name="tanggal" class="filter-select" value="<?= htmlspecialchars($filterTgl, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Filter tanggal">
                        <button type="submit" class="btn-filter"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                        <?php if ($search !== '' || $filterStatus !== '' || $filterTgl !== ''): ?>
                            <a href="index.php?action=hasil_jadwal" class="btn-reset">Reset</a>
                        <?php endif; ?>
                    </form>

                    <div class="table-scroll">
                        <?php if (empty($jadwalPaged)): ?>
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
                                    <?php $no = $offset + 1; ?>
                                    <?php foreach ($jadwalPaged as $row): ?>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (!empty($_SESSION['sertifikasi_success'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="success" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_success'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_success']) ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['sertifikasi_error'])): ?>
        <div class="js-flash" hidden data-mode="toast" data-icon="error" data-title="<?= htmlspecialchars($_SESSION['sertifikasi_error'], ENT_QUOTES, 'UTF-8'); ?>"></div>
        <?php unset($_SESSION['sertifikasi_error']) ?>
    <?php endif; ?>
    <script src="assets/js/flash.js"></script>
    <script src="assets/js/pages/operator-jadwal.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>