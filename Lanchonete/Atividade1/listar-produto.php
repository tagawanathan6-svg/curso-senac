<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de produtos</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table{
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th{
            background-color: #f2f2f2;
        }

        .btn-editar{
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-excluir{
            background-color: #f44336;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-editar:hover, .btn-excluir:hover {opacity: 0.8;}
    </style>
</head>
<body>
    <h2>Produtos Cadastrados</h2>

    <?php
    // Inclui o arquivo de conexao
    include 'conexao-produto.php';

    //Comando SQL para selecionar os clientes
    $sql = "SELECT id_produto, nome_produto, preco_produto FROM produto ORDER BY id_produto ASC";

    //Executa a consulta
    $resultado = $conexao->query($sql);

    if ($resultado -> num_rows > 0){
        //este trecho não vai se repetir
        echo "<table>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Nome do produto";
        echo "<th>Ação (Editar)</th>";
        echo "<th>Ação (Excluir)</th>";
        echo "</tr>";

        //Itera sobre cada linha de resultado (cada cliente)
        while($linha = $resultado->fetch_assoc()){
            echo "<tr>";
            echo "<td>" . $linha["id_produto"] . "</td>";
            echo "<td>" . $linha["nome_produto"] . "</td>";

            //Botão de EDITAr cliente: envia o ID para "editar-cliente.php"
            echo "<td><a href='editar-produto.php?id=" . $linha["id_produto"] . "'class='btn-editar'>Editar</a></td>";

            //Botão Excluir: Envia o ID para o arquivo "excluir-cliente.php" e pede confirmação via JavaScript
            echo "<td><a href='excluir-produto.php?id=" . $linha["id_produto"] . "'class='btn-excluir' onclick=\"return confirm('Tem certeza que deseja excluir o produto " . $linha["nome_produto"] . "?');\">Excluir</a></td>";

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Nenhum produto encontrado no banco de dados.</p>";
    }

    $conexao->close();

    ?>
    <br>
    <p><a href="cadastro-produto.php">Voltar para o cadastro</a></p>
</body>
</html>