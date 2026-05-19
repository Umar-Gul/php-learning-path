<?php

include "db.php";

$sql = "SELECT * FROM users";

$stmt = $conn->prepare($sql);

$stmt->execute();

// fetch all records
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>User List</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";

foreach ($users as $user) {

    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['name'] . "</td>";
    echo "<td>" . $user['email'] . "</td>";
    echo "</tr>";
}

echo "</table>";

?>