<?php

include "db.php";

// check id
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // fetch single user
    $sql = "SELECT * FROM users WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':id', $id);

    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form action="update.php" method="POST">

    <!-- hidden id -->
    <input 
        type="hidden" 
        name="id"
        value="<?= $user['id']; ?>"
    >

    <input 
        type="text"
        name="name"
        value="<?= $user['name']; ?>"
        required
    >

    <br><br>

    <input 
        type="email"
        name="email"
        value="<?= $user['email']; ?>"
        required
    >

    <br><br>

    <button type="submit" name="update">
        Update User
    </button>

</form>

</body>
</html>