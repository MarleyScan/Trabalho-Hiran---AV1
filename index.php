<?php
session_start();

// Se não houver ID de usuário na sessão, manda de volta para o login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}


require_once 'config.php';

// 1. Lógica de Cadastro (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $desc = $_POST['descricao'];
    $obs = $_POST['observacao'];
    $data_fim = $_POST['data_fim'];
    $status_id = $_POST['status_id'];
    $responsavel_id = $_POST['responsavel_id'];
    $prioridade = $_POST['prioridade'];

    $sql = "INSERT INTO tbTarefas (descricao, observacao, data_inicio, data_fim, status_id, atualizado_por, prioridade) 
            VALUES (?, ?, NOW(), ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$desc, $obs, $data_fim, $status_id, $responsavel_id, $prioridade]);
    
    header("Location: index.php");
    exit;
}
// Buscar todos os usuários que possuem o perfil de "Responsável" para popular um campo de seleção no modal
$responsaveis = $pdo->query("
    SELECT u.usuario_id, p.nome 
    FROM seguranca_tbUsuarios u 
    JOIN cadastro_tbPessoas p ON u.pessoa_id = p.pessoa_id 
    WHERE p.pessoa_tipo_id = 2
")->fetchAll();

// 2. Buscar Status para o Select do Modal
$statusDisponiveis = $pdo->query("SELECT * FROM dominio_tbStatus")->fetchAll();

// 3. Buscar Tarefas Separadas por Colunas
function buscarTarefasPorStatus($pdo, $statusId) {
    $sql = "SELECT t.*, p.nome as responsavel_nome 
            FROM tbTarefas t 
            LEFT JOIN seguranca_tbUsuarios u ON t.atualizado_por = u.usuario_id
            LEFT JOIN cadastro_tbPessoas p ON u.pessoa_id = p.pessoa_id
            WHERE t.status_id = ? 
            ORDER BY t.data_fim ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$statusId]);
    return $stmt->fetchAll();
}

