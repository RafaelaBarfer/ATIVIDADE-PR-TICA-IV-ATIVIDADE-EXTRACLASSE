<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: tarefas.php");
    exit;
}

$id = (int)$_GET['id'];

$sql = "SELECT id, titulo, descricao 
        FROM tarefas 
        WHERE id = $id AND usuario_id = $usuario_id";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    header("Location: tarefas.php");
    exit;
}

$tarefa = $res->fetch_assoc();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Editar tarefa</h1>

<form method="post" action="atualizar.php">
    <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Atualizar</button>
    <a href="tarefas.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php
include 'includes/footer.php';
$conn->close();
?>
