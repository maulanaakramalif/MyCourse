<?php

namespace App\Controllers;

use App\Models\Pendaftaran;

class PendaftaranController
{
    private const MAX_UKURAN = 5 * 1024 * 1024; // 5 MB

    public function daftar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // 1. Cek login
        if (empty($_SESSION['is_logged_in'])) {
            $this->redirect('/index.php?action=login');
        }

        $id_sertifikasi = filter_var($_POST['id_sertifikasi'] ?? null, FILTER_VALIDATE_INT);
        $id_user        = (int) $_SESSION['id_user'];
        $berkas         = $_FILES['berkas'] ?? null;

        if ($id_sertifikasi === false || $id_sertifikasi === null) {
            $this->gagal("Sertifikasi tidak valid.");
        }

        $pendaftaran = new Pendaftaran();

        // 2. Cek apakah sudah pernah mendaftar
        if ($pendaftaran->getById($id_sertifikasi, $id_user) !== null) {
            $this->gagal("Sertifikasi sudah pernah didaftarkan!");
        }

        // 3. Cek kuota (pending dan terverifikasi dihitung sebagai terpakai)
        $sisaKuota = $pendaftaran->sisaKuota($id_sertifikasi);
        if ($sisaKuota === null) {
            $this->gagal("Sertifikasi tidak ditemukan.");
        }
        if ($sisaKuota <= 0) {
            $this->gagal("Kuota sertifikasi ini sudah penuh, pendaftaran dibatalkan.");
        }

        // 4. Validasi berkas
        if (!$berkas || $berkas['error'] !== UPLOAD_ERR_OK) {
            $this->gagal($this->pesanErrorUpload($berkas['error'] ?? UPLOAD_ERR_NO_FILE));
        }

        if ($berkas['size'] > self::MAX_UKURAN) {
            $this->gagal("Ukuran berkas maksimal 5 MB.");
        }

        if (!is_uploaded_file($berkas['tmp_name'])) {
            $this->gagal("Berkas tidak valid.");
        }

        // Cek tipe asli dari isi file, bukan dari data kiriman user
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file($berkas['tmp_name']) !== 'application/pdf') {
            $this->gagal("Berkas harus berformat PDF.");
        }

        // 5. Simpan berkas (ekstensi dipaksa .pdf)
        $namafilebaru = 'berkas_' . $id_sertifikasi . '_' . $id_user . '.pdf';
        $foldertujuan = __DIR__ . '/../../public/uploads/';

        if (!is_dir($foldertujuan) && !mkdir($foldertujuan, 0755, true)) {
            $this->gagal("Gagal mendaftar, coba beberapa waktu lagi.");
        }

        $pathLengkap = $foldertujuan . $namafilebaru;

        if (!move_uploaded_file($berkas['tmp_name'], $pathLengkap)) {
            $this->gagal("Gagal mendaftar, coba beberapa waktu lagi.");
        }

        // 6. Simpan ke database (kuota dicek ulang secara atomik di dalam transaksi)
        $hasil = 'error';
        try {
            $hasil = $pendaftaran->createDenganKuota([
                'id_sertifikasi' => $id_sertifikasi,
                'id_user'        => $id_user,
                'berkas'         => $namafilebaru,
            ]);
        } catch (\Throwable $e) {
            // Hapus file agar tidak jadi file yatim jika DB gagal
            @unlink($pathLengkap);
            error_log($e->getMessage());
            $this->gagal("Gagal mendaftar, coba beberapa waktu lagi.");
        }

        if ($hasil !== 'ok') {
            // Kuota habis di antara pengecekan awal dan penyimpanan -> batalkan
            @unlink($pathLengkap);
            $this->gagal(match ($hasil) {
                'penuh'           => "Kuota sertifikasi ini sudah penuh, pendaftaran dibatalkan.",
                'tidak_ditemukan' => "Sertifikasi tidak ditemukan.",
                default           => "Gagal mendaftar, coba beberapa waktu lagi.",
            });
        }

        $_SESSION['daftar_success'] = "Pendaftaran berhasil!";
        $this->redirect('/index.php?action=pendaftaran');
    }

    private function gagal(string $pesan): void
    {
        $_SESSION['error'] = $pesan;
        $this->redirect('/index.php?action=pendaftaran');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    private function pesanErrorUpload(int $kode): string
    {
        return match ($kode) {
            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE => "Ukuran berkas terlalu besar.",
            UPLOAD_ERR_NO_FILE   => "Silakan pilih berkas terlebih dahulu.",
            default              => "Gagal mengunggah berkas, coba lagi.",
        };
    }
}