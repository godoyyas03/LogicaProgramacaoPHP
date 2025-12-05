<?php
require_once 'function.php';

if (isset($_POST['bnt'])) {
    $produto = trim($_POST['produto']);
    $valor = trim($_POST['valor']);
    $quant = trim($_POST['quant']);

    if(ValorTotal($valor, $quant)== 0){
        echo "Preencha TODOS os campos obrigatórios.";
    }else{
        $ValorTotal = ValorTotal($valor, $quant);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_5</title>
</head>

<body>
    <span><strong>Digite o nome do produto, valor unitário e a quantidade de compra, deste produto.</strong></span>
    <br><br>
    <form action="ex5.php" method="post">
        <label>Nome do produto:</label>
        <input name="produto" value="<?= isset($produto) ? $produto : '' ?>">
        <label>Valor unitário:</label>
        <input name="valor" value="<?= isset($valor) ? $valor : '' ?>">
        <label>Quantidade:</label>
        <input type="number" name="quant" value="<?= isset($quant) ? $quant : '' ?>">
        <button name="bnt">TOTAL</button>
    </form>
    <br>

    <span>Nome do Produto:</span>
    <input style="text-align: center;" disabled value="<?= isset($produto) ? $produto : '' ?>">
    <br>
    <span><strong>Valor total:</strong></span>
    <input style="text-align: center;" disabled value="R$<?= isset($ValorTotal) ? number_format($ValorTotal, 2,',', '.') : '' ?>">
</body>

</html>