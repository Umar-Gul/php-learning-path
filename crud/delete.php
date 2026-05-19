<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST['id'])) {

        $id = intval($_POST['id']);

        $sql = "DELETE FROM users WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->bindParam(':id', $id);

        $stmt->execute();
    }

    header("Location: index.php");
    exit;
}

echo "Invalid Request"; // 👈 DEBUG message

?>