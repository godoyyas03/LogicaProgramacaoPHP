<?php
$salario = '';
$primeiro = '';
$segundo = '';
$soma = '';
$total = '';
$class = '';

if (isset($_POST['bnt'])) {
    $salario = $_POST['salario'];


    if ($salario == '') {
        echo 'Preencher TODOS os campos obrigatórios!!';
    } else {
        $primeiro = ($salario / 100) * 15;
        $segundo = ($salario/ 100) * 18;
        $soma = $primeiro + $segundo;
        $total = $salario + $soma;
        if ($soma <= 0) {
            $class = "Não houve aumento";
        } elseif ($soma > 400) {
            $class = "Aumento EXCELENTE";
        } elseif ($soma < 400 && $soma > 300) {
            $class = "Aumento ÓTIMO";
        } elseif ($soma < 300 && $soma > 200) {
            $class = "Aumento BOM";
        } elseif ($soma < 200 && $soma > 100) {
            $class = "Aumento RAZOAVEL";
        } elseif ($soma < 100) {
            $class = "Aumento RUIM";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade_6.php</title>
</head>

<body>
    <form action="atividade_6.php" method="post">
        <label>Salário:</label>
        <input type="number" name="salario" value="<?= $salario ?>">
        <br>
        <button name="bnt">Calcular</button>
    </form>
    <hr>
    <span>1° Aumento:<br> Aumento de 15% do salário:</span>
    <input disabled value="<?= $primeiro ?>">
    <br>
    <span>2° Aumento:<br> Aumento de 18% do salário:</span>
    <input disabled value="<?= $segundo ?>">
    <br>
    <span>Total de aumento:</span>
    <input disabled value="<?= $soma ?>">
    <br>
    <span>Total da soma dos aumentos e o salário:</span>
    <input disabled value="<?= $total ?>">
    <br>
    <span>Classificação do aumento:</span>
    <input disabled value="<?= $class ?>">
</body>

</html>