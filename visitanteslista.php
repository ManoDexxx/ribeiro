<?php
session_start();
include("conexao.php");
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

if(isset($_GET['excluir'])){
    $id = intval($_GET['excluir']);
    $conn->query("DELETE FROM visitantes WHERE id=$id");
    header("Location: visitantes_lista.php");
    exit;
}

// Filtro
$filtro = "";
if(isset($_GET['buscar'])){
    $busca = $conn->real_escape_string($_GET['buscar']);
    $filtro = "WHERE re_rg LIKE '%$busca%' OR nome LIKE '%$busca%'";
}

$res = $conn->query("SELECT * FROM visitantes $filtro ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Visitantes Cadastrados</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container p-4">
  <h2>Visitantes Cadastrados</h2>

  <div class="mb-3 d-flex justify-content-between">
    <a href="admin.php" class="btn btn-secondary">⬅ Voltar ao Painel Admin</a>

    <form method="get" class="d-flex">
      <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por RE/RG ou Nome" 
             value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
      <button type="submit" class="btn btn-info">Buscar</button>
    </form>
  </div>

  <table class="table table-dark table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>RE/RG</th>
        <th>Nome</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if($res->num_rows > 0){ ?>
        <?php while($v = $res->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $v['id']; ?></td>
            <td><?php echo $v['re_rg']; ?></td>
            <td><?php echo $v['nome']; ?></td>
            <td>
              <a href="visitanteslista.php?excluir=<?php echo $v['id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Tem certeza que deseja excluir este visitante?');">
                 Excluir
              </a>
            </td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="4" class="text-center text-warning">Nenhum visitante encontrado</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
