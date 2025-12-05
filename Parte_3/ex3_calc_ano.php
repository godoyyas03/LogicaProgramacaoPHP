<?php

$g1 = '0';
$g2 = '0';
$g3 = '0';
$g4 = '0';
$g5 = '0';
$g6 = '0';
$g7 = '0';
$g8 = '0';
$g9 = '0';
$g10 = '0';
$g11 = '0';
$g12 = '0';

$p1 = '0';
$p2 = '0';
$p3 = '0';
$p4 = '0';
$p5 = '0';
$p6 = '0';
$p7 = '0';
$p8 = '0';
$p9 = '0';
$p10 = '0';
$p11 = '0';
$p12 = '0';

$lm1 = '0';
$lm2 = '0';
$lm3 = '0';
$lm4 = '0';
$lm5 = '0';
$lm6 = '0';
$lm7 = '0';
$lm8 = '0';
$lm9 = '0';
$lm10 = '0';
$lm11 = '0';
$lm12 = '0';


$calcular_g = '';
$calcular_p = '';
$calcular_l = '';


if (isset($_POST['bnt_calcular'])) {
    $g1 = $_POST['g1'];
    $g2 = $_POST['g2'];
    $g3 = $_POST['g3'];
    $g4 = $_POST['g4'];
    $g5 = $_POST['g5'];
    $g6 = $_POST['g6'];
    $g7 = $_POST['g7'];
    $g8 = $_POST['g8'];
    $g9 = $_POST['g9'];
    $g10 = $_POST['g10'];
    $g11 = $_POST['g11'];
    $g12 = $_POST['g12'];

    $p1 = $_POST['p1'];
    $p2 = $_POST['p2'];
    $p3 = $_POST['p3'];
    $p4 = $_POST['p4'];
    $p5 = $_POST['p5'];
    $p6 = $_POST['p6'];
    $p7 = $_POST['p7'];
    $p8 = $_POST['p8'];
    $p9 = $_POST['p9'];
    $p10 = $_POST['p10'];
    $p11 = $_POST['p11'];
    $p12 = $_POST['p12'];

    $calcular_g = $g1 + $g2 + $g3 + $g4 + $g5 + $g6 + $g7 + $g8 + $g9 + $g10 + $g11 + $g12;
    $calcular_p = $p1 + $p2 + $p3 + $p4 + $p5 + $p6 + $p7 + $p8 + $p9 + $p10 + $p11 + $p12;
    $calcular_l = $calcular_g - $calcular_p;

    $lm1 = $g1 - $p1;
    $lm2 = $g2 - $p2;
    $lm3 = $g3 - $p3;
    $lm4 = $g4 - $p4;
    $lm5 = $g5 - $p5;
    $lm6 = $g6 - $p6;
    $lm7 = $g7 - $p7;
    $lm8 = $g8 - $p8;
    $lm9 = $g9 - $p9;
    $lm10 = $g10 - $p10;
    $lm11 = $g11 - $p11;
    $lm12 = $g12 - $p12;
}


?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="ex3_calc_ano.css" rel="stylesheet">
    <title>Ex3_calc_ano.php</title>
</head>

<body>
    <form action="ex3_calc_ano.php" method="post">
        <h2>Ganho, Perca e Lucro dos meses:</h2>
        <div class="d1">


            <p>
                <label>
                    <h4>Janeiro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g1" value="<?= $g1 ?>">
                <label>Perca:</label>
                <input type="number" name="p1" value="<?= $p1 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm1 ?>">
            </p>
            <p>
                <label>
                    <h4>Fevereiro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g2" value="<?= $g2 ?>">
                <label>Perca:</label>
                <input type="number" name="p2" value="<?= $p2 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm2 ?>">
            </p>
            <p>
                <label>
                    <h4>Março:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g3" value="<?= $g3 ?>">
                <label>Perca:</label>
                <input type="number" name="p3" value="<?= $p3 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm3 ?>">
            </p>
            <p>
                <label>
                    <h4>Abril:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g4" value="<?= $g4 ?>">
                <label>Perca:</label>
                <input type="number" name="p4" value="<?= $p4 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm4 ?>">
            </p>
            <p>
                <label>
                    <h4>Maio:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g5" value="<?= $g5 ?>">
                <label>Perca:</label>
                <input type="number" name="p5" value="<?= $p5 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm5 ?>">
            </p>
            <p>
                <label>
                    <h4>Junho:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g6" value="<?= $g6 ?>">
                <label>Perca:</label>
                <input type="number" name="p6" value="<?= $p6 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm6 ?>">
            </p>


            <p>
                <label>
                    <h4>Julho:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g7" value="<?= $g7 ?>">
                <label>Perca:</label>
                <input type="number" name="p7" value="<?= $p7 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm7 ?>">
            </p>
            <p>
                <label>
                    <h4>Agosto:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g8" value="<?= $g8 ?>">
                <label>Perca:</label>
                <input type="number" name="p8" value="<?= $p8 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm8 ?>">
            </p>
            <p>
                <label>
                    <h4>Setembro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g9" value="<?= $g9 ?>">
                <label>Perca:</label>
                <input type="number" name="p9" value="<?= $p9 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm9 ?>">
            </p>
            <p>
                <label>
                    <h4>Outubro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g10" value="<?= $g10 ?>">
                <label>Perca:</label>
                <input type="number" name="p10" value="<?= $p10 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm10 ?>">
            </p>
            <p>
                <label>
                    <h4>Novembro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g11" value="<?= $g11 ?>">
                <label>Perca:</label>
                <input type="number" name="p11" value="<?= $p11 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm11 ?>">
            </p>
            <p>
                <label>
                    <h4>Dezembro:</h4>
                </label>

                <label>Ganho:</label>
                <input type="number" name="g12" value="<?= $g12 ?>">
                <label>Perca:</label>
                <input type="number" name="p12" value="<?= $p12 ?>">
                <label>Lucro:</label>
                <input disabled value="R$<?= $lm12 ?>">
            </p>
        </div>

        <button name="bnt_calcular">Calcular</button>
        <hr>
    </form>
    <h3>Total:</h3>
    <span>Ganho do ano:</span>
    <input disabled value=" R$<?= $calcular_g ?>">

    <span>Perca do ano:</span>
    <input disabled value=" R$<?= $calcular_p ?>">

    <span>Lucro do ano:</span>
    <input disabled value=" R$ <?= $calcular_l ?>">

</body>

</html>