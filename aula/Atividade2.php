<?php
    $consumo = 240;

    if($consumo < 150){
        echo $consumo." Esta com baixo consumo";
    }
    else if($consumo >= 150 && $consumo <= 300){
        echo $consumo." Esta com um consumo moderado";
    }
    else{
        echo $consumo." Esta com alto consumo";
    }



?>