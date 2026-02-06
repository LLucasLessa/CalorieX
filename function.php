<?php

function validarRequest($endpoint)
{

    if (!isset($_SERVER['HTTP_AUTHORIZATION']) || $_SERVER['HTTP_AUTHORIZATION'] !== Authorization) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    switch ($endpoint) {
        case 'getExercicios':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
                exit;
            }
            break;
        case 'caloriasGastas':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']);
                exit;
            }
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint not found']);
            exit;
    }
}


function calcularCaloriasGastas($data)
{
    $totalReps = $data['sets'] * $data['reps'];

    $baseTimeExercise = ""; // virá de uma consulta ao banco de dados
    $userWeight = ""; // virá de uma consulta ao banco de dados        
    $allTimeExec = ($totalReps * $baseTimeExercise) / 3600;

    $weightFactor = 1 + ($data['weight'] - $userWeight) * 0.3; // Ajuste de peso, considerando 70kg como base


}