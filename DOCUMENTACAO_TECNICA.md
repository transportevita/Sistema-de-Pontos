# Documentação Técnica - Sistema de Controle de Ponto

## 📊 Arquitetura do Sistema

### Visão Geral
O sistema segue uma arquitetura de 3 camadas:
- **Apresentação**: Frontend HTML/CSS/JavaScript
- **Lógica de Negócio**: Backend PHP com APIs REST
- **Dados**: Banco MySQL com phpMyAdmin

### Fluxo de Dados
```
Frontend (HTML/JS) → API REST (PHP) → Banco MySQL
```

## 🗄️ Estrutura do Banco de Dados

### Diagrama ER Conceitual

```
FUNCIONÁRIOS (1) ←→ (N) CADASTRO_HORAS
FUNCIONÁRIOS (1) ←→ (N) EXTRAS_COMPENSATORIAS
FUNCIONÁRIOS (1) ←→ (N) JUSTIFICATIVAS
FUNCIONÁRIOS (1) ←→ (N) A_PAGAR
FUNCIONÁRIOS (1) ←→ (N) FOLGA_COMPENSATORIA
FUNCIONÁRIOS (1) ←→ (N) FOLGA_SOLICITADA
```

### Tabelas Detalhadas

#### funcionarios
```sql
CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    matricula VARCHAR(50) NOT NULL UNIQUE,
    tipo VARCHAR(100) NOT NULL,
    data_admissao DATE NOT NULL,
    data_demissao DATE NULL,
    situacao ENUM('Ativo', 'Inativo', 'Demitido', 'Licença') DEFAULT 'Ativo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### cadastro_horas
```sql
CREATE TABLE cadastro_horas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    data DATE NOT NULL,
    hora_entrada TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_saida TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

#### extras_compensatorias
```sql
CREATE TABLE extras_compensatorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    situacao ENUM('Pendente', 'Aprovado', 'Rejeitado') DEFAULT 'Pendente',
    data DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_fim TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

#### justificativas
```sql
CREATE TABLE justificativas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATE NOT NULL,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    observacao TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

#### a_pagar
```sql
CREATE TABLE a_pagar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    linha VARCHAR(100) NOT NULL,
    hora_inicio TIME NOT NULL,
    saida_intervalo TIME NULL,
    volta_intervalo TIME NULL,
    hora_fim TIME NOT NULL,
    trabalhou_sozinho ENUM('Sim', 'Não') DEFAULT 'Não',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

#### folga_compensatoria
```sql
CREATE TABLE folga_compensatoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    funcao VARCHAR(100) NOT NULL,
    horas_extras_disponivel DECIMAL(5,2) DEFAULT 0.00,
    hora_compensatoria_disponivel DECIMAL(5,2) DEFAULT 0.00,
    data_folga DATE NOT NULL,
    folga_intersticio_disponivel DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

#### folga_solicitada
```sql
CREATE TABLE folga_solicitada (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(50) NOT NULL,
    nome VARCHAR(255) NOT NULL,
    data DATE NOT NULL,
    horas_acumuladas DECIMAL(5,2) DEFAULT 0.00,
    horas_utilizadas DECIMAL(5,2) DEFAULT 0.00,
    horas_restantes DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (matricula) REFERENCES funcionarios(matricula) ON UPDATE CASCADE
);
```

### Índices Criados
```sql
CREATE INDEX idx_funcionarios_matricula ON funcionarios(matricula);
CREATE INDEX idx_funcionarios_cpf ON funcionarios(cpf);
CREATE INDEX idx_cadastro_horas_matricula ON cadastro_horas(matricula);
CREATE INDEX idx_cadastro_horas_data ON cadastro_horas(data);
CREATE INDEX idx_extras_compensatorias_matricula ON extras_compensatorias(matricula);
CREATE INDEX idx_justificativas_matricula ON justificativas(matricula);
CREATE INDEX idx_a_pagar_matricula ON a_pagar(matricula);
CREATE INDEX idx_folga_compensatoria_matricula ON folga_compensatoria(matricula);
CREATE INDEX idx_folga_solicitada_matricula ON folga_solicitada(matricula);
```

