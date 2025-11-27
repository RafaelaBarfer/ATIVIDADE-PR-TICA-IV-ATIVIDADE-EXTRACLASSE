<?php
require 'conexao.php';

// Se já estiver logado, manda pro index
if (!empty($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT id, nome, senha FROM usuarios WHERE email = '$email'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();

        if (password_verify($senha, $user['senha'])) {

            $_SESSION['usuario_id']   = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];

            header("Location: index.php");
            exit;
        } else {
            $mensagem = "Senha incorreta.";
        }
    } else {
        $mensagem = "Usuário não encontrado.";
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<h1 class="mb-4">Login</h1>

<?php if ($mensagem): ?>
    <div class="alert alert-info"><?php echo htmlspecialchars($mensagem); ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Entrar</button>
</form>

<?php
include 'includes/footer.php';
$conn->close();
?>
