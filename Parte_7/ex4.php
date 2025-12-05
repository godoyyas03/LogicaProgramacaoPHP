<?php
require_once 'function.php';

if (isset($_POST['bnt'])) {
    $m1 = trim($_POST['m1']);
    $m2 = trim($_POST['m2']);
    $m3 = trim($_POST['m3']);
    $m4 = trim($_POST['m4']);
    $m5 = trim($_POST['m5']);
    $m6 = trim($_POST['m6']);
    $m7 = trim($_POST['m7']);
    $m8 = trim($_POST['m8']);
    $m9 = trim($_POST['m9']);
    $m10 = trim($_POST['m10']);
    $m11 = trim($_POST['m11']);
    $m12 = trim($_POST['m12']);

    if(GanhoAno($m1, $m2, $m3, $m4, $m5, $m6, $m7, $m8, $m9, $m10, $m11, $m12) == 0){
        echo "Preencha TODOS os campos obrigatórios.";
    }else{
        $calcular = GanhoAno($m1, $m2, $m3, $m4, $m5, $m6, $m7, $m8, $m9, $m10, $m11, $m12);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_4</title>
</head>

<body>
    <br>
    <span><strong>Ganho dos meses:</strong></span>

    <form action="ex4.php" method="post">
        <br>
        <label>Janeiro:</label>
        <input name="m1" value="<?= isset($m1) ? $m1 : '' ?>">
        <br>
        <br>
        <label>Fevereiro:</label>
        <input name="m2" value="<?= isset($m2) ? $m2 : '' ?>">
        <br>
        <br>
        <label>Março:</label>
        <input name="m3" value="<?= isset($m3) ? $m3 : '' ?>">
        <br>
        <br>
        <label>Abril:</label>
        <input name="m4" value="<?= isset($m4) ? $m4 : '' ?>">
        <br>
        <br>
        <label>Maio:</label>
        <input name="m5" value="<?= isset($m5) ? $m5 : '' ?>">
        <br>
        <br>
        <label>Junho:</label>
        <input name="m6" value="<?= isset($m6) ? $m6 : '' ?>">
        <br>
        <br>
        <label>Julho:</label>
        <input name="m7" value="<?= isset($m7) ? $m7 : '' ?>">
        <br>
        <br>
        <label>Agosto:</label>
        <input name="m8" value="<?= isset($m8) ? $m8 : '' ?>">
        <br>
        <br>
        <label>Setembro:</label>
        <input name="m9" value="<?= isset($m9) ? $m9 : '' ?>">
        <br>
        <br>
        <label>Outubro:</label>
        <input name="m10" value="<?= isset($m10) ? $m10 : '' ?>">
        <br>
        <br>
        <label>Novembro:</label>
        <input name="m11" value="<?= isset($m11) ? $m11 : '' ?>">
        <br>
        <br>
        <label>Dezembro:</label>
        <input name="m12" value="<?= isset($m12) ? $m12 : '' ?>">
        <br>
        <br>
        <button name="bnt">Calcular</button>
    </form>
    <span><strong>Resultado final:</strong></span>
    <input disabled value="R$<?= isset($calcular) ? $calcular : '' ?>">

    </form>
</body>

</html>