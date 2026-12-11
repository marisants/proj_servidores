<?php
$usuario = "root";
$senha = "Gudug@2008";
$host = "localhost";
$banco = "projeto_php_mysql";
$usuario = "root";
$senha = ""; // Se o seu MySQL tiver senha (como no Mac/MAMP), coloque-a aqui

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    // Ativa o modo de erros para ajudar no desenvolvimento
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>
