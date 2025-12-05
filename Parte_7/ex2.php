<?php
require_once 'function.php';

if (isset($_POST['bnt'])){
    $salario = trim($_POST['salario']);
    $aumento = trim($_POST['aumento']);

    if(CalcularSalario($salario, $aumento) == 0){
        echo "Preencha TODOS os campos obrigatórios.";
    }else{
        $resultado = CalcularSalario($salario, $aumento);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_2</title>
</head>

<body>
    <form action="ex2.php" method="post">
        <label>Salário:</label>
        <input name="salario" value="<?= isset($salario) ? $salario : '' ?>">
        <br><br>
        <label>Aumento:</label>
        <input name="aumento" value="<?= isset($aumento) ? $aumento : '' ?>">
        <button name="bnt">CALCULAR</button>
    </form>
    <br>
    <span>Resultado Final:</span>
    <input disabled value="R$ <?= isset($resultado) ? number_format($resultado, 2, ',', '.') : '' ?>">
</body>
</html>