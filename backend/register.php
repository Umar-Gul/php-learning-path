<?php

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize Inputs
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));

    // Validation
    if (empty($name) || empty($email) || empty($password)) {

        $message = "<p style='color:red;'>All fields are required</p>";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "<p style='color:red;'>Invalid Email Format</p>";

    } elseif (strlen($password) < 6) {

        $message = "<p style='color:red;'>Password must be at least 6 characters long</p>";

    } else {

        $message = "<p style='color:green;'>Registration successful! Welcome, $name.</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<?php echo $message; ?>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name">
    <br><br>

    <input type="email" name="email" placeholder="Enter Email">
    <br><br>

    <input type="password" name="password" placeholder="Enter Password">
    <br><br>

    <input type="submit" value="Register">

</form>

</body>
</html>