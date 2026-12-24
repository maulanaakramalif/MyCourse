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

    // menghitung kuota yang terpakai berdasarkan id sertifikasi.
    // Yang dihitung: 'terverifikasi' (valid) dan 'pending' (masih menunggu).
    // 'ditolak' tidak dihitung sehingga kuotanya kembali tersedia.
    public function countById(int $sertifikasi): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM {$this->table} 
            WHERE id_sertifikasi = :id_sertifikasi
            AND status IN ('pending', 'terverifikasi')");
        $stmt->execute([
            ':id_sertifikasi' => $sertifikasi
        ]);
        return (int) $stmt->fetchColumn();
    }

    // sisa kuota sebuah sertifikasi (null jika sertifikasi tidak ditemukan)
    public function sisaKuota(int $id_sertifikasi): ?int
    {
        $stmt = $this->db->prepare(
            "SELECT kuota FROM sertifikasi WHERE id_sertifikasi = :id_sertifikasi"
        );
        $stmt->execute([':id_sertifikasi' => $id_sertifikasi]);
        $kuota = $stmt->fetchColumn();

        if ($kuota === false) {
            return null;
        }

        return max(0, (int) $kuota - $this->countById($id_sertifikasi));
    }

    // CREATE pendaftaran dengan pengecekan kuota yang atomik.
    // Baris sertifikasi dikunci (FOR UPDATE) agar dua pendaftar yang
    // mendaftar bersamaan tidak sama-sama lolos saat sisa kuota tinggal 1.
    // Mengembalikan: 'ok' | 'penuh' | 'tidak_ditemukan'
    public function createDenganKuota(array $data): string
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "SELECT kuota FROM sertifikasi 
                WHERE id_sertifikasi = :id_sertifikasi FOR UPDATE"
            );
            $stmt->execute([':id_sertifikasi' => $data['id_sertifikasi']]);
            $kuota = $stmt->fetchColumn();

            if ($kuota === false) {
                $this->db->rollBack();
                return 'tidak_ditemukan';
            }

            if ($this->countById((int) $data['id_sertifikasi']) >= (int) $kuota) {
                $this->db->rollBack();
                return 'penuh';
            }

            $this->create($data);
            $this->db->commit();
            return 'ok';
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    // menghitung jumlah pendaftaran
    public function countPendaftaran(): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) 
            FROM pendaftaran p
            INNER JOIN sertifikasi si ON si.id_sertifikasi = p.id_sertifikasi
            INNER JOIN jadwal j ON j.id_jadwal = si.id_jadwal
            WHERE p.status IN ('pending', 'terverifikasi')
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
