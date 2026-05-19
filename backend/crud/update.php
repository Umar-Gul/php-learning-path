<?php

include "db.php";

$sql = "UPDATE users 
        SET name = :name, email = :email 
        WHERE id = :id";

$stmt = $conn->prepare($sql);

// sample updated data
$id = 1;
$name = "Umar";
$email = "umar@gmail.com";

$id = 2;
$name = "Umar Gul";
$email = "umargul@gmail.com";

$id = 10;
$name = "Umar Gul";
$email = "umargul@gmail.com";

$id = 3;
$name = "Umar Gul Chamkani";     
$email = "umargul@gmail.com";   


// bind values
$stmt->bindParam(':id', $id);
$stmt->bindParam(':name', $name);
$stmt->bindParam(':email', $email);

// execute
$stmt->execute();

echo "User Updated Successfully";

?>