<?php
$cantores = ["Michael Jackson", "Freddie Mercury", "Gene Simmons", "Paul Stanley", "tyler the creator"];
foreach ($cantores as $pessoas) {
    echo $pessoas . "<br>";
}
echo "<hr>";

$frutas = ["Maçã","Morango","Cereja","Kiwi" ];
foreach ($frutas as $indice => $fruta) {
    echo "$indice - Fruta: $fruta <br>";
}
echo "<hr>";

$produtos = [
    "Arroz" => 25,
     "Feijão" => 8,
      "Açúcar" => 4];
foreach ($produtos as $produto => $preço ){
    echo "Produto: $produto R$:$preço <br>";
}


?>