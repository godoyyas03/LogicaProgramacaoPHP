<?php
if (isset($_POST['bnt'])) {
    $f1 = trim($_POST['f1']);
    $f2 = trim($_POST['f2']);
    $f3 = trim($_POST['f3']);
    $f4 = trim($_POST['f4']);
    $f5 = trim($_POST['f5']);

    

    if ($f1 == '' || $f2 == '' || $f3 == ''|| $f4 == ''|| $f5 == '') {
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    } else {
         $frutas= array();
        $frutas = array($f1,$f2,$f3,$f4,$f5);
        for($i=0;$i<5;$i++){
            echo 'FRUTA GUARDADA NA POSIÇÃO ' . $i . ' É: ' . $frutas[$i] . '.<br>';
        }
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
    <form action="ex2.php" method="POST">
        <p>Digite o nome de 5 frutas:</p>
        <label>Fruta 1:</label>
        <input name="f1" value="<?= isset($f1) ? $f1 : '' ?>">
        <br>
        <label>Fruta 2:</label>
        <input name="f2" value="<?= isset($f2) ? $f2 : '' ?>">
        <br>
        <label>Fruta 3:</label>
        <input name="f3" value="<?= isset($f3) ? $f3 : '' ?>">
        <br>
        <label>Fruta 4:</label>
        <input name="f4" value="<?= isset($f4) ? $f4 : '' ?>">
        <br>
        <label>Fruta 5:</label>
        <input name="f5" value="<?= isset($f5) ? $f5 : '' ?>">
        <button name="bnt">CONFIRMAR</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>

</body>

</html>