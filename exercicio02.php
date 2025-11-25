<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Múltiplo</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Insira o valor em cm:</h2>

        <form method="POST">
            <label for="num1">Valor 1:</label>
            <input type="number"  name="num1" min="0">
            <label for="num2">Valor 2:</label>
            <input type="number" name="num2" min="0">
            <label for="num3">Valor 3:</label>
            <input type="number"  name="num3" min="0">
            <label for="num4">Valor 4:</label>
            <input type="number"  name="num4" min="0">
            <label for="num5">Valor 5:</label>
            <input type="number"  name="num5" min="0">

            <button type="submit">Calcular</button><br><br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $num1 = $_POST["num1"];
                $num2 = $_POST["num2"];
                $num3 = $_POST["num3"];
                $num4 = $_POST["num4"];
                $num5 = $_POST["num5"];
              
                $lados = [];
 
                if ($_POST["num1"] != "") $lados[] = $_POST["num1"];
                if ($_POST["num2"] != "") $lados[] = $_POST["num2"];
                if ($_POST["num3"] != "") $lados[] = $_POST["num3"];
                if ($_POST["num4"] != "") $lados[] = $_POST["num4"];
                if ($_POST["num5"] != "") $lados[] = $_POST["num5"];
             
                $qtd = count($lados);
             
                echo "<h3>Lados informados: $qtd</h3>";
             
                // ---------------------
                // TRIÂNGULO (3 lados)
                // ---------------------
                if ($qtd == 3) {
                    echo "<h3>TRIÂNGULO</h3>";
             
                    $a = $lados[0];
                    $b = $lados[1];
                    $c = $lados[2];
             
                    // Fórmula de Heron
                    $s = ($a + $b + $c) / 2;
                    $area = sqrt($s * ($s - $a) * ($s - $b) * ($s - $c));
             
                    echo "Área: " . $area . " cm²";
             
                }
                // ---------------------
                // QUADRADO (4 lados)
                // ---------------------
                else if ($qtd == 4) {
                    echo "<h3>QUADRADO</h3>";
             
                    // Verifica se todos os lados são iguais
                    if ($lados[0] == $lados[1] && $lados[1] == $lados[2] && $lados[2] == $lados[3]) {
                        $lado = $lados[0];
                        $area = $lado * $lado;
                        echo "Área: " . $area . " cm²";
                    } else {
                        echo "Os lados não formam um quadrado perfeito.";
                    }
             
                }
                // ---------------------
                // PENTÁGONO (5 lados)
                // ---------------------
                else if ($qtd == 5) {
                    echo "<h3>PENTÁGONO</h3>";
                    echo "Nenhum cálculo de área solicitado.";
                }
                else {
                    echo "<h3>Quantidade de lados não corresponde a nenhuma figura do exercício.</h3>";
                }
            }
            ?>







        </form>


    </div>

</body>

</html>