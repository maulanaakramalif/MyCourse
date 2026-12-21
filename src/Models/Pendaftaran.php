<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Pendaftaran
{
    private  PDO $db;
    private $table = 'pendaftaran'; //ganti sesuai nama tabel di database

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // cek apakah sudah daftar
    public function getById(int $id_sertifikasi, int $id_user): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} 
            WHERE id_sertifikasi = :id_sertifikasi 
            AND id_user = :id_user
            AND status NOT IN ('ditolak')");
        $stmt->execute([
            ':id_sertifikasi' => $id_sertifikasi,
            ':id_user' => $id_user
        ]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // CREATE pendaftaran
    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (id_sertifikasi, id_user, berkas) VALUES (:id_sertifikasi, :id_user, :berkas)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_sertifikasi' => $data['id_sertifikasi'],
            ':id_user'        => $data['id_user'],
            ':berkas'         => $data['berkas']
        ]);
    }

    public function getNameSertifikasi(int $id_user): array
    {
        $stmt = $this->db->prepare(
            "SELECT j.id_jadwal, s.nama_sertifikasi, p.tgl_mendaftar, p.status, j.tanggal, j.waktu, j.tempat,catatan
            FROM pendaftaran p 
            INNER JOIN sertifikasi s ON s.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = s.id_jadwal
            WHERE p.id_user = :id_user
            ORDER BY p.status ASC"
        );
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // membuat card hasil asesmen yang mengambil nama_lengkap,nama_sertifikasi,nilai,nilai.status
    public function getCardHasilAsesmen(int $id_user): array
    {
        $stmt = $this->db->prepare(
            "SELECT
            p.id_pendaftaran,
            u.nama_lengkap,
            s.nama_sertifikasi,
            n.nilai,
            n.status
            FROM pendaftaran p 
            INNER JOIN sertifikasi s ON p.id_sertifikasi = s.id_sertifikasi
            INNER JOIN users u       ON p.id_user        = u.id_user
            INNER JOIN nilai n       ON p.id_pendaftaran = n.id_pendaftaran
            WHERE p.id_user = :id_user"
        );
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // menghitung jumlah pendaftaran berdasarkan id sertifikasi
    public function countById(int $sertifikasi)
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table} 
            WHERE id_sertifikasi = :id_sertifikasi
            AND status NOT IN ('ditolak')");
        $stmt->execute([
            ':id_sertifikasi' => $sertifikasi
        ]);
        return $stmt->fetchColumn();
    }

    // menghitung jumlah pendaftaran
    public function countPendaftaran(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) 
            FROM pendaftaran p
            INNER JOIN sertifikasi si ON si.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal
            WHERE p.status NOT IN ('ditolak')
            AND j.status = 'terjadwal'");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }


    // cek apakah sedang menjalani proses,jika iya maka dikunci pendaftaran baru
    public function cekProses(int $id_user): ?array
    {
        $sql = "SELECT 
                p.*, 
                n.id_pendaftaran AS id_nilai_pendaftaran
            FROM pendaftaran p
            LEFT JOIN nilai n ON p.id_pendaftaran = n.id_pendaftaran
            WHERE p.id_user = :id_user";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_user' => $id_user]);
        $semuaPendaftaran = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($semuaPendaftaran as $row) {
            $adaIdPendaftaran = !empty($row['id_pendaftaran']);
            $tidakAdaDiNilai  = empty($row['id_nilai_pendaftaran']); // bernilai true jika NULL (belum dinilai)

            // Opsi A: Kunci sejak baru daftar ('menunggu') hingga sudah divalidasi ('tervalidasi')
            $statusBerjalan   = in_array($row['status'], ['pending', 'terverifikasi'], true);

            // Opsi B (sesuai diskusi awal jika hanya dikunci saat sudah tervalidasi):
            // $statusBerjalan = ($row['status'] === 'tervalidasi');

            // Jika ketiga syarat terpenuhi -> Kunci pendaftaran & kembalikan baris data aktifnya
            if ($adaIdPendaftaran && $tidakAdaDiNilai && $statusBerjalan) {
                return $row;
            }
        }

        // Jika tidak ada baris yang memenuhi syarat kunci -> Aman untuk daftar baru
        return null;
    }
}
