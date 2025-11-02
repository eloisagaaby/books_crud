<?php
include 'conexao.php';

if(isset($_POST['salvar'])){
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano = $_POST['ano'];

    $sql = "INSERT INTO livros (titulo, autor, ano) VALUES ('$titulo', '$autor', '$ano')";
    mysqli_query($con, $sql);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Adicionar Livro</title>
</head>
<body>
<h2>Adicionar Novo Livro</h2>

<form method="post">
  <label>Título:</label><br>
  <input type="text" name="titulo" required><br><br>

  <label>Autor:</label><br>
  <input type="text" name="autor" required><br><br>

  <label>Ano:</label><br>
  <input type="number" name="ano" required><br><br>

  <input type="submit" name="salvar" value="Salvar">
</form>

<br>
<a href="index.php">Voltar</a>
</body>
</html>