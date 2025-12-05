<?php
$peso = '';
$altura = '';
$resultado = '';

if (isset($_POST['bnt'])){
    $peso = str_replace(',' , '.' ,  $_POST['peso']);
    $altura = str_replace(',' , '.' , $_POST['altura']);

    $resultado = $peso / ($altura * $altura);

    if($resultado > 30){
        echo 'Muito Obeso';
    } elseif($resultado <= 30 && $resultado > 25){
        echo 'Obeso';
    }
    elseif($resultado <= 25 && $resultado > 20){
        echo 'Peso ideal';
    }
    elseif($resultado <= 20){
        echo 'Magro';
}
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade_5.php</title>
</head>
<body>
    <form action="atividade_5.php" method="post">
        <label>Peso</label>
        <Input type="text" name="peso" value="<?=$peso?>"></Input>
        <br>
        <label>Altura</label>
        <Input type="text" name="altura" value="<?=$altura?>"></Input>
        <br>
        <button name="bnt">Resultado</button>
        <input disabled value="<?= isset ($resultado) ? number_format($resultado,2) : '' ?>">
    </form>
</body>
</html>