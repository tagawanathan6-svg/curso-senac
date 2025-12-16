<?php
    $numero = [
        1,2,3,4,5
    ];
    $soma = 0;
    for ($i = 0; $i < count($numero); $i++){
    echo $numero[$i].",";
         $soma+=$numero[$i];
    }
echo " A soma de tudo é = ". $soma;

?>