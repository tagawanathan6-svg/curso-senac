<?php
    $salario = $_POST["salario"];
    $total = $_POST["totalde"];
    $comissao = 0.08 * $total;
    $salariototal = $salario + $comissao;
    $salariofinal = round($salariototal);

    echo "Salário base: R$".number_format($salario, 2,",",".")."<br>";
    echo "Total de vendas: R$".number_format($total, 2,",",".")."<br>"; 
    echo "Comissão: R$".number_format($comissao, 2,",",".")."<br>";
    echo "Salario final: R$".number_format($salariofinal, 2,",",".")."<br>";
    
?>