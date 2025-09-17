<?php
session_start();
include "conexao.php"; // arquivo com $conn = new mysqli(...);

// segurança: só admin pode acessar
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php"); // ou admin_login.php conforme seu projeto
    exit;
}

// nome do admin (se armazenado na sessão)
$admin_name = is_array($_SESSION['admin']) ? ($_SESSION['admin']['nome'] ?? 'Administrador') : 'Administrador';

/* Recebe filtros */
$nome_re = trim($_GET['nome_re'] ?? '');
$tipo    = trim($_GET['tipo'] ?? ''); // '' | 'entrada' | 'saida'

/* Monta query com parâmetros dinamicamente (prepared statement) */
$sql = "SELECT id, re_rg, nome, pelotao, companhia, tipo, data_hora, guarda FROM registros WHERE 1=1 ";
$params = [];
$types  = "";

if ($nome_re !== "") {
    $sql .= " AND (nome LIKE ? OR re_rg LIKE ?) ";
    $params[] = "%{$nome_re}%";
    $params[] = "%{$nome_re}%";
    $types .= "ss";
}
if ($tipo === "entrada" || $tipo === "saida") {
    $sql .= " AND tipo = ? ";
    $params[] = $tipo;
    $types .= "s";
}

$sql .= " ORDER BY data_hora DESC LIMIT 1000";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Erro na preparação da consulta: " . $conn->error);
}

/* bind dynamic params (se houver) */
if (!empty($params)) {
    // criar referências para bind_param
    $bind_names = [];
    $bind_names[] = $types;
    for ($i = 0; $i < count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array(array($stmt, 'bind_param'), $bind_names);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Painel do Admin — GT/CPRv</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#0f1720; color:#fff; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding-bottom:40px; }
    .card-pmrv{ background:linear-gradient(180deg,#111827,#0b1220); border-radius:12px; border:1px solid #1f2937; box-shadow:0 8px 30px rgba(2,6,23,.6); }
    .btn-pmrv{ background:#f4d03f; color:#000; font-weight:700; }
    .text-amarelo{ color:#f4d03f; }
    .table thead th{ background:#111827; color:#f4d03f; border-bottom:1px solid #2b2b2b; }
    .small-muted{ color:#9ca3af; }
  </style>
</head>
<body>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h3 class="mb-0">Painel do Admin <small class="small-muted">GT/CPRv</small></h3>
        <div class="small-muted">Logado como: <strong class="text-amarelo"><?=htmlspecialchars($admin_name)?></strong></div>
      </div>
      <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-outline-light btn-sm">Tela do sistema</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Sair</a>
      </div>
    </div>

    <div class="card card-pmrv p-3 mb-3">
      <form class="row g-2" method="get" role="search">
        <div class="col-md-5">
          <label class="form-label small-muted">Filtrar por Nome ou RE/RG</label>
          <input name="nome_re" class="form-control" value="<?=htmlspecialchars($nome_re)?>" placeholder="Nome ou RE/RG">
        </div>
        <div class="col-md-3">
          <label class="form-label small-muted">Tipo</label>
          <select name="tipo" class="form-select">
            <option value="">Todos</option>
            <option value="entrada" <?= $tipo==='entrada' ? 'selected' : '' ?>>Entradas</option>
            <option value="saida" <?= $tipo==='saida' ? 'selected' : '' ?>>Saídas</option>
          </select>
        </div>
        <div class="col-md-2 d-grid">
          <label class="form-label">&nbsp;</label>
          <button class="btn btn-pmrv">Filtrar</button>
        </div>
        <div class="col-md-2 d-grid">
          <label class="form-label">&nbsp;</label>
          <a href="admin.php" class="btn btn-outline-light">Limpar</a>
        </div>
      </form>
    </div>

    <div class="card card-pmrv p-3 mb-3">
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-pmrv" href="importar.php">Importar Banco</a>
        <!--<a class="btn btn-outline-light" href="cadastro_adm.php">Cadastrar novo ADM</a>-->
        <a class="btn btn-outline-light" href="visitanteadm.php">Cadastrar Pessoa</a>
        <a class="btn btn-outline-light" href="cadastrar_guardas.php">Cadastrar PMRv da Guarda</a>
        <a class="btn btn-outline-light" href="policiais.php">Policias cadastrados</a>
        <a class="btn btn-outline-light" href="visitanteslista.php">Visitantes cadastrados</a>
      </div>
    </div>

    <div class="card card-pmrv p-3">
      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle">
          <thead>
            <tr>
              <th>Nome</th>
              <th>RE/RG</th>
              <th>Pelotão</th>
              <th>Companhia</th>
              <th>Tipo</th>
              <th>Data e Hora</th>
              <th>PMRv Guarda</th>
            </tr>
          </thead>
          <tbody>
            <?php if($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?=htmlspecialchars($row['nome'])?></td>
                  <td><?=htmlspecialchars($row['re_rg'])?></td>
                  <td><?=htmlspecialchars($row['pelotao'])?></td>
                  <td><?=htmlspecialchars($row['companhia'])?></td>
                  <td class="<?= $row['tipo']==='entrada' ? 'text-success' : 'text-danger' ?>"><strong><?=strtoupper($row['tipo'])?></strong></td>
                  <td><?=date('d/m/Y H:i', strtotime($row['data_hora']))?></td>
                  <td><?=htmlspecialchars($row['guarda'])?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center small-muted">Nenhum registro encontrado.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="text-muted small text-center mt-3">Exibindo até 1000 registros mais recentes.</div>
  </div>
</body>
</html>
