<?php
include "../controle/conexao.php";
include 'menucadastros.php';
include 'faixa.php';

/* =========================
   VARIÁVEIS
========================= */
$cnpj_cnes = $_POST['cnpj_cnes'] ?? null;
$estabelecimento = null;
$inspecoes = [];

/* =========================
   BUSCA ESTABELECIMENTO
========================= */
if ($cnpj_cnes) {

    $sqlEst = "SELECT 
                  nome_fantasia,
                  municipio,
                  endereco,
                  telefone,
                  responsavel_tecnico_nome,
                  diretor_clinico_nome,
                  possui_licenca,
                  validade_licenca
               FROM identestabelecimentos
               WHERE cnpj_cnes = ?";

    $stmtEst = $conn->prepare($sqlEst);
    $stmtEst->bind_param("s", $cnpj_cnes);
    $stmtEst->execute();
    $resEst = $stmtEst->get_result();
    $estabelecimento = $resEst->fetch_assoc();

    /* =========================
       BUSCA INSPEÇÕES
    ========================= */
    $sqlInsp = "SELECT id, data_inspecao, objetivo
                FROM inspecoes
                WHERE cnpj_cnes = '$cnpj_cnes'
                ORDER BY data_inspecao DESC";

    $resInsp = $conn->query($sqlInsp);
    if ($resInsp && $resInsp->num_rows > 0) {
        while ($row = $resInsp->fetch_assoc()) {
            $inspecoes[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro de Inspeção</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background-color: #f6f8fa; }
.card { border-radius: 12px; }
.btn-cadastrar { font-size: 1.1rem; padding: 0.5rem 1rem; }
.badge-data { background-color: #0d6efd; color: #fff; font-size: 1rem; padding: 0.5rem 0.75rem; }
</style>
</head>

<body>
<div class="conteudo-principal">
  <div class="container py-5">

<!-- ================= BUSCA ================= -->
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-9">
          <input type="text" name="cnpj_cnes"
                 value="<?= htmlspecialchars($cnpj_cnes ?? '') ?>"
                 class="form-control form-control-lg"
                 placeholder="Digite o CNES" required>
        </div>
        <div class="col-md-3 d-grid">
          <button class="btn btn-primary btn-lg">Buscar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ================= ESTABELECIMENTO ================= -->
<?php if ($estabelecimento): ?>
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <h4 class="fw-bold mb-4">Informações do Estabelecimento</h4>
    <div class="row g-3">
      <div class="col-md-4">
        <p><strong>Nome Fantasia:</strong><br><?= htmlspecialchars($estabelecimento['nome_fantasia']) ?></p>
        <p><strong>Município:</strong><br><?= htmlspecialchars($estabelecimento['municipio']) ?></p>
      </div>
      <div class="col-md-4">
        <p><strong>Endereço:</strong><br><?= htmlspecialchars($estabelecimento['endereco']) ?></p>
        <p><strong>Telefone:</strong><br><?= htmlspecialchars($estabelecimento['telefone']) ?></p>
      </div>
      <div class="col-md-4">
        <p><strong>Responsável Técnico:</strong><br><?= htmlspecialchars($estabelecimento['responsavel_tecnico_nome']) ?></p>
        <p><strong>Diretor Clínico:</strong><br><?= htmlspecialchars($estabelecimento['diretor_clinico_nome']) ?></p>
        <?php if (!empty($estabelecimento['possui_licenca']) && $estabelecimento['possui_licenca'] === 'Sim'): ?>
          <p><strong>Validade da Licença:</strong><br><?= date("d/m/Y", strtotime($estabelecimento['validade_licenca'])) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================= INSPEÇÕES ================= -->
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="fw-semibold mb-0">Inspeções realizadas</h4>
      <button id="btnCadastrar" class="btn btn-success btn-cadastrar">Cadastrar Inspeção</button>
    </div>

    <!-- Datas informativas -->
    <div class="d-flex flex-wrap gap-2">
      <?php foreach ($inspecoes as $insp): ?>
        <span class="badge badge-data"><?= date("d/m/Y", strtotime($insp['data_inspecao'])) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ================= TÓPICOS DINÂMICOS ================= -->
<div id="topicosInspecao" class="row g-4 mt-4" style="display:none;">
  <div class="col-md-4">
    <div class="card h-100 shadow text-center">
      <div class="card-body">
        <i class="bi bi-hospital fs-1 text-primary"></i>
        <h5 class="mt-3">Estrutura Física</h5>
        <a href="../questionarios/formularioEstrutura.php">button class="btn btn-outline-primary w-100 mt-2">Visualizar</button></a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow text-center">
      <div class="card-body">
        <i class="bi bi-shield-check fs-1 text-success"></i>
        <h5 class="mt-3">Controle de Infecção</h5>
        <button class="btn btn-outline-success w-100 mt-2">Visualizar</button>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow text-center">
      <div class="card-body">
        <i class="bi bi-people-fill fs-1 text-warning"></i>
        <h5 class="mt-3">Recursos Humanos</h5>
        <button class="btn btn-outline-warning w-100 mt-2">Visualizar</button>
      </div>
    </div>
  </div>
  <!-- Adicione os demais tópicos aqui como Medicamentos, Serviços de Apoio e Gerenciamento de Resíduos -->
</div>

</div> <!-- container -->
</div> <!-- conteudo-principal -->

<script>
document.addEventListener("DOMContentLoaded", function() {
  const btnCadastrar = document.getElementById("btnCadastrar");
  const topicosDiv = document.getElementById("topicosInspecao");

  btnCadastrar.addEventListener("click", function() {
    topicosDiv.style.display = "flex";
    topicosDiv.scrollIntoView({ behavior: "smooth" });
  });
});
</script>

</body>
</html>