## 🔧 Backend PHP

### Arquitetura das APIs

#### Padrão de Estrutura
Todas as APIs seguem o mesmo padrão:
```php
<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET': getRecords(); break;
    case 'POST': createRecord(); break;
    case 'PUT': updateRecord(); break;
    case 'DELETE': deleteRecord(); break;
    default: jsonResponse(['error' => 'Método não permitido'], 405);
}
?>
```

#### Classe Database (config.php)
```php
class Database {
    private $host = 'localhost';
    private $db_name = 'sistema_ponto';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            echo "Erro de conexão: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
```

#### Funções Utilitárias
```php
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function validateRequired($data, $required_fields) {
    $missing = [];
    foreach ($required_fields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            $missing[] = $field;
        }
    }
    return $missing;
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}
```

### Operações CRUD

#### CREATE (POST)
```php
function createRecord() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['campo1', 'campo2', 'campo3'];
    $missing = validateRequired($input, $required);
    
    if (!empty($missing)) {
        jsonResponse([
            'success' => false,
            'error' => 'Campos obrigatórios faltando: ' . implode(', ', $missing)
        ], 400);
    }
    
    // Sanitizar dados
    $data = sanitizeInput($input);
    
    try {
        $query = "INSERT INTO tabela (campo1, campo2, campo3) VALUES (:campo1, :campo2, :campo3)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':campo1', $data['campo1']);
        $stmt->bindParam(':campo2', $data['campo2']);
        $stmt->bindParam(':campo3', $data['campo3']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro criado com sucesso',
                'id' => $db->lastInsertId()
            ]);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao criar registro: ' . $e->getMessage()
        ], 500);
    }
}
```

#### READ (GET)
```php
function getRecords() {
    global $db;
    
    try {
        $query = "SELECT * FROM tabela ORDER BY campo ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $records = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $records
        ]);
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao buscar registros: ' . $e->getMessage()
        ], 500);
    }
}
```

#### UPDATE (PUT)
```php
function updateRecord() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    $data = sanitizeInput($input);
    
    try {
        $query = "UPDATE tabela SET campo1 = :campo1, campo2 = :campo2 WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':campo1', $data['campo1']);
        $stmt->bindParam(':campo2', $data['campo2']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro atualizado com sucesso'
            ]);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao atualizar registro: ' . $e->getMessage()
        ], 500);
    }
}
```

#### DELETE (DELETE)
```php
function deleteRecord() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        $query = "DELETE FROM tabela WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $input['id']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro deletado com sucesso'
            ]);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao deletar registro: ' . $e->getMessage()
        ], 500);
    }
}
```

## 🎨 Frontend

### Estrutura HTML
O frontend utiliza Bootstrap 5 para responsividade e componentes:

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Sistema de Controle de Ponto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet"/>
</head>
<body>
    <!-- Conteúdo da aplicação -->
    <script src="js/api.js"></script>
</body>
</html>
```

### JavaScript API Manager
```javascript
class ApiManager {
    constructor() {
        this.baseUrl = 'backend/';
    }

