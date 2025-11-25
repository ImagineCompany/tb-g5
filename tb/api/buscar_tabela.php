<?php
/**
 * API para Buscar Tabela por ID
 */

require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

// Verifica sessão
checkSession();

// Obtém ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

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
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT id, nome, descricao, tipo_setup, termo_isencao, data_criacao
            FROM tabelas_g5
            WHERE id = ? AND user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Tabela não encontrada');
    }

    $tabela = $result->fetch_assoc();
    $stmt->close();

    echo json_encode([
        'success' => true,
        'tabela' => $tabela
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

    error_log("Erro ao buscar tabela ID {$id}: " . $e->getMessage());
}

$conn->close();
?>
