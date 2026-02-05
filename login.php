<?php

require_once 'includes/config.php';


$erro = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = limparDados($_POST['email']);

    $senha = $_POST['senha'];


    $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");

    $stmt->execute([$email]);

    $usuario = $stmt->fetch();


    if ($usuario && password_verify($senha, $usuario['senha'])) {

        $_SESSION['usuario_id'] = $usuario['id'];

        $_SESSION['usuario_nome'] = $usuario['nome'];

        header('Location: area-cliente.php');

        exit;

    } else {

        $erro = 'Email ou senha incorretos!';

    }

}


require_once 'includes/header.php';

?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">🔐</div>
            <h2 class="auth-title">Bem-vindo de volta</h2>
            <p class="auth-subtitle">Acesse sua conta para continuar</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required class="form-input">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required class="form-input">
            </div>

            <button type="submit" class="btn-submit">Entrar</button>
        </form>

        <div class="auth-footer">
            <p>Ainda não tem conta? <a href="cadastro.php" class="link-red">Cadastre-se</a></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>