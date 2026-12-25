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
                header('Location: index.php?action=dashboard_operator#sertifikasi');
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

            header('Location: index.php?action=dashboard_operator#sertifikasi');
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
                header('Location: /index.php?action=dashboard_operator#jadwal');
                exit;
            }

            date_default_timezone_set('Asia/Jakarta');

            $timestampInput = strtotime($tanggal . ' 00:00:00');
            $timestampHariIni = strtotime(date('Y-m-d') . ' 00:00:00');

            if ($timestampInput === false || $timestampInput <= $timestampHariIni) {
                $_SESSION['input jadwal gagal'] = 'Tanggal harus lebih besar dari tanggal hari ini!';
                header('Location: /index.php?action=dashboard_operator#jadwal');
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

            header('Location: /index.php?action=dashboard_operator#jadwal');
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
                $_SESSION['sertifikasi_error'] = 'Isi Semua Data dengan Benar!';
                header('Location: index.php?action=dashboard_operator#sertifikat');
                exit;
            }

            if (($file_sertifikat['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $_SESSION['sertifikasi_error'] = 'File sertifikat wajib diunggah atau gagal diupload.';
                header('Location: index.php?action=dashboard_operator#sertifikat');
                exit;
            }

            $data = new Operator();
            $cek = $data->getnosertifikat($nomor_sertifikat);

            if (!empty($cek)) {
                $_SESSION['sertifikasi_error'] = 'Nomor Sertifikat Sudah digunakan.';
                header('Location: index.php?action=dashboard_operator#sertifikat');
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
                header('Location: index.php?action=dashboard_operator#sertifikat');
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

            header('Location: index.php?action=dashboard_operator#sertifikat');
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

            $data = new Operator();
            $cek = $data->getnosertifikat($nomor_sertifikat);

            if (!empty($cek)) {
                $_SESSION['sertifikasi_error'] = 'Nomor Sertifikat Sudah digunakan.';
                header('Location: index.php?action=dashboard_operator#sertifikat');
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

    // =========================================================
    // PAGINATION + SEARCH + FILTER (SQL LIMIT & OFFSET)
    // =========================================================

    private function buildPaginationMeta(int $totalData, int $perPage, int $requestedPage, array $filters): array
    {
        $totalPages = max(1, (int) ceil($totalData / $perPage));
        $currentPage = $requestedPage;
        if ($currentPage < 1) $currentPage = 1;
        if ($currentPage > $totalPages) $currentPage = $totalPages;
        $offset = ($currentPage - 1) * $perPage;

        return array_merge([
            'totalData'   => $totalData,
            'totalPages'  => $totalPages,
            'currentPage' => $currentPage,
            'perPage'     => $perPage,
            'offset'      => $offset,
        ], $filters);
    }

    public function getJadwalPaginated(int $perPage = 10): array
    {
        $search  = trim((string) ($_GET['search'] ?? ''));
        $status  = trim((string) ($_GET['status'] ?? ''));
        $tanggal = trim((string) ($_GET['tanggal'] ?? ''));
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset  = ($page - 1) * $perPage;

        $model  = new Operator();
        $result = $model->getJadwalPaginated($search, $status, $tanggal, $perPage, $offset);

        $meta = $this->buildPaginationMeta($result['total'], $perPage, $page, [
            'search'  => $search,
            'status'  => $status,
            'tanggal' => $tanggal,
        ]);

        // Jika halaman yang diminta melebihi total halaman, ambil ulang halaman terakhir
        if ($meta['offset'] !== $offset && $result['total'] > 0) {
            $result = $model->getJadwalPaginated($search, $status, $tanggal, $perPage, $meta['offset']);
        }

        $meta['rows'] = $result['rows'];
        return $meta;
    }

    public function getSertifikasiPaginated(int $perPage = 10): array
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $page   = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;

        $model  = new Operator();
        $result = $model->getSertifikasiPaginated($search, $perPage, $offset);

        $meta = $this->buildPaginationMeta($result['total'], $perPage, $page, [
            'search' => $search,
        ]);

        if ($meta['offset'] !== $offset && $result['total'] > 0) {
            $result = $model->getSertifikasiPaginated($search, $perPage, $meta['offset']);
        }

        $meta['rows'] = $result['rows'];
        return $meta;
    }

    public function getSertifikatPaginated(int $perPage = 10): array
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $page   = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;

        $model  = new Operator();
        $result = $model->getSertifikatPaginated($search, $perPage, $offset);

        $meta = $this->buildPaginationMeta($result['total'], $perPage, $page, [
            'search' => $search,
        ]);

        if ($meta['offset'] !== $offset && $result['total'] > 0) {
            $result = $model->getSertifikatPaginated($search, $perPage, $meta['offset']);
        }

        $meta['rows'] = $result['rows'];
        return $meta;
    }

    public function getRiwayatPaginated(int $perPage = 10): array
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $page   = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;

        $model  = new Operator();
        $result = $model->getRiwayatPaginated($search, $status, $perPage, $offset);

        $meta = $this->buildPaginationMeta($result['total'], $perPage, $page, [
            'search' => $search,
            'status' => $status,
        ]);

        if ($meta['offset'] !== $offset && $result['total'] > 0) {
            $result = $model->getRiwayatPaginated($search, $status, $perPage, $meta['offset']);
        }

        $meta['rows'] = $result['rows'];
        return $meta;
    }

    public function exportRekapPdf(): void
    {
        $id_sertifikasi = isset($_GET['id_sertifikasi']) ? (int) $_GET['id_sertifikasi'] : 0;
        if ($id_sertifikasi <= 0) {
            $_SESSION['sertifikasi_error'] = 'ID sertifikasi tidak valid untuk ekspor PDF.';
            header('Location: index.php?action=dashboard_operator');
            exit;
        }

        $model = new Operator();
        $data = $model->getRekapDetailBySertifikasi($id_sertifikasi);

        if (!$data) {
            $_SESSION['sertifikasi_error'] = 'Data rekapitulasi tidak ditemukan.';
            header('Location: index.php?action=dashboard_operator');
            exit;
        }

        $summary = $data['summary'];
        $peserta = $data['peserta'];

        $namaSertifikasi = (string) ($summary['nama_sertifikasi'] ?? 'Sertifikasi');
        $jumlahPendaftar = (int) ($summary['jumlah_pendaftar'] ?? 0);
        $jumlahLulus     = (int) ($summary['jumlah_lulus'] ?? 0);
        $jumlahGagal     = (int) ($summary['jumlah_gagal'] ?? 0);

        date_default_timezone_set('Asia/Jakarta');
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $now = new \DateTimeImmutable('now');
        $tanggalCetak = $now->format('d') . ' ' . $bulanIndo[(int) $now->format('n')] . ' ' . $now->format('Y');

        $rowsHtml = '';
        if (empty($peserta)) {
            $rowsHtml = '<tr><td colspan="5" style="text-align:center;color:#64748b;padding:16px;">Belum ada data peserta terverifikasi.</td></tr>';
        } else {
            foreach ($peserta as $idx => $p) {
                $statusRaw = strtolower(trim((string) ($p['status_nilai'] ?? '')));
                if ($statusRaw === 'lulus') {
                    $statusLabel = 'Lulus';
                    $badgeStyle  = 'background:#dcfce7;color:#166534;border:1px solid #86efac;';
                } elseif ($statusRaw === 'tidak_lulus') {
                    $statusLabel = 'Tidak Lulus';
                    $badgeStyle  = 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;';
                } else {
                    $statusLabel = 'Belum Dinilai';
                    $badgeStyle  = 'background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;';
                }

                $rowBg = ($idx % 2 === 1) ? '#f8fafc' : '#ffffff';
                $nilai = $p['nilai'] !== null && $p['nilai'] !== '' ? (string) $p['nilai'] : '-';

                $rowsHtml .= '<tr style="background:' . $rowBg . ';">'
                    . '<td class="center">' . ($idx + 1) . '</td>'
                    . '<td>' . htmlspecialchars((string) ($p['nama_lengkap'] ?? '-'), ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td class="center mono">' . htmlspecialchars((string) ($p['nim'] ?? '-'), ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td class="center bold">' . htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td class="center"><span class="badge" style="' . $badgeStyle . '">' . $statusLabel . '</span></td>'
                    . '</tr>';
            }
        }

        $safeNama = htmlspecialchars($namaSertifikasi, ENT_QUOTES, 'UTF-8');
        $html = '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 18mm 14mm; }
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f172a; font-size: 11px; margin: 0; }
    .header-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 16px; }
    .header-table td { vertical-align: top; border: none; padding: 0 0 10px 0; }
    .app-label { font-size: 9px; font-weight: bold; color: #2563eb; letter-spacing: 0.8px; text-transform: uppercase; margin-bottom: 3px; }
    .doc-title { font-size: 17px; font-weight: bold; margin: 0 0 4px 0; color: #0f172a; }
    .doc-sub { font-size: 11.5px; color: #334155; margin: 0; }
    .doc-date { text-align: right; font-size: 10px; color: #64748b; }
    .kpi-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 18px -8px; }
    .kpi-card { width: 33.33%; border-radius: 6px; padding: 10px 12px; }
    .kpi-blue { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; }
    .kpi-green { background: #f0fdf4; border: 1px solid #bbf7d0; color: #14532d; }
    .kpi-red { background: #fef2f2; border: 1px solid #fecaca; color: #7f1d1d; }
    .kpi-label { font-size: 9.5px; font-weight: bold; margin-bottom: 4px; }
    .kpi-value { font-size: 18px; font-weight: bold; }
    .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.4px; color: #1e293b; margin: 0 0 8px 0; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table thead { display: table-header-group; }
    .data-table tr { page-break-inside: avoid; }
    .data-table th { background: #1e293b; color: #ffffff; border: 1px solid #1e293b; padding: 7px 8px; font-size: 10px; }
    .data-table td { border: 1px solid #cbd5e1; padding: 6px 8px; font-size: 10px; }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .mono { font-family: DejaVu Sans Mono, monospace; font-size: 9.5px; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
    .footer { margin-top: 18px; border-top: 1px solid #e2e8f0; padding-top: 8px; font-size: 9px; color: #94a3b8; }
</style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <div class="app-label">Aplikasi Manajemen Sertikom</div>
                <div class="doc-title">Rekapitulasi Pendaftaran Sertifikasi</div>
                <div class="doc-sub">Nama Sertifikasi: <strong>' . $safeNama . '</strong></div>
            </td>
            <td class="doc-date">
                Tanggal Cetak:<br>
                <strong style="color:#0f172a;">' . $tanggalCetak . '</strong>
            </td>
        </tr>
    </table>

    <table class="kpi-table">
        <tr>
            <td class="kpi-card kpi-blue">
                <div class="kpi-label">Jumlah Pendaftar (Terverifikasi)</div>
                <div class="kpi-value">' . $jumlahPendaftar . '</div>
            </td>
            <td class="kpi-card kpi-green">
                <div class="kpi-label">Jumlah Lulus</div>
                <div class="kpi-value">' . $jumlahLulus . '</div>
            </td>
            <td class="kpi-card kpi-red">
                <div class="kpi-label">Jumlah Gagal</div>
                <div class="kpi-value">' . $jumlahGagal . '</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Data Peserta Terverifikasi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:6%;">No</th>
                <th style="text-align:left;">Nama Peserta</th>
                <th style="width:20%;">NIM</th>
                <th style="width:12%;">Nilai</th>
                <th style="width:18%;">Status</th>
            </tr>
        </thead>
        <tbody>' . $rowsHtml . '</tbody>
    </table>

    <div class="footer">Dokumen ini dihasilkan otomatis dari Aplikasi Manajemen Sertikom pada ' . $tanggalCetak . '.</div>
</body>
</html>';

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $safeFileName = 'Rekap_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $namaSertifikasi) . '_' . $now->format('Y-m-d') . '.pdf';
        $dompdf->stream($safeFileName, ['Attachment' => true]);
        exit;
    }
}
