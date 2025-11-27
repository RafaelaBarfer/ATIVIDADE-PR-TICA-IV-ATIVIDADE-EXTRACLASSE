<?php
// conexao.php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "todo_app";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Inicia a sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se o usuário estiver logado, salva o id em $usuario_id
$usuario_id = $_SESSION['usuario_id'] ?? null;
?>
