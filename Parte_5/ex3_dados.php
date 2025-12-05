<?php
if(isset($_GET['bnt'])){
    $um = trim($_GET['um']);
    $dois = trim($_GET['dois']);
    $tres = trim($_GET['tres']);
    $quatro = trim($_GET['quatro']);
    $cinco = trim($_GET['cinco']);

    if($um == '' || $dois == '' || $tres == '' || $quatro == '' ||$cinco == ''){
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    }else{
        header("location: ex3_resultado.php?valor1=$um&valor2=$dois&valor3=$tres&valor4=$quatro&valor5=$cinco");
        exit;
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados</title>
</head>
<body>
    <form action="ex3_dados.php" method="$_GET">
        <label>Número 1:</label>
        <input type="text" name="um" value="<?= isset($um) ? $um : '' ?>">
        <br>
        <label>Número 2:</label>
        <input type="text" name="dois" value="<?= isset($dois) ? $dois : '' ?>">
        <br>
        <label>Número 3:</label>
        <input type="text" name="tres" value="<?= isset($tres) ? $tres : '' ?>">
        <br>
        <label>Número 4:</label>
        <input type="text" name="quatro" value="<?= isset($quatro) ? $quatro : '' ?>">
        <br>
        <label>Número 5:</label>
        <input type="text" name="cinco" value="<?= isset($cinco) ? $cinco : '' ?>">
        <button name="bnt">CALCULAR</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>
</body>
</html>