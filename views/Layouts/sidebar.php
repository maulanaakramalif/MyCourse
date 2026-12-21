<aside class="sidebar" id="sidebar">
    <div>
        <div class="brand">
            <div class="brand-title">
                <img src="assets/images/logo-white.png" alt="" class="logo-img">
                <span class="brand-text">My Course</span>
            </div>
            <!-- Tombol Toggle Buka/Tutup Sidebar -->
            <button type="button" id="sidebar-toggle" title="Buka/Tutup Sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <ul class="menu-list">
            <li class="menu-item" id="menu-dashboard">
                <a href="/index.php?action=dashboard_peserta">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <li class="menu-item" id="menu-pendaftaran">
                <a href="/index.php?action=pendaftaran">
                    <i class="fa-solid fa-file-pen"></i>
                    <span class="menu-text">Pendaftaran</span>
                </a>
            </li>
            <li class="menu-item" id="menu-hasil">
                <a href="/index.php?action=riwayat_pendaftaran">
                    <i class="fa-solid fa-user-check"></i>
                    <span class="menu-text">Riwayat Pendaftaran</span>
                </a>
            </li>
            <li class="menu-item" id="menu-sertifikat">
                <a href="/index.php?action=hasil_asesmen">
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <span class="menu-text">Hasil Asesmen</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="menu-item logout-item">
        <a href="/index.php?action=logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="menu-text">Keluar</span>
        </a>
    </div>
</aside>

<script src="assets/js/sidebar.js"></script>
