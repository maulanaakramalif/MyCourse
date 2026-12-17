<?php

namespace App\Controllers;

use App\Models\Pendaftaran;

class PendaftaranController
{
    public function daftar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // cek login 
            if (empty($_SESSION['is_logged_in'])) {
                header('location: /index.php?action=login');
                exit;
            }

            $id_sertifikasi = $_POST['id_sertifikasi'] ?? null;
            $id_user        = $_SESSION['id_user'];
            $berkas         = $_FILES['berkas'] ?? null;

            $pendaftaran = new Pendaftaran();

            // !!!mengecek apakah sudah pernah mendaftar sertifikatnya??
            $verify = $pendaftaran->getById($id_sertifikasi, $id_user);
            if ($verify !== null) {
                if ($verify['id_user'] === $id_user) {
                    
                }
                $_SESSION['error'] = "Sertifikasi sudah pernah didaftarkan!!";
                    header('Location: /index.php?action=pendaftaran');
                    exit;
            }

            // 2. proses upload berkas
            if ($berkas && $berkas['error'] === UPLOAD_ERR_OK) {
                $ext          = pathinfo($berkas['name'], PATHINFO_EXTENSION);
                // variable ini yang harus di simpan ke database
                $namafilebaru = 'berkas_' . $id_sertifikasi . '_' . $id_user . '.' . $ext;

                $foldertujuan = __DIR__ . '/../../public/uploads/';

                if (!is_dir($foldertujuan)) {
                    mkdir($foldertujuan, 0777, true);
                }

                if (move_uploaded_file($berkas['tmp_name'], $foldertujuan . $namafilebaru)) {
            // 3. Simpan ke database
                    $pendaftaran->create([
                        'id_sertifikasi' => $id_sertifikasi,
                        'id_user' => $id_user,
                        'berkas' => $namafilebaru
                    ]);
                    $_SESSION['daftar_success'] = "Pendaftaran Berhasil!!!";
                    header('Location: index.php?action=pendaftaran');
                    exit;
                } else {
                    $_SESSION['error'] = "Gagal mendaftar, coba beberapa waktu lagi";
                    header('Location: index.php?action=pendaftaran');
                }
            }
            unset($_SERVER['REQUEST_METHOD']);
        }
    }
    
}
