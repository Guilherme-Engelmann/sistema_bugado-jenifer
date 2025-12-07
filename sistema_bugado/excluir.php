<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

// Adicionada Confirmação (Requisito Esperado)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_exclusao'])) {
    
    // Correção da Query: Adicionar WHERE id = $id (Falha Crítica)
    // ANTES: $sql = "DELETE FROM clientes";
    // DEPOIS (usando Prepared Statement para Segurança - Regra 4):
    $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Correção do Redirecionamento (Requisito Esperado)
        header('Location: index.php?msg=sucesso_exclusao');
        exit;
    } else {
        die("Erro ao excluir: " . $stmt->error);
    }
    $stmt->close();
}
// Se for GET, exibe a tela de confirmação
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Confirmar Exclusão</title>
</head>
<body>
  <h1>Confirmação de Exclusão</h1>
  <p>Tem certeza que deseja excluir o cliente com ID: **<?php echo htmlspecialchars($id); ?>**?</p>
  
  <form method="post">
    <input type="hidden" name="confirmar_exclusao" value="sim">
    <button type="submit" style="color: red;">Sim, Excluir Cliente</button>
  </form>
  
  <p><a href="index.php">Não, Voltar para Lista</a></p>
</body>
</html>