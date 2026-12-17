<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Sertifikat
{
    private  PDO $db;
    private $table = 'sertifikat'; //ganti sesuai nama tabel di database

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    // 
    // 

    // mencari sertifikat untuk didownload
    public function getSertifikat(int $id_user, int $id_pendaftaran): array
    {
        $stmt = $this->db->prepare("SELECT *
                                    FROM sertifikat s
                                    INNER JOIN pendaftaran p on p.id_pendaftaran = s.id_pendaftaran
                                    INNER JOIN nilai n       on n.id_pendaftaran = p.id_pendaftaran
                                    WHERE p.id_pendaftaran = :id_pendaftaran
                                    AND   p.id_user        = :id_user");
        $stmt->execute([
            ':id_pendaftaran' => $id_pendaftaran,
            ':id_user'        => $id_user
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?:[];
    }
}
