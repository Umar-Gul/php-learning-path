<?php

namespace App\Models;

class User
{
    public static function getAll()
    {
        $conn = Database::connect();
        return $conn->query("SELECT * FROM users")->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function create($name, $email)
    {
        $conn = Database::connect();

        $sql = "INSERT INTO users (name, email) VALUES (:name, :email)";
        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ":name" => $name,
            ":email" => $email
        ]);
    }

    public static function find($id)
    {
        $conn = Database::connect();

        $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function update($id, $name, $email)
    {
        $conn = Database::connect();

        $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $stmt = $conn->prepare($sql);

        return $stmt->execute([
            ":id" => $id,
            ":name" => $name,
            ":email" => $email
        ]);
    }

    public static function delete($id)
    {
        $conn = Database::connect();

        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}