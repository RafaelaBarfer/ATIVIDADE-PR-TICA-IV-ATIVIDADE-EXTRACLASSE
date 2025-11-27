<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "UPDATE tarefas
            SET concluida = 1
            WHERE id = $id AND usuario_id = $usuario_id";
    $conn->query($sql);
}

$conn->close();
header("Location: tarefas.php");
exit;
