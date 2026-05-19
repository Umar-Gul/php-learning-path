<?php

namespace App\Models;

use PDO;

class Database
{
    public static function connect()
    {
        return new PDO(
            "mysql:host=localhost;dbname=mvc_app",
            "root",
            ""
        );
    }
}