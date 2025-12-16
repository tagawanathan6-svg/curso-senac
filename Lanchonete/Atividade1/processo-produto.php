<?php
//incluir usando a função include do PHP o arquivo conexao.php
include 'conexao-produto.php';
//aqui verifica se o formulário foi enviado usando método POST
if($_SERVER["REQUEST_METHOD"] == "POST"){
    //1. Captura o dado do formulário
    $nome_produto = $_POST['nome_produto'];
    $desc_produto = $_POST['desc_produto'];
    $preco_produto = $_POST['preco_produto'];
    //2. prepara a consulta SQL(usando o prepared statement para a segurança de dados)
    $sql = "INSERT INTO produto (nome_produto, desc_produto, preco_produto) VALUES (?, ?, ?)";
    // a ? é um placeholder para o valor que será inserido

    //3. Prepara o statement
    $stmt = $conexao->prepare($sql);
    //verificar se a preparação falhou
    if($stmt === false) {
        die("Erro ao preparar a consulta: ". $conexao->error);
    }
    //4. Faz a ligação ("binding") dos parâmetros
    $stmt->bind_param("ssd", $nome_produto, $desc_produto, $preco_produto);
    //5. executar a consulta 
    if($stmt->execute()){
    echo "Produto **". htmlspecialchars($nome_produto). "** Cadastrado com sucesso";
    }else{
        echo " Erro ao cadastra o cliente: ". $stmt->error;
    }
    //6. Fecha o statement e a conexão com o banco de dados
    $stmt->close();
    $conexao->close();
}   else{
    // se a pagina foi acessada diretamente sem o formulário, redireciona
    header("Location: cadastro-produto.php");
    exit();
}
?>