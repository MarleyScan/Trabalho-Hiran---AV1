<?php
session_start();
require_once 'config.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $novoStatus = (int)$_GET['status'];

    $sql = "UPDATE tbTarefas SET status_id = ? WHERE tarefa_id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$novoStatus, $id])) {
        header("Location: index.php?msg=StatusAtualizado");
    } else {
        echo "Erro ao atualizar status.";
    }
}
?>