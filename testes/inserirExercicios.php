<?php

include_once '../configs.php';
include_once '../Database/database.php';


$conexao = new Database();

$json = '{
  "exercises": [
    {
      "id": "supino_barra",
      "nome": "Supino reto com barra",
      "grupo_muscular": "Peito",
      "tipo": "forca",
      "met": 6.0,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "supino_halter",
      "nome": "Supino com halteres",
      "grupo_muscular": "Peito",
      "tipo": "forca",
      "met": 5.8,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "agachamento_livre",
      "nome": "Agachamento livre",
      "grupo_muscular": "Pernas",
      "tipo": "forca",
      "met": 7.0,
      "avg_seconds_per_rep": 5
    },
    {
      "id": "leg_press",
      "nome": "Leg Press",
      "grupo_muscular": "Pernas",
      "tipo": "forca",
      "met": 6.5,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "cadeira_extensora",
      "nome": "Cadeira extensora",
      "grupo_muscular": "Quadríceps",
      "tipo": "forca",
      "met": 5.5,
      "avg_seconds_per_rep": 3
    },
    {
      "id": "mesa_flexora",
      "nome": "Mesa flexora",
      "grupo_muscular": "Posterior de coxa",
      "tipo": "forca",
      "met": 5.5,
      "avg_seconds_per_rep": 3
    },
    {
      "id": "puxada_frente",
      "nome": "Puxada na frente (pulldown)",
      "grupo_muscular": "Costas",
      "tipo": "forca",
      "met": 6.0,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "remada_curvada",
      "nome": "Remada curvada",
      "grupo_muscular": "Costas",
      "tipo": "forca",
      "met": 6.5,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "desenvolvimento_ombro",
      "nome": "Desenvolvimento de ombro",
      "grupo_muscular": "Ombros",
      "tipo": "forca",
      "met": 5.8,
      "avg_seconds_per_rep": 4
    },
    {
      "id": "elevacao_lateral",
      "nome": "Elevação lateral",
      "grupo_muscular": "Ombros",
      "tipo": "forca",
      "met": 5.0,
      "avg_seconds_per_rep": 3
    },
    {
      "id": "rosca_direta",
      "nome": "Rosca direta bíceps",
      "grupo_muscular": "Bíceps",
      "tipo": "forca",
      "met": 5.0,
      "avg_seconds_per_rep": 3
    },
    {
      "id": "triceps_polia",
      "nome": "Tríceps na polia",
      "grupo_muscular": "Tríceps",
      "tipo": "forca",
      "met": 5.0,
      "avg_seconds_per_rep": 3
    },
    {
      "id": "abdominal_crunch",
      "nome": "Abdominal crunch",
      "grupo_muscular": "Abdômen",
      "tipo": "forca",
      "met": 4.0,
      "avg_seconds_per_rep": 2.5
    },
    {
      "id": "prancha",
      "nome": "Prancha isométrica",
      "grupo_muscular": "Core",
      "tipo": "isometrico",
      "met": 3.8,
      "avg_seconds_per_rep": 1
    }
  ]
}
';

$data = json_decode($json, true)['exercises'];

foreach ($data as $exercise) {
    echo "Inserindo exercício: " . $exercise['nome'] . "\n";
    $conexao->inserir('exercicios', [
        'nome_exercicio' => $exercise['id'],
        'met' => $exercise['met'] * 10,
        'seg_por_rep' => $exercise['avg_seconds_per_rep'],
    ]);
}
echo "Inserção concluída.\n";
?>