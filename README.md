# 🛠️ Script SQL de Criação do banco:

```bash
-- 1. Tabelas de Domínio (Tabelas 'Pai' sem chaves estrangeiras externas)
CREATE TABLE IF NOT EXISTS dominio_tbStatus (
    status_id INT(10) NOT NULL AUTO_INCREMENT,
    descricao VARCHAR(200) NOT NULL UNIQUE,
    PRIMARY KEY (status_id)
);

CREATE TABLE IF NOT EXISTS dominio_tbTarefaTipo (
    tarefa_tipo_id INT(10) NOT NULL AUTO_INCREMENT,
    descricao VARCHAR(200) NOT NULL UNIQUE,
    PRIMARY KEY (tarefa_tipo_id)
);

CREATE TABLE IF NOT EXISTS dominio_tbPessoaTipo (
    pessoa_tipo_id INT(10) NOT NULL AUTO_INCREMENT,
    descricao VARCHAR(200) NOT NULL UNIQUE,
    PRIMARY KEY (pessoa_tipo_id)
);

-- 2. Tabela de Segurança (Usuários)
CREATE TABLE IF NOT EXISTS seguranca_tbUsuarios (
    usuario_id INT(10) NOT NULL AUTO_INCREMENT,
    nome VARCHAR(200) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    atualizado_por INT(10),
    PRIMARY KEY (usuario_id)
);

-- 3. Tabela de Pessoas
CREATE TABLE IF NOT EXISTS cadastro_tbPessoas (
    pessoa_id INT(11) NOT NULL AUTO_INCREMENT,
    nome VARCHAR(200) NOT NULL,
    cpf VARCHAR(14) NOT NULL,
    nascimento DATE,
    telefone VARCHAR(20),
    pessoa_tipo_id INT(10),
    atualizado_por INT(10), -- Este campo será o vínculo
    atualizado_em DATE,
    PRIMARY KEY (pessoa_id),
    UNIQUE (cpf),
    -- Criando o índice necessário para a FK
    INDEX (atualizado_por),
    INDEX (pessoa_tipo_id),
    -- Criando as Chaves Estrangeiras
    CONSTRAINT fk_pessoas_tipo FOREIGN KEY (pessoa_tipo_id) 
        REFERENCES dominio_tbPessoaTipo (pessoa_tipo_id),
    CONSTRAINT fk_pessoas_usuario FOREIGN KEY (atualizado_por) 
        REFERENCES seguranca_tbUsuarios (usuario_id) 
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Tabela de Tarefas (Depende de Status, Tipo e Usuário)
CREATE TABLE IF NOT EXISTS tbTarefas (
    tarefa_id INT(10) NOT NULL AUTO_INCREMENT,
    descricao VARCHAR(200) NOT NULL UNIQUE,
    data_inicio DATE,
    data_fim DATE,
    tarefa_tipo_id INT(10),
    status_id INT(10),
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    atualizado_por INT(10),
    observacao VARCHAR(255),
    PRIMARY KEY (tarefa_id),
    CONSTRAINT FK_TarefaTipo FOREIGN KEY (tarefa_tipo_id) REFERENCES dominio_tbTarefaTipo(tarefa_tipo_id),
    CONSTRAINT FK_Status FOREIGN KEY (status_id) REFERENCES dominio_tbStatus(status_id),
    CONSTRAINT FK_UsuarioAtualizador FOREIGN KEY (atualizado_por) REFERENCES seguranca_tbUsuarios(usuario_id)
);
```

# 📖 Explicação dos comandos:

## 1° Ordem de criação:
No SQL, não podemos criar uma "chave estrangeira" para uma tabela que ainda não existe. Por isso, começamos pelas tabelas de domínio (Status, Tipo de Tarefa, Tipo de Pessoa), que são independentes, e terminamos na tabela `tbTarefas`.

## 2° Tipos de dados Utilizados:
- ``INT(10/11)``: Números inteiros para IDs.
- ``VARCHAR(X)``: Textos de tamanho variável (como nomes e descrições).
- ``TIMESTAMP``: Armazena data e hora. Usei DEFAULT CURRENT_TIMESTAMP para que o banco preencha a hora da criação automaticamente.
- ``DATE``: Armazena apenas a data (Y-m-d), conforme solicitado para nascimentos e prazos.

## 3° Restrições (Constraints):
- ``PRIMARY KEY``: Define o identificador único da tabela.
- ``NOT NULL``: Garante que o campo não fique vazio.
- ``UNIQUE (Símbolo 'U' na imagem)``: Garante que não existam dois registros iguais (ex: dois CPFs iguais ou dois logins iguais).
- ``FOREIGN KEY (Chave Estrangeira)``: Cria o vínculo entre as tabelas. Por exemplo, tarefa_tipo_id na tabela de tarefas aponta para a tabela de tipos, garantindo a integridade dos dados.
- Nesse caso, o campo ``atualizado_por`` da tabela ``cadastro_tbPessoas`` é um campo comum até que seja sinalizado ao banco que ele deve ser um ``índice``.

## 4° Observações sobre o Esquema (DER):
No diagrama, as tabelas têm nomes como ``seguranca.tbUsuarios``. Em ambientes de hospedagem como a Hostinger, geralmente temos apenas um banco de dados. Por isso, converti o ponto para um underline ``(seguranca_tbUsuarios)`` para garantir compatibilidade total com o sistema de arquivos do MySQL/phpMyAdmim sem precisar criar múltiplos bancos.