<?php
if(isset($_GET['btn'])){
    $nome = trim($_GET['nome']);
    $peso = trim($_GET['peso']);
    $altura = trim($_GET['altura']);

    if($nome == '' || $peso == '' || $altura == ''){
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    }else{
        header("location: ex1_mostrardadosimc.php?pessoa=$nome&valor1=$peso&valor2=$altura");
        exit;
    }
}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InicialIMC</title>
</head>
<body>
    <form action="ex1_pegardadosimc.php" method="get">
        <label>Nome</label>
        <input type="text" name="nome" value="<?= isset($nome) ? $nome : '' ?>">
        <br>
        <label>Peso</label>
        <input type="text" name="peso" value="<?= isset($peso) ? $peso : '' ?>">
        <br>
        <label>Atura</label>
        <input type="text" name="altura" value="<?= isset($altura) ? $altura : '' ?>">
        <br>
        <button name="btn">CALCULAR</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>
</body>
</html>
