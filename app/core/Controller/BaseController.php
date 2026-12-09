<?php
declare(strict_types=1);

abstract class BaseController
{
    protected function json(mixed $data = null, string $message = 'OK', int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $status < 400, 'message' => $message, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    protected function body(): array
    {
        $raw = file_get_contents('php://input') ?: '';
        if ($raw === '') return $_POST;
        $data = json_decode($raw, true);
        if (!is_array($data)) throw new InvalidArgumentException('Body harus berupa JSON object yang valid.');
        return $data;
    }

    /** @return array{0:int,1:int} [page, limit] dari query string (limit maksimal 200). */
    protected function pagination(): array
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        if (!$page || $page < 1) $page = 1;
        $limit = filter_var($_GET['limit'] ?? 50, FILTER_VALIDATE_INT);
        if (!$limit || $limit < 1) $limit = 50;
        return [$page, min($limit, 200)];
    }

    protected function id(): int
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) throw new InvalidArgumentException('Parameter id wajib berupa bilangan bulat positif.');
        return $id;
    }
}
