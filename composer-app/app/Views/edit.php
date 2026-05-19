<h1>Edit User</h1>

<form method="POST" action="/PHP-Basics/composer-app/public/update">

    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <input type="text" name="name" value="<?= $user['name'] ?>" required>

    <input type="email" name="email" value="<?= $user['email'] ?>" required>

    <button type="submit">Update</button>

</form>