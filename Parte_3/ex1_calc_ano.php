<?php

$num1 = '';
$num2 = '';
$num3 = '';
$num4 = '';
$num5 = '';
$num6 = '';
$num7 = '';
$num8 = '';
$num9 = '';
$num10 = '';
$num11 = '';
$num12 = '';
$calcular = '';

if (isset($_POST['bnt_calcular'])) {
    $num1 = trim($_POST['m1']);
    $num2 = trim($_POST['m2']);
    $num3 = trim($_POST['m3']);
    $num4 = trim($_POST['m4']);
    $num5 = trim($_POST['m5']);
    $num6 = trim($_POST['m6']);
    $num7 = trim($_POST['m7']);
    $num8 = trim($_POST['m8']);
    $num9 = trim($_POST['m9']);
    $num10 = trim($_POST['m10']);
    $num11 = trim($_POST['m11']);
    $num12 = trim($_POST['m12']);

    $calcular = $num1 + $num2 + $num3 + $num4 + $num5 + $num6 + $num7 + $num8 + $num9 + $num10 + $num11 + $num12;
}


?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex1_calc_ano.php</title>
</head>

<body>
    <form action="ex1_calc_ano.php" method="post">
        <label>Ganho dos meses:</label>
        <br>
        <label>Janeiro:</label>
        <input type="number" name="m1" value="<?= $num1 ?>">
        <br>
        <br>
        <label>Fevereiro:</label>
        <input type="number" name="m2" value="<?= $num2 ?>">
        <br>
        <br>
        <label>Março:</label>
        <input type="number" name="m3" value="<?= $num3 ?>">
        <br>
        <br>
        <label>Abril:</label>
        <input type="number" name="m4" value="<?= $num4 ?>">
        <br>
        <br>
        <label>Maio:</label>
        <input type="number" name="m5" value="<?= $num5 ?>">
        <br>
        <br>
        <label>Junho:</label>
        <input type="number" name="m6" value="<?= $num6 ?>">
        <br>
        <br>
        <label>Julho:</label>
        <input type="number" name="m7" value="<?= $num7 ?>">
        <br>
        <br>
        <label>Agosto:</label>
        <input type="number" name="m8" value="<?= $num8 ?>">
        <br>
        <br>
        <label>Setembro:</label>
        <input type="number" name="m9" value="<?= $num9 ?>">
        <br>
        <br>
        <label>Outubro:</label>
        <input type="number" name="m10" value="<?= $num10 ?>">
        <br>
        <br>
        <label>Novembro:</label>
        <input type="number" name="m11" value="<?= $num11 ?>">
        <br>
        <br>
        <label>Dezembro:</label>
        <input type="number" name="m12" value="<?= $num12 ?>">
        <br>
        <br>
        <button name="bnt_calcular">Calcular</button>
        </form>
        <span>Resultado final:</span>
        <input disabled value="<?= $calcular ?>">
    
</body>

</html>