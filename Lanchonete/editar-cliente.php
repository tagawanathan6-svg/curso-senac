<?php
include 'conexao.php'; // Inclui a conexão com o banco

$cliente = null;
$mensagem = '';

// Verifica se o ID foi passado via GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_cliente = intval($_GET['id']);
    
    // SQL para buscar os dados atuais do cliente
    $sql_busca = "SELECT id_cliente, nome_cliente FROM cliente WHERE id_cliente = ?";
    $stmt_busca = $conexao->prepare($sql_busca);
    $stmt_busca->bind_param("i", $id_cliente);
    $stmt_busca->execute();
    $resultado = $stmt_busca->get_result();
    
    if ($resultado->num_rows == 1) {
        // Atribui os dados do cliente à variável $cliente
        $cliente = $resultado->fetch_assoc();
    } else {
        $mensagem = "Cliente não encontrado.";
    }
    $stmt_busca->close();

} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Se a requisição for POST, o formulário de edição foi enviado
    
    // 2. Processar a Edição (POST)
    $id_cliente = intval($_POST['id_cliente']);
    $novo_nome = trim($_POST['nome_cliente']); // Usa trim para remover espaços em branco
    
    if (empty($novo_nome)) {
        $mensagem = "O nome do cliente não pode ser vazio.";
    } else {
        // SQL para atualizar (UPDATE) os dados
        $sql_update = "UPDATE cliente SET nome_cliente = ? WHERE id_cliente = ?";
        $stmt_update = $conexao->prepare($sql_update);
        
        // 'si' indica string (nome) e integer (id)
        $stmt_update->bind_param("si", $novo_nome, $id_cliente);
        
        if ($stmt_update->execute()) {
            $mensagem = "Cliente **" . htmlspecialchars($novo_nome) . "** atualizado com sucesso!";
            
            // Recarrega os dados do cliente após a atualização para exibir o novo nome no formulário
            // (Isso é opcional, mas melhora a experiência do usuário)
            $sql_busca_atualizada = "SELECT id_cliente, nome_cliente FROM cliente WHERE id_cliente = ?";
            $stmt_busca_atualizada = $conexao->prepare($sql_busca_atualizada);
            $stmt_busca_atualizada->bind_param("i", $id_cliente);
            $stmt_busca_atualizada->execute();
            $cliente = $stmt_busca_atualizada->get_result()->fetch_assoc();
            $stmt_busca_atualizada->close();
            
        } else {
            $mensagem = "Erro ao atualizar cliente: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
} else {
    // Caso a página seja acessada sem ID e sem POST
    $mensagem = "ID do cliente não especificado.";
}

// Fecha a conexão antes de renderizar o HTML
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Editar Cliente</h2>

    <?php 
   
    
    // Se os dados do cliente foram carregados com sucesso, exibe o formulário
    if ($cliente) {
    ?>
    
    <form action="editar-cliente.php" method="POST">
        
        <input type="hidden" name="id_cliente" value="<?php echo htmlspecialchars($cliente['id_cliente']); ?>">
        
        <label for="nome">ID Cliente:</label>
        <input type="text" value="<?php echo htmlspecialchars($cliente['id_cliente']); ?>" disabled><br><br>
        
        <label for="nome">Nome do Cliente:</label>
        <input type="text" id="nome" name="nome_cliente" value="<?php echo htmlspecialchars($cliente['nome_cliente']); ?>" required><br><br>
        
        <button type="submit">Salvar Edição</button>
    </form>
    
    <?php
    } // Fim do if ($cliente)

     // Exibe a mensagem de sucesso ou erro, se houver
    if (!empty($mensagem)) {
        $class = (strpos($mensagem, 'OK') !== false) ? 'success' : 'error';
        echo "<div class='message $class'>$mensagem</div>";
        
    ?>
     <script>
            setTimeout(function () {
                window.location.href = "listar-cliente.php";

            }, 2000); 
        </script>
    
    <?php
    }
    ?>

    

    <br>
    <p><a href="listar-cliente.php">← Voltar para a Lista de Clientes</a></p>
</body>
</html>