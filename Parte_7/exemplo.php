<?php
require_once 'function.php';

if(isset($_POST['bnt'])){
    $numero1 = trim($_POST['num1']);
    $numero2 = trim($_POST['num2']);

    if(SomarExemplo($numero1, $numero2)== 0){
        $msgerror = "Preencher todoos os campos obrigatórios!!";
    }else{
    $ret = SomarExemplo($numero1, $numero2);
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo</title>
</head>
<body>
    <form action="exemplo.php" method="POST">
        <label>Primeiro número</label>
        <input type="text" name="num1" placeholder="Digite aqui..." value="<?=isset($numero1) ? $numero1 : '' ?>">
        <br>
        <label>Segundo número</label>
        <input type="text" name="num2" placeholder="Digite aqui..." value="<?=isset($numero2) ? $numero2 : '' ?>">
        <br>
        <button name="bnt">SOMAR</button>
    </form>
    <span style="font-weight: bolder; color: red;"><?= isset($msgerror) ? $msgerror : '' ?></span>
    <br>
    <strong>Resultado Final:</strong><input disabled value="<?= isset($ret) ? $ret : '' ?>">
</body>
</html>