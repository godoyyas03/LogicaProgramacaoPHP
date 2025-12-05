<?php
if(isset($_POST['numero'])){
    $numero = trim($_POST['numero']);

    if ($numero == '') {
        $msgerror = '<strong style="color: Red;">Preencha o campo obrigatório!</strong>';
    }else{
        echo '<strong>INÍCIO DO LAÇO DE REPETIÇÃO.</strong> <br>';
       
       for($i=0; $i<$numero; $i++){
        echo 'Valor da Variável $i – <strong>' . $i . '</strong>.<br>';
    
       }
       echo '<strong>FIM DA REPETIÇÃO.</strong><hr>';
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
    <form action="ex3.php" method="post">
<label><strong>Digite um número que informe a quantidade de vezes de Repetição:</strong></label>
<br>
<input name="numero" value="<?= isset($numero) ? $numero :''?>">
<Button name="bnt">TESTAR</Button>
    </form>
</body>
</html>