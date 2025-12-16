<?php
//Configurações do banco de dados
$servidor = "localhost"; //geralmente localhost 
$usuario = "root"; //root padrão do usuário MySQL
$senha = ""; //Por padrão do local, é sem senha
$banco = "sistema_pedidos";//O nome de dados que sera usado

//1. Estabelece a conexão
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

//2. Verifica se a conexão falhou
if($conexao->connect_error){
    //Caso a conexão falhe mostrar o texto abaixo
    die("Falha de conexão: ". $conexao->connect_error);
} else{
    //echo "Deu certo!";
}

//3. definir o chaset de caracteres especiais
$conexao->set_charset("utf8");
?>