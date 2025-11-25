<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 07</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Responda as questões abaixo:</h2>
        <form action="" method="post">
           
        <p>Telefonou para a vítima?</p>
        <input type="radio" name="p1" value="sim" required> Sim
        <input type="radio" name="p1" value="nao"> Não
        <br><br>

        <p>Esteve no local do crime?</p>
        <input type="radio" name="p2" value="sim" required> Sim
        <input type="radio" name="p2" value="nao"> Não
        <br><br>

        <p>Mora perto da vítima?</p>
        <input type="radio" name="p3" value="sim" required> Sim
        <input type="radio" name="p3" value="nao"> Não
        <br><br>

        <p>Devia para a vítima?</p>
        <input type="radio" name="p4" value="sim" required> Sim
        <input type="radio" name="p4" value="nao"> Não
        <br><br>

        <p>Já trabalhou com a vítima?</p>
        <input type="radio" name="p5" value="sim" required> Sim
        <input type="radio" name="p5" value="nao"> Não
        <br><br>

     
            <button type="submit">Calcular</button>
            <br><br>

           
 
<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Conta respostas "sim"
        $respostas = [$_POST["p1"], $_POST["p2"], $_POST["p3"], $_POST["p4"], $_POST["p5"]];
        $positivas = 0;

        foreach ($respostas as $resp) {
            if ($resp === "sim") {
                $positivas++;
            }
        }

        // Classificação
        echo "<h3>Resultado:</h3>";
        if ($positivas == 2) {
            echo "Classificação: <strong>Suspeita</strong>";
        } elseif ($positivas >= 3 && $positivas <= 4) {
            echo "Classificação: <strong>Cúmplice</strong>";
        } elseif ($positivas == 5) {
            echo "Classificação: <strong>Assassino</strong>";
        } else {
            echo "Classificação: <strong>Inocente</strong>";
        }
    }
    ?>



        </form>
    </div>
</body>

</html>