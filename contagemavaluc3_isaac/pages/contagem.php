<?php


if (isset($_GET['numero']) && isset($_GET['opcao'])) {
    $numero = (int) $_GET['numero'];
    $opcao = $_GET['opcao'];

    for ($i = 1; $i <= 10; $i++) {
        if ($opcao == "+") {
            $resultado = $numero + $i;
            echo "$numero + $i = $resultado <br>";
        } else {
            $resultado = $numero - $i;
            echo "$numero - $i = $resultado <br>";
        }
    }
} else {
    echo "Por favor, preencha o número e a operação.";
}
?>
