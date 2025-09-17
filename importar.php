<?php
session_start();
include("conexao.php");
if(!isset($_SESSION['admin'])){ header("Location: admin_login.php"); exit; }

if(isset($_POST['importar'])){
    $arquivo = $_FILES['arquivo']['tmp_name'];
    if($arquivo){
        if(($handle = fopen($arquivo, "r")) !== FALSE){
            $linha = 0;
            while(($dados = fgetcsv($handle, 1000, ";")) !== FALSE){
                // Se a planilha vier separada por vírgula, tenta também
                if(count($dados) == 1){
                    $dados = str_getcsv($dados[0], ",");
                }

                if($linha > 0){ // Ignora o cabeçalho
                    $re  = trim($dados[0]);
                    $qra = trim($dados[1]);
                    $pel = trim($dados[2]);
                    $cia = trim($dados[3]);

                    if($re != ""){
                        $sql = "INSERT INTO policiais (re,qra,pelotao,companhia) 
                                VALUES ('$re','$qra','$pel','$cia') 
                                ON DUPLICATE KEY UPDATE qra='$qra', pelotao='$pel', companhia='$cia'";
                        $conn->query($sql);
                    }
                }
                $linha++;
            }
            fclose($handle);
            echo "<script>alert('Importação concluída com sucesso!');window.location='admin.php';</script>";
        } else {
            echo "<script>alert('Erro ao abrir o arquivo!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Importar Banco</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">
<div class="container p-4">
  <h2>Importar Banco de Policiais</h2>
  <form method="post" enctype="multipart/form-data">
    <input type="file" name="arquivo" accept=".csv" class="form-control mb-2" required>
    <button type="submit" name="importar" class="btn btn-success">Importar</button>
    <a href="admin.php" class="btn btn-light">Voltar</a>
  </form>
  <p class="mt-3 text-warning">⚠️ O arquivo deve estar no formato CSV, com colunas: <b>RE, QRA, Pelotão, Companhia</b></p>
</div>
</body>
</html>
