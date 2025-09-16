<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Resultado:</h2>

    <?php
    // Verifica se os dados foram enviados via POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recebe os números e converte para inteiros
        $num1 = intval($_POST["num1"]);
        $num2 = intval($_POST["num2"]);
        $num3 = intval($_POST["num3"]);

        // Inicializa contadores
        $pares = 0;
        $impares = 0;

        // Função para contar par ou ímpar
        function contar($num, &$pares, &$impares) {
            if ($num % 2 == 0) {
                $pares++;
            } else {
                $impares++;
            }
        }

        // Conta os números
        contar($num1, $pares, $impares);
        contar($num2, $pares, $impares);
        contar($num3, $pares, $impares);

        // Exibe os resultados
        echo "Números digitados: $num1, $num2 e $num3<br>";
        echo "Números pares: $pares<br>";
        echo "Números ímpares: $impares<br>";
    } else {
        echo "Nenhum número foi enviado.";
    }
    ?>

    <br><br>
    <a href="index.html">Voltar</a>
</body>
</html>
