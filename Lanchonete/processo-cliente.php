<?php
//incluir usando a função include do PHP o arquivo conexao.php
include 'conexao.php';
//aqui verifica se o formulário foi enviado usando método POST
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //1. Captura o dado do formulário
    $nome_cliente = $_POST['nome_cliente'];

    //2. prepara a consulta SQL(usando o prepared statement para a segurança de dados)
    $sql = "INSERT INTO cliente (nome_cliente) VALUES (?)";
    
    // a ? é um placeholder para o valor que será inserido

    //3. Prepara o statement
    $stmt = $conexao->prepare($sql);
    //verificar se a preparação falhou
    if($stmt === false) {
        die("Erro ao preparar a consulta: ". $conexao->error);
    }
    //4. Faz a ligação ("binding") dos parâmetros
    $stmt->bind_param("s", $nome_cliente);

    //5. executar a consulta 
    if($stmt->execute()){
    echo "Cliente **". htmlspecialchars($nome_cliente). "** Cadastrado com sucesso";
    }else{
        echo " Erro ao cadastra o cliente: ". $stmt->error;
    }
    //6. Fecha o statement e a conexão com o banco de dados
    $stmt->close();
    $conexao->close();
}   else{
    // se a pagina foi acessada diretamente sem o formulário, redireciona
    header("Location: cadastro-cliente.php");
    exit();
}
?>