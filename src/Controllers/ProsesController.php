<?php

namespace App\Controllers;

use App\Models\Proses;

class ProsesController
{
    public function getCurrentStep(int $id_user): int
    {
        $proses = new Proses();
        $terakhir = $proses->getCurrentStep($id_user);

        // 1. Belum mendaftar atau pendaftaran terakhir ditolak -> Step 1 aktif (belum ada centang)
        if (!$terakhir) {
            return 1;
        }

        $status = strtolower(trim($terakhir['status_pendaftaran'] ?? ''));

        if ($status === 'ditolak') {
            return 1;
        }

        // 2. Sudah divalidasi & nilai sudah keluar -> semua 4 langkah (1..4) tercentang
        if ($status === 'terverifikasi' && !empty($terakhir['id_nilai'])) {
            return 5;
        }

        // 3. Sudah divalidasi (terverifikasi) -> Step 3 (Ujian Seleksi) aktif (Step 1 & 2 tercentang)
        if ($status === 'terverifikasi') {
            return 3;
        }

        // 4. Sudah mendaftar, tapi belum divalidasi ('pending' / 'menunggu') -> Step 2 aktif (hanya Step 1 tercentang)
        return 2;
    }
}