<?php
/**
 * API para gerenciamento de cadastro de horas
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getCadastroHoras();
        break;
    case 'POST':
        createCadastroHoras();
        break;
    case 'PUT':
        updateCadastroHoras();
        break;
    case 'DELETE':
        deleteCadastroHoras();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todos os registros de horas
 */
function getCadastroHoras() {
    global $db;
    
    try {
        $query = "SELECT ch.*, f.nome as funcionario_nome 
                  FROM cadastro_horas ch 
                  LEFT JOIN funcionarios f ON ch.matricula = f.matricula 
                  ORDER BY ch.data DESC, ch.nome ASC";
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
            'error' => 'Erro ao buscar registros de horas: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar novo registro de horas
 */
function createCadastroHoras() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'data', 'hora_entrada', 'hora_saida', 'trabalhou_sozinho'];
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
        
        // Inserir registro de horas
        $query = "INSERT INTO cadastro_horas (matricula, nome, data, hora_entrada, saida_intervalo, volta_intervalo, hora_saida, trabalhou_sozinho) 
                  VALUES (:matricula, :nome, :data, :hora_entrada, :saida_intervalo, :volta_intervalo, :hora_saida, :trabalhou_sozinho)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':hora_entrada', $data['hora_entrada']);
        $stmt->bindParam(':saida_intervalo', $data['saida_intervalo']);
        $stmt->bindParam(':volta_intervalo', $data['volta_intervalo']);
        $stmt->bindParam(':hora_saida', $data['hora_saida']);
        $stmt->bindParam(':trabalhou_sozinho', $data['trabalhou_sozinho']);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro de horas cadastrado com sucesso',
                'id' => $db->lastInsertId()
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar registro de horas'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar registro de horas: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar registro de horas
 */
function updateCadastroHoras() {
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
        $check_query = "SELECT id FROM cadastro_horas WHERE id = :id";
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
        $query = "UPDATE cadastro_horas SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  data = :data, 
                  hora_entrada = :hora_entrada, 
                  saida_intervalo = :saida_intervalo, 
                  volta_intervalo = :volta_intervalo, 
                  hora_saida = :hora_saida, 
                  trabalhou_sozinho = :trabalhou_sozinho 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':hora_entrada', $data['hora_entrada']);
        $stmt->bindParam(':saida_intervalo', $data['saida_intervalo']);
        $stmt->bindParam(':volta_intervalo', $data['volta_intervalo']);
        $stmt->bindParam(':hora_saida', $data['hora_saida']);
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
 * Deletar registro de horas
 */
function deleteCadastroHoras() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM cadastro_horas WHERE id = :id";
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
        $query = "DELETE FROM cadastro_horas WHERE id = :id";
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

