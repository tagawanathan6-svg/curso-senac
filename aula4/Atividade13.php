<?php
$number = [0,1,2,3,4,5,6,7];
$maior = $number[0];

for($i = 1; $i < count($number); $i++) {
    if ($number[$i] > $maior) {
    $maior = $number[$i];
    }
}
echo "O numero mais alto é ". $maior;