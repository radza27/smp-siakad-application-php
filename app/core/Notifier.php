<?php
declare(strict_types=1);

/**
 * Mengirim notifikasi realtime ke WebSocket Server (Node.js) lewat POST /notify.
 * Gagal mengirim TIDAK boleh mengganggu respons API, jadi semua error diabaikan.
 */
final class Notifier
{
    public static function send(string $event, array $data = []): void
    {
        $url = getenv('WS_NOTIFY_URL') ?: 'http://127.0.0.1:3000/notify';
        $body = json_encode(['event' => $event, 'data' => (object) $data], JSON_UNESCAPED_UNICODE);
        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nConnection: close\r\n",
            'content' => $body,
            'timeout' => 1.0,
            'ignore_errors' => true,
        ]]);

        try {
            @file_get_contents($url, false, $context);
        } catch (Throwable $e) {
            error_log('Notifier gagal: ' . $e->getMessage());
        }
    }
}
