<?php
if (
    isset($_GET['pessoa']) && $_GET['pessoa'] != '' &&
    isset($_GET['valor1']) && $_GET['valor1'] != '' &&
    isset($_GET['valor2']) && $_GET['valor2'] != ''
) {
    $pessoa = $_GET['pessoa'];
    $n1 = $_GET['valor1'];
    $n2 = $_GET['valor2'];

    $soma = $n1 + $n2;
} else {
    header('location: 1_pagina.php');
    exit;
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
    <label>Soma: <?= $soma?> </label>
</body>

</html>