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

    public function syncStatusJadwal(): void
    {
        date_default_timezone_set('Asia/Jakarta');
        $hariIni = date('Y-m-d');

        $sql = "UPDATE jadwal
                SET status = CASE
                    WHEN tanggal > :tgl1 THEN 'terjadwal'
                    WHEN tanggal = :tgl2 THEN 'berlangsung'
                    ELSE 'selesai'
                END
                WHERE status <> CASE
                    WHEN tanggal > :tgl3 THEN 'terjadwal'
                    WHEN tanggal = :tgl4 THEN 'berlangsung'
                    ELSE 'selesai'
                END";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':tgl1' => $hariIni,
            ':tgl2' => $hariIni,
            ':tgl3' => $hariIni,
            ':tgl4' => $hariIni,
        ]);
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
            COALESCE(SUM(CASE WHEN n.status = 'tidak_lulus' THEN 1 ELSE 0 END), 0) AS jumlah_gagal
        FROM sertifikasi AS s
        LEFT JOIN pendaftaran AS p ON s.id_sertifikasi = p.id_sertifikasi AND p.status = 'terverifikasi'
        LEFT JOIN nilai AS n ON p.id_pendaftaran = n.id_pendaftaran
        GROUP BY s.id_sertifikasi, s.nama_sertifikasi
        ORDER BY s.id_sertifikasi ASC"
        );
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getRekapDetailBySertifikasi(int $id_sertifikasi): ?array
    {
        $stmtSummary = $this->db->prepare(
            "SELECT
                s.id_sertifikasi,
                s.nama_sertifikasi,
                COUNT(CASE WHEN p.status = 'terverifikasi' THEN p.id_pendaftaran END) AS jumlah_pendaftar,
                COALESCE(SUM(CASE WHEN n.status = 'lulus' THEN 1 ELSE 0 END), 0) AS jumlah_lulus,
                COALESCE(SUM(CASE WHEN n.status = 'tidak_lulus' THEN 1 ELSE 0 END), 0) AS jumlah_gagal
             FROM sertifikasi AS s
             LEFT JOIN pendaftaran AS p ON s.id_sertifikasi = p.id_sertifikasi AND p.status = 'terverifikasi'
             LEFT JOIN nilai AS n ON p.id_pendaftaran = n.id_pendaftaran
             WHERE s.id_sertifikasi = :id_sertifikasi
             GROUP BY s.id_sertifikasi, s.nama_sertifikasi
             LIMIT 1"
        );
        $stmtSummary->execute([':id_sertifikasi' => $id_sertifikasi]);
        $summary = $stmtSummary->fetch(PDO::FETCH_ASSOC);

        if (!$summary) {
            return null;
        }

        $stmtPeserta = $this->db->prepare(
            "SELECT
                u.nama_lengkap,
                u.nim,
                n.nilai,
                n.status AS status_nilai
             FROM pendaftaran AS p
             INNER JOIN users AS u ON p.id_user = u.id_user
             LEFT JOIN nilai AS n ON p.id_pendaftaran = n.id_pendaftaran
             WHERE p.id_sertifikasi = :id_sertifikasi
               AND p.status = 'terverifikasi'
             ORDER BY u.nama_lengkap ASC"
        );
        $stmtPeserta->execute([':id_sertifikasi' => $id_sertifikasi]);

        return [
            'summary' => $summary,
            'peserta' => $stmtPeserta->fetchAll(PDO::FETCH_ASSOC) ?: [],
        ];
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

    // =========================================================
    // PAGINATION + SEARCH + FILTER (SQL LIMIT & OFFSET)
    // =========================================================

    public function getJadwalPaginated(string $search, string $status, string $tanggal, int $limit, int $offset): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(j.nama_jadwal LIKE :search1 OR j.tempat LIKE :search2 OR u.nama_lengkap LIKE :search3)";
            $like = '%' . $search . '%';
            $params[':search1'] = $like;
            $params[':search2'] = $like;
            $params[':search3'] = $like;
        }
        if ($status !== '') {
            $where[] = "j.status = :status";
            $params[':status'] = $status;
        }
        if ($tanggal !== '') {
            $where[] = "j.tanggal = :tanggal";
            $params[':tanggal'] = $tanggal;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $baseSql = "FROM jadwal j INNER JOIN users u ON u.id_user = j.id_user $whereSql";

        $countStmt = $this->db->prepare("SELECT COUNT(*) $baseSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT j.*, u.nama_lengkap $baseSql ORDER BY j.tanggal ASC, j.waktu ASC LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows'  => $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [],
            'total' => $total,
        ];
    }

    public function getSertifikasiPaginated(string $search, int $limit, int $offset): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(si.nama_sertifikasi LIKE :search1 OR si.deskripsi LIKE :search2 OR j.tempat LIKE :search3)";
            $like = '%' . $search . '%';
            $params[':search1'] = $like;
            $params[':search2'] = $like;
            $params[':search3'] = $like;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $baseSql = "FROM sertifikasi si INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal $whereSql";

        $countStmt = $this->db->prepare("SELECT COUNT(*) $baseSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare("SELECT si.*, j.tanggal, j.waktu, j.tempat $baseSql ORDER BY si.id_sertifikasi DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows'  => $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [],
            'total' => $total,
        ];
    }

    public function getSertifikatPaginated(string $search, int $limit, int $offset): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = "(u.nama_lengkap LIKE :search1 OR u.nim LIKE :search2 OR si.nama_sertifikasi LIKE :search3 OR s.nomor_sertifikat LIKE :search4)";
            $like = '%' . $search . '%';
            $params[':search1'] = $like;
            $params[':search2'] = $like;
            $params[':search3'] = $like;
            $params[':search4'] = $like;
        }

        $whereSql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        $baseSql = "FROM pendaftaran p
                    INNER JOIN users u ON u.id_user = p.id_user
                    INNER JOIN sertifikasi si ON p.id_sertifikasi = si.id_sertifikasi
                    INNER JOIN nilai n ON p.id_pendaftaran = n.id_pendaftaran
                    INNER JOIN sertifikat s ON s.id_pendaftaran = p.id_pendaftaran
                    $whereSql";

        $countStmt = $this->db->prepare("SELECT COUNT(*) $baseSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT p.id_pendaftaran, u.nama_lengkap, u.nim, si.nama_sertifikasi,
                    n.nilai, n.status, s.nomor_sertifikat, s.file_sertifikat
             $baseSql
             ORDER BY p.id_pendaftaran DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows'  => $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [],
            'total' => $total,
        ];
    }

    public function getRiwayatPaginated(string $search, string $status, int $limit, int $offset): array
    {
        $where = ["p.status NOT IN ('pending')"];
        $params = [];

        if ($search !== '') {
            $where[] = "(u.nama_lengkap LIKE :search1 OR u.nim LIKE :search2 OR s.nama_sertifikasi LIKE :search3)";
            $like = '%' . $search . '%';
            $params[':search1'] = $like;
            $params[':search2'] = $like;
            $params[':search3'] = $like;
        }
        if ($status !== '') {
            $where[] = "p.status = :status";
            $params[':status'] = $status;
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);
        $baseSql = "FROM pendaftaran p
                    INNER JOIN users u ON p.id_user = u.id_user
                    INNER JOIN sertifikasi s ON p.id_sertifikasi = s.id_sertifikasi
                    INNER JOIN jadwal j ON s.id_jadwal = j.id_jadwal
                    $whereSql";

        $countStmt = $this->db->prepare("SELECT COUNT(*) $baseSql");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT u.nim, u.nama_lengkap, p.status AS status_pendaftaran,
                    s.nama_sertifikasi, p.berkas, p.catatan
             $baseSql
             ORDER BY p.status ASC, p.id_pendaftaran DESC
             LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'rows'  => $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [],
            'total' => $total,
        ];
    }

     public function getnosertifikat(string $nomor_sertifikat): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
        FROM sertifikat AS s
            WHERE s.nomor_sertifikat = :nomor_sertifikat"
        );
        $stmt->execute([
            ":nomor_sertifikat" => $nomor_sertifikat
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
