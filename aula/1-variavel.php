<?php
    echo 'Olá mundo PHP <br> <br>'; // echo é o codigo que esta falando oque o php escreve
    //<br> é usado para pular linha
    //variaveis
    $nome = "Nathan";
    $sobrenome = "Tagawa";
    $meio = "Kazuya";
    $idade = 16;
    $peso = 70;
    //imprimir algo na tela
    echo "Meu nome completo é $nome $meio $sobrenome tenho $idade anos e peso $peso <br> ";//duas aspas
    echo 'Meu nome completo é $nome $meio $sobrenome tenho $idade anos e peso $peso <br> ';//uma aspas 
    echo " Meu nome completo é ".$nome.$meio.$sobrenome." tenho ".$idade." anos e peso ".$peso;//evita erro de interpretação
?>