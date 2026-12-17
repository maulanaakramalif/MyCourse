<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Operator
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getUser(): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
        FROM pendaftaran AS p
            INNER JOIN users AS u ON p.id_user = u.id_user
            INNER JOIN sertifikasi AS s ON p.id_sertifikasi = s.id_sertifikasi
            INNER JOIN jadwal AS j ON s.id_jadwal = j.id_jadwal
            WHERE p.status = 'pending'"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getAsesor(): array
    {
        $stmt = $this->db->prepare(
            "SELECT id_user,nama_lengkap
            FROM users AS u
            WHERE role = 'asesor'"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getRiwayat(): array
    {
        $stmt = $this->db->prepare(
            "SELECT
            nim,
            nama_lengkap,
            p.status AS status_pendaftaran,
            nama_sertifikasi,
            berkas,
            p.catatan 
            FROM pendaftaran p
            INNER JOIN users u ON p.id_user = u.id_user
            INNER JOIN sertifikasi s ON p.id_sertifikasi = s.id_sertifikasi
            INNER JOIN jadwal j ON s.id_jadwal = j.id_jadwal
            WHERE p.status NOT IN ('pending')
            ORDER BY p.status ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function updateData(string $status, int $id_pendaftaran, string $catatan): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE pendaftaran
            SET 
            status = :status,
            catatan = :catatan
            WHERE id_pendaftaran = :id_pendaftaran"
        );
        return $stmt->execute([
            ':status' => $status,
            ':id_pendaftaran' => $id_pendaftaran,
            ':catatan' => $catatan
        ]);
    }

    public function getJadwal(): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
            FROM jadwal j
            INNER JOIN users u ON u.id_user = j.id_user
            ORDER BY tanggal ASC, waktu ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function createSertifikasi(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO sertifikasi (id_user, id_jadwal, nama_sertifikasi, deskripsi, persyaratan, kuota, created_at, updated_at)
            VALUES (:id_user, :id_jadwal, :nama_sertifikasi, :deskripsi, :persyaratan, :kuota, NOW(), NOW())"
        );

        return $stmt->execute([
            ':id_user'          => $data['id_user'],
            ':id_jadwal'        => $data['id_jadwal'],
            ':nama_sertifikasi' => $data['nama_sertifikasi'],
            ':deskripsi'        => $data['deskripsi'],
            ':persyaratan'      => $data['persyaratan'],
            ':kuota'            => $data['kuota'],
        ]);
    }

    public function getRekapPendaftaran(): array
    {
        $stmt = $this->db->prepare(
            "SELECT
            s.id_sertifikasi,
            s.nama_sertifikasi,
            COUNT(CASE WHEN p.status = 'terverifikasi' THEN p.id_pendaftaran END) AS jumlah_pendaftar,
            COALESCE(SUM(CASE WHEN n.status = 'lulus' THEN 1 ELSE 0 END), 0) AS jumlah_lulus,
            COALESCE(SUM(CASE WHEN n.status = 'tidak_lulus' THEN 1 ELSE 0 END), 0) AS jumlah_gagal,
            GROUP_CONCAT(
                DISTINCT CONCAT_WS(
                    '|',
                    u.nama_lengkap,
                    u.nim,
                    COALESCE(CAST(n.nilai AS CHAR), '-'),
                    COALESCE(n.status, 'belum_dinilai')
                )
                ORDER BY u.nama_lengkap ASC
                SEPARATOR '||'
            ) AS daftar_peserta
        FROM sertifikasi AS s
        LEFT JOIN pendaftaran AS p ON s.id_sertifikasi = p.id_sertifikasi
        LEFT JOIN users AS u ON p.id_user = u.id_user
        LEFT JOIN nilai AS n ON p.id_pendaftaran = n.id_pendaftaran
        GROUP BY s.id_sertifikasi, s.nama_sertifikasi
        ORDER BY s.id_sertifikasi ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getSertifikasi(): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
            FROM sertifikasi si
            INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function updateSertifikasi(int $id_sertifikasi, int $id_jadwal, string $nama_sertifikasi, string $deskripsi, string $persyaratan, int $kuota): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE sertifikasi
            SET
            id_jadwal = :id_jadwal,
            nama_sertifikasi = :nama_sertifikasi,
            deskripsi = :deskripsi,
            persyaratan = :persyaratan,
            kuota = :kuota
            WHERE id_sertifikasi = :id_sertifikasi"
        );
        return $stmt->execute([
            ':id_jadwal' => $id_jadwal,
            ':nama_sertifikasi' => $nama_sertifikasi,
            ':deskripsi' => $deskripsi,
            ':persyaratan' => $persyaratan,
            ':kuota' => $kuota,
            ':id_sertifikasi' => $id_sertifikasi
        ]);
    }

    public function createJadwal(
        string $nama_jadwal,
        string $tempat,
        string $tanggal,
        string $waktu,
        int $id_user
    ): bool {
        $sql = "INSERT INTO jadwal (nama_jadwal, tempat, tanggal, waktu, id_user)
                VALUES (:nama_jadwal, :tempat, :tanggal, :waktu, :id_user)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nama_jadwal' => $nama_jadwal,
            ':tempat'      => $tempat,
            ':tanggal'     => $tanggal,
            ':waktu'       => $waktu,
            ':id_user'     => $id_user,
        ]);
    }

    public function getpeserta(): array
    {
        $stmt = $this->db->prepare(
            "SELECT * 
            FROM pendaftaran p
            LEFT JOIN sertifikat s ON s.id_pendaftaran = p.id_pendaftaran
            INNER JOIN users u ON u.id_user = p.id_user
            INNER JOIN sertifikasi si ON p.id_sertifikasi = si.id_sertifikasi
            INNER JOIN nilai n ON p.id_pendaftaran = n.id_pendaftaran
            WHERE n.status = 'lulus'
            AND s.file_sertifikat IS NULL"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function createSertifikat(
        int $id_pendaftaran,
        string  $namafilebaru,
        string $nomor_sertifikat
    ): bool {
        $sql = "INSERT INTO sertifikat (id_pendaftaran, file_sertifikat, nomor_sertifikat)
                VALUES (:id_pendaftaran, :file_sertifikat, :nomor_sertifikat)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id_pendaftaran'  => $id_pendaftaran,
            ':file_sertifikat' => $namafilebaru,
            ':nomor_sertifikat' => $nomor_sertifikat
        ]);
    }

    public function getSertifikat(): array
    {
        $stmt = $this->db->prepare(
            "SELECT * 
            FROM pendaftaran p
            INNER JOIN users u ON u.id_user = p.id_user
            INNER JOIN sertifikasi si ON p.id_sertifikasi = si.id_sertifikasi
            INNER JOIN nilai n ON p.id_pendaftaran = n.id_pendaftaran
            INNER JOIN sertifikat s ON s.id_pendaftaran = p.id_pendaftaran"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function updateJadwal(int $id_jadwal, int $id_user, string $nama_jadwal, string $waktu, string $tanggal, string $tempat): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE jadwal
            SET
            id_user = :id_user,
            nama_jadwal = :nama_jadwal,
            waktu = :waktu,
            tanggal = :tanggal,
            tempat = :tempat
            WHERE id_jadwal = :id_jadwal"
        );
        return $stmt->execute([
            ':id_user'      => $id_user,
            ':nama_jadwal'  => $nama_jadwal,
            ':waktu'        => $waktu,
            ':tempat'       => $tempat,
            ':tanggal'      => $tanggal,
            ':id_jadwal'    => $id_jadwal
        ]);
    }

    public function getSertifikatByPendaftaran(int $id_pendaftaran): ?array
{
    $stmt = $this->db->prepare(
        "SELECT * FROM sertifikat WHERE id_pendaftaran = :id_pendaftaran LIMIT 1"
    );
    $stmt->execute([':id_pendaftaran' => $id_pendaftaran]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ?: null;
}

public function updateSertifikat(
    int $id_pendaftaran,
    string $nomor_sertifikat,
    ?string $namafilebaru = null
): bool {
    if ($namafilebaru !== null) {
        $sql = "UPDATE sertifikat
                SET nomor_sertifikat = :nomor_sertifikat,
                    file_sertifikat = :file_sertifikat,
                    updated_at = NOW()
                WHERE id_pendaftaran = :id_pendaftaran";
        $params = [
            ':nomor_sertifikat' => $nomor_sertifikat,
            ':file_sertifikat'  => $namafilebaru,
            ':id_pendaftaran'   => $id_pendaftaran,
        ];
    } else {
        $sql = "UPDATE sertifikat
                SET nomor_sertifikat = :nomor_sertifikat,
                    updated_at = NOW()
                WHERE id_pendaftaran = :id_pendaftaran";
        $params = [
            ':nomor_sertifikat' => $nomor_sertifikat,
            ':id_pendaftaran'   => $id_pendaftaran,
        ];
    }

    $stmt = $this->db->prepare($sql);
    return $stmt->execute($params);
}
}
