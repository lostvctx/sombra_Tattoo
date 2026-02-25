<?php
require_once 'includes/config.php';
verificarLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario_id = $_SESSION['usuario_id'];

    $tipo = limparDados($_POST['tipo'] ?? '');
    $data = limparDados($_POST['data_agendamento'] ?? '');
    $hora = limparDados($_POST['hora_agendamento'] ?? '');

    $tipo_tatuagem = limparDados($_POST['tipo_tatuagem'] ?? null);
    $primeira_tatuagem = limparDados($_POST['primeira_tatuagem'] ?? null);
    $parte_corpo = limparDados($_POST['parte_corpo'] ?? null);
    $tamanho = limparDados($_POST['tamanho'] ?? null);
    $descricao = limparDados($_POST['descricao'] ?? null);

    try {

        $stmt = $pdo->prepare("
            INSERT INTO agendamentos 
            (usuario_id, tipo, tipo_tatuagem, primeira_tatuagem, parte_corpo, tamanho, descricao, data_agendamento, hora_agendamento) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $usuario_id,
            $tipo,
            $tipo_tatuagem,
            $primeira_tatuagem,
            $parte_corpo,
            $tamanho,
            $descricao,
            $data,
            $hora
        ]);

        $_SESSION['mensagem'] = "Agendamento solicitado com sucesso!";
        $_SESSION['tipo_mensagem'] = "sucesso";

        header("Location: area_cliente.php");
        exit;

    } catch (PDOException $e) {
        die("Erro ao salvar: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Sessão</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Agendar Sessão</h2>

<form action="agendar.php" method="POST">

    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="Orçamento">Orçamento</option>
        <option value="Tatuagem">Tatuagem</option>
    </select>

    <br><br>

    <label>Data:</label>
    <input type="date" name="data_agendamento" required>

    <br><br>

    <label>Hora:</label>
    <input type="time" name="hora_agendamento" required>

    <br><br>

    <label>Descrição:</label>
    <textarea name="descricao"></textarea>

    <br><br>

    <button type="submit">Agendar</button>

</form>

</body>
</html>