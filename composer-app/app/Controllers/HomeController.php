<?php

namespace App\Controllers;

use App\Models\User;

class HomeController
{
    public function index()
    {
        $users = User::getAll();
        require "../app/Views/home.php";
    }

    public function store()
    {
        User::create($_POST['name'], $_POST['email']);
        header("Location: /PHP-Basics/composer-app/public/");
    }

    public function edit()
    {
        $id = $_GET['id'];
        $user = User::find($id);

        require "../app/Views/edit.php";
    }

    public function update()
    {
        User::update($_POST['id'], $_POST['name'], $_POST['email']);

        header("Location: /PHP-Basics/composer-app/public/");
    }

    public function delete()
    {
        User::delete($_GET['id']);

        header("Location: /PHP-Basics/composer-app/public/");
    }
}