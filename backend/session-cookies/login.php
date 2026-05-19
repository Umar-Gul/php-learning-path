<!-- <?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "admin@gmail.com" && $password == "123") {

        $_SESSION['user'] = $email;

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Invalid Credentials";
    }
}

?>

<form method="POST">

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    <button type="submit">Login</button>

</form> -->


<?php

session_start();

$message = "";

// Auto login using cookie
if (isset($_COOKIE['remember_user'])) {

    $_SESSION['user'] = $_COOKIE['remember_user'];

    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));

    if (empty($email) || empty($password)) {

        $message = "<p style='color:red;'>All fields are required</p>";

    } elseif ($email == "admin@gmail.com" && $password == "123456") {

        $_SESSION['user'] = $email;

        // Remember Me Cookie
        if (isset($_POST['remember'])) {

            setcookie(
                "remember_user",
                $email,
                time() + (86400 * 7), // 7 days
                "/"
            );
        }

        header("Location: dashboard.php");
        exit;

    } else {

        $message = "<p style='color:red;'>Invalid Credentials</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>

<h2>Login Page</h2>

<?php echo $message; ?>

<form method="POST">

    <input type="email" name="email" placeholder="Enter Email">
    <br><br>

    <input type="password" name="password" placeholder="Enter Password">
    <br><br>

    <label>
        <input type="checkbox" name="remember">
        Remember Me
    </label>

    <br><br>

    <button type="submit">Login</button>

</form>

</body>
</html>