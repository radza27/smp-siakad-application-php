<?php
declare(strict_types=1);

header('Access-Control-Allow-Origin: *'); // Batasi origin sesuai kebutuhan deployment.
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/core/App.php';
foreach (
    [
        'Guru',
        'Mapel',
        'Kelas',
        'Siswa',

        'Hari',
        'AmpuMapel',
        'Jadwal',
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
    ];
    foreach ($resources as $path => $controller) {
        $app->route('GET', "/api/{$path}", [$controller, 'index']);
        $app->route('GET', "/api/{$path}/show", [$controller, 'show']);
        $app->route('POST', "/api/{$path}", [$controller, 'store']);
        $app->route('PUT', "/api/{$path}", [$controller, 'update']);
        $app->route('PATCH', "/api/{$path}", [$controller, 'update']);
        $app->route('DELETE', "/api/{$path}", [$controller, 'destroy']);
    }
    $app->route('GET', '/', function () {
        http_response_code(200); header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>true,'message'=>'SIEJA Data Master API aktif.','data'=>['version'=>'1.0.0','resources'=>['guru','mapel','kelas','siswa']]]);
    });
    $app->run();
} catch (Throwable $e) {
    error_log($e->__toString());
    http_response_code(500); header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success'=>false,'message'=>'Tidak dapat menginisialisasi aplikasi. Periksa konfigurasi database.','data'=>null]);
}
