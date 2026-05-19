<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {

    $conn = new PDO(
        "mysql:host=localhost;dbname=php_learning",
        "root",
        ""
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

?>