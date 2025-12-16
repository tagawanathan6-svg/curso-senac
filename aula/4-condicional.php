<?php
$numeroSemana = 8;
$dia;
switch ($numeroSemana) {
    case 1:
        $dia = "Domingo";
        break;
    case 2:
        $dia = "segunda feira";
        break;
    case 3:
        $dia = "terça-feira";
        break;
    case 4:
        $dia = "quarta-feira";
        break;
    case 5:
        $dia = "quinta-feira";
        break;
    case 6:
        $dia = "sexta-feira";
        break;
    case 7:
        $dia = "sabado";
        break;
    default:
    $dia = "Número invalido. Digite um valor entre 1 a 7";
}
echo $dia
    ?>