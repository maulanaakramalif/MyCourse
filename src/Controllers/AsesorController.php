<?php

namespace App\Controllers;

use App\Models\Asesor;


class AsesorController 
{
    // mencari semua jadwal
    public function getAllJadwal(int $id_user): array{
        $models = new Asesor();
        $allJadwal = $models->getAllJadwal($id_user);
        return $allJadwal ? : [];
    }

    public function getJadwal(int $id_user): array{
    // mencari jadwal berdasarkan id asesor
    $models = new Asesor();
    $Jadwal = $models->getJadwalById($id_user);
    return $Jadwal ? : [];
    }
    
    // menghitung jadwal berdasarkan id asesor
    public function countJadwal(int $id_user): int {
        $models = new Asesor();
        $countJadwal = $models->countJadwalById($id_user);  
        return (int) $countJadwal;
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi
    public function countAllJadwalById(int $id_user): int{
        $models = new Asesor();
        $countpendaftar = $models->countAllJadwalById($id_user);
        return (int) $countpendaftar;
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi(sudah di isi)
    public function countNotEmptyNilai(int $id_user): int{
        $models = new Asesor();
        $countNotEmptyNilai = $models->countNotEmptyNilai($id_user);
        return (int) $countNotEmptyNilai;
    }

    // menghitung jumlah peserta yg medaftar yg harus diawasi(belum nilai)
    public function countEmptynilai(int $id_user): int{
        $models = new Asesor();
        $countEmptynilai = $models->countEmptynilai($id_user);
        return (int) $countEmptynilai;
    }

    // mengambil data untuk menginput nilai yg belum diisi
    public function getInputNilai(int $id_user): array{
        $models = new Asesor();
        $getInputNilai = $models->getInputNilai($id_user);
        return $getInputNilai ? : [];
    }

    // ISI NILAI 
    public function inputNilai(): void {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_user = ($_SESSION['id_user'] ?? NULL);
            $id_pendaftaran = $_POST['id_pendaftaran'] ?? NULL;
            $nilai = $_POST['nilai'] ?? NULL;

            if ($nilai < 0 && $nilai >100){
                $_SESSION['input_gagal'] = 'Isi nilai dengan benar!';
                exit;
            }
            $status = ($nilai >= 70) ? 'lulus' : 'tidak_lulus';

            $inputNilai = new Asesor();
            if($inputNilai->inputNilai($id_user,$id_pendaftaran,$nilai,$status)){

                $_SESSION['input_berhasil'] = 'Input Nilai Berhasil!';
                header('location: /index.php?action=dashboard_asesor');
                exit;
            }
            else{
                $_SESSION['input_gagal'] = 'Input Nilai Gagal!,coba beberapa waktu lagi';
                header('location: /index.php?action=dashboard_asesor');
            }
        }
    }

    // mengambil data nilai yang sudah diisi
    public function getNilai(int $id_user): array{
        $models = new Asesor();
        $getNilai = $models->getNilai($id_user);
        return $getNilai ? : [];
    }

    // Update NILAI 
    public function updateNilai(): void {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_pendaftaran = $_POST['id_pendaftaran'] ?? NULL;
            $nilai = $_POST['nilai'] ?? NULL;

            if ($nilai < 0 && $nilai >100){
                $_SESSION['input_gagal'] = 'Isi nilai dengan benar!';
                exit;
            }
            $status = ($nilai >= 70) ? 'lulus' : 'tidak_lulus';

            $inputNilai = new Asesor();
            if($inputNilai->updateNilai($id_pendaftaran,$nilai,$status)){

                $_SESSION['update_berhasil'] = 'Update Nilai Berhasil!';
                header('location: /index.php?action=semua_penilaian');
                exit;
            }
            else{
                $_SESSION['Update_gagal'] = 'Update Nilai Gagal!,coba beberapa waktu lagi';
                header('location: /index.php?action=semua_penilaian');
            }
        }
    }

}