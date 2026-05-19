<?php

require "../vendor/autoload.php";

// load routes
$routes = require "../routes/web.php";

// current URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// remove project folder
$basePath = "/PHP-Basics/composer-app/public";

$uri = str_replace($basePath, "", $uri);

if ($uri == "") {
    $uri = "/";
}

// check route exists
if (array_key_exists($uri, $routes)) {

    $controller = $routes[$uri][0];

    $method = $routes[$uri][1];

    $instance = new $controller();

    $instance->$method();

} else {

    echo "<h1>404 - Page Not Found</h1>";
}