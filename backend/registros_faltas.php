<?php
/**
 * API para gerenciamento de registros de faltas
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getRegistrosFaltas();
        break;
    case 'POST':
        createRegistroFalta();
        break;
    case 'PUT':
        updateRegistroFalta();
        break;
    case 'DELETE':
        deleteRegistroFalta();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todos os registros de faltas
 */
function getRegistrosFaltas() {
    global $db;
    
    try {
        $query = "SELECT * FROM registros_faltas ORDER BY data_inicio DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        
        $registros = $stmt->fetchAll();
        
        jsonResponse([
            'success' => true,
            'data' => $registros
        ]);
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao buscar registros de faltas: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar novo registro de falta
 */
function createRegistroFalta() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'funcao', 'tipo_licenca', 'data_inicio', 'data_fim', 'quantidade_dias'];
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
        // Verificar se funcionário existe
        $check_query = "SELECT id FROM funcionarios WHERE matricula = :matricula";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':matricula', $data['matricula']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Funcionário não encontrado'
            ], 400);
        }
        
        // Inserir registro de falta
        $query = "INSERT INTO registros_faltas (matricula, nome, funcao, tipo_licenca, data_inicio, data_fim, quantidade_dias, observacao) 
                  VALUES (:matricula, :nome, :funcao, :tipo_licenca, :data_inicio, :data_fim, :quantidade_dias, :observacao)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':tipo_licenca', $data['tipo_licenca']);
        $stmt->bindParam(':data_inicio', $data['data_inicio']);
        $stmt->bindParam(':data_fim', $data['data_fim']);
        $stmt->bindParam(':quantidade_dias', $data['quantidade_dias']);
        $stmt->bindParam(':observacao', $data['observacao']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro de falta cadastrado com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar registro de falta'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar registro de falta: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar registro de falta
 */
function updateRegistroFalta() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    // Sanitizar dados
    $data = sanitizeInput($input);
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM registros_faltas WHERE id = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $data['id']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Registro não encontrado'
            ], 404);
        }
        
        // Atualizar registro
        $query = "UPDATE registros_faltas SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  funcao = :funcao, 
                  tipo_licenca = :tipo_licenca, 
                  data_inicio = :data_inicio, 
                  data_fim = :data_fim, 
                  quantidade_dias = :quantidade_dias, 
                  observacao = :observacao 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':tipo_licenca', $data['tipo_licenca']);
        $stmt->bindParam(':data_inicio', $data['data_inicio']);
        $stmt->bindParam(':data_fim', $data['data_fim']);
        $stmt->bindParam(':quantidade_dias', $data['quantidade_dias']);
        $stmt->bindParam(':observacao', $data['observacao']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro atualizado com sucesso'
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao atualizar registro'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao atualizar registro: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Deletar registro de falta
 */
function deleteRegistroFalta() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM registros_faltas WHERE id = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $input['id']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Registro não encontrado'
            ], 404);
        }
        
        // Deletar registro
        $query = "DELETE FROM registros_faltas WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $input['id']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro deletado com sucesso'
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao deletar registro'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao deletar registro: ' . $e->getMessage()
        ], 500);
    }
}
?>

