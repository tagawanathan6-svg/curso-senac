<?php
    $usuario = "admin";
    $senha = 1234;

    if($usuario == "admin" && $senha == 1234){
        echo "Acesso permitido";
    }
    else if($usuario != "admin"){
        echo "Usuário incorreto";
    }
    else{
        echo "senha incorreta";
    }
    



?>