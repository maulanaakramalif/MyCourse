<?php

namespace App\Controllers;

use App\Models\Pendaftaran;
use App\Models\Sertifikat;

class SertifikatController
{
    public function createcard(): array
    {
        // cek id user
        $id_user = $_SESSION['id_user'] ?? '';
        $cardHasil = new Pendaftaran();
        return $cardHasil->getCardHasilAsesmen($id_user);
    }

    // download sertifikat 

    public function downloadSertifikat(): void
    {
        if (empty($_SESSION['is_logged_in']) || $_SESSION['role'] !== 'peserta') {
            header('Location: index.php?action=login');
            exit;
        }

        $id_user = (int)$_SESSION['id_user'];
        $id_pendaftaran = (int)($_GET['id_pendaftaran'] ?? 0);

        $sertifikatModel = new Sertifikat();
        $sertifikat = $sertifikatModel->getSertifikat($id_user, $id_pendaftaran);

        // var_dump($_GET['id_pendaftaran']);
        // var_dump($sertifikat);
        if (!$sertifikat || empty($sertifikat['file_sertifikat'])) {
            $_SESSION['emptySertifikat'] = ['Maaf sertifikat anda belum diterbitkan'];
            header("location: index.php?action=hasil_asesmen");
            exit;
        } else {
            $fileSertifikat = __DIR__ . '/../../public/sertifikat/' . $sertifikat['file_sertifikat'];

            if (file_exists($fileSertifikat)) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . basename($fileSertifikat) . '"');
                header('Content-Length: ' . filesize($fileSertifikat));
                readfile($fileSertifikat);
                exit;
            } else {
                die("File sertifikat tidak ditemukan.");
            }
        }
    }
}
