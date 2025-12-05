<?php
require_once 'function.php';

if (isset($_POST['bnt'])) {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $senha = trim($_POST['senha']);
    $reSenha = trim($_POST['reSenha']);

    if ($nome == '' || $descricao == '' || $senha == '' || $reSenha == '') {
        echo "preencher todos os campos obrigatórios";
    } else {

        if (ContarNome($nome) == -1) {
            echo "<strong>Nome deverá conter no mínimo 3 caracteres!</strong>";
        } else if (ContarDescr($descricao) == -2) {
            echo "<strong>Descrição deverá conter no mínimo 50 caracteres!</strong>";
        } else if (ContarSenha($senha) == -3) {
            echo "<strong>Senha deverá conter no mínimo 6 caracteres!</strong>";
        } else if (CompararSenha($senha, $reSenha) == -4) {
            echo "<strong>Os campos SENHA e REPETIR SENHA devem ser iguais!</strong>";
        } else {
            echo "<strong>CAMPOS VALIDADOS COM SUCESSO!</strong>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte 11 ex_1</title>
</head>

<body>
    <form action="ex1.php" method="post">
        <label>NOME:</label>
        <input type="text" name="nome" value="<?= isset($nome) ? $nome : '' ?>">
        <br><br>
        <label>DESCRIÇÃO:</label>
        <input type="text" name="descricao" value="<?= isset($descricao) ? $descricao : '' ?>">
        <br><br>
        <label>SENHA:</label>
        <input type="text" name="senha" value="<?= isset($senha) ? $senha : '' ?>">
        <br><br>
        <label>REPETIR SENHA:</label>
        <input type="text" name="reSenha" value="<?= isset($reSenha) ? $reSenha : '' ?>">
        <button name="bnt">ENVIAR</button>

    </form>
</body>

</html>