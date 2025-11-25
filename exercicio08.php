<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 08</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">

        <h2>Calculadora de Valor do Combustível</h2>
        <form method="post">
            <label>Quantidade de litros:</label>
            <input type="number" name="litros" step="0.01" required>

            <label>Tipo de combustível:</label>
            <input type="radio" name="tipo" value="A" required> Álcool
            <input type="radio" name="tipo" value="G"> Gasolina
            <br><br>

            <label>Preço por litro (R$):</label>
            <input type="number" name="preco" step="0.01" required>

            <button type="submit">Calcular</button>
            <br><br>


            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $litros = floatval($_POST["litros"]);
                $tipo = $_POST["tipo"];
                $preco = floatval($_POST["preco"]);
                $descontoPorLitro = 0;

                // Define desconto por litro conforme tipo e quantidade
                if ($tipo == "A") { // Álcool
                    if ($litros <= 20) {
                        $descontoPorLitro = 0.03; // 3%
                    } else {
                        $descontoPorLitro = 0.05; // 5%
                    }
                } elseif ($tipo == "G") { // Gasolina
                    if ($litros <= 20) {
                        $descontoPorLitro = 0.04; // 4%
                    } else {
                        $descontoPorLitro = 0.06; // 6%
                    }
                }

                // Calcula valor total
                $valorSemDesconto = $litros * $preco;
                $valorDesconto = $valorSemDesconto * $descontoPorLitro;
                $valorFinal = $valorSemDesconto - $valorDesconto;

                // Exibe resultado
                echo "<h3>Resultado:</h3>";
                echo "Tipo de combustível: " . ($tipo == "A" ? "Álcool" : "Gasolina") . "<br>";
                echo "Quantidade: $litros litros<br>";
                echo "Preço por litro: R$ " . number_format($preco, 2, ',', '.') . "<br>";
                echo "Valor sem desconto: R$ " . number_format($valorSemDesconto, 2, ',', '.') . "<br>";
                echo "Desconto aplicado: " . ($descontoPorLitro * 100) . "%<br>";
                echo "Valor do desconto: R$ " . number_format($valorDesconto, 2, ',', '.') . "<br>";
                echo "<strong>Valor a pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "</strong>";
            }
            ?>



        </form>
    </div>
</body>

</html>