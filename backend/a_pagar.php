<?php
/**
 * API para gerenciamento de registros a pagar
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getAPagar();
        break;
    case 'POST':
        createAPagar();
        break;
    case 'PUT':
        updateAPagar();
        break;
    case 'DELETE':
        deleteAPagar();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todos os registros a pagar
 */
function getAPagar() {
    global $db;
    
    try {
        $query = "SELECT ap.*, f.nome as funcionario_nome 
                  FROM a_pagar ap 
                  LEFT JOIN funcionarios f ON ap.matricula = f.matricula 
                  ORDER BY ap.created_at DESC, ap.nome ASC";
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
            'error' => 'Erro ao buscar registros a pagar: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar novo registro a pagar
 */
function createAPagar() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'funcao', 'linha', 'hora_inicio', 'hora_fim', 'trabalhou_sozinho'];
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
        
        // Inserir registro a pagar
        $query = "INSERT INTO a_pagar (matricula, nome, funcao, linha, hora_inicio, saida_intervalo, volta_intervalo, hora_fim, trabalhou_sozinho) 
                  VALUES (:matricula, :nome, :funcao, :linha, :hora_inicio, :saida_intervalo, :volta_intervalo, :hora_fim, :trabalhou_sozinho)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':funcao', $data['funcao']);
        $stmt->bindParam(':linha', $data['linha']);
        $stmt->bindParam(':hora_inicio', $data['hora_inicio']);
        $stmt->bindParam(':saida_intervalo', $data['saida_intervalo']);
        $stmt->bindParam(':volta_intervalo', $data['volta_intervalo']);
        $stmt->bindParam(':hora_fim', $data['hora_fim']);
        $stmt->bindParam(':trabalhou_sozinho', $data['trabalhou_sozinho']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro a pagar cadastrado com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar registro a pagar'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar registro a pagar: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar registro a pagar
 */
function updateAPagar() {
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
        $check_query = "SELECT id FROM a_pagar WHERE id = :id";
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
        $query = "UPDATE a_pagar SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  funcao = :funcao, 
                  linha = :linha, 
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
        $stmt->bindParam(':linha', $data['linha']);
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
 * Deletar registro a pagar
 */
function deleteAPagar() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM a_pagar WHERE id = :id";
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
        $query = "DELETE FROM a_pagar WHERE id = :id";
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

