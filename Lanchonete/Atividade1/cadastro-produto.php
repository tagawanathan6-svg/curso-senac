<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Cadastro produto</title>
    <style>
        body{
            background-color: antiquewhite;
            color: black;
            text-align: center;
        }
        label{
            text-transform: uppercase;
        }
        button{
            background-color: rgba(186, 223, 180, 1);
            color: white;
            padding: 10px 20px;
            margin: 20px;
            text-decoration: none;
            border-radius: 10px;
            border: 2px solid rgba(219, 212, 200, 1);
            text-transform: uppercase;
            box-shadow: 2px 2px 4px black rgba(0, 0, 0,0,0.4);
        }
        input{
            background-color: rgba(125, 119, 103, 1);
            color: white;
            padding: 10px 50px;
            margin: 20px;
            text-decoration: none;
            border-radius: 10px;
            border: 2px solid rgb(185, 174, 154);
            text-transform: uppercase;
            box-shadow: 2px 2px 4px black rgba(0, 0, 0,0,0.4);
        }
    </style>
</head>
<body>
    <h2>Cadastrar Novo Produto</h2>
    <form action="processo-produto.php" method="post">
    <label for="produto">produto</label><br>
    <input type="text" id="produto" name="nome_produto" required><br><br>

    <label for="desc">descrição</label><br>
    <input type="text" id="desc" name="desc_produto" required><br><br>

 <label for="preco">preço</label><br>
    <input type="number" id="preco" name="preco_produto" required><br><br>

     <label for="estoque">estoque</label><br>
    <input type="number" id="estoque" name="estoque-produto" required><br><br>
    <button type="submit">Salvar</button>


    </form>
</body>
</html>