# 🔥 CalorieX API

API RESTful to calculate spend calories in fitness exercises. with authentication token and data base connection.

---

## 📋 Description

CalorieX is a API with advanced spend calories calculation, considering multiple factors like exercise weight, user characteristics (body weight, age, gender) training volume (series and reps). Perfect to fitness applications, training apps and calories calculators.

---

## 🚀 characteristics

- ✅ Authentication via Bearer Token
- ✅ Advanced calculation of spend calories with multiple factors
- ✅ MySQL Integration
- ✅ Routes via `index.php`
- ✅ Hard data validation
- ✅ CORS enabled
- ✅ Results in JSON format

---

## 📂 Project Structure

```
CalorieX/
├── api/
│   ├── exercises.php              # All exercises avaliables
│   └── calcSpendCalories.php      # Calculate spend calories
├── Database/
│   └── database.php               # Class for connecting to MySQL (PDO)
├── configs.php                    # Route configuration
├── function.php                   # Auxiliary functions (validators)
├── index.php                      # Main Route
└── README.md                      # this file
```

---

## 🔧 Configuração

### 1. Configurar Banco de Dados em `configs.php`

```php
define("DB_HOST", "localhost");
define("DB_NAME", "CALORIEX");
define("DB_USER", "caloriex_user");
define("DB_PASS", "sua_senha_aqui");
define("Authorization", "Bearer SEU_TOKEN_AQUI");
```

### 2. Estrutura da Tabela `exercises`

```sql
CREATE TABLE exercises (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name_exercise VARCHAR(64) UNIQUE NOT NULL,
    met DECIMAL(4,2) NOT NULL,
    sec_per_rep DECIMAL(4,1) NOT NULL
);
```

**Campos:**
- `name_exercise`: Nome do exercício (chave única)
- `met`: Equivalente metabólico da tarefa
- `sec_per_rep`: Tempo médio em segundos por repetição

---

## 📊 Roteamento de Endpoints

Os endpoints são definidos em `configs.php` na constante `URL_TO_ENDPOINT`:

```php
const URL_TO_ENDPOINT = array(
    'exercises' => [
        'dir' => '/api/exercises.php',
        'method' => 'GET'
    ],
    'calculate/spend-calories' => [
        'dir' => '/api/calcSpendCalories.php',
        'method' => 'POST'
    ]
);
```

---

## 🌐 Endpoints da API

### 1. Listar Exercícios

```
GET /exercises
```

**Headers requeridos:**
```
Authorization: Bearer 3A698C20237384F8E151358F0A10E7E39F7D15826E38DAFB4EA1901BF315EA8F
```

**Resposta (200 OK):**
```json
[
    {
        "Supino com Halter": {
            "met": 6.5,
            "avg_seconds_per_rep": 3.5
        }
    },
    {
        "Agachamento": {
            "met": 5.8,
            "avg_seconds_per_rep": 4.0
        }
    }
]
```

---

### 2. Calcular Calorias Gastas

```
POST /calculate/spend-calories
```

**Headers requeridos:**
```
Authorization: Bearer 3A698C20237384F8E151358F0A10E7E39F7D15826E38DAFB4EA1901BF315EA8F
Content-Type: application/json
```

**Body (exemplo):**
```json
{
    "exercise_id": "Supino com Halter",
    "reps": 10,
    "series": 4,
    "weight": 50,
    "user": {
        "weight": 80,
        "age": 25,
        "gender": "M"
    }
}
```

**Campos obrigatórios:**
- `exercise_id`: Nome do exercício (string) - deve existir na tabela
- `reps`: Número de repetições (inteiro > 0)
- `series`: Número de séries (inteiro > 0)
- `weight`: Peso do exercício em kg (inteiro > 0)
- `user.weight`: Peso do usuário em kg (inteiro > 0)
- `user.age`: Idade do usuário em anos (inteiro > 0)
- `user.gender`: Gênero do usuário ("M" ou "F")

**Resposta (200 OK):**
```json
{
    "spend": 245.50
}
```

**Códigos de erro:**
- `400 Bad Request`: Dados inválidos ou campos faltando
- `401 Unauthorized`: Token ausente ou inválido
- `405 Method Not Allowed`: Exercício não encontrado
- `500 Internal Server Error`: Erro na conexão com banco de dados

