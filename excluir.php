<?php
include 'conexao.php';

$id = $_GET['id'];
mysqli_query($con, "DELETE FROM livros WHERE id=$id");

header("Location: index.php");
?>