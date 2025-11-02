<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "books_db";

$con = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$con) {
    die("❌ Erro de conexão: " . mysqli_connect_error());
} else {
    echo "✅ Conectado com sucesso ao banco de dados!";
}
?>