<?php
//incluir usando a função include do PHP o arquivo conexao.php
include 'conexao.php';

//inicializar a variavel sucesso como falsa
$sucesso = false;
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
      $sucesso = true;
    }
    //6. Fecha o statement e a conexão com o banco de dados
    $stmt->close();
    $conexao->close();

}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Cadastro de cliente</title>
</head>
<body>
    <h2>Cadastrar Novo Cliente</h2>
    <form action="" method="post">
        <?php
        //Mensagem exibida na mesma pagina
        if ($sucesso):?>
        <p style="color: green; font-weight: bold;">
            Cadastro realizado com sucesso!
        </p>
        <script>
            setTimeout(function () {
                window.location.href = "listar-cliente.php";

            }, 2000); 
        </script>
        <?php endif; ?>
    <label for="nome">Nome Do Cliente</label><br>
    <input type="text" id="nome" name="nome_cliente" required>

    <button type="submit">Cadastrar Novo Cliente</button>


    </form>
</body>
</html>