<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    // GET ALL USERS
    public function index()
    {
        header("Content-Type: application/json");

        echo json_encode(User::all());
    }

    // CREATE USER (POST)
    public function store()
    {
        header("Content-Type: application/json");

        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data['name']) || empty($data['email'])) {
            http_response_code(422);

            echo json_encode([
                "success" => false,
                "message" => "Name and email required"
            ]);
            return;
        }

        User::create($data['name'], $data['email']);

        http_response_code(201);

        echo json_encode([
            "success" => true,
            "message" => "User created"
        ]);
    }

    // UPDATE USER (PUT)
    public function update()
    {
        header("Content-Type: application/json");

        $id = $_GET['id'] ?? null;

        $data = json_decode(file_get_contents("php://input"), true);

        if (!$id || empty($data['name']) || empty($data['email'])) {
            http_response_code(422);

            echo json_encode([
                "success" => false,
                "message" => "Invalid data"
            ]);
            return;
        }

        User::update($id, $data['name'], $data['email']);

        echo json_encode([
            "success" => true,
            "message" => "User updated"
        ]);
    }

    // DELETE USER
    public function delete()
    {
        header("Content-Type: application/json");

        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(422);

            echo json_encode([
                "success" => false,
                "message" => "ID required"
            ]);
            return;
        }

        User::delete($id);

        echo json_encode([
            "success" => true,
            "message" => "User deleted"
        ]);
    }
}