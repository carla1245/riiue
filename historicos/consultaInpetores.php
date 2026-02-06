<?php
include "../controle/conexao.php";
include 'menuconsulta.php';
$inspetorSelecionado = $_GET['inspetor'] ?? '';


// Consulta todos os inspetores e as inspeções que participaram
$sql = "
SELECT 
    ei.id AS id_inspetor,
    ei.nome_tecnico,
    ei.categoria_profissional,
    i.id AS id_inspecao,
    i.data_inspecao,
    i.objetivo AS tipo_licenca,
    ie.nome_fantasia AS hospital,
    ie.municipio
FROM equipe_inspecao ei
JOIN inspecao_inspetores ii ON ei.id = ii.id_inspetor
JOIN inspecoes i ON ii.id_inspecao = i.id
JOIN identestabelecimentos ie ON i.cnpj_cnes = ie.cnpj_cnes
";

if (!empty($inspetorSelecionado)) {
    $sql .= " WHERE ei.id = " . intval($inspetorSelecionado);
}

$sql .= " ORDER BY ei.nome_tecnico, i.data_inspecao";


$result = $conn->query($sql);

// Organiza os dados em hierarquia: inspetor -> inspeções
$relatorio = [];
while($row = $result->fetch_assoc()){
    $inspetor = $row['nome_tecnico'];
    if(!isset($relatorio[$inspetor])){
        $relatorio[$inspetor] = [
            'categoria' => $row['categoria_profissional'],
            'inspecoes' => []
        ];
    }
    $relatorio[$inspetor]['inspecoes'][] = [
        'hospital' => $row['hospital'],
        'municipio' => $row['municipio'],
        'data' => $row['data_inspecao'],
        'tipo_licenca' => $row['tipo_licenca']
    ];
}
$inspetores = [];
$sqlInspetores = "SELECT id, nome_tecnico FROM equipe_inspecao ORDER BY nome_tecnico";
$resInsp = $conn->query($sqlInspetores);

while ($row = $resInsp->fetch_assoc()) {
    $inspetores[] = $row;
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatório de Inspetores</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background-color: #f6f8fa; }
.card { border-radius: 12px; }
</style>
</head>

<body>
  <body>
<div class="conteudo-principal">
  <div class="container py-5">

    <h3 class="fw-bold text-primary mb-4">
      <i class="bi bi-people-fill"></i>
      Inspetores e Inspeções Realizadas
    </h3>
    <form method="get" class="row g-3 mb-4">
  <div class="col-md-6">
    <label class="form-label fw-semibold">Inspetor</label>
    <select name="inspetor" class="form-select">
      <option value="">-- Todos os inspetores --</option>
      <?php foreach ($inspetores as $insp): ?>
        <option value="<?= $insp['id']; ?>"
          <?= ($inspetorSelecionado == $insp['id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($insp['nome_tecnico']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-3 d-flex align-items-end">
    <button type="submit" class="btn btn-primary w-100">
      <i class="bi bi-search"></i> Buscar
    </button>
  </div>
</form>


    <?php foreach ($relatorio as $nome => $dados): ?>
      <div class="card mb-4 shadow-sm">
        <div class="card-body">

          <h5 class="fw-bold mb-1">
            <?= htmlspecialchars($nome) ?>
          </h5>
          <p class="text-muted mb-3">
            <?= htmlspecialchars($dados['categoria']) ?>
          </p>

          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Hospital</th>
                  <th>Município</th>
                  <th>Data</th>
                  <th>Tipo de Licença</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($dados['inspecoes'] as $insp): ?>
                <tr>
                  <td><?= htmlspecialchars($insp['hospital']) ?></td>
                  <td><?= htmlspecialchars($insp['municipio']) ?></td>
                  <td><?= date("d/m/Y", strtotime($insp['data'])) ?></td>
                  <td><?= htmlspecialchars($insp['tipo_licenca']) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>
</body>
</html>
