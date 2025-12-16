<?php
$passosMi = $_POST["passo"];
$minutos = $_POST["minu"];

$minuto = 1;
$total = 0;

for ($minuto = 1; $minuto <= $minutos; $minuto++) {
    $total += $passosMi;
    echo "Minuto $minuto: total de passos = $total<br>";
}

?>