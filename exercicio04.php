<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 04</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Adicione os lados abaixo:</h2>
        <form action="" method="post">
            <label for="lado1">Lado 1:</label>
            <input type="number" name="lado1" required>
            <label for="lado2">Lado 2:</label>
            <input type="number" name="lado2"> 
            <label for="lado3">Lado 3:</label>
            <input type="number" name="lado3"> 
            <button type="submit">Verificar</button>
            <br><br>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $lado1 = $_POST["lado1"];
                $lado2 = $_POST["lado2"];
                $lado3 = $_POST["lado3"];

                if ($lado1 + $lado2 > $lado3 && $lado1 + $lado3 > $lado2 && $lado2 + $lado3 > $lado1) {
                    if ($lado1 == $lado2 && $lado2 == $lado3) {
                        echo "Triângulo Equilátero";
                    } elseif ($lado1 == $lado2 || $lado1 == $lado3 || $lado2 == $lado3) {
                        echo "Triângulo Isósceles";
                    } else {
                        echo "Triângulo Escaleno";
                    }
                } else {
                    echo "As medidas não formam um triângulo válido.";
                }
            }
            ?>


        </form>
    </div>
</body>

</html>