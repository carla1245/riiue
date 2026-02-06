<?php
include "../controle/conexao.php";
include "menuconsulta.php";

$data_inicio = $_GET['data_inicio'] ?? null;
$data_fim    = $_GET['data_fim'] ?? null;

$resultado = null;

if ($data_inicio && $data_fim) {

  $sql = "
  SELECT
    i.id,
    i.data_inspecao,
    i.objetivo,
    e.nome_fantasia,
    e.municipio,
    e.possui_licenca,
    e.validade_licenca,

    CONCAT_WS(', ',
      t1.nome_tecnico,
      t2.nome_tecnico,
      t3.nome_tecnico
    ) AS inspetores

  FROM inspecoes i

  JOIN identestabelecimentos e
    ON e.cnpj_cnes = i.cnpj_cnes

  LEFT JOIN equipe_inspecao t1 ON t1.id = i.inspetor1
  LEFT JOIN equipe_inspecao t2 ON t2.id = i.inspetor2
  LEFT JOIN equipe_inspecao t3 ON t3.id = i.inspetor3

  WHERE i.data_inspecao BETWEEN ? AND ?
  ORDER BY i.data_inspecao DESC
";



  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ss", $data_inicio, $data_fim);
  $stmt->execute();
  $resultado = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Consulta por CNES</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">


<style>
body { background-color: #f6f8fa; }
.card { border-radius: 12px; }
.inspecao-btn { border-radius: 20px; }

body {
  background-color: #f6f8fa;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
  border-radius: 12px;
}

h4, h5, h6 {
  letter-spacing: 0.3px;
}

.inspecao-btn {
  border-radius: 20px;
}
</style>


</head>
</head>
<div class="conteudo-principal">
  <div class="container py-5">

    <h2 class="fw-bold text-primary mb-4 text-center">
      Consulta por Inspeção
    </h4>
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <form method="GET">
      <div class="row g-3">
        <div class="col-md-4">
         <h4> <label class="form-label">Data inicial</label>
          <input type="date" name="data_inicio" class="form-control" required>
        </div>

        <div class="col-md-4">
           <h4><label class="form-label">Data final</label>
          <input type="date" name="data_fim" class="form-control" required>
        </div>

        <div class="col-md-4 d-grid align-items-end">
          <button class="btn btn-primary">
            Consultar
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php if ($resultado && $resultado->num_rows > 0): ?>
  <?php while ($row = $resultado->fetch_assoc()): ?>

   <div class="card mb-3 shadow-sm">
  <div class="card-body">

    <h5 class="fw-bold mb-1">
      <?= htmlspecialchars($row['nome_fantasia']) ?>
    </h5>

    <p class="text-muted mb-3">
      <?= htmlspecialchars($row['municipio']) ?>
    </p>

    <div class="row g-3">

      <div class="col-md-4">
        <p class="mb-1">
          <strong>Data da inspeção</strong><br>
          <?= date('d/m/Y', strtotime($row['data_inspecao'])) ?>
        </p>
      </div>

      <div class="col-md-4">
        <p class="mb-1">
          <strong>Licença Sanitária</strong><br>
          <span class="badge <?= $row['possui_licenca'] === 'Sim' ? 'bg-success' : 'bg-danger' ?>">
            <?= htmlspecialchars($row['possui_licenca']) ?>
          </span>
        </p>

        <?php if ($row['validade_licenca']): ?>
          <small class="text-muted">
            válida até <?= date('d/m/Y', strtotime($row['validade_licenca'])) ?>
          </small>
        <?php endif; ?>
      </div>

      <div class="col-md-4">
        <p class="mb-1">
          <strong>Inspetores</strong><br>
          <?= htmlspecialchars($row['inspetores'] ?? 'Não informado') ?>
        </p>
      </div>

    </div>

    <hr>

    <p class="mb-0">
      <strong>Objetivo da inspeção</strong><br>
      <?= nl2br(htmlspecialchars($row['objetivo'])) ?>
    </p>

  </div>
</div>

  <?php endwhile; ?>
<?php elseif ($data_inicio): ?>
  <div class="alert alert-warning">
    Nenhuma inspeção encontrada no período informado.
  </div>
<?php endif; ?>
  </div>
</div>

</body>
</html>