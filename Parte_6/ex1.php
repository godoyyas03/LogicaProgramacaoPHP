<?php
if(isset($_POST['bnt'])){
    $nome = trim($_POST['nome']);
    $idade = $_POST['idade'];
    $vezes = $_POST['vezes'];

    if($nome == '' || $idade == '' || $vezes == ''){
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    }else{
        for($i=0; $i<$vezes;$i++){
            echo 'MEU NOME É ' .  $nome . ' , TENHO ' . $idade .' ANOS DE IDADE. <br>';
        }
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
    <form action="ex1.php" method="POST">
        <p>Digite seu NOME e sua IDADE:</p>
        <label>Nome:</label>
        <input name="nome" value="<?= isset($nome) ? $nome : '' ?>">
        <br>
        <label>Idade:</label>
        <input name="idade" value="<?= isset($idade) ? $idade : '' ?>">
        <p>Digite a quantidade de vezes que eles deverão repetir:</p>
        <label>Vezes:</label>
        <input name="vezes" value="<?= isset($vezes) ? $vezes : '' ?>">
        <button name="bnt">VER</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>
    
</body>
</html>