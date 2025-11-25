<?php
/**
 * API para Listar Tabelas
 */

require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

// Verifica sessão
checkSession();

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
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT id, nome, descricao, tipo_setup, data_criacao
            FROM tabelas_g5
            WHERE user_id = ?
            ORDER BY data_criacao DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $tabelas = [];

    while ($row = $result->fetch_assoc()) {
        $tabelas[] = $row;
    }

    $stmt->close();

    echo json_encode([
        'success' => true,
        'tabelas' => $tabelas
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao listar tabelas: ' . $e->getMessage()
    ]);

    error_log("Erro ao listar tabelas: " . $e->getMessage());
}

$conn->close();
?>
