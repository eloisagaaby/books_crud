<?php
include 'conexao.php';

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT * FROM livros WHERE id=$id");
$livro = mysqli_fetch_assoc($result);

if(isset($_POST['atualizar'])){
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $ano = $_POST['ano'];

    $sql = "UPDATE livros SET titulo='$titulo', autor='$autor', ano='$ano' WHERE id=$id";
    mysqli_query($con, $sql);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Livro</title>
</head>
<body>
<h2>Editar Livro</h2>

<form method="post">
  <label>Título:</label><br>
  <input type="text" name="titulo" value="<?php echo $livro['titulo']; ?>" required><br><br>

  <label>Autor:</label><br>
  <input type="text" name="autor" value="<?php echo $livro['autor']; ?>" required><br><br>

  <label>Ano:</label><br>
  <input type="number" name="ano" value="<?php echo $livro['ano']; ?>" required><br><br>

  <input type="submit" name="atualizar" value="Atualizar">
</form>

<br>
<a href="index.php">Voltar</a>
</body>
</html>