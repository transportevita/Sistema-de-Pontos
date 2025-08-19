<?php
/**
 * API para gerenciamento de folga compensatória
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getFolgaCompensatoria();
        break;
    case 'POST':
        createFolgaCompensatoria();
        break;
    case 'PUT':
        updateFolgaCompensatoria();
        break;
    case 'DELETE':
        deleteFolgaCompensatoria();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todas as folgas compensatórias
 */
function getFolgaCompensatoria() {
    global $db;
    
    try {
        $query = "SELECT fc.*, f.nome as funcionario_nome 
                  FROM folga_compensatoria fc 
                  LEFT JOIN funcionarios f ON fc.matricula = f.matricula 
                  ORDER BY fc.data_folga DESC, fc.nome ASC";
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
            'error' => 'Erro ao buscar folgas compensatórias: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar nova folga compensatória
 */
function createFolgaCompensatoria() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'funcao', 'data_folga'];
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
                'error' => 'Funcionário com esta matrícula não encontrado'
            ], 400);
        }
        
        // Inserir folga compensatória
        $query = "INSERT INTO folga_compensatoria (matricula, nome, funcao, horas_extras_disponivel, hora_compensatoria_disponivel, data_folga, folga_intersticio_disponivel) 
                  VALUES (:matricula, :nome, :funcao, :horas_extras_disponivel, :hora_compensatoria_disponivel, :data_folga, :folga_intersticio_disponivel)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':horas_extras_disponivel', $data['horas_extras_disponivel'] ?? 0);
        $stmt->bindParam(':hora_compensatoria_disponivel', $data['hora_compensatoria_disponivel'] ?? 0);
        $stmt->bindParam(':data_folga', $data['data_folga']);
        $stmt->bindParam(':folga_intersticio_disponivel', $data['folga_intersticio_disponivel'] ?? 0);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Folga compensatória cadastrada com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar folga compensatória'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar folga compensatória: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar folga compensatória
 */
function updateFolgaCompensatoria() {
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
        $check_query = "SELECT id FROM folga_compensatoria WHERE id = :id";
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
        $query = "UPDATE folga_compensatoria SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  funcao = :funcao, 
                  horas_extras_disponivel = :horas_extras_disponivel, 
                  hora_compensatoria_disponivel = :hora_compensatoria_disponivel, 
                  data_folga = :data_folga, 
                  folga_intersticio_disponivel = :folga_intersticio_disponivel 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':horas_extras_disponivel', $data['horas_extras_disponivel']);
        $stmt->bindParam(':hora_compensatoria_disponivel', $data['hora_compensatoria_disponivel']);
        $stmt->bindParam(':data_folga', $data['data_folga']);
        $stmt->bindParam(':folga_intersticio_disponivel', $data['folga_intersticio_disponivel']);
        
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
 * Deletar folga compensatória
 */
function deleteFolgaCompensatoria() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM folga_compensatoria WHERE id = :id";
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
        $query = "DELETE FROM folga_compensatoria WHERE id = :id";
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

