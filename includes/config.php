<?php

session_start();


// Configurações do banco de dados

define('DB_HOST', 'localhost');

define('DB_USER', 'root');

define('DB_PASS', '');

define('DB_NAME', 'sombra_tatto');


// Conexão com o banco

try {

    $pdo = new PDO(

        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",

        DB_USER,

        DB_PASS,

        [

            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false

        ]

    );

} catch(PDOException $e) {

    die("Erro na conexão: " . $e->getMessage());

}


// Função para verificar se está logado

function verificarLogin() {

    if (!isset($_SESSION['usuario_id'])) {

        header('Location: login.php');

        exit;

    }

}


// Função para limpar dados

function limparDados($dados) {

    return htmlspecialchars(strip_tags(trim($dados)));

}

?>