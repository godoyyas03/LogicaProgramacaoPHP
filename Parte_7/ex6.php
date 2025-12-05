<?php
require_once 'function.php';

if (isset($_POST['bnt'])) {
    $n1 = trim($_POST['n1']);
    $n2 = trim($_POST['n2']);
    $n3 = trim($_POST['n3']);
    $n4 = trim($_POST['n4']);
    $n5 = trim($_POST['n5']);
    $n6 = trim($_POST['n6']);
    $n7 = trim($_POST['n7']);
    $n8 = trim($_POST['n8']);
    $n9 = trim($_POST['n9']);
    $n10 = trim($_POST['n10']);

    if(Divisao10($n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8, $n9, $n10)== 0){
        echo "Preencha TODOS os campos obrigatórios.";
    }else{
        $resultado = Divisao10($n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8, $n9, $n10);
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_6</title>
</head>

<body>
    <br>
    <span><strong>DIGITE 10 NÚMEROS:</strong></span>
    <form action="ex6.php" method="post">
        <label>Número 1:</label>
        <input name="n1" value="<?= isset($n1) ? $n1 : '' ?>">
        <br>
        <br>
        <label>Número 2:</label>
        <input name="n2" value="<?= isset($n2) ? $n2 : '' ?>">
        <br>
        <br>
        <label>Número 3:</label>
        <input name="n3" value="<?= isset($n3) ? $n3 : '' ?>">
        <br>
        <br>
        <label>Número 4:</label>
        <input name="n4" value="<?= isset($n4) ? $n4 : '' ?>">
        <br>
        <br>
        <label>Número 5:</label>
        <input name="n5" value="<?= isset($n5) ? $n5 : '' ?>">
        <br>
        <br>
        <label>Número 6:</label>
        <input name="n6" value="<?= isset($n6) ? $n6 : '' ?>">
        <br>
        <br>
        <label>Número 7:</label>
        <input name="n7" value="<?= isset($n7) ? $n7 : '' ?>">
        <br>
        <br>
        <label>Número 8:</label>
        <input name="n8" value="<?= isset($n8) ? $n8 : '' ?>">
        <br>
        <br>
        <label>Número 9:</label>
        <input name="n9" value="<?= isset($n9) ? $n9 : '' ?>">
        <br>
        <br>
        <label>Número 10:</label>
        <input name="n10" value="<?= isset($n10) ? $n10 : '' ?>">
        <br>
        <br>
        <button name="bnt">CALCULAR</button>
        <input disabled value="<?= isset($resultado) ? $resultado : '' ?>">
    </form>
</body>

</html>