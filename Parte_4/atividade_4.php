<?php
$salario = '';
$aumento = '';
$nv_salario = '';
$resultado = '';
$nivel = '';

if (isset($_POST['bnt'])){
    $salario = $_POST['salario'];
    $aumento = $_POST['aumento'];
    
    $resultado = ($salario / 100)* $aumento;
    $nv_salario = $salario + $resultado;

    if($resultado <= 0){
        $nivel = "Não houve aumento";
    } elseif($resultado > 400){
        $nivel = "Nível 5";
    } elseif($resultado < 400 && $resultado > 300){  
        $nivel = "Nível 4";
    } elseif($resultado < 300 && $resultado > 200){
        $nivel = "Nível 3";
    }
    elseif($resultado < 200 && $resultado > 100){
        $nivel = "Nível 2";
    }
    elseif($resultado < 100){
        $nivel = "Nível 1";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>atividade_4.php</title>
</head>
<body>
    <form action="atividade_4.php" method="post">
        <label>Salário:</label>
        <input type="number" name="salario" value="<?=$salario?>">
        <br>
        <label>Aumento:</label>
        <input type="number" name="aumento" value="<?=$aumento?>">
        <br>
        <button name="bnt"> Calcular</button>
        <hr>
    </form>
    <span>Valor do aumento:</span>
    <input disabled value="R$<?=$resultado?>">
    <br>
    <span>Nível do aumento:</span>
    <input disabled value="<?=$nivel?>">
    <br>
    <span>Salário final:</span>
    <input disabled value="R$<?=$nv_salario?>">
</body>
</html>