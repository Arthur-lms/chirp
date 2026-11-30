<?php
namespace App\Core;

class Router
{
    private $routes = [];

    public function add($method, $pattern, $handler)
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function dispatch($method, $uri)
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH), '/') ?: '/';
        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $match)) {
                $params = array_values(array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY));
                [$controller, $action] = explode('@', $handler);
                $class = "App\\Controllers\\$controller";
                (new $class())->$action(...$params);
                return;
            }
        }
        http_response_code(404);
        echo '404 - Página não encontrada';
    }
}
