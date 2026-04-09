<?php

namespace App\Kernel;

/**
 * Router — Hệ thống định tuyến Clean URL.
 *
 * Hỗ trợ:
 *   - Clean URL: /users, /users/create, /users/1/edit
 *   - HTTP Methods: GET, POST
 *   - Route parameters: /users/{id}/edit → $params['id'] = 1
 *   - Tương thích ngược: vẫn chấp nhận ?controller=...&action=... (fallback)
 *
 * Cách dùng (trong index.php):
 *   $router = new Router();
 *   require_once ROOT_DIR . '/config/routes.php';  // Đăng ký routes
 *   $router->dispatch();
 */
class Router
{
    /** @var array Bảng định tuyến: ['GET' => [...], 'POST' => [...]] */
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];
    /**
     * Đăng ký route GET.
     *
     * @param string $pattern    URL pattern (vd: '/users/{id}/edit')
     * @param string $controller Tên Controller (vd: 'UserController')
     * @param string $action     Tên method (vd: 'edit')
     */
    public function get(string $pattern, string $controller, string $action): self
    {
        $this->routes['GET'][] = [
            'pattern'    => $pattern,
            'controller' => $controller,
            'action'     => $action,
        ];
        return $this;
    }

    /**
     * Đăng ký route POST.
     */
    public function post(string $pattern, string $controller, string $action): self
    {
        $this->routes['POST'][] = [
            'pattern'    => $pattern,
            'controller' => $controller,
            'action'     => $action,
        ];
        return $this;
    }
    
    /**
     * Phân tích URI hiện tại và thực thi controller+action tương ứng.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD']; // GET, POST
        $uri    = $this->parseUri();

        // ── 1. Thử match Clean URL ──────────────────────────
        $matched = $this->matchRoute($method, $uri);

        if ($matched) {
            $this->execute(
                $matched['controller'],
                $matched['action'],
                $matched['params']
            );
            return;
        }

        // ── 2. Fallback: query-string cũ (?controller=...&action=...) ──
        if (isset($_GET['controller'])) {
            $controllerName = ucfirst($_GET['controller']) . 'Controller';
            $actionName     = $_GET['action'] ?? 'index';

            $this->execute($controllerName, $actionName);
            return;
        }

        // ── 3. Mặc định: HomeController@index ───────────────
        $this->execute('HomeController', 'index');
    }

    /**
     * Lấy đường dẫn URI đã chuẩn hóa (bỏ BASE_PATH, query string).
     *
     * Ví dụ:
     *   Request URL: http://btl3.local/users/1/edit?foo=bar
     *   → Return:    '/users/1/edit'
     */
    private function parseUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Bỏ query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Bỏ base path (nếu app nằm trong subfolder)
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?: '/';
        if ($basePath !== '/' && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }

        // Chuẩn hóa
        $uri = '/' . trim($uri, '/');

        return $uri;
    }

    /**
     * Tìm route khớp với URI.
     *
     * @return array|null  ['controller', 'action', 'params'] hoặc null
     */
    private function matchRoute(string $method, string $uri): ?array
    {
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            $params = $this->matchPattern($route['pattern'], $uri);

            if ($params !== false) {
                return [
                    'controller' => $route['controller'],
                    'action'     => $route['action'],
                    'params'     => $params,
                ];
            }
        }

        return null;
    }

    /**
     * So khớp pattern với URI, trích xuất parameters.
     *
     * Pattern: '/users/{id}/edit'
     * URI:     '/users/5/edit'
     * → Return: ['id' => '5']
     *
     * @return array|false  Mảng params nếu match, false nếu không match
     */
    private function matchPattern(string $pattern, string $uri): array|false
    {
        // Chuyển pattern thành regex: {id} → (?P<id>[^/]+)
        $regex = preg_replace(
            '/\{([a-zA-Z_]+)\}/',
            '(?P<$1>[^/]+)',
            $pattern
        );

        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $uri, $matches)) {
            // Chỉ giữ named groups (bỏ numeric keys)
            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            return $params;
        }

        return false;
    }

    /**
     * Tạo instance controller và gọi action.
     *
     * @param string $controllerName  Tên class (vd: 'UserController')
     * @param string $actionName      Tên method (vd: 'edit')
     * @param array  $params          Route params (vd: ['id' => '5'])
     */
    private function execute(string $controllerName, string $actionName, array $params = []): void
    {
        $controllerClass = "App\\Controllers\\{$controllerName}";

        // Fallback: thử require thủ công nếu autoloader gặp vấn đề
        $baseControllerFile = ROOT_DIR . "/src/Controllers/BaseController.php";
        $controllerFile     = ROOT_DIR . "/src/Controllers/{$controllerName}.php";

        if (!class_exists("App\\Controllers\\BaseController") && file_exists($baseControllerFile)) {
            require_once $baseControllerFile;
        }
        if (!class_exists($controllerClass) && file_exists($controllerFile)) {
            require_once $controllerFile;
        }

        // Kiểm tra controller tồn tại
        if (!class_exists($controllerClass)) {
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            echo "<p>Controller '<strong>{$controllerName}</strong>' không tồn tại.</p>";
            exit();
        }

        $controller = new $controllerClass();

        // Kiểm tra action tồn tại
        if (!method_exists($controller, $actionName)) {
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            echo "<p>Action '<strong>{$actionName}</strong>' không tồn tại trong '<strong>{$controllerName}</strong>'.</p>";
            exit();
        }

        // Inject route params vào $_GET (để controller đọc được)
        foreach ($params as $key => $value) {
            $_GET[$key] = $value;
        }

        // Thực thi
        $controller->$actionName();
    }
}
