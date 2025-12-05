<?php
// Verifica se os parâmetros foram passados corretamente
if(isset($_GET['pessoa']) && isset($_GET['valor1']) && isset($_GET['valor2'])) {
    // Obtém os valores dos parâmetros
    $nome = $_GET['pessoa'];
    $peso = $_GET['valor1'];
    $altura = $_GET['valor2'];

    // Calcula o IMC
    $imc = $peso / ($altura * $altura);

    // Determina a classificação do IMC
    if ($imc <= 20) {
        $classificacao = "Magro";
    } elseif ($imc <= 25) {
        $classificacao = "Peso ideal";
    } elseif ($imc <= 30) {
        $classificacao = "Obeso";
    } else {
        $classificacao = "Muito Obeso";
    }
} else {
    // Se algum parâmetro estiver faltando, redireciona para a página inicial
    header("Location: ex1_pegardadosimc.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mostrar Dados do IMC</title>
</head>
<body>
    <h2>Dados do IMC</h2>
    <p>Nome: <?= $nome ?></p>
    <p>IMC: <?= $imc ?></p>
    <p>Classificação do IMC: <?= $classificacao ?></p>
</body>
</html>
