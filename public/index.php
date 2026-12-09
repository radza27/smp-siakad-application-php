<?php
declare(strict_types=1);

header('Access-Control-Allow-Origin: *'); // Batasi origin sesuai kebutuhan deployment.
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/core/App.php';
require_once __DIR__ . '/../app/core/Notifier.php';
foreach (
    [
        'Guru',
        'Mapel',
        'Kelas',
        'Siswa',
        'Hari',
        'AmpuMapel',
        'Jadwal',
        'NilaiSiswa',
        'Laporan'
    ] as $name
) {
    require_once __DIR__ . '/../app/controllers/' . $name . 'Controller.php';
}

try {
    $db = Database::getConnection();
    $app = new App();
    $resources = [
        'guru' => new GuruController($db),
        'mapel' => new MapelController($db),
        'kelas' => new KelasController($db),
        'siswa' => new SiswaController($db),

        'hari' => new HariController($db),
        'ampu-mapel' => new AmpuMapelController($db),
        'jadwal' => new JadwalController($db),

        'nilai-siswa' => new NilaiSiswaController($db),
    ];
    // Membungkus operasi tulis: setelah sukses, kirim event realtime ke WebSocket Server.
    $withNotify = function (string $path, string $action, callable $handler): callable {
        return function () use ($path, $action, $handler) {
            $handler();
            $status = http_response_code();
            if ($status !== false && $status >= 400) return;
            if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
            Notifier::send($path . '.changed', ['resource' => $path, 'action' => $action]);
        };
    };
    foreach ($resources as $path => $controller) {
        $app->route('GET', "/api/{$path}", [$controller, 'index']);
        $app->route('GET', "/api/{$path}/show", [$controller, 'show']);
        $app->route('POST', "/api/{$path}", $withNotify($path, 'created', [$controller, 'store']));
        $app->route('PUT', "/api/{$path}", $withNotify($path, 'updated', [$controller, 'update']));
        $app->route('PATCH', "/api/{$path}", $withNotify($path, 'updated', [$controller, 'update']));
        $app->route('DELETE', "/api/{$path}", $withNotify($path, 'deleted', [$controller, 'destroy']));
    }
    // Statistik dashboard: hanya COUNT di database, tanpa mengirim seluruh baris.
    $app->route('GET', '/api/statistik', function () use ($db) {
        $count = fn(string $table): int => (int) $db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        $tingkat = $db->query('SELECT DISTINCT tingkat FROM kelas ORDER BY FIELD(tingkat, \'VII\', \'VIII\', \'IX\')')
            ->fetchAll(PDO::FETCH_COLUMN);
        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'Statistik berhasil diambil.',
            'data' => [
                'siswa' => $count('siswa'),
                'guru' => $count('guru'),
                'kelas' => $count('kelas'),
                'mapel' => $count('mapel'),
                'tingkat' => $tingkat,
            ],
        ], JSON_UNESCAPED_UNICODE);
    });
    $app->route('GET', '/', function () {
        http_response_code(200); header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>true,'message'=>'SIEJA Data Master API aktif.','data'=>['version'=>'1.0.0','resources'=>['guru','mapel','kelas','siswa']]]);
    });

    $laporan = new LaporanController($db);

    $app->route(
        'GET',
        '/api/laporan/jadwal-kelas',
        [$laporan, 'jadwalKelas']
    );

    $app->route(
        'GET',
        '/api/laporan/nilai-siswa',
        [$laporan, 'nilaiSiswa']
    );

    $app->run();
} catch (Throwable $e) {
    error_log($e->__toString());
    http_response_code(500); header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>false,'message'=>'Tidak dapat menginisialisasi aplikasi. Periksa konfigurasi database.','data'=>null]);
}
