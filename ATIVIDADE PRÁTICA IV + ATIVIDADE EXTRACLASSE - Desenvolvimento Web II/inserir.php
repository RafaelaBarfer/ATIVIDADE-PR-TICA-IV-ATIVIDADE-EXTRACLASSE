<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo    = $conn->real_escape_string($_POST['titulo']);
    $descricao = $conn->real_escape_string($_POST['descricao']);

    $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao)
            VALUES ($usuario_id, '$titulo', '$descricao')";

    $conn->query($sql);
}

$conn->close();
header("Location: tarefas.php");
exit;
