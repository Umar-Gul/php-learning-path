<?php

use App\Controllers\UserController;

return [

    "/api/users" => [UserController::class, "index"],

    "/api/create-user" => [UserController::class, "store"],

    "/api/update-user" => [UserController::class, "update"],

     "/api/delete-user" => [UserController::class, "delete"]

];