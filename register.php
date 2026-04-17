<?php
require_once 'config.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = $_POST['nome'];
    $cpf      = $_POST['cpf'];
    $nascimento = $_POST['nascimento'];
    $tipo_id  = $_POST['pessoa_tipo_id']; // 1 para Gestor, 2 para Responsável
    $login    = $_POST['login'];
    $senha    = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Criptografia

    try {
        $pdo->beginTransaction();

        // 1. Insere na tabela de Pessoas [cite: 59]
        $sqlPessoa = "INSERT INTO cadastro_tbPessoas (nome, cpf, nascimento, pessoa_tipo_id) VALUES (?, ?, ?, ?)";
        $stmtPessoa = $pdo->prepare($sqlPessoa);
        $stmtPessoa->execute([$nome, $cpf, $nascimento, $tipo_id]);
        
        $pessoaId = $pdo->lastInsertId();

        // 2. Insere na tabela de Segurança (Usuários) [cite: 41]
        $sqlUser = "INSERT INTO seguranca_tbUsuarios (pessoa_id, login, senha, atualizado_em) VALUES (?, ?, ?, NOW())";
        $stmtUser = $pdo->prepare($sqlUser);
        $stmtUser->execute([$pessoaId, $login, $senha]);

        $pdo->commit();
        $mensagem = "Usuário cadastrado com sucesso! <a href='login.php' style='color: #5cc69c'>Fazer Login</a>";
    } catch (Exception $e) {
        $pdo->rollBack();
        $mensagem = "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Sistema de Tarefas</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .form-container { max-width: 500px; margin: 50px auto; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #5c62d6; color: white; font-weight: 900; cursor: pointer; border-radius: 4px; margin-top: 10px; }
        .msg { text-align: center; margin-bottom: 20px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="content">
        <div class="form-container radius-border">
            <h2 style="margin-bottom: 20px; text-align: center;">Criar Conta</h2>
            
            <?php if($mensagem): ?>
                <div class="msg"><?= $mensagem ?></div>
            <?php endif; ?>

            <form method="POST">
                <span>Dados Pessoais</span>
                <input type="text" name="nome" placeholder="Nome Completo" required>
                <input type="text" name="cpf" placeholder="CPF (apenas números)" required>
                <span>Data de nascimento</span>
                <input type="date" name="nascimento" required>
                
                <span>Tipo de Perfil</span>
                <select name="pessoa_tipo_id">
                    <option value="2">Responsável (Executa tarefas)</option>
                    <option value="1">Gestor (Define prioridades)</option>
                </select>

                <hr style="border: 0.5px solid #334155; margin: 20px 0;">
                
                <span>Acesso</span>
                <input type="text" name="login" placeholder="Nome de usuário" required>
                <input type="password" name="senha" placeholder="Senha" required>

                <button type="submit">CADASTRAR</button>
                <p style="text-align: center; margin-top: 15px;">
                    <a href="login.php" style="font-size: 0.8rem; text-decoration: none;">Já tem uma conta? Entrar</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>