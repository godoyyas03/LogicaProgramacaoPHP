<?php

if(isset($_POST['bnt'])){
    $nome = trim($_POST['nome']);
    $num1 = trim($_POST['num1']);
    $num2 = trim($_POST['num2']);

    if($nome == '' || $num1 == '' || $num2 == ''){
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    }else{
        header("location:2_pagina.php?pessoa=$nome&valor1=$num1&valor2=$num2");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>
    <form action="1_pagina.php" method="POST">
        <label>Digite seu nome:</label>
        <input type="text" name="nome" value="<?= isset ($nome) ? $nome :''?>">
        <br>
        <label>Digite um número:</label>
        <input type="text" name="num1" value="<?= isset ($num1) ? $num1 :''?>">
        <br>
        <label>Digite um número:</label>
        <input type="text" name="num2" value="<?= isset ($num2) ? $num2 :''?>">
        <br>
        <button name="bnt">Enviar</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>
</body> 
</html>