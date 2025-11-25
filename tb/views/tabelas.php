<?php
/**
 * Listagem de Tabelas
 */
require_once '../config/session.php';

// Inicia sessão se necessário
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simula usuário logado para desenvolvimento
if (!isset($_SESSION['user_id'])) {
    setUserSession(1, 'Admin');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabelas G5 - Listagem</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Gerenciamento de Tabelas G5</h1>
            <p class="subtitle">Sistema de Gestão de Tabelas de Preços e Simulações</p>
        </div>

        <div class="toolbar">
            <a href="nova-tabela.php" class="btn btn-primary">+ Nova Tabela</a>
        </div>

        <div class="table-container">
            <table id="tabelasLista">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Tipo Setup</th>
                        <th>Data Criação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="tabelasBody">
                    <tr>
                        <td colspan="6" class="loading">Carregando tabelas...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/tabelas.js"></script>
    <script>
        // Carrega tabelas ao iniciar
        $(document).ready(function() {
            carregarTabelas();
        });
    </script>
</body>
</html>
