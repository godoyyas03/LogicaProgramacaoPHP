<?php

$num1 = '';
$num2 = '';
$soma = '';

$num3 = '';
$num4 = '';
$subtrair = '';

$num5 = '';
$num6 = '';
$divisao = '';

$num7 = '';
$num8 = '';
$multiplicar = '';

if (isset($_POST['btn_somar'])) {

    $num1 = $_POST['n1'];
    $num2 = $_POST['n2'];
    $soma = $num1 + $num2;
} else if (isset($_POST['btn_subtrair'])) {

    $num3 = $_POST['n3'];
    $num4 = $_POST['n4'];
    $subtrair = $num3 - $num4;
} else if (isset($_POST['btn_dividir'])) {

    $num5 = $_POST['n5'];
    $num6 = $_POST['n6'];
    $divisao = $num5 / $num6;
} else if (isset($_POST['btn_multiplicar'])) {

    $num7 = $_POST['n7'];
    $num8 = $_POST['n8'];
    $multiplicar = $num7 * $num8;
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
    <form method="post" action="calculadora.php">
        <label>Número 1</label>
        <input type="number" name="n1" value="<?php echo $num1 ?>">

        <label>Número 2</label>
        <input type="number" name="n2" value="<?= $num2 ?>">

        <button name="btn_somar">Somar</button>
        <input disabled value="<?= $soma ?>">
    </form>

    <form method="post" action="calculadora.php">
        <label>Número 1</label>
        <input type="text" name="n3" value="<?php echo $num3 ?>">

        <label>Número 2</label>
        <input type="text" name="n4" value="<?= $num4 ?>">

        <button name="btn_subtrair">Subtrair</button>
        <input disabled value="<?= $subtrair ?>">
    </form>

    <form method="post" action="calculadora.php">
        <label>Número 1</label>
        <input type="text" name="n5" value="<?php echo $num5 ?>">

        <label>Número 2</label>
        <input type="text" name="n6" value="<?= $num6 ?>">

        <button name="btn_dividir">Dividir</button>
        <input disabled value="<?= $divisao ?>">
    </form>

    <form method="post" action="calculadora.php">
        <label>Número 1</label>
        <input type="text" name="n7" value="<?php echo $num7 ?>">

        <label>Número 2</label>
        <input type="text" name="n8" value="<?= $num8 ?>">

        <button name="btn_multiplicar">Multiplicar</button>
        <input disabled value="<?= $multiplicar ?>">
    </form>



</body>

</html>