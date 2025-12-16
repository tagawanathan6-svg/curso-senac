<?php

    $nome = "joão";
    $nota1 = 0;
    $nota2 = 7;
    $nota3 = 7.5;

    $media = ($nota1 + $nota2 + $nota3) / 3;

    if($media >= 7){
        echo $nome."Sua media final foi ".$media." e você esta aprovado";
    }
    else if ($media<7 && $media >=4){
        echo $nome."Sua media final foi ".$media." e você esta em recuperação";
    }
    else{
        echo $nome."Sua media final foi ".$media." e você esta reprovado";
    }
?>