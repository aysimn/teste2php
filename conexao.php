<?php

$host = "localhost";
$db = "meubanco";
$user = "admin";
$pass = "1234";


try {
    $conexao = new PDO("pgsql:host=localhost;db=meubanco","admin","1234");
    echo "Conexão realizada!";
} catch (PDOException $e) {
    echo "Erro.";
}

?>