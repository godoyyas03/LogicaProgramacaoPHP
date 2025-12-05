<?php
$combustivel = '';
require_once 'ClasseDAO.php';

if (isset($_POST['bnt'])) {
    $combustivel = $_POST['combustivel'];
    $quant = $_POST['quant'];

    $objDAO = new ClassDAO();
    $ret = $objDAO->CalcularCombustivel($combustivel, $quant);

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
    <form action="atividade1.php" method="post">
        <label>Selecione o combustível: </label>
        <select name="combustivel">
            <option value="">Selecione</option>
            <option value="0" <?= $combustivel == 0 ? 'selected' : '' ?>>Etanol</option>
            <option value="1" <?= $combustivel == 1 ? 'selected' : '' ?>>Gasolina</option>
        </select>
        <br><br>
        <label>Quantidade de Litros Total:</label>
        <input type="text" name="quant" value="<?= isset($quant) ? $quant : ''?>">
        
        <button name="bnt">CALCULAR TOTAL</button>
        <br>
        <span>VALOR TOTAL:</span>
        <input disabled value="R$<?= isset($ret) ? number_format($ret, 2,',','.') :''?>">
    </form>
</body>

</html>
