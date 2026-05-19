<?php

include "db.php";

$sql = "DELETE FROM users WHERE id = :id";

$stmt = $conn->prepare($sql);

// user id to delete
$id = 11;

// bind value
$stmt->bindParam(':id', $id);

// execute query
$stmt->execute();

echo "User Deleted Successfully";

?>