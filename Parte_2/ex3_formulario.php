<?php
if(isset($_POST['bnt_enviar'])){
    $nome = $_POST['nome'];
    $S_nome = $_POST['S_nome'];
    $ass = $_POST['ass'];
    $email = $_POST['email'];
    $msg = $_POST['msg'];
    
     
    echo 'Sua mensagem foi enviada com sucesso!' . '<br>' . 'Nome: ' . $nome . ' ' . $S_nome . '<br>' . 'Assunto: ' . $ass . '<br>' . 'E-mail:' . $email . '<br>' . 'Mensagem:' . $msg . '<br>' . '<hr>';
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
    <form action="ex3_formulario.php" method="post">
        <label>Nome:</label>
        <input name="nome">
        <br>
        <label>Sobrenome:</label>
        <input name="S_nome">
        <br>
        <label>Assunto:</label>
        <input name="ass">
        <br>
        <label>E-mail:</label>
        <input type="email" name="email">
        <br>
        <label>Digite sua mensagem:</label>
        <br>
        <textarea name="msg" rows="3" placeholder="Digite aqui..."></textarea>
        <br>
        <button name="bnt_enviar">ENVIAR</button>

    </form>
</body>

</html>