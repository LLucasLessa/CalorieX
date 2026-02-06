# 🔥 CalorieX API

API RESTful para consultar calorias gastas por exercício. Simples, rápida e fácil de expandir.

---

## 📋 Descrição

CalorieX é uma API que fornece informações sobre calorias gastas durante diferentes exercícios. Perfeita para aplicações de fitness, apps de treino e calculadoras de gasto calórico.

---

## 🚀 Características

- ✅ Consulta rápida de calorias por exercício
- ✅ API RESTful moderna
- ✅ Estrutura modular e escalável
- ✅ Fácil adição de novos exercícios
- ✅ Respostas em JSON

---

## 📂 Estrutura do Projeto

```
CalorieX/
├── api/                    # Endpoints da API
│   ├── exercises.php       # Gerenciar exercícios
│   └── calories.php        # Consultar calorias
├── configs.php             # Configurações da API
├── function.php            # Funções utilitárias
└── README.md              # Este arquivo
```

---

## 🔧 Configuração

### 1. Editar `configs.php`

Configure as variáveis globais da API:

```php
<?php
// Base de dados ou fonte de dados
define('API_VERSION', '1.0');
define('API_NAME', 'CalorieX');

// Dados de exercícios (pode ser banco de dados ou JSON)
$exercises = [];
?>
```

### 2. Editar `function.php`

Adicione funções auxiliares:

```php
<?php
// Função para retornar JSON
function returnJSON($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Função para calcular calorias
function calculateCalories($exercise, $weight, $duration) {
    // Implementar lógica aqui
}
?>
```

---

## 📊 Adicionando Novos Exercícios

### Opção 1: Array em `configs.php`

```php
$exercises = [
    [
        'id' => 1,
        'name' => 'Corrida',
        'mets' => 9.8,  // Equivalente metabólico
        'description' => 'Corrida em ritmo moderado'
    ],
    [
        'id' => 2,
        'name' => 'Natação',
        'mets' => 8.0,
        'description' => 'Natação em ritmo moderado'
    ]
];
```

### Opção 2: JSON em arquivo separado

Crie `data/exercises.json`:

```json
[
    {
        "id": 1,
        "name": "Corrida",
        "mets": 9.8,
        "description": "Corrida em ritmo moderado",
        "calories_per_minute": 10
    },
    {
        "id": 2,
        "name": "Natação",
        "mets": 8.0,
        "description": "Natação em ritmo moderado",
        "calories_per_minute": 8
    }
]
```

---

## 🌐 Endpoints da API

### 1. Listar Exercícios

```
GET /api/exercises.php
```

**Resposta:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Corrida",
            "mets": 9.8,
            "description": "Corrida em ritmo moderado"
        }
    ]
}
```

### 2. Consultar Calorias

```
POST /api/calories.php
```

**Body:**
```json
{
    "exercise_id": 1,
    "weight": 70,
    "duration": 30
}
```

**Resposta:**
```json
{
    "success": true,
    "data": {
        "exercise": "Corrida",
        "weight_kg": 70,
        "duration_minutes": 30,
        "calories_burned": 300,
        "formula": "(METs × weight_kg × duration_hours)"
    }
}
```

### 3. Obter Exercício por ID

```
GET /api/exercises.php?id=1
```

---

## 📝 Template para Novo Endpoint

Crie um arquivo em `api/novo_endpoint.php`:

```php
<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../configs.php';
require_once '../function.php';

// Obter método HTTP
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Lógica GET
        $response = ['success' => true, 'data' => []];
        returnJSON($response);
        break;
    
    case 'POST':
        // Lógica POST
        $input = json_decode(file_get_contents('php://input'), true);
        $response = ['success' => true, 'data' => $input];
        returnJSON($response);
        break;
    
    default:
        returnJSON(['success' => false, 'error' => 'Método não permitido'], 405);
}
?>
```

---

## 🧮 Fórmula de Cálculo

A fórmula padrão para calorias gastas é:

$$\text{Calorias} = \text{METs} \times \text{Peso (kg)} \times \text{Duração (horas)}$$

Onde:
- **METs** = Equivalente Metabólico da Tarefa
- **Peso** = Peso corporal em quilogramas
- **Duração** = Tempo do exercício em horas

---

## 💾 Exemplos de METs por Exercício

| Exercício | METs | Descrição |
|-----------|------|-----------|
| Repouso | 1.0 | Deitado ou sentado |
| Caminhada lenta | 2.0 | 3 km/h |
| Caminhada moderada | 3.5 | 5 km/h |
| Corrida leve | 6.0 | 8 km/h |
| Corrida moderada | 9.8 | 13 km/h |
| Natação | 8.0 | Ritmo moderado |
| Ciclismo | 7.5 | Ritmo moderado |

---

## 🔐 CORS e Segurança

Para habilitar requisições de outros domínios, adicione ao início de cada arquivo:

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
```

---

## 🛠️ Requisitos

- PHP 7.4+
- Servidor web (Apache, Nginx, etc)
- (Opcional) Banco de dados

---

## 📦 Como Usar

1. Clone o repositório
2. Configure seu servidor web para apontar para este diretório
3. Acesse `http://seu-servidor/api/exercises.php`
4. Para adicionar novos exercícios, edite `configs.php` ou `data/exercises.json`

---

## 🤝 Contribuindo

Para adicionar novos exercícios:

1. Edite o arquivo de dados (configs.php ou exercises.json)
2. Adicione o exercício com nome, METs e descrição
3. Teste através do endpoint `/api/exercises.php`

---

## 📄 Licença

MIT

---

## 📧 Contato

Desenvolvido com ❤️ por Lucas
