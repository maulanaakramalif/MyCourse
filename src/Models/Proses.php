<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Proses
{
    private  PDO $db;
    // private $table = 'sertifikasi'; ganti sesuai nama tabel di database

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getCurrentStep(int $id_user): array
    {
        $stmt = $this->db->prepare("SELECT 
                p.id_pendaftaran,
                p.status AS status_pendaftaran,
                j.id_jadwal,
                n.id_nilai,
                n.nilai,
                n.status AS status_nilai,
                s.id_sertifikat
            FROM pendaftaran p
            INNER JOIN sertifikasi si ON si.id_sertifikasi = p.id_sertifikasi
            LEFT JOIN jadwal j ON j.id_jadwal = si.id_jadwal
            LEFT JOIN nilai n ON p.id_pendaftaran = n.id_pendaftaran
            LEFT JOIN sertifikat s ON p.id_pendaftaran = s.id_pendaftaran
            WHERE p.id_user = :id_user
            ORDER BY p.id_pendaftaran DESC
            LIMIT 1");

        $stmt->execute([
            ':id_user' => $id_user
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }
}
