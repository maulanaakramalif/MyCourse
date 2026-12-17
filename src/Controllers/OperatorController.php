<?php

namespace App\Controllers;

use App\Models\Operator;

class OperatorController
{
    public function getPendaftaran()
    {
        $data            = new Operator();
        $datapendaftaran = $data->getUser();

        return $datapendaftaran ?: [];
    }

    public function getAsesor()
    {
        $data            = new Operator();
        $datapendaftaran = $data->getAsesor();

        return $datapendaftaran ?: [];
    }

    public function getRiwayat()
    {
        $data            = new Operator();
        $datapendaftaran = $data->getRiwayat();

        return $datapendaftaran ?: [];
    }

    public function getJadwal(): array
    {
        $data = new Operator();
        return $data->getJadwal();
    }

    public function getRekapPendaftaran(): array
    {
        $data = new Operator();
        return $data->getRekapPendaftaran();
    }

    public function getSertifikasi(): array
    {
        $data = new Operator();
        return $data->getSertifikasi();
    }

    public function getPeserta(): array
    {
        $data = new Operator();
        return $data->getPeserta();
    }

    public function getSertifikat(): array
    {
        $data = new Operator();
        return $data->getSertifikat();
    }

    public function updateSertifikasi()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_sertifikasi'])) {
            $id_sertifikasi = (int) $_POST['id_sertifikasi'];
            $nama_sertifikasi = trim($_POST['nama_sertifikasi']);
            $deskripsi        = trim($_POST['deskripsi']);
            $persyaratan      = trim($_POST['persyaratan']);
            $kuota            = (int) $_POST['kuota'];
            $id_jadwal        = (int) $_POST['id_jadwal'];

            if ($nama_sertifikasi === '' || $deskripsi === '' || $persyaratan === '' || $id_jadwal === '' || $kuota < 0) {
                $_SESSION['sertifikasi_error'] = 'Semua kolom sertifikasi, jadwal, dan kuota wajib diisi!';
                header('Location: index.php?action=hasil_sertifikasi');
                exit;
            }

            $model = new Operator();

            if ($model->updateSertifikasi(
                $id_sertifikasi,
                $id_jadwal,
                $nama_sertifikasi,
                $deskripsi,
                $persyaratan,
                $kuota
            )) {
                $_SESSION['sertifikasi_success'] = 'Data sertifikasi berhasil disimpan!';
            } else {
                $_SESSION['sertifikasi_error'] = 'Gagal menyimpan data sertifikasi.';
            }

