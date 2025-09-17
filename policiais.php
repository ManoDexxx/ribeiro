<?php
session_start();
include("conexao.php");
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

if(isset($_GET['excluir'])){
    $id = intval($_GET['excluir']);
    $conn->query("DELETE FROM policiais WHERE id=$id");
    header("Location: policiais.php");
    exit;
}

// Filtro
$filtro = "";
if(isset($_GET['buscar'])){
    $busca = $conn->real_escape_string($_GET['buscar']);
    $filtro = "WHERE re LIKE '%$busca%' OR qra LIKE '%$busca%'";
}

$res = $conn->query("SELECT * FROM policiais $filtro ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Policiais Cadastrados</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container p-4">
  <h2>Policiais Cadastrados</h2>

  <div class="mb-3 d-flex justify-content-between">
    <a href="admin.php" class="btn btn-secondary">⬅ Voltar ao Painel Admin</a>

    <form method="get" class="d-flex">
      <input type="text" name="buscar" class="form-control me-2" placeholder="Buscar por RE ou Nome" 
             value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
      <button type="submit" class="btn btn-info">Buscar</button>
    </form>
  </div>

  <table class="table table-dark table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>RE</th>
        <th>QRA</th>
        <th>Pelotão</th>
        <th>Companhia</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if($res->num_rows > 0){ ?>
        <?php while($p = $res->fetch_assoc()){ ?>
          <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo $p['re']; ?></td>
            <td><?php echo $p['qra']; ?></td>
            <td><?php echo $p['pelotao']; ?></td>
            <td><?php echo $p['companhia']; ?></td>
            <td>
              <a href="policiais.php?excluir=<?php echo $p['id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Tem certeza que deseja excluir este policial?');">
                 Excluir
              </a>
            </td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="6" class="text-center text-warning">Nenhum policial encontrado</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>
