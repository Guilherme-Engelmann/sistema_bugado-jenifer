<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cpf = $_POST['cpf']; // Ponto e vírgula adicionado

    // Validação dos campos (Regra 1: Obrigatoriedade)
    if (empty($nome) || empty($cpf)) {
        $feedback = "Erro: Nome e CPF são obrigatórios!";
    } else {
        // Implementação de Prepared Statements para Segurança (Regra 4)
        $stmt = $conn->prepare("INSERT INTO clientes (nome, cpf) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome, $cpf);
        
        if ($stmt->execute()) {
            // Feedback de sucesso (Regra 3)
            header('Location: index.php?msg=sucesso_cadastro');
            exit;
        } else {
            // Feedback de falha (Regra 3)
            $feedback = "Erro ao cadastrar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cadastro</title>
</head>
<body>
  <h1>Cadastrar Cliente</h1>
  
  <?php if (isset($feedback)): ?>
    <p style="color: red;"><?php echo $feedback; ?></p>
  <?php endif; ?>
  
  <form method="post">
    <label>Nome:<br><input type="text" name="nome" required></label><br><br>
    <label>CPF:<br><input type="text" name="cpf" required></label><br><br>
    <button type="submit">Salvar</button> </form>

  <p><a href="index.php">Voltar</a></p> </body>
</html>