<?php

namespace App\Models;

use PDO;

class Database
{
    public static function connect()
    {
        try {

            return new PDO(
                "mysql:host=localhost;dbname=mvc_app",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );

        } catch (\PDOException $e) {
            die("DB Error: " . $e->getMessage());
        }
    }
}