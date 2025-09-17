<?php session_start(); include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>SISTEMA DE ACESSO DE PEDESTRES GT/CPRv</title>
  <link rel="stylesheet" href="css/estilo.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light text-center">
  <div class="container d-flex flex-column justify-content-center align-items-center vh-100">
    <h2 class="mb-3">SISTEMA DE ACESSO DE PEDESTRES<br>GT/CPRv</h2>
    <img src="https://upload.wikimedia.org/wikipedia/commons/3/34/Logo_PMESP.png" width="120" class="mb-3">

    <form method="post">
      <div class="mb-3">
        <input type="text" name="re" class="form-control" placeholder="RE PMRv GUARDA (com traço e dígito)" required>
      </div>
      <div class="mb-3">
        <input type="password" name="senha" class="form-control" placeholder="Senha" required>
      </div>
      <button type="submit" name="login" class="btn btn-warning w-100">Entrar</button>
    </form>
    <br>
    <a href="admin_login.php" class="btn btn-outline-light">Entrar Admin</a>
  </div>
</body>
</html>

<?php
if (isset($_POST['login'])) {
    $re = trim($_POST['re']);
    $senha = $_POST['senha'];

    // Consulta segura
    $stmt = $conn->prepare("SELECT * FROM guardas WHERE re = ?");
    $stmt->bind_param("s", $re);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $guarda = $res->fetch_assoc();

        // Verifica senha com password_verify
        if (password_verify($senha, $guarda['senha'])) {
            $_SESSION['guarda'] = $guarda;
            header("Location: home.php");
            exit;
        } else {
            echo "<script>alert('RE ou Senha incorretos');</script>";
        }
    } else {
        echo "<script>alert('RE ou Senha incorretos');</script>";
    }
}

?>