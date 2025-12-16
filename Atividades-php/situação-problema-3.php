<?php
    $item1 ="notebook";
    $preço1 = 2500.00;
    $estoque1 = $_POST["estoque1"];
    $quantidadeVen1 = $_POST["vendida1"];

    $item2 = "Mouse gamer";
    $preço2 = 850.00;
    $estoque2 = $_POST["estoque2"];
    $quantidadeVen2 = $_POST["vendida2"];

    $tcp1 = $preço1 * $quantidadeVen1;
    $tcp2 = $preço2 * $quantidadeVen2;

    $total = $tcp1 + $tcp2."<br>";
    
    $sobra2 = $estoque2 - $quantidadeVen2;
    $sobra1 = $estoque1 - $quantidadeVen1;

    echo "Produto ".$item1."<br>";
    echo "No estoque ".$estoque1."<br>";
    echo "Preço total da venda do item: R$".$tcp1. "<br>";
    echo "Sobraram ".$sobra1." do item "."<br><br>";

    echo "Produto".$item2."<br>";
    echo "No estoque ".$estoque2."<br>";
    echo "Preço total da venda do item: R$".$tcp2. "<br>";
    echo "Sobraram ".$sobra2." do item". "<br><br>";

    echo "O valor total das vendas é: R$".$total."<br>";


    
    
    
?>