<?php
namespace App\Core;

class Router
{
    private $routes = [];
    private $params = [];

    public function add($route, $controller, $action, $method = 'GET')
    {
        $this->routes[] = [
            'route' => $route,
            'controller' => $controller,
            'action' => $action,
            'method' => $method
        ];
    }

    public function dispatch($uri, $method)
    {
        $uri = $this->removeQueryString($uri);

        foreach ($this->routes as $route) {
            if ($this->match($route['route'], $uri) && $route['method'] === $method) {
                $controllerName = "App\\Controllers\\" . $route['controller'];
                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    $action = $route['action'];

                    
                    if (is_callable([$controller, $action])) {
                        return $controller->$action($this->params);
                    }
                }
            }
        }

        // 404 Not Found
        header("HTTP/1.0 404 Not Found");
        View::render('404');
        exit;
    }

    private function match($route, $uri)
    {
        $route = preg_replace('/\//', '\\/', $route);
        $route = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[^\/]+)', $route);
        $route = '/^' . $route . '$/i';

        if (preg_match($route, $uri, $matches)) {
            foreach ($matches as $key => $match) {
                if (is_string($key)) {
                    $this->params[$key] = $match;
                }
            }
            return true;
        }

        return false;
    }

    private function removeQueryString($url)
    {
        if ($url != '') {
            $parts = explode('?', $url, 2);
            if (strpos($parts[0], '=') === false) {
                $url = $parts[0];
            } else {
                $url = '';
            }
        }
        return $url;
    }
}