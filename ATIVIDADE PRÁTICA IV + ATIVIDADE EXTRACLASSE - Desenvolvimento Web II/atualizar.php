<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id        = (int)$_POST['id'];
    $titulo    = $conn->real_escape_string($_POST['titulo']);
    $descricao = $conn->real_escape_string($_POST['descricao']);

    $sql = "UPDATE tarefas
            SET titulo = '$titulo', descricao = '$descricao'
            WHERE id = $id AND usuario_id = $usuario_id";

    $conn->query($sql);
}

$conn->close();
header("Location: tarefas.php");
exit;
