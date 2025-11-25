<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 01</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Calcule o peso abaixo:</h2>
        <form action="" method="post">
            <label for="altura">Altura:</label>
            <input type="number" name="altura" step="0.01" required>
            <label for="sexo">Sexo:</label>
            <select name="sexo" required>
                <option value="1">Feminino</option>
                <option value="2">Masculino</option>
            </select>
            <button type="submit">Verificar</button>
            <br><br>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $altura = $_POST["altura"];
                $sexo = $_POST["sexo"];
                if ($sexo ==2) {
                    $pesoideal = (72.7 * $altura) - 58;
                    echo"Peso ideal Masculino: $pesoideal";
             
                }   elseif($sexo ==1){
                    $pesoideal = (62.1 * $altura) - 44.7;
                    echo "Peso ideal feminino: $pesoideal";
                    
                }
                
            }
            ?>



        </form>
    </div>
</body>

</html>