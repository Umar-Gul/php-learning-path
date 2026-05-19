<?php

$host = "localhost";
$dbname = "php_learning";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );

    // show errors properly
    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // echo "Database Connected Successfully";

} catch (PDOException $e) {

    echo "Connection Failed: " . $e->getMessage();
}

?>