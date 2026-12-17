<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Asesor
{
    private  PDO $db;
    // private $table = 'sertifikasi'; //ganti sesuai nama tabel di database

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // -------------------------------------------------------\\
    // Mengambil semua jadwal
    public function getAllJadwal(int $id_user): array
    {
        $query = (
            "SELECT * FROM jadwal j
            INNER JOIN users u ON j.id_user = u.id_user
            WHERE j.id_user = :id_user
            ORDER BY status ASC, tanggal ASC");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }


    // mencari jadwal berdasarkan id_user
    public function getJadwalById(int $id_user): array
    {
        $query = (
            "SELECT * FROM jadwal 
            WHERE id_user = :id_user 
            AND (status = 'terjadwal' OR status = 'berlangsung')
            AND tanggal BETWEEN CURDATE() AND CURDATE() + INTERVAL 5 DAY
            ORDER BY status ASC");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // menghitung jadwal berdasarkan id_user
    public function countJadwalById(int $id_user): int
    {
        $query = ("SELECT COUNT(*) FROM jadwal WHERE id_user = :id_user AND (status = 'terjadwal' OR status = 'berlangsung')");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return (int) $stmt->fetchColumn();
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi
    public function countAllJadwalById(int $id_user): int
    {
        $query = (
            "SELECT COUNT(*) FROM pendaftaran p
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            WHERE j.id_user = :id_user AND j.status = 'selesai'");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return (int) $stmt->fetchColumn();
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi (sudah dinilai)
    public function countNotEmptyNilai(int $id_user): int
    {
        $query = (
            "SELECT COUNT(*) FROM pendaftaran p
            LEFT JOIN nilai n ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            WHERE j.id_user = :id_user
            AND n.nilai IS NOT NULL AND j.status = 'selesai'");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return (int) $stmt->fetchColumn();
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi(belum dinilai)
    public function countEmptynilai(int $id_user): int
    {
        $query = (
            "SELECT COUNT(*) FROM pendaftaran p
            LEFT JOIN nilai n ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            WHERE j.id_user = :id_user
            AND n.nilai IS NULL
            AND j.status = 'selesai'
            AND p.status = 'terverifikasi'");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return (int) $stmt->fetchColumn();
    }

    // mengambil data untuk menginput nilai yg belum diisi
    public function getInputNilai(int $id_user): array
    {
        $query = (
            "SELECT
            u.nama_lengkap AS peserta,
            s.nama_sertifikasi,
            j.tanggal,
            n.nilai,
            p.id_pendaftaran
            FROM pendaftaran p 
            LEFT JOIN nilai n ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN users u ON u.id_user = p.id_user
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            INNER JOIN users ua ON ua.id_user = j.id_user
            WHERE ua.id_user = :id_user 
            AND n.nilai IS NULL 
            AND j.status = 'selesai'
            AND p.status = 'terverifikasi'");
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // ISI NILAI 
    public function inputNilai(
        int $id_user,
        int $id_pendaftaran,
        int $nilai,
        string $status
    ): bool {
        $sql = "INSERT INTO nilai (id_user, id_pendaftaran, nilai, status) VALUES (:id_user, :id_pendaftaran, :nilai, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_user' => $id_user,
            ':id_pendaftaran' => $id_pendaftaran,
            ':nilai' => $nilai,
            ':status' => $status
        ]);
    }

    // mencari data nilai yang sudah terisi beserta statusnya
    public function getNilai(int $id_user): array
    {
        $query = ("SELECT
            u.nama_lengkap AS peserta,
            s.nama_sertifikasi,
            j.tanggal,
            n.nilai,
            n.status,
            p.id_pendaftaran
            FROM pendaftaran p 
            LEFT JOIN nilai n ON n.id_pendaftaran = p.id_pendaftaran
            INNER JOIN users u ON u.id_user = p.id_user
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            INNER JOIN users ua ON ua.id_user = j.id_user
            WHERE ua.id_user = :id_user AND n.nilai IS NOT NULL");

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id_user' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // Update Nilai
    public function updateNilai(
        int $id_pendaftaran,
        int $nilai,
        string $status
    ): bool {
        $sql = ("UPDATE nilai SET nilai = :nilai, status = :status WHERE id_pendaftaran = :id_pendaftaran");
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_pendaftaran' => $id_pendaftaran,
            ':nilai' => $nilai,
            ':status' => $status
        ]);
    }
}