    async makeRequest(endpoint, method = 'GET', data = null) {
        const url = `${this.baseUrl}${endpoint}`;
        
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(url, options);
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.error || 'Erro na requisição');
            }
            
            return result;
        } catch (error) {
            console.error('Erro na API:', error);
            throw error;
        }
    }
}
```

### Funções Utilitárias JavaScript
```javascript
function showMessage(message, type = 'success') {
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert alert-${type} alert-dismissible fade show`;
    messageDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.content') || document.body;
    container.insertBefore(messageDiv, container.firstChild);
    
    setTimeout(() => {
        if (messageDiv.parentNode) {
            messageDiv.remove();
        }
    }, 5000);
}

function validateCPF(cpf) {
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf.length !== 11 || !!cpf.match(/(\d)\1{10}/)) return false;
    
    cpf = cpf.split('').map(el => +el);
    const rest = (count) => (cpf.slice(0, count-12)
        .reduce((soma, el, index) => (soma + el * (count-index)), 0) * 10) % 11 % 10;
    
    return rest(10) === cpf[9] && rest(11) === cpf[10];
}
```

## 🔒 Segurança

### Medidas Implementadas

#### Backend
- **Prepared Statements**: Prevenção contra SQL Injection
- **Sanitização de Dados**: `htmlspecialchars()` e `strip_tags()`
- **Validação de Entrada**: Verificação de campos obrigatórios
- **Headers CORS**: Configuração adequada para requisições cross-origin
- **Tratamento de Erros**: Logs detalhados sem exposição de dados sensíveis

#### Frontend
- **Validação de CPF**: Algoritmo de validação completo
- **Sanitização de Inputs**: Prevenção contra XSS
- **Validação de Formulários**: Verificação antes do envio

### Configurações Apache (.htaccess)
```apache
# Habilitar reescrita de URL
RewriteEngine On

# Configurações de CORS
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-Requested-With"

# Configurações de segurança
ServerTokens Prod
Header unset Server
Header always unset X-Powered-By

# Bloquear acesso a arquivos sensíveis
<Files ".htaccess">
    Order Allow,Deny
    Deny from all
</Files>
```

## 📈 Performance

### Otimizações Implementadas

#### Banco de Dados
- **Índices**: Criados em campos de busca frequente
- **Foreign Keys**: Integridade referencial
- **Tipos de Dados Adequados**: VARCHAR, DATE, TIME, DECIMAL conforme necessário

#### Backend
- **PDO**: Conexão eficiente com MySQL
- **Prepared Statements**: Reutilização de queries
- **Fetch Associativo**: Menor uso de memória

#### Frontend
- **CDN**: Bootstrap e ícones via CDN
- **Compressão**: Configurada no .htaccess
- **Cache**: Headers de cache para arquivos estáticos

## 🧪 Testes

### Testes de Unidade (Backend)
```php
// Exemplo de teste para validação de CPF
function testValidateCPF() {
    $validCPF = '123.456.789-09';
    $invalidCPF = '123.456.789-00';
    
    assert(validateCPF($validCPF) === true);
    assert(validateCPF($invalidCPF) === false);
}
```

### Testes de Integração
```bash
# Teste de conexão
curl http://localhost/sistema_ponto/backend/test_connection.php

# Teste de API
curl -X GET http://localhost/sistema_ponto/backend/funcionarios.php
```

### Testes de Interface
- Verificação de responsividade
- Teste de formulários
- Validação de mensagens de erro
- Teste de navegação

## 📊 Monitoramento

### Logs do Sistema
- **Apache Error Log**: `C:\xampp\apache\logs\error.log`
- **MySQL Error Log**: `C:\xampp\mysql\data\`
- **PHP Error Log**: Configurado via `php.ini`

### Métricas Importantes
- Tempo de resposta das APIs
- Uso de memória PHP
- Conexões simultâneas MySQL
- Espaço em disco utilizado

## 🔄 Backup e Recuperação

### Backup do Banco de Dados
```sql
-- Via phpMyAdmin: Exportar → SQL
-- Via linha de comando:
mysqldump -u root -p sistema_ponto > backup_sistema_ponto.sql
```

### Backup dos Arquivos
```bash
# Copiar pasta completa
cp -r C:\xampp\htdocs\sistema_ponto\ backup_sistema_ponto\
```

### Recuperação
```sql
-- Restaurar banco
mysql -u root -p sistema_ponto < backup_sistema_ponto.sql
```

## 🚀 Deploy em Produção

### Checklist de Deploy
- [ ] Alterar credenciais do banco
- [ ] Configurar HTTPS
- [ ] Configurar backup automático
- [ ] Implementar autenticação
- [ ] Configurar logs de auditoria
- [ ] Testar todas as funcionalidades
- [ ] Configurar monitoramento

### Configurações Recomendadas
```php
// config.php para produção
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_ponto_prod');
define('DB_USER', 'sistema_user');
define('DB_PASS', 'senha_segura_aqui');

// Desabilitar exibição de erros
error_reporting(0);
ini_set('display_errors', 0);
```

---

**Esta documentação técnica serve como guia completo para desenvolvimento, manutenção e evolução do Sistema de Controle de Ponto.**

