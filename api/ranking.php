<?php
/**
 * GET /api/ranking.php?categoria=Anime&limit=50
 * Devuelve el ranking de puntajes (JSON).
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$config = require __DIR__ . '/config.php';
$categoria = isset($_GET['categoria']) && $_GET['categoria'] !== 'todas'
    ? trim($_GET['categoria'])
    : null;
$limit = min(100, max(1, (int)($_GET['limit'] ?? 50)));

try {
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    if ($categoria) {
        $stmt = $pdo->prepare(
            'SELECT id, nombre, categoria, puntaje, maximo, fecha
             FROM jugadores
             WHERE categoria = ?
             ORDER BY puntaje DESC, fecha ASC
             LIMIT ?'
        );
        $stmt->bindValue(1, $categoria);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, nombre, categoria, puntaje, maximo, fecha
             FROM jugadores
             ORDER BY puntaje DESC, fecha ASC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['ok' => true, 'data' => $rows]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
