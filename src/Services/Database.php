<?php

namespace App\Service;

use PDO;

class Database
{
    public static function getConnection(): PDO
    {
        return new PDO(
            'mysql:host=127.0.0.1;dbname=madame_tricote;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]
        );
    }
}
