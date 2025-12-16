<?php
// incluir no arquivo a conexão
include 'conexao-produto.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Produto</title>
</head>
<body>
    <h2>Lista de clientes</h2>
    <table border="1">
        <tr>
            <th>Produto</th>
            <th colspan="2">Operações</th>
        </tr>
        

    <?php
//consulta para buscar todos os clientes
$sql='SELECT * FROM `produto` ORDER BY nome_produto';
$sql='SELECT * FROM `produto` ORDER BY desc_produto';
$sql='SELECT * FROM `produto` ORDER BY preco_produto';
$resultado = $conexao->query($sql);

if($resultado->num_rows > 0){
    while($linha = $resultado->fetch_assoc()){
      echo '<tr>';
         echo  '<td>'. htmlspecialchars($linha['nome_produto']).'</td>';
         echo '<td><a href="#">Excluir</a></td>';
        echo '<td><a href="#">Alterar</a></td>';
       echo '</tr>';
       
    }
}

?>
    </table>
</body>
</html>































