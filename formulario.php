<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de veículo</title>
</head>
<body>
    <h1>Cadastre seu veículo:</h1>
    <form action="inserir.php" method="POST">

    <label for="placa">Placa:</label><br>
    <input type="text" name="placa" id="idplaca"><br>

    <label for="modelo">Modelo:</label>
    <input type="text" name="modelo" id="idmodelo">

    <label for="ano">Ano:</laber>
    <input type="number" name="ano" id="idano">

    <input type="submit" value="Cadastrar">
    >
    </form>
</body>
</html>