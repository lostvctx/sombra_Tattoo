<?php
require_once 'includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = limparDados($_POST['nome']);
    $email = limparDados($_POST['email']);
    $senha = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];

    // 1️⃣ compara senha em TEXTO PURO
    if ($senha !== $confirma_senha) {
        $erro = 'As senhas não coincidem!';
    } else {

        // 2️⃣ verifica se email já existe
        $stmt = $pdo->prepare("
            SELECT idUsuario
            FROM usuario
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erro = 'Este email já está cadastrado!';
        } else {

            // 3️⃣ gera hash UMA VEZ
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            // 4️⃣ insere no banco
            $stmt = $pdo->prepare("
                INSERT INTO usuario (nome, email, login, senha, nivel)
                VALUES (?, ?, ?, ?, 'CLIENTE')
            ");

            $stmt->execute([
                $nome,
                $email,
                $email, // login simples = email
                $senhaHash
            ]);

            $_SESSION['usuario_id']   = $pdo->lastInsertId();
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_nivel'] = 'CLIENTE';

            header('Location: area-cliente.php');
            exit;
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
            <div class="alert alert-error">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="nome">Nome completo</label>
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
                <label for="confirma_senha">Confirmar senha</label>
                <input type="password" id="confirma_senha" name="confirma_senha" required class="form-input">
            </div>

            <button type="submit" class="btn-submit">Criar conta</button>
        </form>

        <div class="auth-footer">
            <p>
                Já tem conta?
                <a href="login.php" class="link-red">Faça login</a>
            </p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
