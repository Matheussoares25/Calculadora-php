<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>

    <?php
    if ($_GET) {
        $n1 = $_GET["Num1"];
        $n2 = $_GET["Num2"];
        $res = 0;
        $formula = $_GET["Formula"];

        if ($n1 == "" || $n2 == "") {
            echo "<p style='color:red;'>Por favor, informe os dois valores!</p>";
        }


        switch ($formula) {
            case "soma":
                $res = $n1 + $n2;
                break;
            case "subtraçao":
                $res = $n1 - $n2;
                break;
            case "multiplicação":
                $res = $n1 * $n2;
                break;
            case "divisao":
                if ($n2 == 0) {
                    echo "<p style='color:red;'>Erro: divisão por zero!</p>";
                    exit;
                }
                $res = $n1 / $n2;
                break;


        }



        echo "<p>Resultado: $res</p>";

    }

    ?>
    
