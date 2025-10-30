<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Database.php';

header('Content-Type: application/json; charset=utf-8');

function sendJson($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function notFound(): void {
    sendJson(['error' => 'Endpoint no encontrado'], 404);
}

function methodNotAllowed(): void {
    sendJson(['error' => 'Método no permitido'], 405);
}

// Enrutamiento básico
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Normaliza path sin querystring
$path = parse_url($uri, PHP_URL_PATH);

if ($method !== 'GET') {
    methodNotAllowed();
    exit;
}

// GET /usuarios/recientes
if ($path === '/usuarios/recientes') {
    try {
        $db = new Database();
        $pdo = $db->getConnection();

        // Usuarios registrados últimos 30 días
        $sql = "SELECT id, nombre, email, fecha_registro
                FROM usuarios
                WHERE fecha_registro >= (CURRENT_DATE - INTERVAL 30 DAY)
                ORDER BY fecha_registro DESC";

        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll();

        sendJson(['data' => $rows]);
    } catch (PDOException $e) {
        sendJson(['error' => 'Error de base de datos', 'detail' => $e->getMessage()], 500);
    } catch (Throwable $e) {
        sendJson(['error' => 'Error inesperado', 'detail' => $e->getMessage()], 500);
    }
    exit;
}

notFound();