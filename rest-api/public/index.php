<?php

require "../vendor/autoload.php";

use App\Core\Router;
use App\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| REGISTER ROUTES
|--------------------------------------------------------------------------
*/

Router::add("GET", "/api/users", [UserController::class, "index"]);

Router::add("POST", "/api/users", [UserController::class, "store"]);

Router::add("PUT", "/api/users", [UserController::class, "update"]);

Router::add("DELETE", "/api/users", [UserController::class, "delete"]);

/*
|--------------------------------------------------------------------------
| DISPATCH REQUEST
|--------------------------------------------------------------------------
*/

Router::dispatch();