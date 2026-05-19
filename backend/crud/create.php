<?php

include "db.php";

$sql = "INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)";

$stmt = $conn->prepare($sql);

$users = [
    ["Umar Khan", "umarkhan@gmail.com", "123456"],
    ["Umar", "umar@gmail.com", "123456"],
    ["Ali", "ali@gmail.com", "123456"],
    ["Ahmed", "ahmed@gmail.com", "123456"],
    ["Zain", "zain@gmail.com", "123456"],
    ["Umar_Gul", "umargul@gmail.com", "123456"]
];

foreach ($users as $user) {

    $name = $user[0];
    $email = $user[1];
    $password = password_hash($user[2], PASSWORD_DEFAULT);

    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);

    $stmt->execute();
}

echo "All Users Inserted Successfully";

?>