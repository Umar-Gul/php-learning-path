<!-- <?php

session_start();

if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit();
}

echo "Welcome " . $_SESSION['user'];

?>

<br><br>

<a href="logout.php">Logout</a> -->

<?php

session_start();

// Login Protection
if (!isset($_SESSION['user'])) {

    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard Page</h2>

<p>Welcome,
    <?php echo $_SESSION['user']; ?>
</p>

<a href="logout.php">Logout</a>

</body>
</html>
