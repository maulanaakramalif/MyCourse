<?php

namespace App\Controllers;

use App\Models\User;

class AuthController
{

    // --- PROSES REGISTER --- 
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
            $email        = trim($_POST['email'] ?? '');
            $password     =      $_POST['password'] ?? '';
            $telepon      =      $_POST['telepon'] ?? '';
            $nim          =      $_POST['nim'] ?? '';

            if (
                empty($nama_lengkap) || empty($email) || empty($password) ||
                empty($telepon) || empty($nim)
            ) {
                $_SESSION['error'] = "Semua kolom wajib diisi!";
                header("location: /index.php?action=register");
                exit;
            }

            $userModel = new User();

            //cek duplikat nim | email | telepon
            if ($userModel->findByNim($nim)) {
                $_SESSION['error'] = "Nim sudah digunakan!";
                header("location: /index.php?action=register");
                exit;
            }

            if ($userModel->findByEmail($email)) {
                $_SESSION['error'] = "Email sudah digunakan!";
                header("location: /index.php?action=register");
                exit;
            }

            if ($userModel->findByTelepon($telepon)) {
                $_SESSION['error'] = "Nomor telepon sudah digunakan!";
                header("location: /index.php?action=register");
                exit;
            }

            // simpan ke database
            if ($userModel->create($nama_lengkap, $email, $password, $telepon, $nim)) {
                $_SESSION['register_success'] = "Pendaftaran berhasil! Silahkan login.";
                header("Location: /index.php?action=login");
                exit;
            } else {
                $_SESSION['error'] = "Gagal mendaftar, coba beberapa waktu lagi";
                header("Location: /index.php?action=register");
            }
        }
    }

    // ---PROSES LOGIN---
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']) ?? '';
            $password =      $_POST['password'] ?? '';
            $role     =      $_POST['role'] ?? '';


            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password']) && $role === $user['role'] ) {
                session_regenerate_id(true);

                // simpan data user & role ke session
                $_SESSION['id_user']        = $user['id_user'];
                $_SESSION['nama_lengkap']   = $user['nama_lengkap'];
                $_SESSION['role']           = $user['role'];
                $_SESSION['nim']            = $user['nim'];
                $_SESSION['email']          = $user['email'];
                $_SESSION['is_logged_in']   = true;

                // Popup login sukses
                $_SESSION['login_success'] = "Selamat datang " . $user['nama_lengkap'] . "!";
                // arahkan ke dashboard sesuai role
                switch ($user['role']) {
                    case 'peserta':
                        header("Location: /index.php?action=dashboard_peserta");
                        break;
                    case 'asesor':
                        header("Location: /index.php?action=dashboard_asesor");
                        break;
                    case 'operator':
                        header("Location: /index.php?action=dashboard_operator");
                        break;
                    default:
                        header("Location: /index.php?action=login");
                        break;
                }
                exit;
            } else {
                $_SESSION['error'] = "Role / Email / Password Salah !";
                header("Location: /index.php?action=login");
            }
        }
    }


    // ---PROSES LOGOUT---
    public function logout(): void
    {
        // 1. Kosongkan seluruh variable session
        $_SESSION = [];

        // 2. Hapus cookie session dari browser
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // 3. Hancurkan session di server
        session_destroy();

        // 4. Kembalikan user ke halaman login
        header("Location: /index.php?action=login");
        exit;
    }
}
