<?php

if(isset($_POST['bnt_enviar'])){
    $nome = $_POST['nome_prato'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $ingredientes = $_POST['ingredientes'];

    echo 'Nome do prato: ' . $nome . '<br>' . 'Descrição: ' . $descricao . '<br>'. ' Preço: R$' . $preco. '<br>' . ' Ingredientes: ' . $ingredientes . '<br>';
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
    <form action="ex1_formulario.php" method="post">
        <label>Nome do prato:</label>
        <input name="nome_prato">
        <label>Descrição:</label>
        <input name="descricao">
        <label>Preço:</label>
        <input name="preco">
        <label>Ingredientes:</label>
        <input name="ingredientes">
        <button name="bnt_enviar">ENVIAR</button>
    </form>
</body>

</html>