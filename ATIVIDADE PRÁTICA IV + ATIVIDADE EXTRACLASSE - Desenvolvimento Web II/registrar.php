<?php
require 'conexao.php';

// Se já estiver logado, manda pro index
if (!empty($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES ('$nome', '$email', '$hash')";

    if ($conn->query($sql)) {
        $mensagem = "Usuário registrado com sucesso! Você já pode fazer login.";
    } else {
        $mensagem = "Erro ao registrar: " . $conn->error;
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Registrar</h1>

<?php if ($mensagem): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($mensagem); ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Registrar</button>
</form>

<?php
include 'includes/footer.php';
$conn->close();
?>
