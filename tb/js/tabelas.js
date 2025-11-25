/**
 * JavaScript para Gerenciamento de Tabelas G5
 */

/**
 * Carrega a lista de tabelas
 */
function carregarTabelas() {
    $.ajax({
        url: '../api/listar_tabelas.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                renderizarTabelas(response.tabelas);
            } else {
                mostrarErro('Erro ao carregar tabelas: ' + response.message);
            }
        },
        error: function(xhr) {
            mostrarErro('Erro ao carregar tabelas. Por favor, tente novamente.');
            console.error('Erro:', xhr);
        }
    });
}

/**
 * Renderiza as tabelas na listagem
 */
function renderizarTabelas(tabelas) {
    const tbody = $('#tabelasBody');
    tbody.empty();

    if (tabelas.length === 0) {
        tbody.append(`
            <tr>
                <td colspan="6" class="empty-state">
                    Nenhuma tabela cadastrada. <a href="nova-tabela.php">Criar primeira tabela</a>
                </td>
            </tr>
        `);
        return;
    }

    tabelas.forEach(function(tabela) {
        const dataFormatada = formatarData(tabela.data_criacao);
        const tipoSetup = tabela.tipo_setup || '-';

        const row = `
            <tr>
                <td>${tabela.id}</td>
                <td><strong>${escapeHtml(tabela.nome)}</strong></td>
                <td>${escapeHtml(tabela.descricao || '-')}</td>
                <td>${escapeHtml(tipoSetup)}</td>
                <td>${dataFormatada}</td>
                <td class="actions">
                    <a href="nova-tabela.php?id=${tabela.id}" class="btn btn-sm btn-edit" title="Editar">
                        ✏️ Editar
                    </a>
                    <button onclick="duplicarTabela(${tabela.id})" class="btn btn-sm btn-duplicate" title="Duplicar">
                        📋 Duplicar
                    </button>
                </td>
            </tr>
        `;

        tbody.append(row);
    });
}

/**
 * Duplica uma tabela
 * @param {number} id - ID da tabela a ser duplicada
 */
function duplicarTabela(id) {
    if (!confirm('Deseja realmente duplicar esta tabela?')) {
        return;
    }

    // Mostra loading
    $('body').addClass('loading');

    $.ajax({
        url: '../api/duplicar_tabela.php',
        method: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            $('body').removeClass('loading');

            if (response.success) {
                alert('✅ ' + response.message);
                location.reload();
            } else {
                mostrarErro('Erro ao duplicar: ' + response.message);
            }
        },
        error: function(xhr) {
            $('body').removeClass('loading');
            mostrarErro('Erro ao duplicar tabela. Por favor, tente novamente.');
            console.error('Erro:', xhr);
        }
    });
}

/**
 * Carrega dados da tabela para edição
 */
function carregarTabelaParaEdicao(id) {
    $.ajax({
        url: '../api/buscar_tabela.php',
        method: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const tabela = response.tabela;

                $('#nome').val(tabela.nome);
                $('#descricao').val(tabela.descricao || '');
                $('#tipo_setup').val(tabela.tipo_setup || '');

                // Se houver termo salvo, usa ele; senão mantém o padrão do HTML
                if (tabela.termo_isencao && tabela.termo_isencao.trim() !== '') {
                    $('#termo_isencao').val(tabela.termo_isencao);
                }
            } else {
                mostrarErro('Erro ao carregar tabela: ' + response.message);
            }
        },
        error: function(xhr) {
            mostrarErro('Erro ao carregar dados da tabela.');
            console.error('Erro:', xhr);
        }
    });
}

/**
 * Salva a tabela (criar ou editar)
 */
function salvarTabela() {
    const form = $('#formTabela');
    const btnSalvar = $('#btnSalvar');
    const btnText = $('#btnText');
    const btnLoading = $('#btnLoading');

    // Validação básica
    const nome = $('#nome').val().trim();
    if (nome === '') {
        alert('Por favor, preencha o nome da tabela.');
        $('#nome').focus();
        return;
    }

    // Desabilita botão e mostra loading
    btnSalvar.prop('disabled', true);
    btnText.hide();
    btnLoading.show();

    const formData = form.serialize();

    $.ajax({
        url: '../api/salvar_tabela.php',
        method: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                alert('✅ ' + response.message);
                window.location.href = 'tabelas.php';
            } else {
                mostrarErro('Erro ao salvar: ' + response.message);
                btnSalvar.prop('disabled', false);
                btnText.show();
                btnLoading.hide();
            }
        },
        error: function(xhr) {
            mostrarErro('Erro ao salvar tabela. Por favor, tente novamente.');
            console.error('Erro:', xhr);

            btnSalvar.prop('disabled', false);
            btnText.show();
            btnLoading.hide();
        }
    });
}

/**
 * Utilitários
 */

function formatarData(dataString) {
    if (!dataString) return '-';

    const data = new Date(dataString);
    const dia = String(data.getDate()).padStart(2, '0');
    const mes = String(data.getMonth() + 1).padStart(2, '0');
    const ano = data.getFullYear();
    const hora = String(data.getHours()).padStart(2, '0');
    const min = String(data.getMinutes()).padStart(2, '0');

    return `${dia}/${mes}/${ano} ${hora}:${min}`;
}

function escapeHtml(text) {
    if (!text) return '';

    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };

    return text.replace(/[&<>"']/g, m => map[m]);
}

function mostrarErro(mensagem) {
    alert('❌ ' + mensagem);
}
