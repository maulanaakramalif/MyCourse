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
    
    <link rel="stylesheet" href="assets/css/pages/register.css">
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
            <!-- FORM REGISTRASI -->
            <div id="registerSection">
                <div style="margin-bottom: 24px;">
                    <h3 style="font-size: 1.5rem; font-weight: 700; color: #0f172a;">Pendaftaran Akun</h3>
                    <p style="font-size: 0.88rem; color: #64748b; margin-top: 4px;">Lengkapi data diri Anda untuk mendaftar ke sistem.</p>
                </div>
                <?php if (!empty($_SESSION['error'])) : ?>
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border: 1px solid #f5c6cb; border-radius: 6px; margin-bottom: 15px;">
                        <?= htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                <form id="registerForm" action="/index.php?action=register" method="POST">
                    <div class="form-group">
                        <label for="regRole">Daftar Sebagai</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-user-gear left-icon"></i>
                            <select name="regRole" id="regRole" required>
                                <option value="peserta" selected>Peserta / Mahasiswa</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="regFullName">Nama Lengkap</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-user left-icon"></i>
                            <input type="text" id="regFullName" name="nama_lengkap" placeholder="Masukkan nama lengkap" required autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="regFullName">NIM</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-user left-icon"></i>
                            <input type="number" id="regFullName" name="nim" placeholder="Masukkan NIM" required autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="regFullName">Nomor Telepon</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-user left-icon"></i>
                            <input type="number" id="regFullName" name="telepon" placeholder="Masukkan Nomor Telepon" required autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="regEmail">Email</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-envelope left-icon"></i>
                            <input type="text" id="regEmail" name="email" placeholder="contoh@polibatam.ac.id" required autocomplete="off">
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="regPassword">Kata Sandi</label>
                        <div class="input-icon-wrapper">
                            <i class="fa-solid fa-lock left-icon"></i>
                            <input type="password" id="regPassword" name="password" placeholder="Minimal 6 karakter" required>
                            <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('regPassword', this)"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="margin-top: 8px;">
                        <i class="fa-solid fa-check-circle"></i> Selesaikan Pendaftaran
                    </button>
                </form>

                <p class="switch-form-text">
                    Sudah memiliki akun? <a href="/index.php?action=login">Kembali ke Login</a>
                </p>
            </div>

        </div>
    </div>


    <script src="assets/js/pages/register.js"></script>
    <script src="assets/js/loading.js"></script>
</body>

</html>