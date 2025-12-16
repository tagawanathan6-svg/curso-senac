<?php
    $Ano = $_POST["mes"];
    $Mes;
switch ($Ano){
    case 1:
        $Mes = "Janeiro";
        break;
    case 2:
        $Mes = "Fevereiro";
        break;
    case 3:
        $Mes = "Março";
        break;
    case 4:
        $Mes = "Abril";
        break;
    case 5:
        $Mes = "Maio";
        break;
    case 6:
        $Mes = "Junho";
        break;
    case 7:
        $Mes = "Julho";
        break;
    case 8:
        $Mes = "Agosto";
        break;
    case 9:
        $Mes = "Setembro";
        break;
    case 10:
        $Mes = "Outubro";
        break;
    case 11:
        $Mes = "Novembro";
        break;
    case 12:
    $Mes = "Dezembro";
        break;
    default:
    $Mes = "O ano só tem 12 meses";
}
    echo $Mes;
?>
