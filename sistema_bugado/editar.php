<?php
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    die('ID não informado');
}

$id = $_GET['id'];

// Uso de Prepared Statement para obter dados (Segurança - Regra 4)
$stmt_select = $conn->prepare("SELECT nome, cpf FROM clientes WHERE id = ?");
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();
$row = $result->fetch_assoc();
$stmt_select->close();

// Se não encontrar o cliente, redireciona
if (!$row) {
    header('Location: index.php');
    exit;
}

$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf'];

    // Validação dos campos (Regra 1: Obrigatoriedade)
    if (empty($nome) || empty($cpf)) {
        $feedback = "Erro: Nome e CPF são obrigatórios!";
    } else {
        // Correção de Inversão de Campos e Uso de Prepared Statement (Segurança - Regra 4)
        // ANTES: $sql_update = "UPDATE clientes SET nome = '$cpf', cpf = '$nome' WHERE id = $id";
        // DEPOIS:
        $stmt_update = $conn->prepare("UPDATE clientes SET nome = ?, cpf = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $nome, $cpf, $id);
        
        if ($stmt_update->execute()) {
            // Feedback de sucesso (Regra 3) e Redirecionamento
            header('Location: index.php?msg=sucesso_edicao');
            exit;
        } else {
             $feedback = "Erro ao atualizar: " . $stmt_update->error;
        }
        $stmt_update->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Editar Cliente</title>
</head>
<body>
  <h1>Editar</h1>
   <?php if (!empty($feedback)): ?>
    <p style="color: red;"><?php echo $feedback; ?></p>
  <?php endif; ?>
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>" required></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" value="<?php echo htmlspecialchars($row['cpf']); ?>" required></label><br><br>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="index.php">Voltar</a></p>
</body>
</html>