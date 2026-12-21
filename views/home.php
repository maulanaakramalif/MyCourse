<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Course — Sistem Informasi Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/pages/home.css">
</head>

<body>
    <!-- TOP NAVBAR -->
    <header class="site-header">
        <div class="container nav-inner">
            <a href="/index.php?action=home" class="brand-mark">
                <div class="brand-icon">
                    <img src="assets/images/logo-white.png" alt="" class="logo-img">
                </div>
                <div class="brand-copy">
                    <strong>My Course</strong>
                    <span>Aplikasi Manajemen Sertikom</span>
                </div>
            </a>


            <div class="nav-actions">
                <a href="/index.php?action=login" class="btn btn-ghost">Masuk</a>
                <a href="/index.php?action=register" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Daftar Peserta
                </a>
            </div>

            <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <div class="mobile-drawer" id="mobileDrawer">
            <div class="mobile-drawer-links">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#peran-pengguna">Sertifikasi yang Tersedia</a>
                <a href="#skema-sertifikasi">Skema Tersedia</a>
                <a href="#faq">FAQ</a>
            </div>
            <div class="mobile-drawer-actions">
                <a href="/index.php?action=login" class="btn btn-outline">Masuk</a>
                <a href="/index.php?action=register" class="btn btn-primary">Daftar</a>
            </div>
        </div>
    </header>

    <!-- HERO + INTERACTIVE LIVE SIMULATOR -->
    <section class="hero-section">
        <div class="container hero-grid">
            <div>

                <h1 class="hero-title">
                    Dari Pendaftaran Hingga <span class="highlight">Sertifikat Resmi</span> dalam Satu Alur Terpadu.
                </h1>
                <p class="hero-desc">
                    <strong>My Course</strong> adalah Aplikasi Manajemen Sertifikasi Kompetensi (Sertikom) terpadu untuk mengelola seluruh proses uji kompetensi secara digital, cepat, dan terstruktur mulai dari pendaftaran sertifikasi, penjadwalan dan pelaksanaan asesmen, hingga penerbitan sertifikat
                </p>


                <div class="hero-metrics">
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $totalSertifikasi; ?> Skema</div>
                        <div class="metric-label">Sertifikasi Terjadwal</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val mono"><?= $totalKuota; ?> Kursi</div>
                        <div class="metric-label">Sisa Kuota Tersedia</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-val">Standar BNSP</div>
                        <div class="metric-label">Terakreditasi Resmi</div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: INTERACTIVE DESKTOP & MOBILE MULTI-DEVICE SHOWCASE -->
            <div class="device-stage-wrap" id="deviceStageWrap">
                <div class="device-studio-bg" id="deviceStudioBg">
                    <div class="stage-floating-tag">
                        <span class="pulse-dot"></span>
                        <span id="stageRoleLabel">Tampilan Peserta &bull; Desktop &amp; Mobile</span>
                    </div>

                    <!-- Background Tablet Silhouette (depth layer) -->
                    <div class="mockup-tablet-bg" id="mockupTablet" aria-hidden="true">
                        <div class="mockup-tablet-screen">
                            <div class="tablet-mini-bar">
                                <img src="assets/images/logo-white.png" alt="" class="logo-img"> My Course Tablet
                            </div>
                            <div class="tablet-mini-grid">
                                <div class="tablet-mini-card">
                                    <strong><?= $totalSertifikasi; ?></strong>
                                    Skema Aktif
                                </div>
                                <div class="tablet-mini-card">
                                    <strong><?= $totalKuota; ?></strong>
                                    Kuota Sisa
                                </div>
                            </div>
                            <div class="tablet-mini-card" style="flex:1; display:flex; flex-direction:column; justify-content:center; gap:4px;">
                                <span style="font-weight:700; color:#0284c7;">Alur Sertikom</span>
                                <div style="height:5px; background:#bae6fd; border-radius:99px; overflow:hidden;">
                                    <div style="width:72%; height:100%; background:#0284c7;"></div>
                                </div>
                                <span style="font-size:0.5rem; color:#64748b;">Sinkron di semua perangkat</span>
                            </div>
                        </div>
                    </div>

                    <!-- Foreground Right: Desktop Laptop -->
                    <div class="mockup-laptop is-focused" id="mockupLaptop" title="Klik untuk fokus tampilan Desktop">
                        <div class="laptop-lid">
                            <div class="laptop-cam"></div>
                            <div class="laptop-screen">
                                <div class="mini-app">
                                    <aside class="mini-sidebar">
                                        <div class="mini-brand">
                                            <img src="assets/images/logo-white.png" alt="" class="logo-img">
                                            <span>My Course</span>
                                        </div>
                                        <div class="mini-nav-item" data-side-step="3"><i class="fa-solid fa-chart-pie"></i> Dashboard</div>
                                        <div class="mini-nav-item active" data-side-step="1"><i class="fa-solid fa-file-pen"></i> Daftar</div>
                                        <div class="mini-nav-item" data-side-step="2"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</div>
                                        <div class="mini-nav-item" data-side-step="4"><i class="fa-solid fa-award"></i> Sertifikat</div>
                                    </aside>

                                    <div class="mini-main">
                                        <div class="mini-topbar">
                                            <span id="desktopTopTitle">Pendaftaran Sertikom</span>
                                            <span class="mini-avatar" id="desktopAvatar">MP</span>
                                        </div>

                                        <div class="mini-content" style="padding:7px 9px; gap:6px;">
                                            <!-- Stepper Buttons (Sync Desktop & Mobile Peserta Pages) -->
                                            <div class="mini-stepper" id="desktopStepper">
                                                <button type="button" class="mini-step-btn current" data-sync-step="1">1. Daftar</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="2">2. Validasi</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="3">3. Ujian</button>
                                                <button type="button" class="mini-step-btn" data-sync-step="4">4. Hasil</button>
                                            </div>

                                            <!-- HALAMAN 1: PENDAFTARAN (views/Peserta/pendaftaran.php) -->
                                            <div class="device-pane active" data-peserta-page="1" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Formulir Pendaftaran</strong>
                                                    <span>Pilih skema &amp; unggah berkas persyaratan</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card">
                                                        <small>Nama Peserta</small>
                                                        <strong>Maulana Akram</strong>
                                                        <small class="mono" style="font-size:0.48rem;">NIM: 4342601070</small>
                                                    </div>
                                                    <div class="mini-scheme-card">
                                                        <small>Skema Dipilih</small>
                                                        <strong>Rekayasa Perangkat Lunak</strong>
                                                        <span class="mini-badge ok" style="margin-top:3px;">Kuota Tersedia</span>
                                                    </div>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; border:1px dashed #16a34a; background:#f0fdf4; padding:5px 8px;">
                                                    <span style="font-size:0.54rem; color:#15803d; font-weight:600;"><i class="fa-solid fa-circle-check"></i> pasfoto_ktm.pdf (1.4 MB)</span>
                                                    <span class="mini-badge blue">Siap Kirim</span>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 2: RIWAYAT PENDAFTARAN / VALIDASI (views/Peserta/riwayat_pendaftaran.php) -->
                                            <div class="device-pane" data-peserta-page="2" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Riwayat Pendaftaran &amp; Validasi</strong>
                                                    <span>Pantau status verifikasi berkas dari Operator</span>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; gap:6px;">
                                                    <div>
                                                        <strong>Rekayasa Perangkat Lunak</strong>
                                                        <small>Tgl Daftar: 13 Des 2026 &bull; pasfoto_ktm.pdf</small>
                                                    </div>
                                                    <span class="mini-badge warn"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
                                                </div>
                                                <div class="mini-scheme-card" style="background:#f8fafc;">
                                                    <small style="font-weight:700; color:#334155;">Catatan Operator</small>
                                                    <small>Berkas sedang diperiksa. Jika valid, jadwal asesmen akan tampil otomatis.</small>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 3: JADWAL UJIAN / DASHBOARD PESERTA (views/Peserta/dashboard_peserta.php) -->
                                            <div class="device-pane" data-peserta-page="3" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Jadwal Ujian Seleksi</strong>
                                                    <span>Berkas terverifikasi &bull; Hadir tepat waktu</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card">
                                                        <small>Skema &amp; Asesor</small>
                                                        <strong>Asesmen RPL</strong>
                                                        <small>Penguji: Asesor TRPL</small>
                                                    </div>
                                                    <div class="mini-scheme-card">
                                                        <small>Waktu &amp; Tempat</small>
                                                        <strong>18 Des &bull; 12:00</strong>
                                                        <small>Gedung TA lt 8</small>
                                                    </div>
                                                </div>
                                                <div class="mini-scheme-card" style="display:flex; justify-content:space-between; align-items:center; padding:5px 8px;">
                                                    <small style="font-weight:600; color:#0f172a;"><i class="fa-solid fa-calendar-check" style="color:#0284c7;"></i> Status Jadwal</small>
                                                    <span class="mini-badge blue">Terjadwal</span>
                                                </div>
                                            </div>

                                            <!-- HALAMAN 4: HASIL ASESMEN & SERTIFIKAT (views/Peserta/hasil_asesmen.php) -->
                                            <div class="device-pane" data-peserta-page="4" style="gap:5px;">
                                                <div class="mini-hero-strip" style="padding:6px 9px;">
                                                    <strong>Hasil Asesmen &amp; Sertifikat</strong>
                                                    <span>Rincian nilai akhir dan unduh dokumen PDF resmi</span>
                                                </div>
                                                <div class="mini-cards-row">
                                                    <div class="mini-scheme-card" style="text-align:center;">
                                                        <small>Nilai Akhir</small>
                                                        <strong class="mono" style="font-size:1rem; color:#0284c7;">84</strong>
                                                        <span class="mini-badge ok">LULUS</span>
                                                    </div>
                                                    <div class="mini-scheme-card" style="display:flex; flex-direction:column; justify-content:center; gap:4px;">
                                                        <small style="font-weight:700; color:#0f172a;">Sertifikat Resmi</small>
                                                        <small class="mono" style="font-size:0.46rem;">85/123/TRPL-BU/2026</small>
                                                        <span class="mini-action-btn" style="text-align:center;"><i class="fa-solid fa-file-pdf"></i> Unduh PDF</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="laptop-base"></div>
                    </div>

                    <!-- Foreground Left: Mobile Phone -->
                    <div class="mockup-phone" id="mockupPhone" title="Klik untuk fokus tampilan Mobile">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="mobile-app-head">
                                <span><img src="assets/images/logo-white.png" alt="" class="logo-img"> My Course</span>
                            </div>

                            <div class="mobile-app-body" style="padding:7px; gap:5px;">
                                <!-- Status Progress Header -->
                                <div class="mobile-card" style="background:#e0f2fe; border-color:#bae6fd; padding:6px;">
                                    <strong style="color:#0369a1; display:block; font-size:0.5rem;">Progres Peserta</strong>
                                    <span id="mobileStepText" style="color:#0f172a; font-weight:700; font-size:0.56rem;">1/4: Pendaftaran</span>
                                    <div style="margin-top:4px; height:4px; background:#ffffff; border-radius:99px; overflow:hidden;">
                                        <div id="mobileStepBar" style="width:25%; height:100%; background:#0284c7; transition:width 0.25s ease;"></div>
                                    </div>
                                </div>

                                <!-- Mobile Page 1: Daftar -->
                                <div class="device-pane active" data-mobile-step="1" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Skema Dipilih</strong>
                                        <span style="color:#475569;">Rekayasa Perangkat Lunak</span>
                                        <div style="margin-top:4px;">
                                            <span class="mini-badge ok"><i class="fa-solid fa-circle-check"></i> pasfoto_ktm.pdf</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile Page 2: Validasi -->
                                <div class="device-pane" data-mobile-step="2" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Status Validasi</strong>
                                        <span class="mini-badge warn">Pending Operator</span>
                                        <small style="display:block; color:#64748b; margin-top:3px; font-size:0.48rem;">Berkas sedang diperiksa</small>
                                    </div>
                                </div>

                                <!-- Mobile Page 3: Ujian -->
                                <div class="device-pane" data-mobile-step="3" style="gap:5px; height:auto;">
                                    <div class="mobile-card">
                                        <strong style="display:block; margin-bottom:2px;">Jadwal Asesmen</strong>
                                        <span style="color:#0f172a; font-weight:600;">18 Des &bull; 12:00 WIB</span>
                                        <small style="display:block; color:#64748b; font-size:0.48rem;">Gedung TA lt 8</small>
                                        <div style="margin-top:3px;"><span class="mini-badge blue">Terjadwal</span></div>
                                    </div>
                                </div>

                                <!-- Mobile Page 4: Hasil -->
                                <div class="device-pane" data-mobile-step="4" style="gap:5px; height:auto;">
                                    <div class="mobile-card" style="text-align:center;">
                                        <strong class="mono" style="font-size:1rem; color:#0284c7;">84</strong>
                                        <span class="mini-badge ok" style="margin-left:3px;">LULUS</span>
                                        <small style="display:block; color:#15803d; margin-top:3px; font-weight:600; font-size:0.48rem;"><i class="fa-solid fa-file-pdf"></i> Sertifikat Siap Diunduh</small>
                                    </div>
                                </div>

                                <button type="button" class="mini-action-btn" style="width:100%; margin-top:auto;" id="mobileNextStepBtn">
                                    Tahap Berikutnya &rarr;
                                </button>
                            </div>
                        </div>
                        <div class="phone-home-bar"></div>
                    </div>
                </div>

                <!-- Synchronized Interactive Role Switcher Controls -->
               
            </div>

        </div>
    </section>

    <!-- HOW IT WORKS: 4-STAGE ARCHITECTURE -->
    <section class="section section-surface" id="cara-kerja">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Bagaimana Website Ini Bekerja</h2>
                </div>
                <p class="section-sub">
                    Setiap pendaftaran melewati empat tahap terstruktur yang saling terhubung antar peran. Klik setiap tahap untuk melihat aturan sistemnya.
                </p>
            </div>

            <div class="workflow-shell">
                <div class="step-rail" id="workflowRail">
                    <button type="button" class="step-node active" data-step="0">
                        <div class="step-num-circle"><i class="fa-solid fa-file-pen"></i></div>
                        <div class="step-node-copy">
                            <strong>1. Pendaftaran &amp; Unggah Berkas</strong>
                            <span>Peserta memilih skema aktif &amp; mengirim dokumen persyaratan</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="1">
                        <div class="step-num-circle"><i class="fa-solid fa-user-check"></i></div>
                        <div class="step-node-copy">
                            <strong>2. Validasi Operator &amp; Penjadwalan</strong>
                            <span>Operator memeriksa berkas serta menetapkan jadwal &amp; asesor</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="2">
                        <div class="step-num-circle"><i class="fa-solid fa-pen-to-square"></i></div>
                        <div class="step-node-copy">
                            <strong>3. Pelaksanaan Ujian &amp; Input Nilai</strong>
                            <span>Asesor menguji peserta sesuai jadwal lalu menginput nilai 0&ndash;100</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>

                    <button type="button" class="step-node" data-step="3">
                        <div class="step-num-circle"><i class="fa-solid fa-award"></i></div>
                        <div class="step-node-copy">
                            <strong>4. Penerbitan &amp; Unduh Sertifikat</strong>
                            <span>Operator menerbitkan PDF bernomor resmi untuk peserta yang lulus</span>
                        </div>
                        <i class="fa-solid fa-chevron-right" style="color:var(--text-muted);"></i>
                    </button>
                </div>

                <aside class="workflow-inspector" aria-live="polite">
                    <div class="inspector-meta">
                        <span class="mono" style="font-size:0.78rem; color:#94a3b8;" id="inspStageCode">TAHAP 01 / 04</span>
                        <span class="inspector-actor" id="inspActor">Peserta</span>
                    </div>
                    <h3 class="inspector-title" id="inspTitle">Pendaftaran &amp; Unggah Berkas</h3>
                    <p class="inspector-desc" id="inspDesc">
                        Mahasiswa mendaftar akun dengan NIM, email, dan nomor telepon unik, lalu memilih skema sertifikasi yang kuotanya masih tersedia.
                    </p>
                    <ul class="inspector-list" id="inspBullets">
                        <li><i class="fa-solid fa-check"></i><span>Data diri (Nama, NIM, Email) terisi otomatis dari akun yang login.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Unggah 1 file gabungan (Pas Foto &amp; KTM/KTP) format PDF, ZIP, atau RAR maksimal 5 MB.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Progres langsung tercatat di stepper Dashboard Peserta &amp; Riwayat Pendaftaran.</span></li>
                    </ul>
                    <div class="inspector-rule">
                        <strong><i class="fa-solid fa-shield-halved" style="color:#38bdf8;"></i> Aturan Sistem:</strong>
                        <span id="inspRule">Selama masih ada pengajuan sertifikasi yang sedang berjalan, formulir pendaftaran baru terkunci otomatis agar peserta fokus menyelesaikan satu proses hingga tuntas.</span>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- ROLE ECOSYSTEM SWITCHER -->
    <section class="section sc-section" id="peran-pengguna">
        <div class="sc-sticky" id="scSticky">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Sertifikasi yang Sedang Dibuka</h2>
                </div>
            </div>
        </div>

        <?php
        $scBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $scGrad = [
            'linear-gradient(135deg,#0284c7,#2563eb)',
            'linear-gradient(135deg,#0f172a,#1e40af)',
            'linear-gradient(135deg,#0891b2,#0284c7)',
            'linear-gradient(135deg,#4f46e5,#2563eb)',
            'linear-gradient(135deg,#0d9488,#0284c7)',
        ];
        $scIcons = ['fa-laptop-code', 'fa-network-wired', 'fa-shield-halved', 'fa-robot', 'fa-microchip', 'fa-database'];
        $scGlow = ['#38bdf8', '#6366f1', '#22d3ee', '#818cf8', '#2dd4bf'];
        ?>

        <?php if (empty($cardSertifikasi)): ?>
            <div class="container">
                <div class="sc-empty">
                    <i class="fa-regular fa-folder-open"></i>
                    <strong>Belum ada sertifikasi yang dibuka</strong>
                    <span>Skema baru akan muncul otomatis di sini begitu operator menjadwalkannya.</span>
                </div>
            </div>
        <?php else: ?>
            <div class="sc-carousel" id="scCarousel" style="--glow:<?= $scGlow[0] ?>">
                <div class="sc-glow"></div>
                <div class="sc-bignum mono" id="scBig" aria-hidden="true">01</div>
                <div class="sc-viewport">
                <div class="sc-track" id="scTrack" aria-label="Daftar sertifikasi yang sedang dibuka">
                    <?php foreach ($cardSertifikasi as $i => $c):
                        $kuota = (int) ($c['kuota'] ?? 0);
                        $terisi = (int) $PesertaController->countKuota((int) $c['id_sertifikasi']);
                        $sisa = max(0, $kuota - $terisi);
                        $persen = $kuota > 0 ? min(100, round($terisi / $kuota * 100)) : 100;
                        $penuh = $sisa <= 0;
                        $syarat = array_values(array_filter(array_map('trim', preg_split('/[\r\n]+/', (string) ($c['persyaratan'] ?? '')))));
                        $tgl = !empty($c['tanggal']) ? strtotime($c['tanggal']) : false;
                        $tglTxt = $tgl ? date('j', $tgl) . ' ' . $scBulan[(int) date('n', $tgl)] . ' ' . date('Y', $tgl) : '-';
                        $wktTxt = !empty($c['waktu']) ? substr($c['waktu'], 0, 5) . ' WIB' : '';
                    ?>
                        <article class="sc-card <?= $penuh ? 'is-full' : '' ?>" style="--i:<?= $i ?>" data-glow="<?= $scGlow[$i % count($scGlow)] ?>">
                            <div class="sc-card-top" style="background:<?= $scGrad[$i % count($scGrad)] ?>">
                                <span class="sc-no mono"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="sc-ico"><i class="fa-solid <?= $scIcons[$i % count($scIcons)] ?>"></i></span>
                                <span class="sc-badge"><?= $penuh ? 'Kuota Penuh' : '<span class="sc-live"></span> Dibuka' ?></span>
                            </div>
                            <div class="sc-card-body">
                                <h3 class="sc-name"><?= htmlspecialchars($c['nama_sertifikasi']) ?></h3>
                                <p class="sc-desc"><?= htmlspecialchars($c['deskripsi'] ?? '') ?></p>

                                <ul class="sc-meta">
                                    <li><i class="fa-regular fa-calendar"></i> <?= $tglTxt ?><?= $wktTxt ? ' &middot; ' . $wktTxt : '' ?></li>
                                    <li><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($c['tempat'] ?? '-') ?></li>
                                </ul>

                                <?php if ($syarat): ?>
                                    <div class="sc-tags">
                                        <?php foreach (array_slice($syarat, 0, 3) as $sy): ?>
                                            <span><?= htmlspecialchars(rtrim($sy, '.')) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($syarat) > 3): ?><span>+<?= count($syarat) - 3 ?></span><?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="sc-quota">
                                    <div class="sc-quota-row">
                                        <span>Sisa kuota</span>
                                        <strong class="mono"><?= $sisa ?> / <?= $kuota ?></strong>
                                    </div>
                                    <div class="sc-bar"><i style="--w:<?= $persen ?>%"></i></div>
                                </div>

                                <a href="/index.php?action=login&amp;role=peserta" class="sc-cta">
                                    Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                </div>

                <div class="container sc-controls">
                    <div class="sc-count mono"><b id="scNum">01</b><span>/ <?= str_pad((string) count($cardSertifikasi), 2, '0', STR_PAD_LEFT) ?></span></div>
                    <div class="sc-progress"><i id="scProgress"></i></div>
                    <div class="sc-hint"><i class="fa-solid fa-computer-mouse"></i> Scroll untuk menggeser</div>
                    <div class="sc-nav">
                        <button type="button" id="scPrev" aria-label="Sebelumnya"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" id="scNext" aria-label="Berikutnya"><i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        </div>
    </section>

    <!-- AVAILABLE SCHEMES -->


    <!-- BENTO GUARANTEES -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="section-kicker">Keandalan Sistem</span>
                    <h2 class="section-title">Dirancang Agar Tidak Ada Tahap yang Terlewat</h2>
                </div>
            </div>

            <div class="bento-grid">
                <div class="bento-card bento-span-7">
                    <span class="sim-pill pill-blue" style="margin-bottom:10px;">PELACAKAN OTOMATIS</span>
                    <h3>Stepper Progres 4 Tahap di Dashboard Peserta</h3>
                    <p>Peserta tidak perlu menebak status pengajuan. Sistem membaca posisi tahapan secara otomatis mulai dari pendaftaran, validasi operator, jadwal asesmen, hingga hasil akhir.</p>
                    <div class="mini-stepper-visual">
                        <div class="mini-step-pill done"><i class="fa-solid fa-check"></i> 1. Daftar</div>
                        <div class="mini-step-pill done"><i class="fa-solid fa-check"></i> 2. Validasi</div>
                        <div class="mini-step-pill done"><i class="fa-solid fa-pen"></i> 3. Asesmen</div>
                        <div class="mini-step-pill">4. Sertifikat</div>
                    </div>
                </div>

                <div class="bento-card bento-span-5">
                    <span class="sim-pill pill-green" style="margin-bottom:10px;">INTEGRITAS DATA</span>
                    <h3>Validasi Duplikasi &amp; Kunci Proses Aktif</h3>
                    <p>Pendaftaran akun memeriksa keunikan NIM, email, dan nomor telepon. Saat satu proses sertifikasi sedang berlangsung, pengajuan baru dikunci otomatis hingga selesai.</p>
                </div>

                <div class="bento-card bento-span-5">
                    <span class="sim-pill pill-amber" style="margin-bottom:10px;">SINKRONISASI JADWAL</span>
                    <h3>Status Jadwal Berubah Sesuai Tanggal</h3>
                    <p>Jadwal ujian tersinkron otomatis ke status <strong>Terjadwal</strong>, <strong>Berlangsung</strong>, atau <strong>Selesai</strong>, sehingga hanya jadwal aktif yang tampil saat pendaftaran.</p>
                </div>

                <div class="bento-card bento-span-7">
                    <span class="sim-pill pill-blue" style="margin-bottom:10px;">DOKUMEN RESMI</span>
                    <h3>Rekapitulasi Operator &amp; Unduh Sertifikat Terproteksi</h3>
                    <p>Operator dapat mengekspor rekapitulasi pendaftar, lulus, dan gagal per skema ke PDF, serta mengunggah sertifikat bernomor resmi yang hanya terbuka bagi peserta berstatus <strong>Lulus</strong>.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section section-surface" id="faq">
        <div class="container">
            <div class="section-head" style="justify-content:center; text-align:center;">
                <div>
                    <span class="section-kicker">Pertanyaan Umum</span>
                    <h2 class="section-title">Hal yang Sering Ditanyakan</h2>
                </div>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button type="button" class="faq-trigger">
                        <span>Bagaimana alur memulai pendaftaran sertifikasi untuk mahasiswa?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Buat akun baru melalui halaman <strong>Register</strong> dengan NIM, email, dan nomor telepon aktif, lalu login sebagai <strong>Peserta / Mahasiswa</strong>. Pilih skema sertifikasi yang kuotanya tersedia di dashboard dan unggah berkas persyaratan.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Dokumen apa saja yang perlu diunggah saat mendaftar?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Scan pas foto dan scan KTM/KTP digabung menjadi satu berkas dalam format <strong>PDF</strong> dengan ukuran maksimal <strong>5 MB</strong>.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Berapa nilai minimal untuk dinyatakan lulus dan mendapat sertifikat?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Asesor menginput nilai akhir dalam rentang 0&ndash;100. Peserta dinyatakan <strong>Lulus</strong> apabila memperoleh nilai <strong>&ge; 70</strong>. Setelah Operator mengunggah PDF sertifikat, tombol unduh akan aktif di menu <em>Hasil Asesmen</em>.
                    </div>
                </div>

                <div class="faq-item">
                    <button type="button" class="faq-trigger">
                        <span>Bagaimana jika berkas pendaftaran ditolak oleh Operator?</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <div class="faq-answer">
                        Operator akan menuliskan catatan alasan penolakan yang dapat dilihat peserta pada menu <strong>Riwayat Pendaftaran</strong> agar peserta mengetahui kendala berkasnya.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA BANNER -->
    <section class="section" style="padding-bottom:0;">
        <div class="container">
            <div class="cta-banner">
                <div>
                    <h2>Siap Mengakses Sistem Manajemen Sertikom?</h2>
                    <p>Masuk sesuai peran Anda (Peserta, Asesor, atau Operator) untuk langsung mengelola pendaftaran, penilaian, dan sertifikat kompetensi.</p>
                </div>
                <div class="cta-banner-actions">
                    <a href="/index.php?action=login" class="btn btn-white">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Form Login
                    </a>
                    <a href="/index.php?action=register" class="btn btn-glass">
                        <i class="fa-solid fa-user-plus"></i> Daftar Akun Peserta
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong style="color:#ffffff; font-size:1rem;">My Course &mdash; Aplikasi Manajemen Sertikom</strong>
                <p style="font-size:0.82rem; margin-top:4px;">&copy; 2026 Politeknik Negeri Batam &middot; PBL-TRPL-111</p>
            </div>
            <div class="footer-links">
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#peran-pengguna">Sertifikasi yang Tersedia</a>
                <a href="/index.php?action=login">Login</a>
                <a href="/index.php?action=register">Register</a>
            </div>
        </div>
    </footer>

    <script src="assets/js/pages/home.js"></script>
</body>

</html>