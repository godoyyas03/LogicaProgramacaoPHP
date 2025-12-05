<?php

if(isset($_POST['bnt_mostrar'])){
    $nome = $_POST['nome_usuario'];
    $sobrenome = $_POST['sobrenome_usuario'];
    $rua = $_POST['rua_usuario'];
    $bairro = $_POST['bairro_usuario'];
    $cep = $_POST['cep_usuario'];

    echo 'Nome completo: <br>' . $nome . ' ' . $sobrenome . ' <br>' ;
    
    echo 'Endereço: <br>' . $rua . ' ' . $bairro . ' ' . $cep;

}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="formulario.php" method="post">
        <label>Nome</label>
        <input name="nome_usuario">
        <br>
        <label>Sobrenome</label>
        <input name="sobrenome_usuario">
        <br>
        <label>Rua</label>
        <input name="rua_usuario">
        <br>
        <label>Bairro</label>
        <input name="bairro_usuario">
        <br>
        <label>CEP</label>
        <input name="cep_usuario">
        <br>
        <button name="bnt_mostrar">Mostrar</button>
    </form>
</body>

</html>