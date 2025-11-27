<?php
require 'conexao.php';

// BLOQUEIA QUEM NÃO ESTÁ LOGADO
if (empty($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// agora $usuario_id vem da sessão

// Total pendentes
$sqlPend = "SELECT COUNT(*) AS total_pendentes 
            FROM tarefas 
            WHERE usuario_id = $usuario_id AND concluida = 0";
$resPend = $conn->query($sqlPend);
$rowPend = $resPend->fetch_assoc();
$totalPendentes = $rowPend['total_pendentes'] ?? 0;

// Total concluídas
$sqlConc = "SELECT COUNT(*) AS total_concluidas 
            FROM tarefas 
            WHERE usuario_id = $usuario_id AND concluida = 1";
$resConc = $conn->query($sqlConc);
$rowConc = $resConc->fetch_assoc();
$totalConcluidas = $rowConc['total_concluidas'] ?? 0;

// Lista de pendentes
$sqlLista = "SELECT id, titulo, descricao, data_criacao
             FROM tarefas
             WHERE usuario_id = $usuario_id AND concluida = 0
             ORDER BY data_criacao ASC";
$resLista = $conn->query($sqlLista);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Tarefas Pendentes</h5>
                <p class="card-text fs-2"><?php echo $totalPendentes; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Tarefas Concluídas</h5>
                <p class="card-text fs-2"><?php echo $totalConcluidas; ?></p>
            </div>
        </div>
    </div>
</div>

<h2 class="mb-3">Tarefas pendentes</h2>

<?php if ($resLista->num_rows > 0): ?>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descrição</th>
                <th>Data de criação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($t = $resLista->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($t['titulo']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($t['descricao'])); ?></td>
                <td><?php echo $t['data_criacao']; ?></td>
                <td>
                    <a class="btn btn-sm btn-success" href="concluir.php?id=<?php echo $t['id']; ?>">Concluir</a>
                    <a class="btn btn-sm btn-primary" href="editar.php?id=<?php echo $t['id']; ?>">Editar</a>
                    <a class="btn btn-sm btn-danger" href="remover.php?id=<?php echo $t['id']; ?>" onclick="return confirm('Remover esta tarefa?');">Remover</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Não há tarefas pendentes.</p>
<?php endif; ?>

<?php
include 'includes/footer.php';
$conn->close();
?>
