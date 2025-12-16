<?php
    include'conexao-produto.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pedidos</title>
</head>
<body>
    <h1>Registro do pedidos</h1>
    <form action="" method="post">
    <label for="cliente">cliente</label>
    <select name="id_cliente">
        <option value="">selecione</option>
         <?php
        //consulta para buscar todos os clientes
        $sql='SELECT * FROM cliente ORDER BY nome_cliente';
        $resultado = $conexao->query($sql);
        // se 
        if($resultado->num_rows > 0){
            while($linha = $resultado->fetch_assoc()){
            echo '<option value=" '.$linha['id_cliente'].' "> '.$linha['nome_cliente'].' </option>';
            }
        }
        ?>
    </select>
    </form>
</body>
</html>