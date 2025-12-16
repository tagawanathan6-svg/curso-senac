<?php
$cores = ["vermelho", "azul", "verde"];
foreach ($cores as $cor) {
    echo $cor . "<br>";
}

echo "<hr>";// cria uma linha


 $alunos = ["Ana","Carlos","Fernando"];
foreach ($alunos as $indice => $nome) {
 echo "indice: $indice - Nome: $nome <br>";
}

echo "<hr>";
$nomesidades = [
    "Ana" => 20,
    "Carlos" => 22,
    "Fernando" => 19
];

foreach ($nomesidades as $nome => $idade) {
    echo "Nome: $nome - idade: $idade anos <br>";
}
?>