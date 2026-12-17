<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    // Ambil data user
    public function getUser(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cari user berdasarkan id 
    public function findById(int $id_user): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = :id_user LIMIT 1");
        $stmt->execute([$id_user]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    // Cari user berdasarkan nim
    public function findByNim(string $nim): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE nim = :nim LIMIT 1");
        $stmt->execute(['nim' => $nim]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    // Cari user berdasarkan email 
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    // Cari user berdasarkan telepon 
    public function findByTelepon(string $telepon): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE telepon = :telepon LIMIT 1");
        $stmt->execute(['telepon' => $telepon]);
        $user = $stmt->fetch();
        return $user ?: null;
    }


    // Registrasi
    public function create(string $nama_lengkap, string $email, string $password, string $telepon, string $nim, string $role = 'peserta'): bool
    {
        $sql = "INSERT INTO users (nama_lengkap, email, password, telepon, role , nim) VALUES (:nama_lengkap, :email, :password, :telepon, :role, :nim)";
        $stmt = $this->db->prepare($sql);

        // Simpan password dalam bentuk hash aman
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        return $stmt->execute([
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'password' => $hashedPassword,
            'telepon' => $telepon,
            'role' => $role,
            'nim' => $nim

        ]);
    }
}
