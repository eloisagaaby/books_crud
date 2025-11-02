<?php
include 'conexao.php';

$resultado = mysqli_query($con, "SELECT * FROM livros");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD Livros</title>
</head>
<body>
<h2>Lista de Livros</h2>

<a href="adicionar.php">Adicionar novo livro</a><br><br>

<table border="1" cellpadding="8">
<tr>
  <th>ID</th>
  <th>Título</th>
  <th>Autor</th>
  <th>Ano</th>
  <th>Ações</th>
</tr>

<?php while($linha = mysqli_fetch_assoc($resultado)) { ?>
<tr>
  <td><?php echo $linha['id']; ?></td>
  <td><?php echo $linha['titulo']; ?></td>
  <td><?php echo $linha['autor']; ?></td>
  <td><?php echo $linha['ano']; ?></td>
  <td>
    <a href="editar.php?id=<?php echo $linha['id']; ?>">Editar</a> |
    <a href="excluir.php?id=<?php echo $linha['id']; ?>" onclick="return confirm('Deseja realmente excluir?')">Excluir</a>
  </td>
</tr>
<?php } ?>

</table>
</body>
</html>