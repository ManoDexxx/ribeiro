<?php
session_start();
include("conexao.php");
if(!isset($_SESSION['guarda']) && !isset($_SESSION['admin'])){ header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Visitante</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container p-4">
  <h2>Cadastrar Visitante</h2>
  <form method="post">
    <input type="text" name="re_rg" placeholder="RE/RG" class="form-control mb-2" required>
    <input type="text" name="nome" placeholder="Nome" class="form-control mb-2" required>
    <button class="btn btn-success">Cadastrar</button>
    <a href="admin.php" class="btn btn-light">Voltar</a>
  </form>
</div>
</body>
</html>

<?php
if($_POST){
    $re_rg = $_POST['re_rg'];
    $nome = $_POST['nome'];
    $sql = "INSERT INTO visitantes (re_rg,nome) VALUES ('$re_rg','$nome')";
    $conn->query($sql);
    echo "<script>alert('Visitante cadastrado!');window.location='admin.php';</script>";
}
?>