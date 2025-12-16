<?php
$produto ="banana";
switch($produto){
case "banana":
    $produto = "A banana é uma fruta";
    break;
case "maçã":
    $produto = "A maçã é uma fruta";
    break;
case "cenoura":
    $produto = "A cenoura é um legume";
    break;
case "alface":
    $produto = "O alface é uma verdura";
    break;
case "arroz":
    $produto = "O arroz é um grão";
    break;
    default:
    $produto ="Produto não encontrado na categoria";
}
echo $produto



?>