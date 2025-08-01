<?php

include("conexao.php");

$placa = $_POST['placa'];
$modelo = $_POST['modelo'];
$ano = $_POST['ano'];

$pgsql = "INSERT INTO carros (placa, modelo, ano) VALUES (?,?,?)";

$stmt = $pdo->prepare($pgsql);
$stmt->execute([$placa,$modelo,$ano]);

if($stmt->execute()){
    echo "Conexão realizada!";
}

?>