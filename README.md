# 🛠️ Script de criação do banco:
```bash
-- Criação das tabelas de domínio (Tipos e Status)
CREATE TABLE dominio_tbPessoaTipo (
    pessoa_tipo_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL
);

CREATE TABLE dominio_tbStatus (
    status_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL
);

-- Cadastro de Pessoas [cite: 59]
CREATE TABLE cadastro_tbPessoas (
    pessoa_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    cpf VARCHAR(14) UNIQUE,
    nascimento DATE,
    pessoa_tipo_id INT(10),
    FOREIGN KEY (pessoa_tipo_id) REFERENCES dominio_tbPessoaTipo(pessoa_tipo_id)
);

-- Segurança e Usuários
CREATE TABLE seguranca_tbUsuarios (
    usuario_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    pessoa_id INT(11),
    login VARCHAR(50) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pessoa_id) REFERENCES cadastro_tbPessoas(pessoa_id)
);

-- Controle de Tarefas
CREATE TABLE tbTarefas (
    tarefa_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL,
    observacao VARCHAR(255),
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    status_id INT(10),
    atualizado_por INT(10),
    prioridade ENUM('low', 'medium', 'high') DEFAULT 'low',
    FOREIGN KEY (status_id) REFERENCES dominio_tbStatus(status_id),
    FOREIGN KEY (atualizado_por) REFERENCES seguranca_tbUsuarios(usuario_id)
);

-- Inserção de dados iniciais obrigatórios
INSERT INTO dominio_tbPessoaTipo (descricao) VALUES ('Gestor'), ('Responsável');
INSERT INTO dominio_tbStatus (descricao) VALUES ('Pendente'), ('Em Andamento'), ('Concluída'), ('Atrasada');
```

# Sistema de Controle de Tarefas 🚀

Este projeto é um gerenciador de atividades diárias desenvolvido em PHP 8.4, focado na atribuição de responsabilidades, prazos e controle de status via quadro Kanban.

## 🛠️ Tecnologias Utilizadas
- **Linguagem:** PHP 8.4
- **Banco de Dados:** MySQL
- **Interface:** HTML5 e CSS3 (Custom Dark Theme)
- **Conexão:** PDO (PHP Data Objects) com transações SQL

## 📂 Estrutura de Arquivos

### 1. index.php (Painel de Controle)
É o núcleo do sistema. Ele verifica a sessão do usuário e renderiza o quadro Kanban.
- **Diferenciação de Atores:** Apenas usuários com perfil de **Gestor** visualizam o botão de "+ Nova Tarefa".
- **Visualização Dinâmica:** As tarefas são separadas em 4 colunas (Pendentes, Em Andamento, Atrasadas e Concluídas).
- **Cadastro:** Gerencia o modal de criação de tarefas, permitindo definir descrição, observação, responsável e prioridade.

### 2. login.php (Autenticação)
Responsável pelo acesso seguro ao sistema.
- Realiza a busca do usuário no banco de dados e valida a senha utilizando `password_verify`.
- Inicia a sessão global (`$_SESSION`), armazenando o ID do usuário e seu nível de permissão (Gestor ou Responsável).

### 3. register.php (Cadastro de Usuários)
Gerencia a criação de novas contas utilizando **Transações SQL**.
- Garante a integridade dos dados ao salvar simultaneamente na tabela de `cadastro_tbPessoas` (dados civis) e `seguranca_tbUsuarios` (dados de login).
- Implementa criptografia de senha via `password_hash` para segurança.

### 4. update_status.php (Motor de Fluxo)
Script de backend que processa as mudanças de status das tarefas.
- Recebe o ID da tarefa e o novo Status via parâmetro GET.
- Executa a atualização no banco de dados e redireciona o usuário de volta ao painel, garantindo uma navegação fluida.

### 5. config.php
Centraliza as credenciais de conexão com o banco de dados da Hostinger, configurando o charset `utf8mb4` e o modo de erros do PDO para exceções.

---