<?php

require_once 'includes/config.php';


$erro = '';

$sucesso = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = limparDados($_POST['nome']);

    $email = limparDados($_POST['email']);

    $senha = $_POST['senha'];

    $confirma_senha = $_POST['confirma_senha'];


    if ($senha !== $confirma_senha) {

        $erro = 'As senhas não coincidem!';

    } else {

        // Verificar se email já existe

        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");

        $stmt->execute([$email]);


        if ($stmt->fetch()) {

            $erro = 'Este email já está cadastrado!';

        } else {

            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);


            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");


            if ($stmt->execute([$nome, $email, $senha_hash])) {

                $_SESSION['usuario_id'] = $pdo->lastInsertId();

                $_SESSION['usuario_nome'] = $nome;

                header('Location: area-cliente.php');

                exit;

            } else {

                $erro = 'Erro ao cadastrar. Tente novamente.';

            }

        }

    }

}


require_once 'includes/header.php';

?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">✍️</div>
            <h2 class="auth-title">Criar Conta</h2>
            <p class="auth-subtitle">Junte-se a nós e agende sua tatuagem</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" required class="form-input">
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required class="form-input">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required class="form-input">
            </div>

            <div class="form-group">
                <label for="confirma_senha">Confirmar Senha</label>
                <input type="password" id="confirma_senha" name="confirma_senha" required class="form-input">
            </div>

            <button type="submit" class="btn-submit">Criar Conta</button>
        </form>

        <div class="auth-footer">
            <p>Já tem uma conta? <a href="login.php" class="link-red">Faça login</a></p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>