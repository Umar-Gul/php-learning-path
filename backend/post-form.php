<!DOCTYPE html>
<html>
<head>
    <title>POST Form</title>
</head>
<body>


  <h2>Login Form</h2>

    <!-- <form action="process.php" method="POST">

        <input type="text" name="username" placeholder="Enter Name">
        <br><br>

        <input type="email" name="email" placeholder="Enter Email">
        <br><br>

        <input type="password" name="password" placeholder="Enter Password">
        <br><br>

        <button type="submit">Login</button>

    </form> -->

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['password'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == "admin@gmail.com" && $password == "123") {

        echo "Login Success";

    } else {

        echo "Invalid Credentials";
    }
}
?>


<form action="process.php" method="POST">

    <input type="email" name="email" placeholder="Email">

    <input type="password" name="password" placeholder="Password">

    <button type="submit">Login</button>

</form>


</body>
</html>