<?php
/**
 * API para Salvar/Atualizar Tabela
 * Cria nova tabela ou atualiza existente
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

// Captura dados do formulário
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$descricao = isset($_POST['descricao']) ? trim($_POST['descricao']) : '';
$tipo_setup = isset($_POST['tipo_setup']) ? trim($_POST['tipo_setup']) : '';
$termo_isencao = isset($_POST['termo_isencao']) ? trim($_POST['termo_isencao']) : '';
$user_id = $_SESSION['user_id'];

// Validações básicas
if (empty($nome)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Nome da tabela é obrigatório'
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
    $conn->begin_transaction();

    if ($id > 0) {
        // ATUALIZAR tabela existente
        $sql = "UPDATE tabelas_g5 SET
                nome = ?,
                descricao = ?,
                tipo_setup = ?,
                termo_isencao = ?
                WHERE id = ? AND user_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", $nome, $descricao, $tipo_setup, $termo_isencao, $id, $user_id);

        if (!$stmt->execute()) {
            throw new Exception('Erro ao atualizar tabela: ' . $stmt->error);
        }

        if ($stmt->affected_rows === 0) {
            throw new Exception('Tabela não encontrada ou sem permissão para editar');
        }

        $stmt->close();

        $message = 'Tabela atualizada com sucesso';
        $tabelaId = $id;

    } else {
        // INSERIR nova tabela
        $sql = "INSERT INTO tabelas_g5
                (nome, descricao, tipo_setup, termo_isencao, data_criacao, user_id)
                VALUES (?, ?, ?, ?, NOW(), ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $descricao, $tipo_setup, $termo_isencao, $user_id);

        if (!$stmt->execute()) {
            throw new Exception('Erro ao criar tabela: ' . $stmt->error);
        }

        $tabelaId = $conn->insert_id;
        $stmt->close();

        $message = 'Tabela criada com sucesso';
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => $message,
        'id' => $tabelaId
    ]);

} catch (Exception $e) {
    $conn->rollback();

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

    error_log("Erro ao salvar tabela: " . $e->getMessage());
}

$conn->close();
?>
