<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="ex2_mostrarinvestimento.php" method="GET">
        <label>Nome:</label>
        <input name="nome" value=""><BR>
        <label>Valor do investimento:</label>
        <input name="inve" value=""><br><br>
        <label><strong>Situação do investimento:<br>
                o "Ganho de 3%" - SIGLA "G".<br>
                o "Perca de 5%" - SIGLA "P".<br></strong></label><br>
        <label>Digite a sigla:</label>
        <input name="situ" value=""><br><br>
        <label><strong>E as opções de escolha do banco serão:<br>
                o "Santander" - SIGLA "SA".<br>
                o "Itau" - SIGLA "IT".<br>
                o "Sicredi" - SIGLA "SI".<br></strong></label><br>
        <label>Digite a sigla:</label>
        <input name="banco" value="">
        <br>
        <button name="bnt">VER RESULTADO</button>
    </form>
</body>

</html>