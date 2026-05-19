<?php

use App\Controllers\HomeController;
use App\Controllers\AboutController;

return [

   

    "/about" => [AboutController::class, "index"],

    "/" => [HomeController::class, "index"],
    "/store" => [HomeController::class, "store"],
    "/edit" => [HomeController::class, "edit"],
    "/update" => [HomeController::class, "update"],
    "/delete" => [HomeController::class, "delete"]

];