<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
</head>
<body>

    <h2>Add User</h2>

    <form action="index.php" method="POST">

        <input 
            type="text" 
            name="name" 
            placeholder="Enter Name"
            required
        >

        <br><br>

        <input 
            type="email" 
            name="email" 
            placeholder="Enter Email"
            required
        >

        <br><br>

        <input 
            type="password" 
            name="password" 
            placeholder="Enter Password"
            required
        >

        <br><br>

        <button type="submit" name="submit">
            Add User
        </button>

    </form>

</body>
</html>