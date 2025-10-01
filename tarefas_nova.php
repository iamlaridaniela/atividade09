<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $prazo = $_POST['prazo'] ?? null;

    if (empty($titulo)) {
        echo "<p style='color:red;'>⚠️ O título é obrigatório.</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO tarefas (user_id, titulo, descricao, prazo) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $_SESSION['user_id'], $titulo, $descricao, $prazo);
        $stmt->execute();

        // ✅ CORRETO: redireciona para tarefas.php (que deve estar na mesma pasta)
        header("Location: tarefas.php");
        exit;
    }
}
?>

<h2>Nova Tarefa</h2>
<form method="post">
    <label>Título: <input type="text" name="titulo" required></label><br><br>
    <label>Descrição:<br>
        <textarea name="descricao" rows="4" cols="50"></textarea>
    </label><br><br>
    <label>Prazo: <input type="date" name="prazo"></label><br><br>
    <button type="submit">Salvar Tarefa</button>
</form>
