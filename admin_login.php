<?php session_start(); include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link rel="stylesheet" href="css/estilo.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light text-center">
<div class="container d-flex flex-column justify-content-center align-items-center vh-100">
  <h2>Login Admin</h2>
  <form method="post">
    <div class="mb-3"><input type="text" name="re" class="form-control" placeholder="Usuário" required></div>
    <div class="mb-3"><input type="password" name="senha" class="form-control" placeholder="Senha" required></div>
    <button type="submit" name="login" class="btn btn-warning w-100">Entrar</button>
  </form>
</div>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    $re = $_POST['re'];
    $senha = md5($_POST['senha']);
    $sql = "SELECT * FROM usuarios WHERE re='$re' AND senha='$senha' AND tipo='admin'";
    $res = $conn->query($sql);

    if ($res->num_rows > 0) {
        $_SESSION['admin'] = $res->fetch_assoc();
        header("Location: admin.php");
    } else {
        echo "<script>alert('Usuário ou Senha incorretos');</script>";
    }
}
?>