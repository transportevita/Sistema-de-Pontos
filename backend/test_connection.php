<?php
/**
 * Arquivo de teste de conexão com o banco de dados
 * Sistema de Controle de Ponto
 */

require_once 'config.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<h2>✅ Conexão com banco de dados OK!</h2>";
        
        // Testar se as tabelas existem
        $tables = [
            'funcionarios',
            'cadastro_horas',
            'extras_compensatorias',
            'justificativas',
            'a_pagar',
            'folga_compensatoria',
            'folga_solicitada',
            'registros_faltas'
        ];
        
        echo "<h3>Verificando tabelas:</h3>";
        echo "<ul>";
        
        foreach ($tables as $table) {
            try {
                $stmt = $db->prepare("SELECT COUNT(*) FROM $table");
                $stmt->execute();
                $count = $stmt->fetchColumn();
                echo "<li>✅ Tabela '$table': $count registros</li>";
            } catch (Exception $e) {
                echo "<li>❌ Tabela '$table': Erro - " . $e->getMessage() . "</li>";
            }
        }
        
        echo "</ul>";
        
        // Testar inserção de dados de exemplo (se não existirem)
        try {
            $stmt = $db->prepare("SELECT COUNT(*) FROM funcionarios");
            $stmt->execute();
            $count = $stmt->fetchColumn();
            
            if ($count == 0) {
                echo "<h3>Inserindo dados de exemplo...</h3>";
                
                $insert_sql = "INSERT INTO funcionarios (nome, cpf, matricula, tipo, data_admissao, situacao) VALUES
                    ('João Silva', '123.456.789-01', 'FUNC001', 'Funcionário CLT', '2024-01-15', 'Ativo'),
                    ('Maria Santos', '987.654.321-02', 'FUNC002', 'Funcionário CLT', '2024-02-01', 'Ativo'),
                    ('Pedro Oliveira', '456.789.123-03', 'FUNC003', 'Terceirizado', '2024-03-10', 'Ativo')";
                
                $db->exec($insert_sql);
                echo "<p>✅ Dados de exemplo inseridos com sucesso!</p>";
            }
        } catch (Exception $e) {
            echo "<p>⚠️ Aviso: " . $e->getMessage() . "</p>";
        }
        
        echo "<h3>Informações do Sistema:</h3>";
        echo "<ul>";
        echo "<li><strong>PHP Version:</strong> " . phpversion() . "</li>";
        echo "<li><strong>MySQL Version:</strong> " . $db->getAttribute(PDO::ATTR_SERVER_VERSION) . "</li>";
        echo "<li><strong>Charset:</strong> " . $db->getAttribute(PDO::ATTR_CLIENT_VERSION) . "</li>";
        echo "<li><strong>Timezone:</strong> " . date_default_timezone_get() . "</li>";
        echo "<li><strong>Data/Hora Atual:</strong> " . date('d/m/Y H:i:s') . "</li>";
        echo "</ul>";
        
        echo "<h3>Links Úteis:</h3>";
        echo "<ul>";
        echo "<li><a href='../frontend/index.html'>Frontend do Sistema</a></li>";
        echo "<li><a href='funcionarios.php'>API Funcionários</a></li>";
        echo "<li><a href='cadastro_horas.php'>API Cadastro de Horas</a></li>";
        echo "<li><a href='/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
        echo "</ul>";
        
    } else {
        echo "<h2>❌ Erro: Não foi possível conectar ao banco de dados!</h2>";
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Erro de conexão:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<h3>Possíveis soluções:</h3>";
    echo "<ul>";
    echo "<li>Verifique se o MySQL está rodando no XAMPP</li>";
    echo "<li>Confirme se o banco 'sistema_ponto' foi criado</li>";
    echo "<li>Verifique as credenciais no arquivo config.php</li>";
    echo "<li>Execute o script create_database.sql no phpMyAdmin</li>";
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Conexão - Sistema de Controle de Ponto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        h3 {
            color: #555;
            margin-top: 30px;
        }
        ul {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        li {
            margin: 5px 0;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
        .warning {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <h1>Sistema de Controle de Ponto - Teste de Conexão</h1>
</body>
</html>

