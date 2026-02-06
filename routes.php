<?php
include_once __DIR__ . '/configs.php';
include_once __DIR__ . '/function.php';
include_once __DIR__ . '/api/endpoint.php';

if (!isset($_SERVER['HTTP_AUTHORIZATION']) || $_SERVER['HTTP_AUTHORIZATION'] !== Authorization) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$endpoint = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
try {
    switch ($endpoint) {
        case 'exercicios':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
                exit;
            }
            $resultado = Endpoint::getexercicios();
            http_response_code(200);
            echo json_encode($resultado);
            break;
        case 'calcular/calorias':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
                exit;
            }
            $inputData = json_decode(file_get_contents('php://input'), true);
            $resultado = Endpoint::calcularCaloriasGastas($inputData);
            echo json_encode($resultado);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}finally {
    die();
}

http_response_code(404);
echo json_encode(['erro' => 'Rota não encontrada']);
