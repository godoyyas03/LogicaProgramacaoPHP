<?php
if(
    isset($_GET['valor1']) && $_GET['valor1'] != '' &&
    isset($_GET['valor2']) && $_GET['valor2'] != '' &&
    isset($_GET['valor3']) && $_GET['valor3'] != '' &&
    isset($_GET['valor4']) && $_GET['valor4'] != '' &&
    isset($_GET['valor5']) && $_GET['valor5'] != '' 
){
    $n1 = $_GET['valor1'];
    $n2 = $_GET['valor2'];
    $n3 = $_GET['valor3'];
    $n4 = $_GET['valor4'];
    $n5 = $_GET['valor5'];

    $soma = $n1 + $n2 + $n3 / ($n4 * $n5);
} else{
    header('location: ex3_dados.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <Strong>Resultado final:</Strong>
    <input disabled value="<?= isset($soma) ? $soma : ''?>">
</body>
</html>