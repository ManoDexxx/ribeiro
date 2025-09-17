<?php
session_start();
include "conexao.php";

// segurança: só admin pode acessar
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $re     = trim($_POST['re']);
    $nome   = trim($_POST['nome']);
    $senha  = $_POST['senha'];
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    if ($re && $nome && $senha) {
        $stmt = $conn->prepare("INSERT INTO guardas (re, nome, senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $re, $nome, $senha_hash);

        if ($stmt->execute()) {
            $mensagem = "<div class='alert alert-success'>Guarda cadastrado com sucesso!</div>";
        } else {
            $mensagem = "<div class='alert alert-danger'>Erro: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        $mensagem = "<div class='alert alert-warning'>Preencha todos os campos!</div>";
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Cadastrar PMRv da Guarda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#0f1720; color:#fff; }
    .card { background:linear-gradient(180deg,#111827,#0b1220); border:1px solid #1f2937; }
    .btn-pmrv { background:#f4d03f; color:#000; font-weight:700; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card p-4 mx-auto" style="max-width:500px;">
    <h3 class="text-center mb-3">Cadastrar PMRv da Guarda</h3>
    <?= $mensagem ?>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">RE PMRv</label>
        <input type="text" name="re" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-pmrv">Cadastrar</button>
        <a href="admin.php" class="btn btn-outline-light">Voltar</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
