<?php

$host = "localhost";
$dbname = "desafio";
$user = "wallace";
$pass = "wallace";

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname;", $user, $pass);


    // ativar o modo de erros
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $chamado = $connection->query("SELECT * FROM chamado")->fetchAll();

    $usuarios = $connection->query("SELECT * FROM usuarios")->fetchAll();

} catch (PDOException $e) {
    // erro na conexão
    $error = $e->getMessage();

    echo "Erro: $error";
}

?>