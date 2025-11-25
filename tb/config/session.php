<?php
/**
 * Gerenciamento de Sessão
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica se o usuário está logado
 */
function checkSession() {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Sessão não autenticada. Por favor, faça login.'
        ]);
        exit;
    }
}

/**
 * Define sessão de usuário (exemplo para desenvolvimento)
 */
function setUserSession($userId, $userName = 'Usuário') {
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $userName;
}
?>
