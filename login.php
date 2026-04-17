<?php
session_start();
require_once 'config.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = $_POST['login'];
    $senhaInput = $_POST['senha'];

    // 1. Buscar o usuário e os dados da pessoa (incluindo o tipo/perfil)
    $sql = "SELECT u.*, p.nome, p.pessoa_tipo_id 
            FROM seguranca_tbUsuarios u 
            JOIN cadastro_tbPessoas p ON u.pessoa_id = p.pessoa_id 
            WHERE u.login = ?";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$loginInput]);
    $usuario = $stmt->fetch();

    // 2. Verificar se o usuário existe e se a senha está correta
    if ($usuario && password_verify($senhaInput, $usuario['senha'])) {
        // Login bem-sucedido: Salva dados importantes na Sessão
        $_SESSION['usuario_id'] = $usuario['usuario_id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['perfil_id'] = $usuario['pessoa_tipo_id']; // 1 para Gestor, 2 para Responsável

        header("Location: index.php");
        exit;
    } else {
        $erro = "Usuário ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Controle de Tarefas</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .login-container { max-width: 400px; margin: 100px auto; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #3b82f6; color: white; font-weight: 900; cursor: pointer; border-radius: 4px; margin-top: 10px; }
        .error-msg { color: #ef4444; text-align: center; margin-bottom: 10px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="content">
        <div class="login-container radius-border">
            <h2 style="text-align: center; margin-bottom: 20px;">Acessar Sistema</h2>
            
            <?php if($erro): ?>
                <div class="error-msg"><?= $erro ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="login" placeholder="Seu login" required>
                <input type="password" name="senha" placeholder="Sua senha" required>
                <button type="submit" onclick="alert('Função não implementada'); return false;">ENTRAR</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a href="#" onclick="alert('Função não implementada'); return false;" style="font-size: 0.8rem; text-decoration: none; color: #8f9db3;">Não tem conta? Cadastre-se</a>
            </p>
        </div>
    </div>
</body>
</html>