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

    protected function id(): int
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) throw new InvalidArgumentException('Parameter id wajib berupa bilangan bulat positif.');
        return $id;
    }
}
