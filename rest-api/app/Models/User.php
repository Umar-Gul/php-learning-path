<?php

namespace App\Models;

class User
{
    // GET ALL USERS
    public static function all()
    {
        $conn = Database::connect();

        return $conn
            ->query("SELECT * FROM users")
            ->fetchAll(\PDO::FETCH_ASSOC);
    }

    // CREATE USER
    public static function create($name, $email)
    {
        $conn = Database::connect();

        $stmt = $conn->prepare(
            "INSERT INTO users(name,email)
             VALUES(:name,:email)"
        );

        return $stmt->execute([
            ":name" => $name,
            ":email" => $email
        ]);
    }

    // UPDATE USER
public static function update($id, $name, $email)
{
    $conn = Database::connect();

    $stmt = $conn->prepare(
        "UPDATE users
         SET name = :name,
             email = :email
         WHERE id = :id"
    );

    return $stmt->execute([
        ":id" => $id,
        ":name" => $name,
        ":email" => $email
    ]);
}

// DELETE USER
public static function delete($id)
{
    $conn = Database::connect();

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = :id"
    );

    return $stmt->execute([
        ":id" => $id
    ]);
}
}