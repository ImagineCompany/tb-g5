<?php
/**
 * Criar/Editar Tabela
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

// Verifica se é edição
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$isEdicao = $id > 0;

// Termo de isenção padrão
$termoIsencaoPadrao = "O CLIENTE declara estar ciente das taxas e condições apresentadas nesta simulação. Os valores são estimados e podem sofrer variações conforme data de liquidação e análise de crédito.";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdicao ? 'Editar' : 'Nova'; ?> Tabela - G5</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?php echo $isEdicao ? '✏️ Editar' : '➕ Nova'; ?> Tabela</h1>
            <a href="tabelas.php" class="btn btn-secondary">← Voltar</a>
        </div>

        <form id="formTabela" method="POST">
            <input type="hidden" id="tabela_id" name="id" value="<?php echo $id; ?>">

            <div class="form-section">
                <h2>Informações Básicas</h2>

                <div class="form-group">
                    <label for="nome">Nome da Tabela *</label>
                    <input type="text" id="nome" name="nome" required placeholder="Ex: Tabela de Preços 2024">
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="3" placeholder="Descrição detalhada da tabela..."></textarea>
                </div>

                <div class="form-group">
                    <label for="tipo_setup">Tipo de Setup</label>
                    <input type="text" id="tipo_setup" name="tipo_setup" placeholder="Ex: Padrão, Premium, Express">
                    <small class="help-text">Campo opcional para categorizar o tipo de configuração</small>
                </div>
            </div>

            <!-- Seção do Termo de Isenção -->
            <div class="form-section">
                <h2>Termo de Isenção</h2>
                <p class="info-text">Defina o termo de isenção que será exibido nas simulações desta tabela.</p>

                <div class="form-group">
                    <label for="termo_isencao">Texto do Termo de Isenção</label>
                    <textarea
                        id="termo_isencao"
                        name="termo_isencao"
                        rows="5"
                        placeholder="Digite o termo de isenção..."
                    ><?php echo htmlspecialchars($termoIsencaoPadrao); ?></textarea>
                    <small class="help-text">Este texto será exibido ao cliente durante a simulação</small>
                </div>
            </div>

            <!-- Botão Salvar -->
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-lg" id="btnSalvar">
                    <span id="btnText"><?php echo $isEdicao ? 'Atualizar' : 'Salvar'; ?> Tabela</span>
                    <span id="btnLoading" style="display: none;">Salvando...</span>
                </button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/tabelas.js"></script>
    <script>
        $(document).ready(function() {
            <?php if ($isEdicao): ?>
                // Carrega dados da tabela para edição
                carregarTabelaParaEdicao(<?php echo $id; ?>);
            <?php endif; ?>

            // Handler do formulário
            $('#formTabela').on('submit', function(e) {
                e.preventDefault();
                salvarTabela();
            });
        });
    </script>
</body>
</html>
