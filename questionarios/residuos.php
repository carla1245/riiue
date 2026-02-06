<?php
// Inicia sessão
if (session_status() === PHP_SESSION_NONE) session_start();

// Conexão com o banco
include "../controle/conexao.php";

// ======================
// Garante que a sessão de inspeção está correta
// ======================
if (!isset($_SESSION['inspecao']) || $_SESSION['inspecao']['id'] == 0) {
    $sql = "SELECT i.id, i.cnpj_cnes, e.nome_fantasia AS hospital, e.municipio
            FROM inspecoes i
            LEFT JOIN identestabelecimentos e ON i.cnpj_cnes = e.cnpj_cnes
            ORDER BY i.id DESC LIMIT 1";
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        $_SESSION['inspecao'] = [
            'id' => (int)$row['id'],
            'cnpj_cnes' => $row['cnpj_cnes'],
            'hospital' => $row['hospital'] ?? '',
            'municipio' => $row['municipio'] ?? ''
        ];
    } else {
        die("Inspeção não encontrada. Cadastre a inspeção primeiro.");
    }
}

// ======================
// Pega dados da sessão
// ======================
$id_inspecao = $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gestão de Resíduos</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<style>
body { background-color: #f8f9fa; padding-left: 260px; }
.container {
    padding: 30px;
    width: 90%;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    margin-top: 50px;
}
.card-info {
    background-color: #e9ecef;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}
.radio-group input { margin-left: 15px; margin-right: 5px; }
.legenda { font-size: 13px; color: #6c757d; font-style: italic; margin-bottom: 10px; }
</style>
</head>
<body>

<?php include 'menuQuestionario.php'; ?>

<div class="container">
    <h4 class="text-center mb-4">Formulário – Gestão de Resíduos em Serviços de Saúde</h4>

    <!-- INFO HOSPITAL -->
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
        <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
        <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
        <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
    </div>

    <!-- FORMULÁRIO -->
    <form id="formResiduos">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

        <?php
        $perguntas = [
            'p1' => ['label'=>'Possui plano de gerenciamento de resíduos em serviços de saúde (PGRSS).', 'leg'=>'RDC 222/2018'],
            'p2' => ['label'=>'Resíduos são segregados no momento da geração conforme o risco.', 'leg'=>'RDC 222/2018'],
            'p3' => ['label'=>'Materiais perfurocortantes são descartados em recipientes adequados.', 'leg'=>'RDC 222/2018'],
            'p4' => ['label'=>'Recipientes de perfurocortantes são substituídos ao atingir ¾ da capacidade.', 'leg'=>'RDC 222/2018'],
            'p5' => ['label'=>'Transporte interno de resíduos segue rota e horário definidos.', 'leg'=>'RDC 222/2018, RDC 50/2002'],
            'p6' => ['label'=>'Coletor de resíduos é rígido, lavável e com tampa articulada.', 'leg'=>'RDC 222/2018, RDC 50/2002'],
            'p7' => ['label'=>'Não há transbordamento de resíduos nas áreas de coleta.', 'leg'=>'RDC 222/2018, NR 32'],
            'p8' => ['label'=>'Recipientes de descarte são laváveis, resistentes e com tampa sem contato manual.', 'leg'=>'RDC 222/2018'],
            'p9' => ['label'=>'Recipientes são identificados conforme a categoria do resíduo.', 'leg'=>'RDC 222/2018'],
            'p10'=> ['label'=>'Armazenamento temporário é em local adequado e identificado como "ABRIGO TEMPORÁRIO DE RESÍDUOS".', 'leg'=>'RDC 222/2018'],
        ];

        foreach($perguntas as $name=>$p): ?>
            <div class="mb-3">
                <label><?= $p['label'] ?></label>
                <div class="radio-group">
                    <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
                    <input type="radio" name="<?= $name ?>" value="Não"> Não
                    <input type="radio" name="<?= $name ?>" value="NA"> NA
                </div>
                <?php if($p['leg']): ?>
                    <div class="legenda"><?= $p['leg'] ?></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Salvar Respostas</button>
        </div>
        <div id="resultadoEnvio" class="mt-3"></div>
    </form>
</div>

<script>
document.getElementById("formResiduos").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("../controle/controleResiduos.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.text())
    .then(msg => {
        document.getElementById("resultadoEnvio").innerHTML =
            `<div class="alert alert-success">${msg}</div>`;
    })
    .catch(() => {
        document.getElementById("resultadoEnvio").innerHTML =
            `<div class="alert alert-danger">Erro ao salvar. Tente novamente.</div>`;
    });
});
</script>

</body>
</html>
