<?php
require 'config.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';

$user_id = $_SESSION['user_id'];

// Busca todas as tarefas do usuário logado
$stmt = $conn->prepare("SELECT * FROM tarefas WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<h2>Minhas Tarefas</h2>
<p><a href="tarefas_nova.php">➕ Nova Tarefa</a></p>

<?php if ($resultado->num_rows > 0): ?>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Título</th>
        <th>Descrição</th>
        <th>Status</th>
        <th>Prazo</th>
        <th>Atualizado em</th>
        <th>Ações</th>
    </tr>
    <?php while ($tarefa = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
            <td><?= nl2br(htmlspecialchars($tarefa['descricao'])) ?></td>
            <td><?= ucfirst($tarefa['status']) ?></td>
            <td><?= $tarefa['prazo'] ?? '-' ?></td>
            <td><?= $tarefa['updated_at'] ?></td>
            <td>
                <form method="post" action="atualizar_status.php" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
                    <button type="submit">Próximo Status</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<?php else: ?>
    <p>Você ainda não tem tarefas cadastradas.</p>
<?php endif; ?>
