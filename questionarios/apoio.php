<?php
session_start(); // Inicia sessão

// Verifica se a sessão tem a inspeção
if (!isset($_SESSION['inspecao'])) {
    die("Sessão de inspeção não definida!");
}

// Pega dados da inspeção
$id_inspecao = (int) $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Serviços de Apoio Diagnóstico e Terapêutico</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
.legislacao { font-size: 13px; color: #6c757d; font-style: italic; }
.step { display: none; }
.step.active { display: block; }
</style>
</head>
<body>

<?php include 'menuQuestionario.php'; include "../controle/conexao.php"; ?>

<div class="container">
    <h4 class="text-center mb-4">Formulário – Serviços de Apoio Diagnóstico e Terapêutico</h4>

    <!-- INFO DA INSPEÇÃO -->
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>

    <form id="formApoio">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

        <!-- STEP 1 -->
        <div id="step1" class="step active">
            <?php
            $perguntas_step1 = [
                'assistencia_nutricional' => 'Assistência nutricional',
                'terapia_nutricional' => 'Terapia nutricional (enteral e parenteral)',
                'assistencia_farmaceutica' => 'Assistência farmacêutica',
                'assistencia_fonoaudiologica' => 'Assistência fonoaudiológica',
                'assistencia_psicologica' => 'Assistência psicológica',
                'assistencia_odontologica' => 'Assistência odontológica',
                'assistencia_social' => 'Assistência social',
                'assistencia_clinica_vascular' => 'Assistência clínica vascular',
                'assistencia_terapia_ocupacional_uti' => 'Assistência de terapia ocupacional para UTI Adulto e Pediátrica',
                'assistencia_clinica_cardiovascular' => 'Assistência clínica cardiovascular, com especialidade pediátrica nas UTI Pediátricas e Neonatais'
            ];
            foreach ($perguntas_step1 as $name => $label):
            ?>
            <div class="mb-3">
                <label class="form-label"><?= htmlspecialchars($label) ?></label><br>
                <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
                <input type="radio" name="<?= $name ?>" value="Não"> Não
                <input type="radio" name="<?= $name ?>" value="NA"> NA
            </div>
            <?php endforeach; ?>

            <div class="text-end">
                <button type="button" id="nextBtn" class="btn btn-primary">Próximo</button>
            </div>
        </div>

        <!-- STEP 2 -->
        <div id="step2" class="step">
            <?php
            $perguntas_step2 = [
                'centro_cirurgico' => 'Centro cirúrgico',
                'servico_radiologico_convencional' => 'Serviço radiológico convencional',
                'servico_laboratorio_clinico' => 'Serviço de laboratório clínico, incluindo microbiologia e hemogasometria',
                'servico_radiografia_movel' => 'Serviço de radiografia móvel',
                'servico_ultrassonografia_portatil' => 'Serviço de ultrassonografia portátil',
                'servico_endoscopia_digestiva' => 'Serviço de endoscopia digestiva alta e baixa',
                'servico_fibrobroncoscopia' => 'Serviço de fibrobroncoscopia',
                'servico_diagnostico_compulsorio' => 'Serviço de diagnóstico clínico e notificação compulsória de morte encefálica'
            ];
            foreach ($perguntas_step2 as $name => $label):
            ?>
            <div class="mb-3">
                <label class="form-label"><?= htmlspecialchars($label) ?></label><br>
                <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
                <input type="radio" name="<?= $name ?>" value="Não"> Não
                <input type="radio" name="<?= $name ?>" value="NA"> NA
            </div>
            <?php endforeach; ?>

            <div class="text-end">
                <button type="button" id="prevBtn" class="btn btn-secondary">Voltar</button>
                <button type="submit" class="btn btn-success">Salvar Respostas</button>
            </div>
        </div>

        <div id="resultado" class="mt-3"></div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){

    // Navegação entre steps
    document.getElementById("nextBtn").addEventListener("click", function(){
        let allAnswered = true;
        document.querySelectorAll("#step1 .mb-3").forEach(function(div){
            if (!div.querySelector("input[type=radio]:checked")) allAnswered = false;
        });
        if (!allAnswered){ alert("Responda todas as perguntas."); return; }
        document.getElementById("step1").classList.remove("active");
        document.getElementById("step2").classList.add("active");
    });

    document.getElementById("prevBtn").addEventListener("click", function(){
        document.getElementById("step2").classList.remove("active");
        document.getElementById("step1").classList.add("active");
    });

    // Submissão AJAX
    document.getElementById("formApoio").addEventListener("submit", function(e){
        e.preventDefault();
        const formData = new FormData(this);

        fetch("../controle/cadastroApoio.php", {
            method: "POST",
            body: formData,
            credentials: "same-origin"
        })
        .then(r => r.text())
        .then(msg => {
            document.getElementById("resultado").innerHTML =
                `<div class="alert alert-success">${msg}</div>`;
            // opcional: resetar formulário
            // document.getElementById("formApoio").reset();
            // document.getElementById("step2").classList.remove("active");
            // document.getElementById("step1").classList.add("active");
        })
        .catch(() => {
            document.getElementById("resultado").innerHTML =
                `<div class="alert alert-danger">Erro ao salvar</div>`;
        });
    });
});
</script>

</body>
</html>
