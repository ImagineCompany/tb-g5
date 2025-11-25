# Sistema de Gerenciamento de Tabelas G5

Sistema completo para gerenciamento de tabelas de preços e simulações.

## 📋 Funcionalidades Implementadas

### Fase 1 - Funcionalidades Básicas

#### 1. **Duplicar Tabela**
- API: `tb/api/duplicar_tabela.php`
- Botão "Duplicar" na listagem de tabelas
- Função JavaScript `duplicarTabela(id)` em `tb/js/tabelas.js`
- Nova tabela criada com sufixo " (Cópia)"

#### 2. **Campo Termo de Isenção**
- Campo editável na tela de criação/edição (`tb/views/nova-tabela.php`)
- Textarea `termo_isencao` acima do botão "Salvar"
- Valor padrão definido para novas tabelas
- Backend atualizado para salvar o campo (`tb/api/salvar_tabela.php`)

## 🗂️ Estrutura do Projeto

```
tb-g5/
├── tb/
│   ├── api/
│   │   ├── duplicar_tabela.php      # API para duplicar tabelas
│   │   ├── salvar_tabela.php        # API para criar/editar tabelas
│   │   ├── listar_tabelas.php       # API para listar tabelas
│   │   └── buscar_tabela.php        # API para buscar tabela por ID
│   ├── config/
│   │   ├── database.php             # Configuração do banco de dados
│   │   └── session.php              # Gerenciamento de sessão
│   ├── views/
│   │   ├── tabelas.php              # Listagem de tabelas
│   │   └── nova-tabela.php          # Criar/Editar tabela
│   ├── js/
│   │   └── tabelas.js               # JavaScript com todas as funções
│   └── css/
│       └── style.css                # Estilos do sistema
```

## 🗄️ Estrutura do Banco de Dados

### Tabela: `tabelas_g5`

```sql
CREATE TABLE tabelas_g5 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    tipo_setup VARCHAR(100),
    termo_isencao TEXT,
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL
);
```

## 🚀 Como Usar

### Pré-requisitos
- PHP 7.4+
- MySQL 5.7+
- Servidor web (Apache/Nginx)

### Configuração

1. **Configure o banco de dados** em `tb/config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tb_g5');
```

2. **Crie o banco de dados e a tabela**:
```sql
CREATE DATABASE tb_g5;
USE tb_g5;

CREATE TABLE tabelas_g5 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    tipo_setup VARCHAR(100),
    termo_isencao TEXT,
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL
);
```

3. **Acesse o sistema**:
   - Listagem: `http://localhost/tb-g5/tb/views/tabelas.php`
   - Nova tabela: `http://localhost/tb-g5/tb/views/nova-tabela.php`

## 📝 Regras de Negócio

### Termo de Isenção
- **Valor padrão**: Se a tabela for nova ou não tiver termo salvo, exibe:
  ```
  O CLIENTE declara estar ciente das taxas e condições apresentadas
  nesta simulação. Os valores são estimados e podem sofrer variações
  conforme data de liquidação e análise de crédito.
  ```
- **Edição**: Se a tabela já tiver um termo salvo, exibe o termo existente

### Duplicar Tabela
- Cria cópia completa da tabela incluindo todos os campos
- Nome da cópia: `[Nome Original] (Cópia)`
- Nova data de criação é definida automaticamente
- Mantém o mesmo `user_id`

## 🔧 Tecnologias Utilizadas

- **Backend**: PHP 7.4+ com MySQLi
- **Frontend**: HTML5, CSS3, JavaScript
- **Biblioteca**: jQuery 3.6.0
- **Banco de Dados**: MySQL

## 🔐 Segurança

- Validação de sessão em todas as APIs
- Prepared Statements para prevenir SQL Injection
- Escape de HTML para prevenir XSS
- Transações do banco para garantir integridade

## 📌 Observações

- **Setup de frete**: Campo `tipo_setup` adicionado mas não afeta cálculos (conforme solicitado)
- **Sessão de desenvolvimento**: Sistema cria sessão automaticamente para facilitar testes
- **Próximas fases**: Funcionalidades de cálculo de Setup serão implementadas posteriormente

## 👨‍💻 Desenvolvedor

Sistema desenvolvido seguindo as especificações da Fase 1.