            header('Location: index.php?action=hasil_sertifikasi');
            exit;
        }
    }


    public function updateData()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'validasi') {
            $status = $_POST['status'] ?? NULL;
            $id_pendaftaran = (int) ($_POST['id_pendaftaran'] ?? 0);
            $catatan = trim((string) ($_POST['catatan'] ?? ''));

            if ($status === 'pending') {
                $_SESSION['verifikasi_error'] = "data tidak terkirim, status pendaftaran masih bernilai 'pending'";
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            if ($status === 'ditolak' && $catatan === '') {
                $_SESSION['verifikasi_error'] = "Data Belum Lengkap";
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            if (!in_array($status, ['terverifikasi', 'ditolak'], true) || $id_pendaftaran <= 0) {
                $_SESSION['verifikasi_error'] = 'Data Belum Lengkap';
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            $data = new Operator();

            if ($data->updateData($status, $id_pendaftaran, $catatan)) {
                $_SESSION['verifikasi_success'] = 'data berhasil terkirim';
                $_SESSION['Update Data Berhasil'] = 'Update Data Berhasil';
            } else {
                $_SESSION['verifikasi_error'] = 'Update Data Gagal';
                $_SESSION['Update Data Gagal'] = 'Update Data Gagal';
            }
            header('Location: index.php?action=dashboard_operator');
            exit;
        }
    }

    public function tambahSertifikasi(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'sertifikasi') {
            $id_user          = (int) ($_SESSION['id_user'] ?? 0);
            $nama_sertifikasi = trim($_POST['nama_sertifikasi'] ?? '');
            $deskripsi        = trim($_POST['deskripsi'] ?? '');
            $persyaratan      = trim($_POST['persyaratan'] ?? '');
            $id_jadwal        = !empty($_POST['id_jadwal']) ? (int) $_POST['id_jadwal'] : null;
            $kuota            = isset($_POST['kuota']) && $_POST['kuota'] !== '' ? (int) $_POST['kuota'] : -1;

            if ($id_user <= 0 || $nama_sertifikasi === '' || $deskripsi === '' || $persyaratan === '' || $id_jadwal === null || $kuota < 0) {
                $_SESSION['sertifikasi_error'] = 'Semua kolom sertifikasi, jadwal, dan kuota wajib diisi!';
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            $data = new Operator();

            if ($data->createSertifikasi([
                'id_user'          => $id_user,
                'id_jadwal'        => $id_jadwal,
                'nama_sertifikasi' => $nama_sertifikasi,
                'deskripsi'        => $deskripsi,
                'persyaratan'      => $persyaratan,
                'kuota'            => $kuota,
            ])) {
                $_SESSION['sertifikasi_success'] = 'Data sertifikasi berhasil disimpan!';
            } else {
                $_SESSION['sertifikasi_error'] = 'Gagal menyimpan data sertifikasi.';
            }

            header('Location: index.php?action=dashboard_operator');
            exit;
        }
    }

    public function inputJadwal(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'jadwal') {

            $nama_jadwal = trim($_POST['nama_jadwal'] ?? '');
            $tempat      = trim($_POST['tempat'] ?? '');
            $tanggal     = trim($_POST['tanggal'] ?? '');
            $waktu       = trim($_POST['waktu'] ?? '');
            $id_user     = $_POST['id_user'] ?? null;

            if ($nama_jadwal === '' || $tempat === '' || $tanggal === '' || $waktu === '' || empty($id_user)) {
                $_SESSION['input belum penuh'] = 'Silahkan isi semua field dengan benar!';
                header('Location: /index.php?action=dashboard_operator');
                exit;
            }

            date_default_timezone_set('Asia/Jakarta');

            $timestampInput = strtotime($tanggal . ' 00:00:00');
            $timestampHariIni = strtotime(date('Y-m-d') . ' 00:00:00');

            if ($timestampInput === false || $timestampInput <= $timestampHariIni) {
                $_SESSION['input jadwal gagal'] = 'Tanggal harus lebih besar dari tanggal hari ini!';
                header('Location: /index.php?action=dashboard_operator');
                exit;
            }

            $operator = new Operator();

            if ($operator->createJadwal(
                $nama_jadwal,
                $tempat,
                $tanggal,
                $waktu,
                (int) $id_user
            )) {
                $_SESSION['input jadwal berhasil'] = 'Input jadwal berhasil';
            } else {
                $_SESSION['input jadwal gagal'] = 'Input jadwal gagal';
            }

            header('Location: /index.php?action=dashboard_operator');
            exit;
        }
    }

    public function updateJadwal()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['form_type'] === 'updateJadwal') {
            $id_jadwal      = (int) $_POST['id_jadwal'];
            $id_user        = (int)$_POST['id_user'];
            $nama_jadwal    = trim($_POST['nama_jadwal']);
            $waktu          = $_POST['waktu'];
            $tempat         =  trim($_POST['tempat']);
            $tanggal        = $_POST['tanggal'];

            if ($id_jadwal === '' || $id_user === '' || $nama_jadwal === '' || $waktu === '' || $tempat === '' || $tanggal === '') {
                $_SESSION['sertifikasi_error'] = 'Semua kolom wajib diisi!';
                header('Location: index.php?action=hasil_sertifikasi');
                exit;
            }

            $model = new Operator();

            if ($model->updateJadwal(
                $id_jadwal,
                $id_user,
                $nama_jadwal,
                $waktu,
                $tanggal,
                $tempat
            )) {
                $_SESSION['sertifikasi_success'] = 'Data Jadwal berhasil disimpan!';
            } else {
                $_SESSION['sertifikasi_error'] = 'Gagal menyimpan data jadwal.';
            }

            header('Location: index.php?action=hasil_jadwal');
            exit;
        }
    }

    public function createSertifikat(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'sertifikat') {
            $id_pendaftaran   = (int) ($_POST['id_pendaftaran'] ?? 0);
            $file_sertifikat  = $_FILES['file_sertifikat'] ?? null;
            $nomor_sertifikat = trim((string) ($_POST['nomor_sertifikat'] ?? ''));

            if ($id_pendaftaran <= 0 || $nomor_sertifikat === '' || !$file_sertifikat) {
                $_SESSION['sertifikasi_error'] = 'Semua Isi Data dengan Benar!';
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            if (($file_sertifikat['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $_SESSION['sertifikasi_error'] = 'File sertifikat wajib diunggah atau gagal diupload.';
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            $ext = strtolower(pathinfo($file_sertifikat['name'], PATHINFO_EXTENSION));
            $safeNomor = preg_replace('/[^A-Za-z0-9_-]/', '_', $nomor_sertifikat);
            $namafilebaru = 'berkas_' . $id_pendaftaran . '_' . $safeNomor . ($ext ? '.' . $ext : '');

            $foldertujuan = __DIR__ . '/../../public/sertifikat/';
            if (!is_dir($foldertujuan)) {
                mkdir($foldertujuan, 0777, true);
            }

            if (!move_uploaded_file($file_sertifikat['tmp_name'], $foldertujuan . $namafilebaru)) {
                $_SESSION['sertifikasi_error'] = 'Percobaan Gagal, coba beberapa waktu lagi';
                header('Location: index.php?action=dashboard_operator');
                exit;
            }

            $data = new Operator();
            $berhasil = $data->createSertifikat(
                $id_pendaftaran,
                $namafilebaru,
                $nomor_sertifikat
            );

            if ($berhasil) {
                $_SESSION['sertifikasi_success'] = 'Sertifikat Berhasil Disimpan!';
            } else {
                // Hapus file jika gagal simpan ke DB agar tidak nyangkut file yatim
                if (file_exists($foldertujuan . $namafilebaru)) {
                    @unlink($foldertujuan . $namafilebaru);
                }
                $_SESSION['sertifikasi_error'] = 'Gagal menyimpan data sertifikat ke database.';
            }

            header('Location: index.php?action=dashboard_operator');
            exit;
        }
    }

    public function updateSertifikat(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_pendaftaran   = (int) ($_POST['id_pendaftaran'] ?? 0);
            $nomor_sertifikat = trim((string) ($_POST['nomor_sertifikat'] ?? ''));
            $file_sertifikat  = $_FILES['file_sertifikat'] ?? null;

            if ($id_pendaftaran <= 0 || $nomor_sertifikat === '') {
                $_SESSION['sertifikasi_error'] = 'ID pendaftaran dan nomor sertifikat wajib diisi!';
                header('Location: index.php?action=hasil_sertifikat');
                exit;
            }

            $model = new Operator();
            $dataLama = $model->getSertifikatByPendaftaran($id_pendaftaran);
            if (!$dataLama) {
                $_SESSION['sertifikasi_error'] = 'Data sertifikat tidak ditemukan.';
                header('Location: index.php?action=hasil_sertifikat');
                exit;
            }

            $namafilebaru = null;
            $foldertujuan = __DIR__ . '/../../public/sertifikat/';
            $fileLama = trim((string) ($dataLama['file_sertifikat'] ?? ''));

            $adaFileBaru = $file_sertifikat && ($file_sertifikat['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

            if ($adaFileBaru) {
                if (($file_sertifikat['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                    $_SESSION['sertifikasi_error'] = 'File sertifikat gagal diunggah.';
                    header('Location: index.php?action=hasil_sertifikat');
                    exit;
                }

                $ext = strtolower(pathinfo($file_sertifikat['name'], PATHINFO_EXTENSION));
                if ($ext !== 'pdf') {
                    $_SESSION['sertifikasi_error'] = 'File sertifikat harus berformat PDF.';
                    header('Location: index.php?action=hasil_sertifikat');
                    exit;
                }

                $safeNomor = preg_replace('/[^A-Za-z0-9_-]/', '_', $nomor_sertifikat);
                $namafilebaru = 'sertifikat_' . $id_pendaftaran . '_' . $safeNomor . '_' . time() . '.pdf';

                if (!is_dir($foldertujuan)) {
                    mkdir($foldertujuan, 0777, true);
                }

                if (!move_uploaded_file($file_sertifikat['tmp_name'], $foldertujuan . $namafilebaru)) {
                    $_SESSION['sertifikasi_error'] = 'Gagal memindahkan file sertifikat baru.';
                    header('Location: index.php?action=hasil_sertifikat');
                    exit;
                }
            }

            $berhasil = $model->updateSertifikat(
                $id_pendaftaran,
                $nomor_sertifikat,
                $namafilebaru
            );

            if ($berhasil) {
                // Jika ada file baru dan berhasil update DB, hapus file lama jika berbeda
                if ($namafilebaru !== null && $fileLama !== '' && $fileLama !== $namafilebaru) {
                    $pathLama = $foldertujuan . $fileLama;
                    if (file_exists($pathLama)) {
                        @unlink($pathLama);
                    }
                }
                $_SESSION['sertifikasi_success'] = 'Data sertifikat berhasil diperbarui!';
            } else {
                if ($namafilebaru !== null && file_exists($foldertujuan . $namafilebaru)) {
                    @unlink($foldertujuan . $namafilebaru);
                }
                $_SESSION['sertifikasi_error'] = 'Gagal memperbarui data sertifikat.';
            }

            header('Location: index.php?action=hasil_sertifikat');
            exit;
        }
    }
}
