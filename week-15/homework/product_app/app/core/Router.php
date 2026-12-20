<?php
final class Router
{
    public static function dispatch(PDO $db): void
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $route = field($_GET, 's') ?: 'products';
        if (preg_match('~/(login|register)$~D', $path, $match)) $route = $match[1];
        $post = $_SERVER['REQUEST_METHOD'] === 'POST';
        $users = new UserModel($db);
        $auth = new Auth($users, new RateLimiter($db));
        $loggedIn = $auth->check();
        if (IS_API) {
            if (!$loggedIn) ApiController::send(401, 'Your session has ended. Log in again.');
            (new ApiController($db))->dispatch(API_ROUTE, $_SERVER['REQUEST_METHOD']);
            return;
        }
        $guest = in_array($route, ['login','register'], true);
        if ($guest && $loggedIn) {
            header('Location: ./?s=products', true, 303);
            exit;
        }
        if (!$guest && !$loggedIn) {
            if (!$_GET && !$post) {
                header('Location: login', true, 303);
                exit;
            }
            redirectTo('login', 'Log in to access your catalog.', true);
        }

        if ($route === 'logout' && $post) $auth->logout();
        if ($guest || in_array($route, ['profile','change-password'], true)) {
            $section = $guest ? 'auth' : 'user';
            $action = $route;
            $user = $auth->user();
            if ($post) {
                if ($guest) {
                    $controller = new AuthController($auth, $users);
                    if ($route === 'register') $controller->register();
                    else $controller->login();
                } else (new UserController($users))->update($user, $route);
                return;
            }
            $flash = takeFlash();
            $old = $flash['old'] ?? [];
            require APP.'/views/layout.php';
            return;
        }
        if (in_array($route, ['products','categories'], true)) {
            $action = field($_GET, 'a') ?: 'index';
            $allowed = $post ? ['create','edit','delete'] : ['index','create','edit','detail'];
            if ($route === 'products' && $action === 'search' && $post) {
                $query = http_build_query(['q'=>field($_POST,'q'), 'cat'=>(int)field($_POST,'cat')]);
                header('Location: ?'.$query, true, 303);
                exit;
            }
            if (in_array($action, $allowed, true) && !($route === 'categories' && $action === 'detail')) {
                $controller = $route === 'products' ? new ProductController($db) : new CategoryController($db);
                $controller->dispatch($action, (int)field($_GET, 'id'), $post);
                return;
            }
        }
        http_response_code(404);
        echo 'Page not found.';
    }
}
