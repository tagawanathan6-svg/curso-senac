<?php
    $real = $_POST["real"];
    $dinheiro = $_POST["dinheiro"];
    $a = $dinheiro / 5.60;
    $eu = $dinheiro / 6.10;
    $li = $dinheiro / 7.20;
    $pe = $dinheiro / 0.03;


   switch ($real) {
    case "dolar":
        $real = $dinheiro."R$ convertido em dolar que valem R$5,60 convertidos em reais fica: ".$a;
        break;
    case "euro":
        $real = $dinheiro."R$ convertido em euro que valem R$6,10 convertidos em reais fica: ".$eu;
        break;
    case "libra":
        $real = $dinheiro."R$ convertido em libra que valem R$7,10 convertidos em reais fica: ".$li;
        break;
    case "peso argentino":
        $real = $dinheiro."R$ convertido em peso argentino convertidos em reais fica: ".$pe;
        break;
        default:
        $real = "Opção de moeda inválida";
}
        echo $real;
?>