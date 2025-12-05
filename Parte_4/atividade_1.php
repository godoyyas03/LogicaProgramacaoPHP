<?php
$c1 = '';
$c2 = '';
$c3 = '';
$c4 = '';
$c5 = '';
$resultado = '';

if (isset($_POST['butao'])) {
    $c1 = trim($_POST['c1']);
    $c2 = trim($_POST['c2']);
    $c3 = trim($_POST['c3']);
    $c4 = trim($_POST['c4']);
    $c5 = trim($_POST['c5']);

    if ($c1 == '' || $c2 == '' || $c3 == '' || $c4 == '' || $c5 == '') {
        echo 'Preencher TODOS os campos obrigatórios!!';
    } else {
        $resultado = (($c1 + $c2) * 2) + $c3 + $c4 + $c5;


        if ($resultado < 100) {
            echo 'O valor do resultado é MENOR que 100.';
        } elseif ($resultado > 100) {
            echo 'O valor do resultado é MAIOR que 100.';
        } else {
            echo 'O valor do resultado é IGUAL a 100.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade_1.php</title>
</head>

<body>
    <form action="atividade_1.php" method="post">
        <label>Campo 1:</label>
        <input type="number" name="c1" value="<?= $c1 ?>">
        <br>
        <label>Campo 2:</label>
        <input type="number" name="c2" value="<?= $c2 ?>">
        <br>
        <label>Campo 3:</label>
        <input type="number" name="c3" value="<?= $c3 ?>">
        <br>
        <label>Campo 4:</label>
        <input type="number" name="c4" value="<?= $c4 ?>">
        <br>
        <label>Campo 5:</label>
        <input type="number" name="c5" value="<?= $c5 ?>">
        <br>
        <button name="butao"> CALCULAR</button>
    </form>
    <span>Resultado final:</span>
    <input disabled value="<?=$resultado?>">
</body>

</html>