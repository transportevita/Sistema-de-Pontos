<?php
/**
 * API para gerenciamento de funcionários
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getFuncionarios();
        break;
    case 'POST':
        createFuncionario();
        break;
    case 'PUT':
        updateFuncionario();
        break;
    case 'DELETE':
        deleteFuncionario();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todos os funcionários
 */
function getFuncionarios() {
    global $db;
    
    try {
        $query = "SELECT * FROM funcionarios ORDER BY nome ASC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $funcionarios = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $funcionarios
        ]);
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao buscar funcionários: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar novo funcionário
 */
function createFuncionario() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['nome', 'cpf', 'matricula', 'tipo', 'data_admissao', 'situacao'];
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
        // Verificar se CPF já existe
        $check_query = "SELECT id FROM funcionarios WHERE cpf = :cpf";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':cpf', $data['cpf']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            jsonResponse([
                'success' => false,
                'error' => 'CPF já cadastrado'
            ], 400);
        }
        
        // Verificar se matrícula já existe
        $check_query = "SELECT id FROM funcionarios WHERE matricula = :matricula";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':matricula', $data['matricula']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Matrícula já cadastrada'
            ], 400);
        }
        
        // Inserir funcionário
        $query = "INSERT INTO funcionarios (nome, cpf, matricula, tipo, data_admissao, data_demissao, situacao) 
                  VALUES (:nome, :cpf, :matricula, :tipo, :data_admissao, :data_demissao, :situacao)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':cpf', $data['cpf']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':tipo', $data['tipo']);
        $stmt->bindParam(':data_admissao', $data['data_admissao']);
        $stmt->bindParam(':data_demissao', $data['data_demissao']);
        $stmt->bindParam(':situacao', $data['situacao']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Funcionário cadastrado com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar funcionário'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar funcionário: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar funcionário
 */
function updateFuncionario() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do funcionário é obrigatório'
        ], 400);
    }
    
    // Sanitizar dados
    $data = sanitizeInput($input);
    
    try {
        // Verificar se funcionário existe
        $check_query = "SELECT id FROM funcionarios WHERE id = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $data['id']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Funcionário não encontrado'
            ], 404);
        }
        
        // Atualizar funcionário
        $query = "UPDATE funcionarios SET 
                  nome = :nome, 
                  cpf = :cpf, 
                  matricula = :matricula, 
                  tipo = :tipo, 
                  data_admissao = :data_admissao, 
                  data_demissao = :data_demissao, 
                  situacao = :situacao 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':cpf', $data['cpf']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':tipo', $data['tipo']);
        $stmt->bindParam(':data_admissao', $data['data_admissao']);
        $stmt->bindParam(':data_demissao', $data['data_demissao']);
        $stmt->bindParam(':situacao', $data['situacao']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Funcionário atualizado com sucesso'
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao atualizar funcionário'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao atualizar funcionário: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Deletar funcionário
 */
function deleteFuncionario() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do funcionário é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se funcionário existe
        $check_query = "SELECT id FROM funcionarios WHERE id = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $input['id']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Funcionário não encontrado'
            ], 404);
        }
        
        // Deletar funcionário
        $query = "DELETE FROM funcionarios WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $input['id']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Funcionário deletado com sucesso'
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao deletar funcionário'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao deletar funcionário: ' . $e->getMessage()
        ], 500);
    }
}
?>

