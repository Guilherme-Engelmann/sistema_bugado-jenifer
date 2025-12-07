// ... (Código anterior)

$sql = "SELECT * FROM clientes";
// CORREÇÃO: Variável de resultado estava $result, mas o loop usava $results
$results = mysqli_query($conn, $sql); 

// Adicionado código para exibir feedback (Regra 3)
$feedback_msg = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'sucesso_cadastro') {
        $feedback_msg = "Cliente cadastrado com sucesso!";
    } elseif ($_GET['msg'] === 'sucesso_edicao') {
        $feedback_msg = "Cliente editado com sucesso!";
    } elseif ($_GET['msg'] === 'sucesso_exclusao') {
        $feedback_msg = "Cliente excluído com sucesso!";
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Lista de Clientes</title>
</head>
<body>
  <h1>Clientes</h1>
  <a href="cadastro.php">Cadastrar novo</a>
  
  <?php if (!empty($feedback_msg)): ?>
    <p style="color: green; font-weight: bold;"><?php echo $feedback_msg; ?></p>
  <?php endif; ?>
  
  <table border="1" cellpadding="5" cellspacing="0">
    <tr><th>ID</th><th>Nome</th><th>CPF</th><th>Ações</th></tr>
    <?php
    // CORREÇÃO: Variável usada no loop corrigida para $results
    if ($results) { 
// ... (restante do código)