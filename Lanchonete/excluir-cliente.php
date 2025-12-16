<?php
//incluir a conexao usando include
    include'conexao.php';
//1. vamos verificar se o ID cliente foi passado via URL (metodo GET)
if (isset($_GET['id'])&& !empty($_GET['id'])){
    //2. Vamos converter o ID em um tipo inteiro (por segurança)
    $id_cliente = intval($_GET['id']);

    //3. Preparamos a consulta SQL para exclusao(DELETE)
    //Usamos o statement para evitar SQL injection
    $sql = "DELETE FROM cliente WHERE id_cliente = ?";

    //4. statement em si
    $stmt = $conexao->prepare($sql);
    if($stmt === false){
    die("Erro ao preparar a consulta: ". $conexao->error);
    }

    //5. Faz o "biding" (ligação) do parametro
    //"i" indica que o parametro é um inteiro(o ID do cliente)
    $stmt->bind_param("i", $id_cliente);

    //6. Executa a consulta
    if($stmt->execute()){
    //SE a exclusao for bem sucedida
    //CRIA uma mensagem de sucesso na sessão e será exibida após redirecionamento
    //Deve-se iniciar a sessão no topo do arquivo

    echo"Cliente ID ***$id_cliente** excluido com sucesso. Redirecionado...";
}else{
    //SE houver erro na execução
    echo"Erro ao excluir cliente: ".$stmt->error;
    }
    //7. Fecha o statement
    $stmt->close();
}else{
    //SE o ID não for passada corretamente na URL
    echo"ID do cliente não fornecido";
}
//8.Fechamos a conexão e redirecionamos de volta para listar-cliente.php
$conexao->close();

header("Location: listar-cliente.php");
exit();
?>
