<?php
$n1 = '';
$n2 = '';
$n3 = '';
$n4 = '';
$media = '';

if (isset($_POST['calcular'])) {
    $n1 = $_POST['nota1'];
    $n2 = $_POST['nota2'];
    $n3 = $_POST['nota3'];
    $n4 = $_POST['nota4'];

    if ($n1 == '' || $n2 == '' || $n3 == '' || $n4 == '') {
        echo 'Preencher TODOS os campos obrigatórios!!';
    } else {
        $media = ($n1 + $n2 + $n3 + $n4) / 4;

        if($media < 0){
            echo 'Nota não calculada!';
                }elseif($media < 40){
                  echo  'REPROVADO';
                }elseif($media >= 40 && $media < 60){
                    echo 'EXAME';
                }else{
                    echo 'APROVADO';
                }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade_3.php</title>
</head>

<body> 
    <hr>
    <span><h3>Calcule as notas para descobrir a média. <br> Se a média for maior que 60 o aluno foi APROVADO, de 40 á 59 está de EXAME, abaixo de 40 REPROVADO.</h3> </span>
    <form action="atividade_3.php" method="POST">
        <label>Nota do 1° Bimestre:</label>
        <input type="number" name="nota1" value="<?= $n1 ?>">
        <br>
        <label>Nota do 2° Bimestre:</label>
        <input type="number" name="nota2" value="<?= $n2 ?>">
        <br>
        <label>Nota do 3° Bimestre:</label>
        <input type="number" name="nota3" value="<?= $n3 ?>">
        <br>
        <label>Nota do 4° Bimestre:</label>
        <input type="number" name="nota4" value="<?= $n4 ?>">
        <br>
        <button name="calcular">Calcular</button>
        <hr>
        </form>
        <span>Média final:</span>
        <input disabled value="<?= $media ?>">
    
</body>

</html>