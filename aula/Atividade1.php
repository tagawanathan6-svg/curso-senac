<?php 
    $idade = 15;

    if($idade >= 18){
        echo "Pode entrar no evento";
    }
    else if($idade >= 16 && $idade < 18){
        echo "Precisa de autorização dos pais";
    }
    else{
        echo "Não pode entrar no evento";
    }








?>