<?php
$passosMi = $_POST["passo"];
$minutos = $_POST["minu"];

$minuto = 1;
$total = 0;

echo "Resultado da atividade";

while ($minuto <= $minutos) {
    $passosFe = $passosMi* $minuto;
    echo "Minuto $minuto: $passosFe passos<br>";
    $total += $passosMi;
    $minuto++;
}

echo "<br>Total de passos: $total";
?>