---

## 🧮 Fórmula de Cálculo

A fórmula utilizada para calcular calorias gastas é:

$$\text{Calorias} = \text{MET} \times \text{Peso do Exercício} \times \text{Tempo Total (horas)} \times \text{Fator Peso} \times \text{Fator Idade} \times \text{Fator Gênero}$$

**Componentes:**
- **MET**: Equivalente Metabólico do exercício
- **Peso do Exercício**: Carga utilizada em kg
- **Tempo Total**: (reps × séries × segundos_por_rep) / 3600
- **Fator Peso**: $1 + \frac{\text{peso exercício} / \text{peso usuário}}{3.33}$
- **Fator Idade**: $1 - \text{(idade - 25)} \times 0.003$
- **Fator Gênero**: 1.0 para masculino, 0.95 para feminino

---

## 🛠️ Funções Auxiliares

### `calculateSpendCalories($data, $connection)`

Calcula o gasto calórico baseado nos dados fornecidos.

Parâmetros:
- `$data`: JSON string com dados do treino
- `$connection`: Objeto Database para acessar dados

Retorna: JSON com campo `spend` (float)

---

### `check($value, ?string $type = null, bool $required = true)`

Valida e converte tipos de dados.

Tipos suportados:
- `'int'`: Inteiro (não pode ser zero)
- `'float'`: Número decimal
- `'string'`: Texto (com trim)
- `'enum_gender'`: "M" ou "F"

Exemplo:
```php
$value = check($_POST['age'], 'int');
$gender = check($_POST['gender'], 'enum_gender');
```

---

## 💾 Classe Database

Classe PDO para operações com MySQL em `Database/database.php`.

**Métodos principais:**

```php
// Obter registros
$exercises = $connection->get('exercises', "name_exercise LIKE '%supino%'", '*', 'asc', 10);

// Inserir
$id = $connection->insert('exercises', [
    'name_exercise' => 'Novo Exercício',
    'met' => 6.5,
    'sec_per_rep' => 3.5
]);

// Atualizar
$connection->update('exercises', [
    'met' => 7.0
], "name_exercise = 'Supino com Halter'");

// Deletar
$connection->delete($connection, 'exercises', "id = 1");

// Query customizada
$results = $connection->sql($connection, "SELECT * FROM exercises");
```

---

## 🔐 Autenticação

Todos os endpoints requerem um Bearer Token no header `Authorization`.

Token configurado em `configs.php`:
```php
define("Authorization", "Bearer 3A698C20237384F8E151358F0A10E7E39F7D15826E38DAFB4EA1901BF315EA8F");
```

Requisição com autenticação:
```bash
curl -H "Authorization: Bearer 3A698C20237384F8E151358F0A10E7E39F7D15826E38DAFB4EA1901BF315EA8F" \
     http://localhost/exercises
```

Erro sem token:
```json
{"error": "Unauthorized"}
```

---

## 🛠️ Requisitos

- PHP 7.4+
- MySQL 5.7+
- PDO (PHP Data Objects)
- Servidor web (Apache, Nginx, etc)

---

## 📦 Como Usar

### 1. Configurar ambiente
- Edite as credenciais de banco de dados em `configs.php`
- Crie um token Bearer seguro e atualize `Authorization`
- Configure seu servidor web para apontar ao diretório raiz

### 2. Adicionar exercícios
Use o script `testes/inserirExercicios.php` ou adicione diretamente ao banco:

```sql
INSERT INTO exercises (name_exercise, met, sec_per_rep) VALUES
('Supino com Halter', 6.5, 3.5),
('Agachamento', 5.8, 4.0),
('Rosca Direta', 5.2, 3.0);
```

### 3. Testar endpoints
```bash
# Listar exercícios
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost/exercises

# Calcular calorias
curl -X POST -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -d '{"exercise_id":"Supino com Halter","reps":"10","series":4,"weight":50,"user":{"weight":80,"age":25,"gender":"M"}}' \
     http://localhost/calculate/spend-calories
```

---

## 📄 Licença

MIT

---

## 📧 Contato

Desenvolvido com ❤️ por Lucas
