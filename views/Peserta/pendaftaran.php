<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sertikom - Manajemen Sertikom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        label {
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
        }

        /* Area Upload Berkas Single */
        .file-upload-box {
            border: 2px dashed #cbd5e1;
            padding: 24px;
            border-radius: 8px;
            text-align: center;
            background-color: #f8fafc;
            cursor: pointer;
            display: block;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .file-upload-box:hover {
            border-color: #2563eb;
            background-color: #f0f6ff;
        }

        .file-upload-box input[type="file"] {
            display: none;
        }

        /* Styling Tombol Submit dengan Background */
        .btn-submit {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        /* Alert Warning */
        .alert-box {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-warning {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .hidden {
            display: none !important;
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
                    <?php if (!empty($_SESSION['error'])) : ?>
                        <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border: 1px solid #f5c6cb; border-radius: 6px; margin-bottom: 15px;">
                            <?= htmlspecialchars($_SESSION['error']); ?>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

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
                                        <?php if ($sisaKuota != 0): ?>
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
                                    <input type="file" id="documentUpload" accept=".pdf,.zip,.rar" name="berkas" required style="display:none;">

                                    <!-- Ikon Upload -->
                                    <i id="fileUploadIcon" class="fa-solid fa-cloud-arrow-up" style="font-size: 2.5rem; color: #2563eb; margin-bottom: 10px; transition: all 0.3s ease;"></i>

                                    <!-- Judul/Nama File -->
                                    <div id="fileUploadText" style="font-size: 0.95rem; color: #334155; font-weight: 600;">
                                        Klik untuk mengunggah file
                                    </div>

                                    <!-- Subtext Keterangan / Info Ukuran File -->
                                    <div id="fileUploadSubtext" style="font-size: 0.8rem; color: #64748b; margin-top: 6px;">
                                        Keterangan: Scan pas photo, scan KTM/KTP jadikan 1 file (PDF/ZIP, Maks. 5MB)
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div style="display:flex; justify-content:flex-end; margin-top:20px;">
                            <button type="submit" id="submitBtn" class="btn-submit">
                                <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('documentUpload').addEventListener('change', function() {
            const file = this.files[0];
            const uploadBox = document.getElementById('uploadBox');
            const icon = document.getElementById('fileUploadIcon');
            const titleText = document.getElementById('fileUploadText');
            const subText = document.getElementById('fileUploadSubtext');

            if (file) {
                // Validasi Ukuran File (Maksimal 5MB)
                const maxSizeMB = 5;
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

                if (fileSizeMB > maxSizeMB) {
                    alert(`Ukuran file terlalu besar (${fileSizeMB} MB)! Maksimal ${maxSizeMB} MB.`);
                    this.value = ''; // Reset input file
                    return;
                }

                // Tampilan saat file Berhasil Terpilih
                uploadBox.style.borderColor = '#16a34a'; // Warna hijau success
                uploadBox.style.backgroundColor = '#f0fdf4'; // Background hijau muda

                icon.className = 'fa-solid fa-circle-check';
                icon.style.color = '#16a34a';
                icon.style.transform = 'scale(1.1)';

                titleText.innerHTML = `<span style="color:#16a34a;">✓ File Terpilih:</span> ${file.name}`;
                subText.innerHTML = `Ukuran File: <strong>${fileSizeMB} MB</strong> — Klik untuk mengganti file`;
            } else {
                // Reset ke tampilan awal jika dibatalkan
                uploadBox.style.borderColor = '#cbd5e1';
                uploadBox.style.backgroundColor = 'transparent';

                icon.className = 'fa-solid fa-cloud-arrow-up';
                icon.style.color = '#2563eb';
                icon.style.transform = 'scale(1)';

                titleText.textContent = 'Klik untuk mengunggah file';
                subText.textContent = 'Keterangan: Scan pas photo, scan KTM/KTP jadikan 1 file (PDF/ZIP, Maks. 5MB)';
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($_SESSION['daftar_success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Daftar!',
                text: '<?= htmlspecialchars($_SESSION['daftar_success']); ?>',
                timer: 1500,
                showConfirmButton: false
            });
        </script>
        <?php unset($_SESSION['daftar_success']); ?>
    <?php endif; ?>
</body>

</html>