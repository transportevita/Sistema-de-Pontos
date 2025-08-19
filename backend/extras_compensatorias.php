<?php
/**
 * API para gerenciamento de extras compensatórias
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getExtrasCompensatorias();
        break;
    case 'POST':
        createExtrasCompensatorias();
        break;
    case 'PUT':
        updateExtrasCompensatorias();
        break;
    case 'DELETE':
        deleteExtrasCompensatorias();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todas as extras compensatórias
 */
function getExtrasCompensatorias() {
    global $db;
    
    try {
        $query = "SELECT ec.*, f.nome as funcionario_nome 
                  FROM extras_compensatorias ec 
                  LEFT JOIN funcionarios f ON ec.matricula = f.matricula 
                  ORDER BY ec.data DESC, ec.nome ASC";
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
            'error' => 'Erro ao buscar extras compensatórias: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar nova extra compensatória
 */
function createExtrasCompensatorias() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'funcao', 'situacao', 'data', 'hora_inicio', 'hora_fim', 'trabalhou_sozinho'];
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
        
        // Inserir extra compensatória
        $query = "INSERT INTO extras_compensatorias (matricula, nome, funcao, situacao, data, hora_inicio, saida_intervalo, volta_intervalo, hora_fim, trabalhou_sozinho) 
                  VALUES (:matricula, :nome, :funcao, :situacao, :data, :hora_inicio, :saida_intervalo, :volta_intervalo, :hora_fim, :trabalhou_sozinho)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':situacao', $data['situacao']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':hora_inicio', $data['hora_inicio']);
        $stmt->bindParam(':saida_intervalo', $data['saida_intervalo']);
        $stmt->bindParam(':volta_intervalo', $data['volta_intervalo']);
        $stmt->bindParam(':hora_fim', $data['hora_fim']);
        $stmt->bindParam(':trabalhou_sozinho', $data['trabalhou_sozinho']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Extra compensatória cadastrada com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar extra compensatória'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar extra compensatória: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar extra compensatória
 */
function updateExtrasCompensatorias() {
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
        $check_query = "SELECT id FROM extras_compensatorias WHERE id = :id";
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
        $query = "UPDATE extras_compensatorias SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  funcao = :funcao, 
                  situacao = :situacao, 
                  data = :data, 
                  hora_inicio = :hora_inicio, 
                  saida_intervalo = :saida_intervalo, 
                  volta_intervalo = :volta_intervalo, 
                  hora_fim = :hora_fim, 
                  trabalhou_sozinho = :trabalhou_sozinho 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':situacao', $data['situacao']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':hora_inicio', $data['hora_inicio']);
        $stmt->bindParam(':saida_intervalo', $data['saida_intervalo']);
        $stmt->bindParam(':volta_intervalo', $data['volta_intervalo']);
        $stmt->bindParam(':hora_fim', $data['hora_fim']);
        $stmt->bindParam(':trabalhou_sozinho', $data['trabalhou_sozinho']);
        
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
 * Deletar extra compensatória
 */
function deleteExtrasCompensatorias() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM extras_compensatorias WHERE id = :id";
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
        $query = "DELETE FROM extras_compensatorias WHERE id = :id";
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

