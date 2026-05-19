<?php

include "db.php";

// check form submit
if (isset($_POST['update'])) {

    // get form data
    $id = (int) $_POST['id'];

    $name = htmlspecialchars(trim($_POST['name']));

    $email = htmlspecialchars(trim($_POST['email']));

    // update query
    $sql = "UPDATE users 
            SET name = :name,
                email = :email
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    // bind values
    $stmt->bindParam(':id', $id);

    $stmt->bindParam(':name', $name);

    $stmt->bindParam(':email', $email);

    // execute query
    $stmt->execute();

    // redirect
    header("Location: index.php");

    exit();
}

?>