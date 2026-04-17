<?php

declare(strict_types=1);

final class Router
{
    public static function dispatch(): void
    {
        $route = (string)($_GET['r'] ?? 'dashboard/index');
        $route = trim($route, '/');
        if ($route === '') $route = 'dashboard/index';

        [$controller, $action] = array_pad(explode('/', $route, 2), 2, 'index');

        $controllerClass = ucfirst($controller) . 'Controller';
        $controllerFile = __DIR__ . '/../controllers/' . $controllerClass . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found";
            exit;
        }
        require_once $controllerFile;

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo "Invalid controller";
            exit;
        }

        $obj = new $controllerClass();
        $method = $action . 'Action';
        if (!method_exists($obj, $method)) {
            http_response_code(404);
            echo "Action not found";
            exit;
        }

        $obj->$method();
    }
}

