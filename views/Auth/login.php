<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Sertikom</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/apple-touch-icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/pages/login.css">
</head>

<body>
    <div class="login-wrapper">
        <!-- Banner Left Side -->
        <div class="login-banner">
            <div class="brand-logo"><img src="assets/images/logo-white.png" alt="" class="logo-img"><span>My Course</span></div>
            <div>
                <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 12px;">Sistem Informasi Manajemen Sertikom</h2>
                <p style="font-size: 0.95rem; opacity: 0.85;">Platform terpadu pendaftaran, pengujian assesor, hingga penerbitan sertifikat kompetensi resmi.</p>
            </div>
            <div style="font-size: 0.8rem; opacity: 0.7;">&copy; 2026 Politeknik Negeri Batam - TRPL</div>
        </div>

        <!-- Right Side Form Container -->
        <div class="login-form-container">

            <!-- FORM LOGIN -->
            <div id="loginSection">
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">Selamat Datang!</h3>
                    <p style="font-size: 0.88rem; color: #64748b; margin-top: 4px;">Masukkan kredensial akun Anda untuk mengakses sistem.</p>
                </div>
                <?php if (!empty($_SESSION['error'])) : ?>
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border: 1px solid #f5c6cb; border-radius: 6px; margin-bottom: 15px;">
                        <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <form id="loginForm" action="/index.php?action=login" method="POST">
                    <div class="form-group">
                        <label for="roleSelect">Masuk Sebagai</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-user-shield left-icon"></i>
                            <select name="role" id="roleSelect" required>
                                <option value="peserta" selected>Peserta</option>
                                <option value="asesor">Assesor</option>
                                <option value="operator">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="Email">Email</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-envelope left-icon"></i>
                            <input type="email" id="username" name="email" placeholder="Masukkan Email" required autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-lock left-icon"></i>
                            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                            <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                        </div>
                    </div>

                    <!-- TOMBOL LOGIN UTAMA -->
                    <button type="submit" class="btn-primary" style="margin-top: 8px;">
                        <i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="divider">
                    <span>atau</span>
                </div>

                <!-- TOMBOL REGISTER KHUSUS -->
                <button type="button" class="btn-outline">
                    <i class="fa-solid fa-user-plus"></i>
                    <a href="/index.php?action=register">Buat Akun Baru / Register</a>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (!empty($_SESSION['register_success'])): ?>
        <div class="js-flash" hidden data-mode="dialog" data-icon="success" data-title="Berhasil Register!" data-text="<?= htmlspecialchars($_SESSION['register_success'], ENT_QUOTES, 'UTF-8'); ?>" data-timer="2000"></div>
        <?php unset($_SESSION['register_success']); ?>
    <?php endif; ?>
    <script src="assets/js/flash.js"></script>
    <script src="assets/js/pages/login.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>