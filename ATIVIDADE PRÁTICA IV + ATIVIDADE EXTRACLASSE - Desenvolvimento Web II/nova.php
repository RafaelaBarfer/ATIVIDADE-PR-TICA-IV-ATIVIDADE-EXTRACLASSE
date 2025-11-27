<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Nova tarefa</h1>

<form method="post" action="inserir.php">
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="tarefas.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include 'includes/footer.php';
$conn->close();
?>
