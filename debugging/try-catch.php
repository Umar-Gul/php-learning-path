<?php

try {

    $conn = new PDO("mysql:host=localhost;dbname=wrong_db", "root", "");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected Successfully";

} catch (PDOException $e) {

    echo "<h3 style='color:red'>Database Error:</h3>";
    echo $e->getMessage();
}

?>