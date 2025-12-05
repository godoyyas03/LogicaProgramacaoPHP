<?php
$tipotemp = '';
require_once 'ClasseDAO.php';

if(isset($_POST['bnt'])){
    $tipotemp = $_POST['tipotemp'];
    $temp = $_POST['temp'];

    $objDAO = new ClassDAO();
    $ret = $objDAO->Conversor($tipotemp, $temp);

    if($ret == 0){
        echo 'Preencher todos os campos obrigatórios!<hr>';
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
    <form action="atividade2.php" method="post">
        <label>Selecione uma unidade de medida (temperatura):</label>
        <select name="tipotemp">
            <option value=""></option>
            <option value="0" <?= $tipotemp == 0 ? 'selected' : '' ?>> Celsius para Fahrenheit </option>
            <option value="1" <?= $tipotemp == 1 ? 'selected' : '' ?>> Fahrenheit para Celsius </option>
        </select>
        <br><br>
        <label>Informe a Temperatura:</label>
        <input type="text" name="temp" value="<?= isset($temp) ? $temp : ''?>">
        <button name="bnt">CALCULAR</button>
    </form>
    <span>Resultado:</span>
    <input disabled value="<?= isset($ret) ? number_format($ret, 2, ',','.') : ''?>">
</body>

</html>