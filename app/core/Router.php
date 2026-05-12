<?php
namespace App\Core;

/**
 * Router - URL routing with DI Container support
 * 
 * Handles URL routing and controller instantiation via DI Container.
 * 
 * @package App\Core
 * @version 1.0
 */
class Router
{
    /**
     * Registered routes
     * 
     * @var array<array<string, mixed>>
     */
    private $routes = [];

    /**
     * Route parameters
     * 
     * @var array<string, string>
     */
    private $params = [];

    /**
     * DI Container instance
     * 
     * @var Container|null
     */
    private ?Container $container = null;

    /**
     * Sets the DI Container for controller instantiation.
     * 
     * @param Container $container The DI Container instance
     * @return void
     */
    public function setContainer(Container $container): void
    {
        $this->container = $container;
    }

    /**
     * Adds a route to the router.
     * 
     * @param string $route The URL pattern
     * @param string $controller The controller class name
     * @param string $action The controller method name
     * @param string $method The HTTP method (GET, POST, etc.)
     * @return void
     */
    public function add($route, $controller, $action, $method = 'GET')
    {
        $this->routes[] = [
            'route' => $route,
            'controller' => $controller,
            'action' => $action,
            'method' => $method
        ];
    }

    /**
     * Dispatches the request to the appropriate controller.
     * 
     * @param string $uri The request URI
     * @param string $method The HTTP method
     * @return mixed The result of the controller action
     */
    public function dispatch($uri, $method)
    {
        $uri = $this->removeQueryString($uri);

        foreach ($this->routes as $route) {
            if ($this->match($route['route'], $uri) && $route['method'] === $method) {
                $controllerName = "App\\Controllers\\" . $route['controller'];
                if (class_exists($controllerName)) {
                    // Create controller via DI Container if available
                    if ($this->container !== null) {
                        $controller = $this->container->make($controllerName);
                    } else {
                        $controller = new $controllerName();
                    }
                    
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