<?php

namespace App\Controllers;

use App\Models\Sertifikasi;
use App\Models\Pendaftaran;

class PesertaController
{

    // mengambil jumlah data sertifikasi
    public function getSertifikasi(): int
    {
        $sertifikasi = new Sertifikasi();
        $pendaftaran = new Pendaftaran();
        $skema = $sertifikasi->getAll();

        $ygAktif = 0;

        foreach ($skema as $item) {
            $kuota = (int) ($item['kuota'] ?? 0);
            $jumlah_pendaftar = (int) $pendaftaran->countById($item['id_sertifikasi']);
            $sisa_kuota = $kuota - $jumlah_pendaftar;
            if ($sisa_kuota > 0) {
                $ygAktif += 1;
            }
        }
        return $ygAktif;
    }

    // meenghitung jumlah kuota(seluruh kuota - seluruh pendaftaran)
    public function getKuota(): int
    {
        $Sertifikasi = new Sertifikasi();
        $Pendaftaran = new Pendaftaran();
        $jumlahKuota = $Sertifikasi->countsum();
        $jumlahPendaftaran = $Pendaftaran->countPendaftaran();
        $totalKuota = $jumlahKuota - $jumlahPendaftaran;
        return $totalKuota;
    }

    // memuat card sesuai sertifikasi di database
    public function cardSertifikasi(): array
    {
        $Sertifikasi = new Sertifikasi();
        return $Sertifikasi->getAll();
    }

    // menghitung sisa kuota pendaftaran berdasarkan id pendaftaran
    public function countKuota(int $id_sertifikasi): int
    {
        $sisa = new Pendaftaran();
        return $sisa->countById($id_sertifikasi);
    }
}
