<?php
$number = $_POST["numero"];

$number1 = 1;

for ($number1 = 1; $number1 <= 10; $number1++) {
    $proporcao = $number * $number1;
    echo "$number1  x  $number  =  $proporcao <br>";
}
?>