<?php
/**
 * POST /api/guardar.php
 * Body JSON: { nombre, categoria, puntaje, maximo, fecha? }
 * Guarda el puntaje en la tabla jugadores.
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido']);
    exit;
}

$config = require __DIR__ . '/config.php';
$input  = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'JSON inválido']);
    exit;
}

$nombre    = trim(substr($input['nombre']    ?? 'Anónimo', 0, 100));
$categoria = trim(substr($input['categoria'] ?? 'General', 0, 50));
$puntaje   = max(0, (int)($input['puntaje'] ?? 0));
$maximo    = max(1, (int)($input['maximo']  ?? 20));

try {
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $stmt = $pdo->prepare(
        'INSERT INTO jugadores (nombre, categoria, puntaje, maximo) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$nombre, $categoria, $puntaje, $maximo]);

    echo json_encode([
        'ok'   => true,
        'id'   => (int)$pdo->lastInsertId(),
        'msg'  => 'Puntaje guardado'
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error de base de datos: ' . $e->getMessage()]);
}
