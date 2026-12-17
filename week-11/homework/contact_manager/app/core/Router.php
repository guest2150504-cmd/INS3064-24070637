<?php
namespace App\Core;

use App\Controllers\ContactController;

final class Router
{
    public function dispatch(string $route, string $method): void
    {
        $routes = [
            '/' => ['GET' => 'index'],
            '/create' => ['GET' => 'create'],
            '/store' => ['POST' => 'store'],
            '/edit' => ['GET' => 'edit'],
            '/update' => ['POST' => 'update'],
            '/delete' => ['GET' => 'delete', 'POST' => 'delete'],
        ];
        $route = preg_replace('~^/contacts(?=/|$)~', '', $route) ?: '/';
        if (!isset($routes[$route])) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }
        if (!isset($routes[$route][$method])) {
            header('Allow: ' . implode(', ', array_keys($routes[$route])), true, 405);
            echo 'Method not allowed.';
            return;
        }
        if ($method === 'POST' && !hash_equals($_SESSION['token'], input($_POST, 'token'))) {
            http_response_code(403);
            echo 'Form expired. Reload the form and try again.';
            return;
        }
        $action = $routes[$route][$method];
        (new ContactController())->$action();
    }
}
