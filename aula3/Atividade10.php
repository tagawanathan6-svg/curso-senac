<?php
$numero = $_POST["numero"];

echo "<h2>Tabuada do $numero</h2>";

$vezes = 1;

while ($vezes <= 10) {
    $resul = $numero * $vezes;
    echo "$numero x $vezes = $resul<br>";
    $vezes++;
}
?>