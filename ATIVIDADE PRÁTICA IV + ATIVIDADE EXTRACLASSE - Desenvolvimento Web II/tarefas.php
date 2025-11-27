<?php
require 'conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : '';
$busca  = isset($_GET['busca'])  ? $_GET['busca']  : '';

$sql = "SELECT id, titulo, descricao, concluida, data_criacao
        FROM tarefas
        WHERE usuario_id = $usuario_id";

if ($status !== '' && ($status == '0' || $status == '1')) {
    $sql .= " AND concluida = " . (int)$status;
}

if ($busca !== '') {
    $buscaEsc = $conn->real_escape_string($busca);
    $sql .= " AND descricao LIKE '%$buscaEsc%'";
}

$sql .= " ORDER BY data_criacao DESC";

$res = $conn->query($sql);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Todas as tarefas</h1>

<form class="row mb-4" method="get">
    <div class="col-md-4 mb-2">
        <input type="text" name="busca" class="form-control" placeholder="Buscar na descrição" value="<?php echo htmlspecialchars($busca); ?>">
    </div>
    <div class="col-md-3 mb-2">
        <select name="status" class="form-select">
            <option value="">Todos os status</option>
            <option value="0" <?php if ($status === '0') echo 'selected'; ?>>Pendentes</option>
            <option value="1" <?php if ($status === '1') echo 'selected'; ?>>Concluídas</option>
        </select>
    </div>
    <div class="col-md-3 mb-2">
        <button class="btn btn-primary" type="submit">Filtrar</button>
        <a class="btn btn-secondary" href="tarefas.php">Limpar</a>
    </div>
</form>

<a class="btn btn-success mb-3" href="nova.php">+ Nova tarefa</a>

<?php if ($res->num_rows > 0): ?>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descrição</th>
                <th>Status</th>
                <th>Data de criação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($t = $res->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($t['titulo']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($t['descricao'])); ?></td>
                <td><?php echo $t['concluida'] ? 'Concluída' : 'Pendente'; ?></td>
                <td><?php echo $t['data_criacao']; ?></td>
                <td>
                    <?php if (!$t['concluida']): ?>
                        <a class="btn btn-sm btn-success" href="concluir.php?id=<?php echo $t['id']; ?>">Concluir</a>
                    <?php endif; ?>
                    <a class="btn btn-sm btn-primary" href="editar.php?id=<?php echo $t['id']; ?>">Editar</a>
                    <a class="btn btn-sm btn-danger" href="remover.php?id=<?php echo $t['id']; ?>" onclick="return confirm('Remover esta tarefa?');">Remover</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nenhuma tarefa encontrada.</p>
<?php endif; ?>

<?php
include 'includes/footer.php';
$conn->close();
?>