$tarefasPendentes = buscarTarefasPorStatus($pdo, 1);
$tarefasEmAndamento = buscarTarefasPorStatus($pdo, 2);
$tarefasConcluidas = buscarTarefasPorStatus($pdo, 3);
$tarefasAtrasadas = buscarTarefasPorStatus($pdo, 4);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <style>
        /* Estilos Extras para o Modal e Colunas */
        .kanban-container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 1rem; }
        .column-header { margin-bottom: 1rem; border-bottom: 2px solid #334155; padding-bottom: 5px; }
        
        /* Modal Style */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
        .modal-content { background: #1e293b; margin: 10% auto; padding: 2rem; border: 1px solid #334155; width: 90%; max-width: 500px; border-radius: 0.5rem; }
        .modal-content input, .modal-content select { width: 100%; padding: 10px; margin: 10px 0; background: #0f172a; border: 1px solid #334155; color: white; }
        .btn-add { background: #3b82f6; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; float: right; }
    </style>
</head>
<body>
    <div class="content">
        <div class="component">
            <div class="dashboard" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2>Painel de Controle</h2>
                    <span>Gerencie as tarefas do trabalho do Hiran.</span>
                </div>
                <?php if ($_SESSION['perfil_id'] == 1): ?>
                    <button class="btn-add" onclick="abrirModal()">+ Nova Tarefa</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="component">
            <div class="kanban-container">
                
                <div class="radius-border">
                    <h3 class="column-header">📌 Pendentes</h3>
                    <?php foreach ($tarefasPendentes as $t): ?>
                        <div class="task-card">
                            <div class="card-header">
                                <h4 class="task-title"><?= htmlspecialchars($t['descricao']) ?></h4>
                                <span class="priority <?= $t['prioridade'] ?>">
                                    <?= $t['prioridade'] == 'high' ? 'Alta' : ($t['prioridade'] == 'medium' ? 'Média' : 'Baixa') ?>
                                </span>
                            </div>

                            <?php if(!empty($t['observacao'])): ?>
                                <p class="task-description" style="font-size: 0.85rem; color: #8f9db3; margin: 5px 0;">
                                    <?= htmlspecialchars($t['observacao']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="task-details" style="font-size: 0.8rem; margin: 10px 0;">
                                <p><strong>Início:</strong> <?= date('d/m/Y', strtotime($t['data_inicio'])) ?></p>
                                <p><strong>Responsável:</strong> <?= htmlspecialchars($t['responsavel_nome'] ?? 'Não atribuído') ?></p>
                            </div>

                            <div class="card-footer">
                                <span class="date">Prazo: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                                <a  href="update_status.php?id=<?= $t['tarefa_id'] ?>&status=2" 
                                    style="background: #3b82f6; color: white; padding: 2px 6px; border-radius: 4px; text-decoration: none; font-size: 0.7rem;">
                                    Atualizar Status para <span class="text-white" style="color: white;">-> ⚡ Em andamento</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="radius-border">
                    <h3 class="column-header">⚡ Em Andamento</h3>
                    <?php foreach ($tarefasEmAndamento as $t): ?>
                        <div class="task-card">
                            <div class="card-header">
                                <h4 class="task-title"><?= htmlspecialchars($t['descricao']) ?></h4>
                                <span class="priority <?= $t['prioridade'] ?>">
                                    <?= $t['prioridade'] == 'high' ? 'Alta' : ($t['prioridade'] == 'medium' ? 'Média' : 'Baixa') ?>
                                </span>
                            </div>

                            <?php if(!empty($t['observacao'])): ?>
                                <p class="task-description" style="font-size: 0.85rem; color: #8f9db3; margin: 5px 0;">
                                    <?= htmlspecialchars($t['observacao']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="task-details" style="font-size: 0.8rem; margin: 10px 0;">
                                <p><strong>Início:</strong> <?= date('d/m/Y', strtotime($t['data_inicio'])) ?></p>
                                <p><strong>Responsável:</strong> <?= htmlspecialchars($t['responsavel_nome'] ?? 'Não atribuído') ?></p>
                            </div>

                            <div class="card-footer">
                                <span class="date">Prazo: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                                <a  href="update_status.php?id=<?= $t['tarefa_id'] ?>&status=3" 
                                    style="background: #3b82f6; color: white; padding: 2px 6px; border-radius: 4px; text-decoration: none; font-size: 0.7rem;">
                                    Atualizar Status para <span class="text-white" style="color: white;">-> ✅ Concluído</span>
                                </a>

                                <a  href="update_status.php?id=<?= $t['tarefa_id'] ?>&status=4" 
                                    style="background: #3b82f6; color: white; padding: 2px 6px; border-radius: 4px; text-decoration: none; font-size: 0.7rem;">
                                    Atualizar Status para <span class="text-white" style="color: white;">-> ⚠️ Atrasada</span>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="radius-border" style="border-color: #ef4444;">
                    <h3 class="column-header" style="color: #ef4444;">⚠️ Atrasadas</h3>
                    <?php foreach ($tarefasAtrasadas as $t): ?>
                        <div class="task-card" style="border-left: 4px solid #ef4444;">
                            <div class="card-header">
                                <h4 class="task-title"><?= htmlspecialchars($t['descricao']) ?></h4>
                                <span class="priority <?= $t['prioridade'] ?>">
                                    <?= $t['prioridade'] == 'high' ? 'Alta' : ($t['prioridade'] == 'medium' ? 'Média' : 'Baixa') ?>
                                </span>
                            </div>

                            <?php if(!empty($t['observacao'])): ?>
                                <p class="task-description" style="font-size: 0.85rem; color: #8f9db3; margin: 5px 0;">
                                    <?= htmlspecialchars($t['observacao']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="task-details" style="font-size: 0.8rem; margin: 10px 0;">
                                <p><strong>Responsável:</strong> <?= htmlspecialchars($t['responsavel_nome'] ?? 'Não atribuído') ?></p>
                            </div>

                            <div class="card-footer">
                                <span class="date" style="color: #ef4444;">Venceu em: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                                <a  href="update_status.php?id=<?= $t['tarefa_id'] ?>&status=2" 
                                    style="background: #3b82f6; color: white; padding: 2px 6px; border-radius: 4px; text-decoration: none; font-size: 0.7rem;">
                                    Atualizar Status para <span class="text-white" style="color: white;">-> ⚡ Em andamento</span>
                                </a>
                                <a  href="update_status.php?id=<?= $t['tarefa_id'] ?>&status=3" 
                                    style="background: #3b82f6; color: white; padding: 2px 6px; border-radius: 4px; text-decoration: none; font-size: 0.7rem;">
                                    Atualizar Status para <span class="text-white" style="color: white;">-> ✅ Concluído</span>
                                </a>    
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="radius-border">
                    <h3 class="column-header">✅ Concluídas</h3>
                    <?php foreach ($tarefasConcluidas as $t): ?>
                        <div class="task-card">
                            <div class="card-header">
                                <h4 class="task-title"><?= htmlspecialchars($t['descricao']) ?></h4>
                                <span class="priority <?= $t['prioridade'] ?>">
                                    <?= $t['prioridade'] == 'high' ? 'Alta' : ($t['prioridade'] == 'medium' ? 'Média' : 'Baixa') ?>
                                </span>
                            </div>

                            <?php if(!empty($t['observacao'])): ?>
                                <p class="task-description" style="font-size: 0.85rem; color: #8f9db3; margin: 5px 0;">
                                    <?= htmlspecialchars($t['observacao']) ?>
                                </p>
                            <?php endif; ?>
                                
                            <div class="task-details" style="font-size: 0.8rem; margin: 10px 0;">
                                <p><strong>Início:</strong> <?= date('d/m/Y', strtotime($t['data_inicio'])) ?></p>
                                <p><strong>Responsável:</strong> <?= htmlspecialchars($t['responsavel_nome'] ?? 'Não atribuído') ?></p>
                            </div>

                            <div class="card-footer">
                                <span class="date">Prazo: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTarefa" class="modal">
        <div class="modal-content">
            <h3>Cadastrar Nova Tarefa</h3>
            <form method="POST">
                <input type="hidden" name="cadastrar" value="1">
    
                <label>Descrição da Tarefa</label>
                <input type="text" name="descricao" required placeholder="Ex: Implementar API">

                <label>Observação</label>
                <input type="text" name="observacao" required placeholder="Ex: Implementar API usando o framework NodeJS">
    
                <label>Responsável</label>
                <select name="responsavel_id" required>
                    <option value="">Selecione quem fará a tarefa...</option>
                    <?php foreach($responsaveis as $res): ?>
                        <option value="<?= $res['usuario_id'] ?>"><?= htmlspecialchars($res['nome']) ?></option>
                    <?php endforeach; ?>
                </select>

                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label>Prazo Final</label>
                        <input type="date" name="data_fim" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Prioridade</label>
                        <select name="prioridade">
                            <option value="low">Baixa</option>
                            <option value="medium">Média</option>
                            <option value="high">Alta</option>
                        </select>
                    </div>
                </div>

                <label>Status Inicial</label>
                <select name="status_id">
                    <?php foreach($statusDisponiveis as $s): ?>
                        <option value="<?= $s['status_id'] ?>"><?= $s['descricao'] ?></option>
                    <?php endforeach; ?>
                </select>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="fecharModal()" style="background: #ef4444; padding: 10px; border-radius: 4px; cursor: pointer;">Cancelar</button>
                    <button type="submit" style="background: #10b981; padding: 10px; border-radius: 4px; cursor: pointer; color: white;">Salvar Tarefa</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() { document.getElementById('modalTarefa').style.display = 'block'; }
        function fecharModal() { document.getElementById('modalTarefa').style.display = 'none'; }
        // Fechar se clicar fora do modal
        window.onclick = function(event) {
            let modal = document.getElementById('modalTarefa');
            if (event.target == modal) fecharModal();
        }
    </script>
</body>
</html>