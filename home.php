<?php
session_start();
include("conexao.php");
if(!isset($_SESSION['guarda'])){ header("Location: index.php"); exit; }
$guarda = $_SESSION['guarda']['nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Controle de Acesso</title>
  <link rel="stylesheet" href="css/estilo.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container p-4">
  <h3>Bem-vindo, Policial: <?php echo $guarda; ?></h3>
  <form method="post" class="mt-4">
    <input type="text" name="re_rg" class="form-control mb-2" placeholder="Digite RE ou RG" required>
    <button type="submit" name="buscar" class="btn btn-warning">Buscar</button>
    <a href="visitante.php" class="btn btn-light">Cadastrar Visitante</a>
    <a href="logout.php" class="btn btn-danger">Sair</a>
  </form>

<?php
if(isset($_POST['buscar'])){
    $re_rg = trim($_POST['re_rg']);
    $pessoa = null;
    $origem = "";

    // 1 - Tenta encontrar na tabela policiais
    $sql = "SELECT re AS re_rg, qra AS nome, pelotao, companhia FROM policiais WHERE re = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $re_rg);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $pessoa = $res->fetch_assoc();
        $origem = "policial";
    } else {
        // 2 - Se não achou, tenta nos visitantes
        $sql = "SELECT re_rg, nome, '-' AS pelotao, '-' AS companhia FROM visitantes WHERE re_rg = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $re_rg);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows > 0){
            $pessoa = $res->fetch_assoc();
            $origem = "visitante";
        }
    }

    if($pessoa){
        echo "<div class='card bg-secondary p-3 mt-3'>
                <p><b>Nome:</b> {$pessoa['nome']}</p>
                <p><b>RE/RG:</b> {$pessoa['re_rg']}</p>
                <p><b>Pelotão:</b> {$pessoa['pelotao']}</p>
                <p><b>Companhia:</b> {$pessoa['companhia']}</p>
                <form method='post'>
                  <input type='hidden' name='re_rg' value='{$pessoa['re_rg']}'>
                  <input type='hidden' name='nome' value='{$pessoa['nome']}'>
                  <input type='hidden' name='pelotao' value='{$pessoa['pelotao']}'>
                  <input type='hidden' name='companhia' value='{$pessoa['companhia']}'>
                  <button name='entrada' class='btn btn-success'>Confirmar Entrada</button>
                  <button name='saida' class='btn btn-danger'>Confirmar Saída</button>
                </form>
              </div>";
    } else {
        echo "<p class='mt-3 text-warning'>Não encontrado. Cadastre como visitante.</p>";
    }
}

if(isset($_POST['entrada']) || isset($_POST['saida'])){
    $re_rg = $_POST['re_rg'];
    $nome = $_POST['nome'];
    $pelotao = $_POST['pelotao'] ?? "-";
    $companhia = $_POST['companhia'] ?? "-";
    $tipo = isset($_POST['entrada']) ? 'entrada' : 'saida';

    $sql = "INSERT INTO registros (re_rg,nome,pelotao,companhia,tipo,guarda) 
            VALUES (?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $re_rg, $nome, $pelotao, $companhia, $tipo, $guarda);
    $stmt->execute();

    echo "<script>alert('Registro de $tipo efetuado com sucesso!');window.location='home.php';</script>";
}
?>
</div>
</body>
</html>
