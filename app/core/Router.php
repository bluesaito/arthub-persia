<?php
/**
 * روتر ساده — نگاشت مسیر به Controller@method
 * پشتیبانی از پارامتر پویا: /artist/{id}
 */
class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : $path;
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);
        // حذف مسیر ساب‌فولدر public در صورت وجود
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        if ($basePath !== '' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = $this->normalize($uri ?: '/');

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $paramNames = [];
            $regex = preg_replace_callback('#\{([a-zA-Z_]+)\}#', function ($m) use (&$paramNames) {
                $paramNames[] = $m[1];
                return '([^/]+)';
            }, $pattern);
            $regex = '#^' . $regex . '$#u';

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches);
                $params = array_combine($paramNames, $matches);

                [$controllerName, $action] = explode('@', $handler);
                $controllerClass = $controllerName;
                $file = ROOT_PATH . '/app/controllers/' . $controllerClass . '.php';

                if (!file_exists($file)) {
                    $this->abort(500, 'کنترلر یافت نشد: ' . $controllerClass);
                }
                require_once $file;

                if (!class_exists($controllerClass) || !method_exists($controllerClass, $action)) {
                    $this->abort(500, 'اکشن یافت نشد: ' . $handler);
                }

                $controller = new $controllerClass();
                call_user_func_array([$controller, $action], $params);
                return;
            }
        }

        $this->abort(404, 'صفحه مورد نظر یافت نشد');
    }

    private function abort(int $code, string $message): void
    {
        http_response_code($code);
        $view = ROOT_PATH . "/app/views/errors/{$code}.php";
        if (file_exists($view)) {
            require $view;
        } else {
            echo "<h1>{$code}</h1><p>{$message}</p>";
        }
        exit;
    }
}
