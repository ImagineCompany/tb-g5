<?php
/**
 * API para Duplicar Tabela
 * Cria uma cópia de uma tabela existente
 */

require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

// Verifica sessão
checkSession();

// Valida método HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido'
    ]);
    exit;
}

// Obtém o ID da tabela a ser duplicada
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'ID inválido'
    ]);
    exit;
}

$conn = getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao conectar ao banco de dados'
    ]);
    exit;
}

try {
    // Inicia transação
    $conn->begin_transaction();

    // Verifica se a tabela existe
    $checkStmt = $conn->prepare("SELECT id FROM tabelas_g5 WHERE id = ?");
    $checkStmt->bind_param("i", $id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Tabela não encontrada');
    }
    $checkStmt->close();

    // Duplica a tabela com INSERT INTO ... SELECT
    $duplicateSQL = "
        INSERT INTO tabelas_g5
        (nome, descricao, tipo_setup, termo_isencao, data_criacao, user_id)
        SELECT
            CONCAT(nome, ' (Cópia)'),
            descricao,
            tipo_setup,
            termo_isencao,
            NOW(),
            user_id
        FROM tabelas_g5
        WHERE id = ?
    ";

    $stmt = $conn->prepare($duplicateSQL);
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        throw new Exception('Erro ao duplicar tabela: ' . $stmt->error);
    }

    $novoId = $conn->insert_id;
    $stmt->close();

    // Confirma transação
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Tabela duplicada com sucesso',
        'novo_id' => $novoId
    ]);

} catch (Exception $e) {
    // Reverte transação em caso de erro
    $conn->rollback();

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

    error_log("Erro ao duplicar tabela ID {$id}: " . $e->getMessage());
}

$conn->close();
?>
