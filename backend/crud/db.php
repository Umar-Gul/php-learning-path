<?php

$host = "localhost";
$dbname = "php_learning";
$username = "root";
$password = "";

try {

    // Create PDO connection
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Enable error mode (VERY IMPORTANT for debugging)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: disable emulated prepares (better security)
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    echo "Database Connected Successfully";

} catch (PDOException $e) {

    // Stop execution if connection fails
    die("Database Connection Failed: " . $e->getMessage());
}

?>