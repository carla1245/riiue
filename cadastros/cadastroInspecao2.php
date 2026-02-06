<?php
include "../controle/conexao.php";

/* ================= VARIÁVEIS ================= */
$cnpj_cnes   = $_POST['cnpj_cnes'] ?? $_GET['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;

$estabelecimento = null;
$inspecoes = [];

/* ================= BUSCA INSPETORES ================= */
$inspetores = [];
$res = $conn->query("SELECT id, nome_tecnico FROM equipe_inspecao ORDER BY nome_tecnico");
while ($row = $res->fetch_assoc()) {
    $inspetores[] = $row;
}

/* ================= BUSCAR ESTABELECIMENTO ================= */
if ($cnpj_cnes && !$id_inspecao) {

    $stmt = $conn->prepare("
        SELECT nome_fantasia, municipio, endereco, telefone
        FROM identestabelecimentos
        WHERE cnpj_cnes = ?
    ");
    $stmt->bind_param("s", $cnpj_cnes);
    $stmt->execute();
    $estabelecimento = $stmt->get_result()->fetch_assoc();

    $stmt2 = $conn->prepare("
        SELECT id, data_inspecao
        FROM inspecoes
        WHERE cnpj_cnes = ?
        ORDER BY data_inspecao DESC
    ");
    $stmt2->bind_param("s", $cnpj_cnes);
    $stmt2->execute();
    $inspecoes = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
}

/* ================= SALVAR INSPEÇÃO ================= */
if (isset($_POST['criar_inspecao'])) {

    $objetivo = $_POST['objetivo'];
    $data = $_POST['data_inspecao'];
    $responsavel = $_POST['responsavel'];
    $inspetor1 = $_POST['inspetor1'] ?? null;
    $inspetor2 = $_POST['inspetor2'] ?? null;
    $inspetor3 = $_POST['inspetor3'] ?? null;

    $stmt = $conn->prepare("
        INSERT INTO inspecoes
        (cnpj_cnes, objetivo, data_inspecao, profissional_responsavel, inspetor1, inspetor2, inspetor3)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->bind_param(
        "issssss",
        $cnpj_cnes,
        $objetivo,
        $data,
        $responsavel,
        $inspetor1,
        $inspetor2,
        $inspetor3
    );
    $stmt->execute();

    $id_inspecao = $stmt->insert_id;

    header("Location: cadastroInspecao2.php?cnpj_cnes=$cnpj_cnes&id_inspecao=$id_inspecao");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Inspeção</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3>Cadastro de Inspeção</h3>

<!-- ================= BUSCAR CNES ================= -->
<form method="POST" class="card p-3 shadow-sm mb-4">
  <div class="row">
    <div class="col-md-9">
      <input type="text" name="cnpj_cnes" class="form-control"
             placeholder="Digite o CNES"
             value="<?= htmlspecialchars($cnpj_cnes ?? '') ?>" required>
    </div>
    <div class="col-md-3 d-grid">
      <button class="btn btn-primary">Buscar</button>
    </div>
  </div>
</form>

<!-- ================= ESTABELECIMENTO ================= -->
<?php if ($estabelecimento): ?>
<div class="card p-3 shadow-sm mb-4">
  <h5><?= $estabelecimento['nome_fantasia'] ?></h5>
  <p><?= $estabelecimento['municipio'] ?> – <?= $estabelecimento['endereco'] ?></p>
</div>

<!-- ================= INSPEÇÕES EXISTENTES ================= -->
<div class="card p-3 shadow-sm mb-4">
  <strong>Inspeções já realizadas:</strong><br>
  <?php foreach ($inspecoes as $i): ?>
    <span class="badge bg-secondary">
      <?= date('d/m/Y', strtotime($i['data_inspecao'])) ?>
    </span>
  <?php endforeach; ?>
</div>

<!-- ================= NOVA INSPEÇÃO ================= -->
<form method="POST" class="card p-4 shadow-sm mb-4">
<input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
<input type="hidden" name="criar_inspecao" value="1">

<div class="mb-3">
  <label>Objetivo</label>
  <textarea name="objetivo" class="form-control" required></textarea>
</div>

<div class="row mb-3">
  <div class="col-md-4">
    <label>Data</label>
    <input type="date" name="data_inspecao" class="form-control" required>
  </div>
  <div class="col-md-8">
    <label>Responsável</label>
    <input type="text" name="responsavel" class="form-control">
  </div>
</div>

<div class="row mb-3">
<?php for ($i=1;$i<=3;$i++): ?>
  <div class="col-md-4">
    <select name="inspetor<?= $i ?>" class="form-select">
      <option value="">Inspetor <?= $i ?></option>
      <?php foreach ($inspetores as $insp): ?>
        <option value="<?= $insp['id'] ?>">
          <?= $insp['nome_tecnico'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
<?php endfor; ?>
</div>

<button class="btn btn-success">Criar Inspeção</button>
</form>
<?php endif; ?>

<!-- ================= TÓPICOS ================= -->
<?php if ($id_inspecao): ?>
<div class="card p-3 shadow-sm">
<h5>Tópicos da Inspeção</h5>
<div class="row g-2">
<?php
$topicos = [
  'formularioEstrutura.php' => 'Estrutura Física',
  'medicamentos.php' => 'Medicamentos',
  'recursosHumanos.php' => 'Recursos Humanos'
];
foreach ($topicos as $arq=>$nome):
?>
<div class="col-md-3">
<a class="btn btn-outline-primary w-100"
   href="../questionarios/<?= $arq ?>?id_inspecao=<?= $id_inspecao ?>&cnpj_cnes=<?= $cnpj_cnes ?>">
<?= $nome ?>
</a>
</div>
<?php endforeach; ?>
</div>
</div>
<?php endif; ?>

</div>
</body>
</html>
