<?php
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];
$cidade = $_POST["cidade"];
$mensagem = $_POST["mensagem"];

$conteudo = "Nome: $nome\nEmail: $email\nSenha: $senha\nCidade: $cidade\nMensagem: $mensagem\n-------------------\n";
$arquivo = "dados.txt";
file_put_contents($arquivo, $conteudo, FILE_APPEND);
echo "Dados salvos com sucesso";
?>