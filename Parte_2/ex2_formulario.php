<?php
if (isset($_POST['bnt_enviar'])) {
    $nome = $_POST['nome'];
    $site = $_POST['site'];
    $face = $_POST['face'];
    $insta = $_POST['insta'];
    $desc = $_POST['descricao'];

    echo 'Nome da empresa: ' . $nome . '<br>' . 'Site: ' . $site . '<br>' . 'Facebook: ' . $face . '<br>' . 'Instagram: ' . $insta . '<br>' . 'Descrição da empresa: ' . $desc . '<br>';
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
    <form action="ex2_formulario.php" method="post">
        <label>Nome da empresa:</label>
        <input name="nome">
        <br>
        <label>Site:</label>
        <input name="site">
        <br>
        <label>Facebook:</label>
        <input name="face">
        <br>
        <label>Instagram:</label>
        <input name="insta">
        <br>
        <label>Descrição da empresa:</label>
        <input name="descricao">
        <br>
        <button name="bnt_enviar">ENVIAR</button>
    </form>
</body>

</html>