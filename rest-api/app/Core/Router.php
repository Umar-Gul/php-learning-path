<?php

namespace App\Core;

class Router
{
    private static array $routes = [];

    // REGISTER ROUTES
    public static function add($method, $uri, $action)
    {
        self::$routes[] = [
            "method" => strtoupper($method),
            "uri" => $uri,
            "action" => $action
        ];
    }

    // RUN ROUTER
    public static function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = "/PHP-Basics/rest-api/public";
        $requestUri = str_replace($basePath, "", $requestUri);

        foreach (self::$routes as $route) {

            if (
                $route['method'] === $requestMethod &&
                $route['uri'] === $requestUri
            ) {

                [$controller, $method] = $route['action'];

                $instance = new $controller();

                $instance->$method();

                return;
            }
        }

        header("Content-Type: application/json");

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Route not found"
        ]);
    }
}