<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Sertifikasi
{
    private  PDO $db;
    private $table = 'sertifikasi'; //ganti sesuai nama tabel di database

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    //
    //READ (mengambil data)
    //

    // Membuat card sertifikasi
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
        "SELECT * FROM sertifikasi si
        INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal
        WHERE j.status = 'terjadwal'
        ORDER BY id_sertifikasi DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // menghitung semua data
    public function countAll(): int
    {
        $stmt = $this->db->prepare(
        "SELECT COUNT(*)
        FROM sertifikasi");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    // menghitung jumlah kuota
    public function countsum(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(kuota), 0) 
            FROM sertifikasi si
            INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal
            WHERE j.status = 'terjadwal'
            ");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}
