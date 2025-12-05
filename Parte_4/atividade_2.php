

<?php
$v1 = '';
$v2 = '';
$v3 = '';
$resultado = '';

if (isset($_POST['bnt'])) {
    $v1 = $_POST['v1'];
    $v2 = $_POST['v2'];
    $v3 = $_POST['v3'];

    $resultado = $v2/2;

    if ($v1 == '' || $v2 == '' || $v3 == '') {
        echo 'Preencher TODOS os campos obrigatórios!!';
    } else {
    if ($v1 > $v2 && $v3 > $v2){
        echo 'O número ' . $resultado . ' NÃO está entre o número ' . $v1 . ' e ' . $v3 .'.';
    } elseif ( $v1 < $v2 && $v3 < $v2){
        echo 'O número ' . $resultado . ' NÃO está entre o número ' . $v1 . ' e ' . $v3 .'.';
    }
     else{
        echo 'O número ' . $resultado . ' está entre o número ' . $v1 . ' e ' . $v3 . '.';

    }
}}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade_2.php</title>
</head>

<body>
    <form action="atividade_2.php" method="post">
        <label>Valor 1:</label>
        <input type="number" name="v1" value="<?= $v1 ?>">
        <br>
        <label>Valor 2:</label>
        <input type="number" name="v2" value="<?= $v2 ?>">
        <br>
        <label>Valor 3:</label>
        <input type="number" name="v3" value="<?= $v3 ?>">
        <br>
        <button name="bnt">CALCULAR</button>
    </form>
</body>

</html>