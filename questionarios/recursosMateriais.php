<?php
// Inicia sessão
if (session_status() === PHP_SESSION_NONE) session_start();

// Conexão
include "../controle/conexao.php";

// ======================
// Valida sessão de inspeção
// ======================
if (!isset($_SESSION['inspecao']) || $_SESSION['inspecao']['id'] == 0) {
    die("Inspeção não encontrada. Cadastre a inspeção primeiro.");
}

$id_inspecao = $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <title>Recursos de Materiais</title>

    <?php include 'menuQuestionario.php'; ?>

    <style>
body { background-color: #f8f9fa; padding-left: 260px; }
.container {
    padding: 40px;
    width: 90%;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-top: 50px;
}
.card-verde {
    border: 2px solid #28a745;
}
.legislacao { font-size: 13px; color: #6c757d; font-style: italic; }
.radio-group input { margin-left: 15px; margin-right: 5px; }
</style>
</head>

<body>
<div class="container mt-5">
    <h4 class="text-center mb-4">Formulário Recursos de Materiais</h4>
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
        <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
        <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
        <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
    </div>

    <form id="formMateriais">
        <!-- INFORMAÇÕES DO HOSPITAL -->
       

        <!-- PERGUNTAS DE MATERIAIS -->
        <div class="card mt-4">
            <div class="card-header">Recursos de Materiais</div>
            <div class="card-body">

<?php
$campos = [
    'materiais_disponiveis_emergencia' => 'Cada leito de Emergência deve possuir materiais disponíveis',
    'cama_hospitalar' => 'Cama hospitalar com ajuste de posição, grades laterais e rodízios',
    'ressuscitador_manual' => 'Equipamento para ressuscitação manual tipo balão auto-inflável',
    'estetoscopio' => 'Estetoscópio',
    'nebulizacao' => 'Conjunto para nebulização',
    'bomba_infusao' => 'Equipamentos para infusão contínua e controlada de fluidos',
    'fita_metrica' => 'Fita métrica',
    'monitor_freq_respiratoria' => 'Equipamentos para monitorização da frequência respiratória',
    'monitor_oximetria' => 'Equipamentos para monitorização de oximetria de pulso',
    'carrinho_emergencia' => 'Dispõe de carrinho de emergência com materiais em condições de uso',
    'desfibrilador' => 'Possui desfibrilador externo automático (DEA) disponível e funcionando',
    'marcapasso_temporario' => 'Possui marcapasso temporário disponível',
    'glicosimetro' => 'Possui glicosímetro disponível',
    'materiais_curativo' => 'Possui materiais de curativo',
    'cateterismo_vesical' => 'Possui materiais para cateterismo vesical',
    'elevador_transporte_peso' => 'Possui elevador de transporte de peso',
    'poltrona_paciente' => 'Possui poltrona para paciente',
    'maca_transporte' => 'Possui maca para transporte',
    'monitor_transporte' => 'Monitor de transporte disponível',
    'ventilador_transporte' => 'Ventilador de transporte disponível',
    'maleta_emergencia' => 'Maleta de emergência disponível',
    'cilindro_oxigenio' => 'Cilindro de oxigênio disponível',
    'relogio_calendario' => 'Relógio e calendário disponíveis',
    'refrigerador_medicamento' => 'Refrigerador para medicamentos disponível',
    'equipamentos_pediatricos' => 'Equipamentos pediátricos disponíveis',
    'equipamentos_em_boas_praticas' => 'Equipamentos em boas práticas disponíveis',
    'materiais_regularizados_anvisa' => 'Materiais regularizados pela ANVISA',
    'manutencao_equipamentos' => 'Manutenção dos equipamentos em dia'
];

foreach ($campos as $name => $label) {
    echo '<div class="pergunta mb-3">';
    echo "<label>{$label}</label><br>";
    echo '<div class="radio-group">';
    echo "<input type='radio' name='{$name}' value='Sim' required> Sim ";
    echo "<input type='radio' name='{$name}' value='Não'> Não ";
    echo "<input type='radio' name='{$name}' value='NA'> NA";
    echo '</div>';
    echo '</div>';
}
?>

                <!-- BOTÃO DE ENVIO -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Salvar Respostas</button>
                </div>
                <div id="resultadoEnvio"></div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById("formMateriais").addEventListener("submit", function (event) {
    event.preventDefault();
    const formData = new FormData(this);

    fetch("../controle/cadastroMateriais.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById("resultadoEnvio").innerHTML = `
            <div class="alert alert-success mt-3">${data}</div>
        `;
        this.reset();
    })
    .catch(error => {
        document.getElementById("resultadoEnvio").innerHTML = `
            <div class="alert alert-danger mt-3">Erro ao salvar. Tente novamente.</div>
        `;
        console.error(error);
    });
});
</script>
</body>
</html>
