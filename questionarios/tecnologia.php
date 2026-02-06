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
 include 'menuQuestionario.php'; 
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tecnologias de Infraestrutura Assistencial</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; padding-left: 260px; }
        .container { padding: 40px; width: 90%; background: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); margin-top: 50px; }
        .legislacao { font-size: 13px; color: #6c757d; font-style: italic; margin-bottom: 15px; }
        .radio-group input { margin-right: 10px; }
    </style>
</head>

<body>
<div class="container">
    <h4 class="text-center mb-4">Tecnologias de Infraestrutura Assistencial</h4>

     <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>

    <form id="formInfraestrutura">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= htmlspecialchars($cnpj_cnes) ?>">

        <?php
        // Array de perguntas
        $perguntas = [
            'p1' => ['label'=>'Monitores Multiparamétricos – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p2' => ['label'=>'Equipamentos de Radiografia Móvel – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p3' => ['label'=>'Equipamentos de Ultrassonografia Portátil – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p4' => ['label'=>'Equipamentos de Ecodopplercardiografia – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p5' => ['label'=>'Gasômetro – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p6' => ['label'=>'Aparelho de medição de pressão arterial – manutenção/calibração','leg'=>'RDC 509/2021, Art. 16'],
            'p7' => ['label'=>'Falha operacional – protocolo de acionamento da manutenção corretiva','leg'=>'RDC 509/2021, Art. 4'],
            'p8' => ['label'=>'Equipamentos de Ventilação Mecânica – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p9' => ['label'=>'Bombas de Infusão – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p10'=> ['label'=>'Rede de gases medicinais – manutenção preventiva e corretiva','leg'=>'RDC 509/2021, Art. 16'],
            'p11'=> ['label'=>'Falha operacional – protocolo de manutenção corretiva','leg'=>'RDC 509/2021, Art. 4']
        ];

        foreach($perguntas as $name => $info):
        ?>
        <div class="pergunta mb-3">
            <label><?= htmlspecialchars($info['label']) ?></label><br>
            <div class="radio-group">
                <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
                <input type="radio" name="<?= $name ?>" value="Não"> Não
                <input type="radio" name="<?= $name ?>" value="NA"> NA
            </div>
            <div class="legislacao"><?= htmlspecialchars($info['leg']) ?></div>
        </div>
        <?php endforeach; ?>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Salvar Respostas</button>
        </div>

        <div id="resultadoEnvio" class="mt-3"></div>
    </form>
</div>

<script>
document.getElementById("formInfraestrutura").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../controle/cadastroInfraestrutura.php", {
        method: "POST",
        body: formData,
        credentials: "same-origin" // envia cookies de sessão
    })
    .then(r => r.text())
    .then(msg => {
        document.getElementById("resultadoEnvio").innerHTML = `<div class="alert alert-success">${msg}</div>`;
    })
    .catch(() => {
        document.getElementById("resultadoEnvio").innerHTML = `<div class="alert alert-danger">Erro ao salvar. Tente novamente.</div>`;
    });
});
</script>

</body>
</html>
