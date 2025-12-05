<?php
require_once 'function.php';

if(isset($_POST['bnt'])){
    $v1 = trim($_POST['v1']);
    $v2 = trim($_POST['v2']);
    $v3 = trim($_POST['v3']);
    $v4 = trim($_POST['v4']);
    $v5 = trim($_POST['v5']);

    if(SomarNumeros($v1, $v2, $v3, $v4, $v5) == 0){
        echo "Preencha TODOS os campos obrigatórios.";
    }else{
        $resultado = SomarNumeros($v1, $v2, $v3, $v4, $v5);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_3</title>
</head>

<body>
    <br>
    <span><strong>Digite 5 Números:</strong></span>
    <form action="ex3.php" method="post">
        <label>1 valor:</label>
        <input name="v1" value="<?= isset($v1) ? $v1 : '' ?>">
        <br><br>
        <label>2 valor:</label>
        <input name="v2" value="<?= isset($v2) ? $v2 : '' ?>">
        <br><br>
        <label>3 valor:</label>
        <input name="v3" value="<?= isset($v3) ? $v3 : '' ?>">
        <br><br>
        <label>4 valor:</label>
        <input name="v4" value="<?= isset($v4) ? $v4 : '' ?>">
        <br><br>
        <label>5 valor:</label>
        <input name="v5" value="<?= isset($v5) ? $v5 : '' ?>">
        <button name="bnt">CALCULAR</button>
    </form>
    <br>
    <span>Resultado:</span>
    <input disabled value="<?= isset($resultado) ? $resultado : '' ?>">
</body>

</html>