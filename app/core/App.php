<?php
declare(strict_types=1);

class App
{
    private array $routes = [];
    public function route(string $method, string $path, callable $handler): void
    {
        $this->routes[strtoupper($method)][$path] = $handler;
    }

    public function run(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base)) ?: '/';
        $path = rtrim($path, '/') ?: '/';

        if ($method === 'OPTIONS') { http_response_code(204); return; }
        $handler = $this->routes[$method][$path] ?? null;
        if (!$handler) {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan.', 'data' => null]);
            return;
        }
        try { $handler(); }
        catch (InvalidArgumentException $e) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => $e->getMessage(), 'data' => null], JSON_UNESCAPED_UNICODE);
        }
        catch (PDOException $e) {
            error_log($e->__toString());
            $code = $e->getCode() === '23000' ? 409 : 500;
            http_response_code($code);
            echo json_encode(['success' => false, 'message' => $code === 409 ? 'Data melanggar constraint database (duplikasi atau relasi masih digunakan).' : 'Terjadi kesalahan database.', 'data' => null], JSON_UNESCAPED_UNICODE);
        }
        catch (Throwable $e) {
            error_log($e->__toString());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan pada server.', 'data' => null]);
        }
    }
}
