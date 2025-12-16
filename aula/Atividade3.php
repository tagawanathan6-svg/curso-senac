<?php
    $valorcompra = 560;
    $desconto10 = 0.1 * $valorcompra; 
    $desconto20 = 0.2 * $valorcompra; 
    $valorfinal1 = $valorcompra - 0.1 * $valorcompra;
    $valorfinal2 = $valorcompra - 0.2 * $valorcompra;

    if($valorcompra < 100){
        echo "O valor da compra é ".$valorcompra." então é sem desconto";
    }
    else if($valorcompra >= 100 && $valorcompra <= 500){
        echo "Seu valor da compra é ". $valorcompra. " com desconto de 10% ira ficar ". $desconto10." mais barato ficando no total ".$valorfinal1;
    }
    else{
        echo "O valor da compra é ".$valorcompra." assim ficando com ".$desconto20." com 20% de desconto ficando no total ".$valorfinal2;
    }










?>