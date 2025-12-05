<?php
$tabu ='';

if (isset($_POST['bnt'])) {
    $tabu = $_POST['tabu'];

    if ($tabu == '') {
        $msgerror = '<strong style="color: Red;">Preencha todos os campos Obrigatorios!</strong>';
    } else {
        for ($i = 0; $i <= 10; $i++) {
            echo $tabu . ' X ' . $i . ' = ' . ($tabu * $i) . '<br>';
        }
        echo '<hr>';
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
    <form action="ex4.php" method="post">
        <label><strong>Selecione a Tabuada desejada:</strong> </label>
        <select name="tabu">
            <option value="">Selecione</option>
            <option value="0" <?= $tabu == 0 ? 'selected' : '' ?>>0</option>
            <option value="1" <?= $tabu == 1 ? 'selected' : '' ?>>1</option>
            <option value="2" <?= $tabu == 2 ? 'selected' : '' ?>>2</option>
            <option value="3" <?= $tabu == 3 ? 'selected' : '' ?>>3</option>
            <option value="4" <?= $tabu == 4 ? 'selected' : '' ?>>4</option>
            <option value="5" <?= $tabu == 5 ? 'selected' : '' ?>>5</option>
            <option value="6" <?= $tabu == 6 ? 'selected' : '' ?>>6</option>
            <option value="7" <?= $tabu == 7 ? 'selected' : '' ?>>7</option>
            <option value="8" <?= $tabu == 8 ? 'selected' : '' ?>>8</option>
            <option value="9" <?= $tabu == 9 ? 'selected' : '' ?>>9</option>
            <option value="10" <?= $tabu == 10 ? 'selected' : '' ?>>10</option>
        </select>

        <button name="bnt">CALCULAR</button>
    </form>
    <?= isset($msgerror) ? $msgerror : '' ?>
</body>

</html>