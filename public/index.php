<?php
// Untuk production/hosting, matikan tampilan error di layar (pakai 0)
ini_set('display_errors', '1');
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);

// 1. Arahkan session ke folder yang writable lalu jalankan session
if (session_status() === PHP_SESSION_NONE) {
    $sessionDir = __DIR__ . '/../storage/sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0755, true);
    }
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        ini_set('session.save_path', $sessionDir);
    }
    ini_set('session.gc_probability', '0');

    session_start();
}

// 2. muat autoloader PSR-4
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Env;
use App\Helpers\UserHelper;
use App\Controllers\AuthController;
use App\Controllers\PesertaController;
use App\Controllers\PendaftaranController;
use App\Controllers\RiwayatController;
use App\Controllers\SertifikatController;
use App\Controllers\ProsesController;
use App\Controllers\AsesorController;
use App\Controllers\OperatorController;

use App\Models\Pendaftaran;



// 3. Muat berkas .env

Env::load(__DIR__ . '/../.env');

// 3b. Auto-sync status jadwal realtime (WIB), maksimal sekali per hari per sesi
date_default_timezone_set('Asia/Jakarta');
$todayDate = date('Y-m-d');
if (($_SESSION['last_jadwal_sync_date'] ?? '') !== $todayDate) {
    (new \App\Models\Operator())->syncStatusJadwal();
    $_SESSION['last_jadwal_sync_date'] = $todayDate;
}

// 4. Mengambil parameter action dari URL (default: kosong)
$action = $_GET['action'] ?? '';

$authController = new AuthController();
$PesertaController = new PesertaController();
$PendaftaranController = new PendaftaranController();
$RiwayatController = new RiwayatController();
$SertifikatController = new SertifikatController();
$ProsesController = new ProsesController();
$AsesorController = new AsesorController();
$OperatorController = new OperatorController();

$cek = new Pendaftaran();

