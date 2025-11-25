<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 06</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Calcule seu salário abaixo:</h2>
        <form action="" method="post">
            <label for="salario">Salário atual:</label>
            <input type="number" name="salario" min="0" step="0.01" required>
     
            <button type="submit">Calcular</button>
            <br><br>

           
 <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $salario = floatval($_POST["salario"]);
        $percentual = 0;

        // Define percentual conforme faixa salarial
        if ($salario <= 280) {
            $percentual = 20;
        } elseif ($salario > 280 && $salario <= 700) {
            $percentual = 15;
        } elseif ($salario > 700 && $salario <= 1500) {
            $percentual = 10;
        } else {
            $percentual = 5;
        }

        // Calcula aumento e novo salário
        $valorAumento = $salario * ($percentual / 100);
        $novoSalario = $salario + $valorAumento;

        // Exibe resultados
        echo "<h3>Resultado:</h3>";
        echo "Salário antes do reajuste: R$ " . number_format($salario, 2, ',', '.') . "<br>";
        echo "Percentual de aumento aplicado: $percentual%<br>";
        echo "Valor do aumento: R$ " . number_format($valorAumento, 2, ',', '.') . "<br>";
        echo "Novo salário após reajuste: R$ " . number_format($novoSalario, 2, ',', '.');
    }
    ?>



        </form>
    </div>
</body>

</html>