<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'login_tarefas');
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>