// 5. switch Action Routing 
switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->login();
        } else {
            require_once __DIR__ . '/../views/Auth/login.php';
        }
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $authController->register();
        } else {
            require_once __DIR__ . '/../views/Auth/register.php';
        }
        break;

    case 'logout':
        $authController->logout();
        break;

    // PESERTA
    case 'dashboard_peserta':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'peserta') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $totalSertifikasi = $PesertaController->getSertifikasi();
        $totalKuota = $PesertaController->getKuota();
        $cardSertifikasi = $PesertaController->cardSertifikasi();
        $currentStep = $ProsesController->getCurrentStep($_SESSION['id_user']);
        require_once __DIR__ . '/../views/Peserta/dashboard_peserta.php';
        break;

    case 'pendaftaran':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'peserta') {
            header("Location: /index.php?action=login");
            exit;
        }
        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        // $cekProses = $PendaftaranController->cekProses((int)($_SESSION['id_user']));
        $proses = $cek->cekProses((int)($_SESSION['id_user']));
        $cardSertifikasi = $PesertaController->cardSertifikasi();
        $PendaftaranController->daftar();
        require_once __DIR__ . '/../views/Peserta/pendaftaran.php';
        exit;

    case 'riwayat_pendaftaran':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'peserta') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $cardHistory = $RiwayatController->getHistory();
        require_once __DIR__ . '/../views/Peserta/riwayat_pendaftaran.php';
        break;

    case 'hasil_asesmen':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'peserta') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $card = $SertifikatController->createcard();
        require_once __DIR__ . '/../views/Peserta/hasil_asesmen.php';
        break;

    case 'download_sertifikat':
        $SertifikatController->downloadSertifikat();
        require_once __DIR__ . '/../views/Peserta/hasil_asesmen.php';
        break;

    case 'download_disabled':
        $_SESSION['tidak lulus'] = 'tidak lulus';
        header('location: index.php?action=hasil_asesmen');
        break;

    // Asesor
    case 'dashboard_asesor':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'asesor') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $getJadwal = $AsesorController->getJadwal($_SESSION['id_user']);
        $countJadwal = $AsesorController->countJadwal($_SESSION['id_user']);
        $allJadwal = $AsesorController->getAllJadwal($_SESSION['id_user']);
        $countpeserta = $AsesorController->countAllJadwalById($_SESSION['id_user']);
        $countNotEmptyNilai = $AsesorController->countNotEmptyNilai($_SESSION['id_user']);
        $countEmptynilai = $AsesorController->countEmptynilai($_SESSION['id_user']);
        $getInputNilai = $AsesorController->getInputNilai($_SESSION['id_user']);
        $AsesorController->inputNilai();
        require_once __DIR__ . '/../views/Asesor/dashboard_asesor.php';
        break;

    case 'semua_jadwal':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'asesor') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $allJadwal = $AsesorController->getAllJadwal($_SESSION['id_user']);
        require_once __DIR__ . '/../views/Asesor/semua_jadwal.php';
        break;

    case 'semua_penilaian':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'asesor') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $getNilai = $AsesorController->getNilai($_SESSION['id_user']);
        $AsesorController->updateNilai();
        require_once __DIR__ . '/../views/Asesor/semua_penilaian.php';
        break;


    // OPERATOR
    case 'dashboard_operator':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial     = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $pendaftaran      = $OperatorController->getPendaftaran();
        $rekapPendaftaran = $OperatorController->getRekapPendaftaran();
        $jadwalList       = $OperatorController->getJadwal();
        $asesor = $OperatorController->getAsesor();
        $getPeserta = $OperatorController->getPeserta();
        $OperatorController->updateData();
        $OperatorController->tambahSertifikasi();
        $OperatorController->inputJadwal();
        $OperatorController->createSertifikat();
        require_once __DIR__ . '/../views/Operator/dashboard_operator.php';
        break;

    case 'hasil_jadwal':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial    = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $pagination = $OperatorController->getJadwalPaginated(10);
        $jadwalList = $pagination['rows'];
        $asesor     = $OperatorController->getAsesor();
        $OperatorController->updateJadwal();
        require_once __DIR__ . '/../views/Operator/hasil_jadwal.php';
        break;

    case 'hasil_sertifikasi':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }

        $inisial     = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $pagination  = $OperatorController->getSertifikasiPaginated(10);
        $sertifikasi = $pagination['rows'];
        $jadwalList  = $OperatorController->getJadwal();
        $OperatorController->updateSertifikasi();
        require_once __DIR__ . '/../views/Operator/hasil_sertifikasi.php';
        break;

    case 'hasil_sertifikat':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }
        $inisial    = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        $pagination = $OperatorController->getSertifikatPaginated(10);
        $cert       = $pagination['rows'];
        $OperatorController->updateSertifikat();
        require_once __DIR__ . '/../views/Operator/hasil_sertifikat.php';
        break;

    case 'semua_validasi':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }

        $pagination = $OperatorController->getRiwayatPaginated(10);
        $riwayat    = $pagination['rows'];
        $inisial    = UserHelper::getInitials($_SESSION['nama_lengkap'] ?? 'User');
        require_once __DIR__ . '/../views/Operator/semua_validasi.php';
        break;

    case 'export_rekap':
        if (empty($_SESSION['is_logged_in']) || ($_SESSION['role'] ?? '') !== 'operator') {
            header("Location: /index.php?action=login");
            exit;
        }

        $OperatorController->exportRekapPdf();
        break;

    // jika sudah login, arahkan ke dashboard sesuai role login
    default:
        if (!empty($_SESSION['is_logged_in'])) {
            switch ($_SESSION['role'] ?? '') {
                case 'peserta':
                    header("Location: /index.php?action=dashboard_peserta");
                    break;

                case 'asesor':
                    header("Location: /index.php?action=dashboard_asesor");
                    break;

                case 'operator':
                    header("Location: /index.php?action=dashboard_operator");
                    break;

                default:
                    header("Location: /index.php?action=login");
                    break;
            }
            exit;
        }

        // jika belum login, arahkan ke form login
        $totalSertifikasi = $PesertaController->getSertifikasi();
        $totalKuota = $PesertaController->getKuota();
        $cardSertifikasi = $PesertaController->cardSertifikasi();
        require_once __DIR__ . '/../views/home.php';
}
