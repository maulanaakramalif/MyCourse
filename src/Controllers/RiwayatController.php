<?php

namespace App\Controllers;

use App\Models\Pendaftaran;

class RiwayatController
{
    public function getHistory(): array{
        // cek id user
        $id_user = $_SESSION['id_user'] ?? null;
        $countHistory= new Pendaftaran();
        return $countHistory->getNameSertifikasi($id_user);
        
    }
}