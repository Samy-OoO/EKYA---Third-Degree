<?php
// Front-controller router: matches the URL to a controller method.
class Router
{
    private $routes = [];

    public function get($path, $action)
    {
        $this->add('GET', $path, $action);
    }

    public function post($path, $action)
    {
        $this->add('POST', $path, $action);
    }

    private function add($method, $path, $action)
    {
        // turn /incidents/{id} into a regex like #^/incidents/(\d+)$#
        $pattern = '#^' . preg_replace('#\{[a-z]+\}#', '(\d+)', $path) . '$#';
        $this->routes[] = compact('method', 'pattern', 'action');
    }

    public function dispatch($method, $path)
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['pattern'], $path, $matches)) {
                continue;
            }
            array_shift($matches);   // $matches[0] is the whole URL, the rest are the {id} values

            [$controllerName, $methodName] = explode('@', $route['action']);
            $controller = new $controllerName();
            $controller->$methodName(...array_map('intval', $matches));
            return;
        }

        http_response_code(404);
        require APP_DIR . '/views/errors/404.php';
    }
}
