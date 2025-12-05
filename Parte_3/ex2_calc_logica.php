<?php
$num1 = '';
$num2 = '';
$num3 = '';
$num4 = '';
$num5 = '';
$calcular = '';

if (isset($_POST['btn_calcular'])){
    $num1 = trim($_POST['n1']);
    $num2 = trim($_POST['n2']);
    $num3 = trim($_POST['n3']);
    $num4 = trim($_POST['n4']);
    $num5 = trim($_POST['n5']);
    $calcular = ($num1 + $num2 + $num3) / ($num4 * $num5);

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex2_calc_ano.php</title>
</head>

<body>
    <form method="post" action="ex2_calc_logica.php">
        <label>Número 1:</label>
        <input type="number" name="n1" value="<?= $num1 ?>">
        <br>
        <label>Número 2:</label>
        <input type="number" name="n2" value="<?= $num2 ?>">
        <br>
        <label>Número 3:</label>
        <input type="number" name="n3" value="<?= $num3 ?>">
        <br>
        <label>Número 4:</label>
        <input type="number" name="n4" value="<?= $num4 ?>">
        <br>
        <label>Número 5:</label>
        <input type="number" name="n5" value="<?= $num5 ?>">
        <br>
        <button name="btn_calcular">Calcular</button>
        </form>
        <span>Valor total:</span>
        <input disabled value="<?= $calcular ?>">
    
</body>

</html>