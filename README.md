# 📊 Sistema de Tabelas G5

Sistema completo de gerenciamento de tabelas de preços e simulações desenvolvido em PHP + MySQL.

## ✨ Funcionalidades Implementadas - Fase 1

### 1️⃣ Duplicar Tabela
- ✅ API completa para duplicação (`tb/api/duplicar_tabela.php`)
- ✅ Botão "Duplicar" na listagem de tabelas
- ✅ Confirmação antes de duplicar
- ✅ Nome da cópia com sufixo " (Cópia)"
- ✅ Recarregamento automático após duplicação

### 2️⃣ Campo Termo de Isenção
- ✅ Textarea editável na tela de criação/edição
- ✅ Valor padrão para novas tabelas
- ✅ Exibe termo salvo ao editar tabela existente
- ✅ Salvamento no banco de dados (coluna `termo_isencao`)

## 🚀 Como Usar

### Requisitos
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor web (Apache/Nginx)

### Instalação

1. **Clone o repositório**
```bash
git clone <url-do-repositorio>
cd tb-g5
```

2. **Configure o banco de dados**
```bash
# Execute o script SQL
mysql -u root -p < database.sql
```

3. **Configure a conexão** (se necessário)
Edite `tb/config/database.php` com suas credenciais.

4. **Acesse o sistema**
```
http://localhost/tb-g5/tb/
```

## 📁 Estrutura do Projeto

```
tb-g5/
├── database.sql                # Script de criação do banco
├── .gitignore                  # Arquivos ignorados pelo Git
├── README.md                   # Este arquivo
└── tb/
    ├── index.php               # Página inicial (redireciona)
    ├── .htaccess               # Configurações Apache
    ├── README.md               # Documentação detalhada
    ├── api/                    # APIs REST
    │   ├── duplicar_tabela.php
    │   ├── salvar_tabela.php
    │   ├── listar_tabelas.php
    │   └── buscar_tabela.php
    ├── config/                 # Configurações
    │   ├── database.php
    │   └── session.php
    ├── views/                  # Páginas HTML
    │   ├── tabelas.php
    │   └── nova-tabela.php
    ├── js/                     # JavaScript
    │   └── tabelas.js
    └── css/                    # Estilos
        └── style.css
```

## 🗄️ Banco de Dados

### Tabela: `tabelas_g5`
- `id` - INT (PK, Auto Increment)
- `nome` - VARCHAR(255) - Nome da tabela
- `descricao` - TEXT - Descrição
- `tipo_setup` - VARCHAR(100) - Tipo de configuração
- `termo_isencao` - TEXT - **Termo de isenção editável**
- `data_criacao` - DATETIME - Data de criação
- `user_id` - INT - ID do usuário

## 📝 Termo de Isenção Padrão

```
O CLIENTE declara estar ciente das taxas e condições apresentadas
nesta simulação. Os valores são estimados e podem sofrer variações
conforme data de liquidação e análise de crédito.
```

## 🔐 Segurança

- ✅ Validação de sessão em todas as APIs
- ✅ Prepared Statements (prevenção de SQL Injection)
- ✅ Escape de HTML (prevenção de XSS)
- ✅ Transações do banco para integridade de dados

## 🎨 Tecnologias

- **Backend**: PHP 7.4+ com MySQLi
- **Frontend**: HTML5, CSS3, JavaScript
- **Biblioteca**: jQuery 3.6.0
- **Banco**: MySQL 5.7+

## 📌 Observações Importantes

- ⚠️ Campo `tipo_setup` adicionado mas **não afeta cálculos** (conforme especificado)
- ⚠️ Lógica de cálculos de Setup será implementada em fase posterior
- ✅ Sistema utiliza sessão simulada para facilitar testes em desenvolvimento

## 📖 Documentação Completa

Para documentação detalhada, consulte: `tb/README.md`

## 👨‍💻 Desenvolvimento

Desenvolvido seguindo as especificações da **Fase 1** do projeto.

---

**Status**: ✅ Fase 1 Concluída
**Próxima Fase**: Implementação de cálculos de Setup
