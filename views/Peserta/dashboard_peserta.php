<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - Manajemen Sertikom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .scheme-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 15px;
        }

        .scheme-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .scheme-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .scheme-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .scheme-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .scheme-desc {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .scheme-requirements {
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 15px;
        }

        .scheme-requirements h5 {
            margin: 0 0 6px 0;
            font-size: 0.8rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .scheme-requirements ul {
            margin: 0;
            padding-left: 18px;
            font-size: 0.825rem;
            color: #334155;
        }

        .scheme-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .quota-info {
            font-size: 0.85rem;
            color: #059669;
            font-weight: 600;
        }

        .btn-apply {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-apply:hover {
            background-color: #1d4ed8;
        }

        .btn-apply.disabled {
            background-color: #63666a;
            /* Warna abu-abu */
            /* Warna teks abu-abu redup */
            cursor: not-allowed;
            /* Mengubah kursor jadi tanda dilarang */
            box-shadow: none;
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
    </style>
</head>

<body>
    <?php
    include __DIR__ . '/../Layouts/sidebar.php';
    ?>
    <div class="main-content">
        <header class="topbar">
            <div>
                <span class="top-label">APLIKASI MANAJEMEN SERTIKOM</span>
                <h2 id="pageTitle">Dashboard</h2>
            </div>
            <div class="top-right">
                <div class="top-user">
                    <div class="avatar small"><?= $inisial; ?></div>
                    <span><?= $_SESSION['nama_lengkap']; ?></span>
                </div>
            </div>
        </header>

        <div class="container">
            <div class="welcome-card">
                <h2>Selamat Datang di MY COURSE, Website Sertifikasi Kompetensi!</h2>
                <p style="margin-top: 6px; opacity: 0.9;">Pantau status pendaftaran, jadwal pelaksanaan, hingga penerbitan sertifikat resmi kamu di sini.</p>
            </div>

            <!-- Ringkasan Informasi -->
            <div class="stats-grid">
                <div class="card">
                    <div style="font-size:0.85rem; color:#64748b; font-weight:600;">KEUNGGULAN</div>
                    <div style="font-size:1.1rem; font-weight:700; margin-top:4px;">Sertifikasi Standar BNSP</div>
                    <span class="badge badge-success">Terakreditasi Resmi</span>
                </div>
                <div class="card">
                    <div style="font-size:0.85rem; color:#64748b; font-weight:600;">KETERSEDIAAN SERTIFIKASI</div>
                    <div style="font-size:1.1rem; font-weight:700; margin-top:4px;"><?= $totalSertifikasi ?></div>
                    <span class="badge badge-success">Pendaftaran Dibuka</span>
                </div>
                <div class="card">
                    <div style="font-size:0.85rem; color:#64748b; font-weight:600;">TOTAL KUOTA TERSEDIA</div>
                    <div style="font-size:1.1rem; font-weight:700; margin-top:4px;"><?= $totalKuota ?></div>
                    <span class="badge badge-success">Pengajuan Cepat</span>
                </div>
            </div>

            <!-- Alur Pendaftaran & Sertifikasi -->
            <?php
            $daftarLangkah = [
                1 => ['judul' => '1. Pendaftaran',   'ikon' => 'fa-solid fa-file-pen'],
                2 => ['judul' => '2. Validasi',      'ikon' => 'fa-solid fa-user-check'],
                3 => ['judul' => '3. Ujian Seleksi', 'ikon' => 'fa-solid fa-pen-to-square'],
                4 => ['judul' => '4. Hasil',         'ikon' => 'fa-solid fa-award'],
            ];
            ?>

            <h3 class="section-title"><i class="fa-solid fa-list-check"></i> Alur Pendaftaran & Sertifikasi</h3>

            <div class="stepper">
                <?php foreach ($daftarLangkah as $stepNum => $item): ?>
                    <?php
                    if ($stepNum < $currentStep) {
                        $classStatus = 'completed';
                        $ikonTampil  = 'fa-solid fa-check';
                    } elseif ($stepNum === $currentStep) {
                        $classStatus = 'active';
                        $ikonTampil  = $item['ikon'];
                    } else {
                        $classStatus = '';
                        $ikonTampil  = $item['ikon'];
                    }
                    ?>

                    <div class="step <?= $classStatus ?>">
                        <div class="step-icon"><i class="<?= $ikonTampil ?>"></i></div>
                        <div style="font-size:0.85rem;"><?= $item['judul'] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>


            <!-- Daftar Jenis Sertikom yang Tersedia -->
            <h3 class="section-title" style="margin-top: 30px;"><i class="fa-solid fa-graduation-cap"></i> Skema Sertifikasi Kompetensi Tersedia</h3>
            <div class="scheme-grid">
                <!-- jika data kosong -->
                <?php if (empty($cardSertifikasi)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="9" y1="15" x2="15" y2="15"></line>
                            </svg>
                        </div>
                        <h3>Belum Ada Sertifikasi Kompetensi yang terbuka</h3>
                    </div>
                <?php endif; ?>
                <!-- Card 1 -->
                <?php foreach ($cardSertifikasi as $card): ?>
                    <?php
                    $sisakuota = $PesertaController->countKuota((int) $card['id_sertifikasi']);
                    $kuota = $card['kuota'];
                    ?>
                    <div class="scheme-card">
                        <div>
                            <div class="scheme-header">
                                <div class="scheme-title">
                                    <?= $card['nama_sertifikasi']; ?>
                                </div>
                                <?php if ($sisakuota < $kuota): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php endif; ?>
                                <?php if ($sisakuota === $kuota): ?>
                                    <span class="badge badge-error">Ditutup</span>
                                <?php endif; ?>
                            </div>
                            <div class="scheme-desc">
                                <?= $card['deskripsi']; ?>
                            </div>
                            <div class="scheme-requirements">
                                <h5>Jadwal Pelaksanaan:</h5>
                                <ul>
                                    <li>Tanggal: <?= $card['tanggal'] ?></li>
                                    <li>Waktu: <?= date('H:i', strtotime($card['waktu'])) . ' WIB'; ?></li>
                                </ul>

                                <h5>Persyaratan:</h5>
                                <ul>
                                    <?php $persyaratanlist = preg_split('/[.,]/', $card['persyaratan']); ?>
                                    <?php foreach ($persyaratanlist as $syarat_): ?>
                                        <?php $syarat = trim($syarat_) ?>
                                        <?php if (!empty($syarat)): ?>
                                            <li><?= htmlspecialchars($syarat); ?></li>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <?php if ($sisakuota < $kuota): ?>
                            <div class="scheme-footer">
                                <div class="quota-info"><i class="fa-solid fa-users"></i><?= $sisakuota ?>/<?= $card['kuota']; ?></div>
                                <a href="index.php?action=pendaftaran&id=<?= $card['id_sertifikasi'] ?>" class="btn-apply">Daftar Sekarang</a>
                            </div>
                        <?php
                        endif;
                        ?>

                        <?php if ($sisakuota === $kuota): ?>
                            <div class="scheme-footer">
                                <div class="quota-info" style="color: red;"><i class="fa-solid fa-users"></i><?= $sisakuota ?>/<?= $card['kuota']; ?></div>
                                <button class="btn-apply disabled" style="background-color: red; color: #3f0000">Penuh</button>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($_SESSION['login_success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Login!',
                text: '<?= htmlspecialchars($_SESSION['login_success']); ?>',
                timer: 1000,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>
</body>

</html>