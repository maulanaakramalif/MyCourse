<?php

namespace App\Helpers;


class UserHelper
{
    public static function getInitials(string $nama_lengkap): string
    {
        $words = explode(' ', trim($nama_lengkap));
        $inisial = strtoupper(substr($words[0], 0, 1));

        if (count($words) > 1) {
            $inisial .= strtoupper(substr(end($words), 0, 1));
        }
        return $inisial;
    }
}
