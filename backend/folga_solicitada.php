<?php
/**
 * API para gerenciamento de folga solicitada
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        getFolgaSolicitada();
        break;
    case 'POST':
        createFolgaSolicitada();
        break;
    case 'PUT':
        updateFolgaSolicitada();
        break;
    case 'DELETE':
        deleteFolgaSolicitada();
        break;
    default:
        jsonResponse(['error' => 'Método não permitido'], 405);
}

/**
 * Listar todas as folgas solicitadas
 */
function getFolgaSolicitada() {
    global $db;
    
    try {
        $query = "SELECT fs.*, f.nome as funcionario_nome 
                  FROM folga_solicitada fs 
                  LEFT JOIN funcionarios f ON fs.matricula = f.matricula 
                  ORDER BY fs.data DESC, fs.nome ASC";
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
            'error' => 'Erro ao buscar folgas solicitadas: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Criar nova folga solicitada
 */
function createFolgaSolicitada() {
    global $db, $input;
    
    // Validar campos obrigatórios
    $required = ['matricula', 'nome', 'data'];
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
        
        // Calcular horas restantes automaticamente
        $horas_acumuladas = floatval($data['horas_acumuladas'] ?? 0);
        $horas_utilizadas = floatval($data['horas_utilizadas'] ?? 0);
        $horas_restantes = $horas_acumuladas - $horas_utilizadas;
        
        // Inserir folga solicitada
        $query = "INSERT INTO folga_solicitada (matricula, nome, data, horas_acumuladas, horas_utilizadas, horas_restantes) 
                  VALUES (:matricula, :nome, :data, :horas_acumuladas, :horas_utilizadas, :horas_restantes)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':horas_acumuladas', $horas_acumuladas);
        $stmt->bindParam(':horas_utilizadas', $horas_utilizadas);
        $stmt->bindParam(':horas_restantes', $horas_restantes);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Folga solicitada cadastrada com sucesso',
                'id' => $db->lastInsertId(),
                'horas_restantes' => $horas_restantes
            ]);
        } else {
            jsonResponse([
                'success' => false,
                'error' => 'Erro ao cadastrar folga solicitada'
            ], 500);
        }
    } catch (Exception $e) {
        jsonResponse([
            'success' => false,
            'error' => 'Erro ao cadastrar folga solicitada: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Atualizar folga solicitada
 */
function updateFolgaSolicitada() {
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
        $check_query = "SELECT id FROM folga_solicitada WHERE id = :id";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':id', $data['id']);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            jsonResponse([
                'success' => false,
                'error' => 'Registro não encontrado'
            ], 404);
        }
        
        // Calcular horas restantes automaticamente
        $horas_acumuladas = floatval($data['horas_acumuladas'] ?? 0);
        $horas_utilizadas = floatval($data['horas_utilizadas'] ?? 0);
        $horas_restantes = $horas_acumuladas - $horas_utilizadas;
        
        // Atualizar registro
        $query = "UPDATE folga_solicitada SET 
                  matricula = :matricula, 
                  nome = :nome, 
                  data = :data, 
                  horas_acumuladas = :horas_acumuladas, 
                  horas_utilizadas = :horas_utilizadas, 
                  horas_restantes = :horas_restantes 
                  WHERE id = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $data['id']);
        $stmt->bindParam(':matricula', $data['matricula']);
        $stmt->bindParam(':nome', $data['nome']);
        $stmt->bindParam(':data', $data['data']);
        $stmt->bindParam(':horas_acumuladas', $horas_acumuladas);
        $stmt->bindParam(':horas_utilizadas', $horas_utilizadas);
        $stmt->bindParam(':horas_restantes', $horas_restantes);
        
        if ($stmt->execute()) {
            jsonResponse([
                'success' => true,
                'message' => 'Registro atualizado com sucesso',
                'horas_restantes' => $horas_restantes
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
 * Deletar folga solicitada
 */
function deleteFolgaSolicitada() {
    global $db, $input;
    
    if (!isset($input['id'])) {
        jsonResponse([
            'success' => false,
            'error' => 'ID do registro é obrigatório'
        ], 400);
    }
    
    try {
        // Verificar se registro existe
        $check_query = "SELECT id FROM folga_solicitada WHERE id = :id";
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
        $query = "DELETE FROM folga_solicitada WHERE id = :id";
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

