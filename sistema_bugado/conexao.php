<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";
$pass = "";
$db   = "manutencao";

// ANTES: $conn = mysqli_connect($server, $user, $pass, $db);
// DEPOIS:
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão: " . mysqli_connect_error());
}
?>