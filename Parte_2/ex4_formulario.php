<?php
if (isset($_POST['bnt'])) {
    $dia = $_POST['dia'];
    $mes = $_POST['mes'];
    $ano = $_POST['ano'];


        if($mes<=12){ 
            echo $dia . '/' . $mes . '/' . $ano . '.' . '<br>';
        } else{
            echo 'Londrina, ' . $dia . ' de ' . $mes . ' de ' . $ano . '.' ;
        }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="ex4_formulario.php" method="post">
        <label>Data de Hoje:</label>
        <input name="dia">
        <label>Mês Atual:</label>
        <input name="mes">
        <label>Ano Atual:</label>
        <input name="ano">
        <button name="bnt">ENVIAR</button>
    </form>
</body>

</html>