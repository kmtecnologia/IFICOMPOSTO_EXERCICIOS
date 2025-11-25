<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 05</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Insira sua idade abaixo:</h2>
        <form action="" method="post">
            <label for="idade">Idade:</label>
            <input type="number" name="idade" min="0" required>
     
            <label for="valoringresso">Valo do Ingresso:</label>
            <input type="number" name="valoringresso" min="0" step="0.01" required>
     
            <button type="submit">Verificar</button>
            <br><br>

          
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idade = intval($_POST["idade"]);
        $valoringresso = floatval($_POST["valoringresso"]);
        $valorFinal = 0;

        echo "<h3>Resultado:</h3>";

        if ($idade < 12) {
            $valorFinal = $valoringresso / 2;
            echo "Menor de 12 anos → paga meia.<br>";
        } elseif ($idade >= 12 && $idade <= 59) {
            $valorFinal = $valoringresso;
            echo "Entre 12 e 59 anos → paga inteira.<br>";
        } else {
            $valorFinal = $valoringresso * 0.7; // desconto de 30%
            echo "60 anos ou mais → desconto de 30%.<br>";
        }

        echo "Valor a pagar: R$ " . number_format($valorFinal, 2, ',', '.');
    }
    ?>



        </form>
    </div>
</body>

</html>