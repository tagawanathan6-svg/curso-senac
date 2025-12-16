<?php
// incluir no arquivo a conexão
    include 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Clientes</title>
</head>
<body>
    <h2>Lista de Clientes </h2>
    <table border="1">
        <tr>
            <th>Nome</th>
            <th colspan="2">Operações</th>
        </tr>
       

        <?php
        //consulta para buscar todos os clientes
        $sql='SELECT * FROM cliente ORDER BY nome_cliente';

        $resultado = $conexao->query($sql);

        if($resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
                 echo '<tr>';
                    echo '<td>'. htmlspecialchars($linha['nome_cliente']). '</td>';
                    echo '<td><a href="#">Excluir</a></td>';
                    echo '<td><a href="#">Alterar</a></td>';
                echo '</tr>';
                                 
            }
        }
        ?>
    </table>
   
</body>
</html>