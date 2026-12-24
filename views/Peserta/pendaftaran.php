<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sertikom - Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages/peserta-pendaftaran.css">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <style>
        .btn-submit:disabled { opacity: .5; cursor: not-allowed; }
    </style>
</head>

<body>
    <?php
    include __DIR__ . '/../Layouts/sidebar.php';
    $selected = $_GET['id'] ?? '';
    ?>

    <div id="sidebar-container"></div>

    <div class="main-content">
        <header class="topbar">
            <div>
                <span class="top-label">APLIKASI MANAJEMEN SERTIKOM</span>
                <h2 id="pageTitle">Pendaftaran</h2>
            </div>
            <div class="top-right">
                <div class="top-user">
                    <div class="avatar small"><?= $inisial; ?></div>
                    <span><?= $_SESSION['nama_lengkap']; ?></span>
                </div>
            </div>
        </header>

        <div class="container">
            <!-- jika sedang menjalani proses sertifikasi, pendaftaran baru dikunci -->

            
           
            <?php if($proses !== null): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <!-- Ikon dokumen SVG (tidak perlu file gambar tambahan) -->
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="9" y1="15" x2="15" y2="15"></line>
                        </svg>
                    </div>
                    <h3>Formulir Pendaftaran Ditutup</h3>
                    <p>Kamu sedang menjalani proses asesmen sertifikasi. Yuk, pantau proses asesmen anda di dashboard!</p>
                    <a href="/index.php?action=dashboard_peserta" class="btn-daftar">
                        Dashboard
                    </a>
                </div>
            <?php endif; ?>


            
                <?php if($proses === null): ?>
                    <div class="page-header" style="margin-bottom: 20px;">
                        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Formulir Pendaftaran Sertifikasi Kompetensi</h2>
                        <p style="color: #64748b; font-size: 0.9rem; margin-top: 4px;">Isi data diri dan pilih skema sertifikasi sesuai minat Anda.</p>
                    </div>

                    <!-- Alert Peringatan Kuota Habis -->
                    <div id="quotaAlert" class="alert-box alert-warning hidden">
                        <i class="fa-solid fa-triangle-exclamation fa-lg"></i>
                        <span><strong>Peringatan:</strong> Kuota untuk skema yang dipilih telah habis! Pendaftaran tidak dapat dilanjutkan.</span>
                    </div>
                    <form id="registrationForm" action="/index.php?action=pendaftaran" method="POST" enctype="multipart/form-data">

                        <!-- Data Diri -->
                        <div class="card" style="background:#fff; padding:20px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
                            <h3 class="section-title" style="font-size:1.1rem; margin-bottom:16px; color:#1e293b;"><i class="fa-solid fa-user"></i> Data Diri Peserta</h3>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" value="<?= $_SESSION['nama_lengkap'] ?>" readonly style="background-color:#f8fafc;">
                                </div>
                                <div class="form-group">
                                    <label>NIM</label>
                                    <input type="text" name="nim" value="<?= $_SESSION['nim'] ?>" readonly style="background-color:#f8fafc;">
                                </div>
                                <div class="form-group">
                                    <label>Email Student</label>
                                    <input type="email" name="email" value="<?= $_SESSION['email'] ?>" readonly style="background-color:#f8fafc;">
                                </div>
                            </div>
                        </div>

                        <!-- Skema Sertifikasi -->
                        <div class="card" style="background:#fff; padding:20px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
                            <h3 class="section-title" style="font-size:1.1rem; margin-bottom:16px; color:#1e293b;"><i class="fa-solid fa-list-check"></i> Skema Sertifikasi Jurusan</h3>
                            <div class="form-group" style="margin-bottom:0;">
                                <label for="schemeSelect">Pilih Skema Sertikom</label>
                                <select id="schemeSelect" name="id_sertifikasi" required>
                                    <option value="" disabled selected>-- Pilih Skema Sertikom --</option>
                                    <?php foreach ($cardSertifikasi as $Sertifikasi): ?>

                                        <?php
                                        $ygterdaftar = $PesertaController->countKuota((int) $Sertifikasi['id_sertifikasi']);
                                        $kuota = $Sertifikasi['kuota'];
                                        $sisaKuota = $kuota - $ygterdaftar;
                                        ?>
                                        <?php if ($sisaKuota > 0): ?>
                                            <option value="<?= $Sertifikasi['id_sertifikasi'] ?>" <?= $selected == $Sertifikasi['id_sertifikasi'] ? 'selected' : '' ?>>
                                                <?=
                                                $Sertifikasi['nama_sertifikasi'], ". Kuota yang tersedia: ",
                                                $sisaKuota;
                                                ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Upload Berkas Persyaratan (Single Box) -->
                        <div class="card" style="background:#fff; padding:20px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
                            <h3 class="section-title" style="font-size:1.1rem; margin-bottom:16px; color:#1e293b;"><i class="fa-solid fa-file-arrow-up"></i> Unggah Berkas Persyaratan</h3>
                            <div class="form-group" style="margin-bottom:0;">
                                <label>Unggah Dokumen Kelengkapan (Pas Photo & KTM/KTP)</label>
                                <label class="file-upload-box" id="uploadBox" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:24px; border:2px dashed #cbd5e1; border-radius:10px; cursor:pointer; transition:all 0.3s ease; text-align:center;">
                                    <input type="file" id="documentUpload" accept=".pdf" name="berkas" required style="display:none;">

                                    <!-- Ikon Upload -->
                                    <i id="fileUploadIcon" class="fa-solid fa-cloud-arrow-up" style="font-size: 2.5rem; color: #2563eb; margin-bottom: 10px; transition: all 0.3s ease;"></i>

                                    <!-- Judul/Nama File -->
                                    <div id="fileUploadText" style="font-size: 0.95rem; color: #334155; font-weight: 600;">
                                        Klik untuk mengunggah file
                                    </div>

                                    <!-- Subtext Keterangan / Info Ukuran File -->
                                    <div id="fileUploadSubtext" style="font-size: 0.8rem; color: #64748b; margin-top: 6px;">
                                        Keterangan: Scan pas photo, scan KTM/KTP jadikan 1 file (PDF, Maks. 5MB)
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div style="display:flex; justify-content:flex-end; margin-top:20px;">
                            <button type="submit" id="submitBtn" class="btn-submit" disabled>
                                <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($_SESSION['daftar_success'])): ?>
        <div class="js-flash" hidden data-mode="dialog" data-icon="success" data-title="Berhasil Daftar!" data-text="<?= htmlspecialchars($_SESSION['daftar_success'], ENT_QUOTES, 'UTF-8'); ?>" data-timer="1500"></div>
        <?php unset($_SESSION['daftar_success']); ?>
    <?php endif; ?>
    <script src="assets/js/flash.js"></script>
    <script src="assets/js/pages/peserta-pendaftaran.js"></script>
    <script src="assets/js/responsive.js"></script>
    <script src="assets/js/loading.js"></script>

    <?php if (!empty($_SESSION['error'])): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Pendaftaran Gagal',
                text: <?= json_encode($_SESSION['error'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
                confirmButtonText: 'OK'
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
</body>

</html>