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
<title>Controle de Infecção</title>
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
.legislacao { font-size: 13px; color: #6c757d; font-style: italic; margin-bottom: 10px; }
</style>
</head>
<body>

<?php include 'menuQuestionario.php'; ?>

<div class="container">
    <h4 class="text-center mb-4">Formulário – Controle de Infecção e Segurança do Trabalhador</h4>

    <!-- INFO HOSPITAL -->
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
        <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
        <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
        <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
    </div>

    <!-- FORMULÁRIO -->
    <form id="formControleInfeccao">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

        <?php
        $perguntas = [
            'p1' => ['label'=>'A equipe da Unidade cumpre as medidas de prevenção e controle relacionadas à saúde nos procedimentos assistenciais, tais como prevenção de infecção de corrente sanguínea, prevenção de infecção de trato urinário e prevenção de infecção associada a ventilação mecânica.', 'leg'=>'RDC 63/2011'],
            'p2' => ['label'=>'Todos os profissionais de assistência e profissionais de apoio (profissionais de higiene e limpeza, nutrição, por exemplo) seguem as medidas de precaução padrão e específicas de acordo com o protocolo assistencial, quando em contato com pacientes.', 'leg'=>'Portaria 2616 de 12/05/1998, Anexo I, item 3.5'],
            'p3' => ['label'=>'Os equipamentos eletrônicos de múltiplo uso (ex: bombas de infusão e monitores), dispositivos móveis de alto toque (ex: celulares e tablets) e superfícies frequentemente tocadas no ambiente de atendimento ao paciente são limpos e desinfetados de acordo com os protocolos estabelecidos pelo hospital.', 'leg'=>'RDC 63/2011'],
            'p4' => ['label'=>'Existem normas e rotinas relacionadas às precauções e isolamento de pacientes com doenças infectocontagiosas ou portadores de microrganismos considerados perigosos pela instituição.', 'leg'=>'RDC 63/2011'],
            'p5' => ['label'=>'Há sinalização com alerta sobre precaução adequada, para gotícula e contato ou para aerossol e contato.', 'leg'=>'RDC 63/2011'],
            'p6' => ['label'=>'São realizados os procedimentos de limpeza concorrente, imediata e terminal e desinfecção de superfícies nas unidades de acordo com os protocolos estabelecidos pelo hospital.', 'leg'=>'Portaria 2616 de 12/05/1998'],
            'p7' => ['label'=>'Os trabalhadores da saúde realizam a higienização das mãos com água e sabonete líquido ou preparação alcoólica na técnica adequada e nos cinco momentos preconizados pela OMS.', 'leg'=>'Portaria 2616 de 12/05/1998'],
            'p8' => ['label'=>'A equipe médica utiliza o formulário para a prescrição de antimicrobianos.', 'leg'=>'Portaria 2616 de 12/05/1998'],
            'p9' => ['label'=>'A equipe da Unidade orienta os visitantes e acompanhantes quanto às ações que visam a prevenção e o controle de infecções baseadas nas recomendações da CCIH, com evidência documentada.', 'leg'=>'Portaria 2616 de 12/05/1998'],
            'p10'=> ['label'=>'Todos os profissionais da Unidade foram imunizados contra tétano, difteria, hepatite B e outros imunobiológicos.', 'leg'=>'NR 32; Portaria MTE/GM nº 485/2005'],
            'p11'=> ['label'=>'Os profissionais assistenciais e de apoio com atuação na Emergência têm conhecimento sobre o fluxo de atendimento a ser seguido diante de um acidente biológico.', 'leg'=>''],
            'p12'=> ['label'=>'A unidade possui registro de normas e rotinas relacionadas a procedimentos em caso de acidentes com material biológico.', 'leg'=>'Portaria 2616 de 12/05/1998'],
            'p13'=> ['label'=>'Observar se há evidência de campanhas de higiene de mãos, treinamentos, lembretes, documentos e indicadores de adesão disponíveis na unidade.', 'leg'=>'Portaria 2616 de 12/05/1998'],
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
                    <div class="legislacao"><?= $p['leg'] ?></div>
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
document.getElementById("formControleInfeccao").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("../controle/cadastroControleInfeccao.php", {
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
