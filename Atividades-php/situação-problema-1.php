<?php
    $nome  =  $_POST["txtnome"];
    $nota1 = $_POST["numNota1"];
    $nota2 = $_POST["numNota2"];
    $nota3 = $_POST["numNota3"];
    $media = ($nota1 + $nota2 + $nota3) / 3;
    echo "A media do aluno ".$nome." é ".number_format($media,1,);
?>
