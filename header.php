<?php
$current = basename($_SERVER['PHP_SELF']);
function isActive($page) {
    global $current;
    return $current === $page ? 'style="font-weight: bold;"' : '';
}
?>
<nav>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="tarefas.php" <?= isActive('tarefas.php') ?>>Minhas Tarefas</a> |
        <a href="tarefa_nova.php" <?= isActive('tarefa_nova.php') ?>>Nova Tarefa</a> |
        <a href="logout.php">Sair</a>
    <?php else: ?>
        <a href="login.php" <?= isActive('login.php') ?>>Login</a> |
        <a href="registrar.php" <?= isActive('registrar.php') ?>>Registrar</a>
    <?php endif; ?>
</nav>
<hr>
