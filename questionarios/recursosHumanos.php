<?php
session_start();

// Verifica se a sessão tem o CNES
if (!isset($_SESSION['inspecao'])) {
    die("Sessão de inspeção não definida!");
}



// Pega dados da inspeção
$id_inspecao = (int) $_SESSION['inspecao']['id'];
$cnpj_cnes   = (int) $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Recursos Humanos</title>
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
</style>
</head>
<body>

<?php include 'menuQuestionario.php'; include "../controle/conexao.php"; ?>

<div class="container">
    <h4 class="text-center mb-4">Formulário – Recursos Humanos</h4>

    <!-- INFO DA INSPEÇÃO -->
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>

    <form id="formRH">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

        <!-- PERGUNTAS -->
        <?php
        $perguntas = [
            'responsavel_tecnico_especialista' => 'Responsável Técnico médico formalmente designado',
            'escala_plantonista_visivel' => 'Escala de plantonista visível',
            'tecnico_enfermagem_exclusivo' => 'Técnico de enfermagem exclusivo',
            'auxiliar_administrativo_exclusivo' => 'Auxiliar administrativo exclusivo',
            'descricao_cargos_formalizada' => 'Atribuições formalmente descritas',
            'enfermeiro_coordenador_designado' => 'Materiais compatíveis com emergência',
            'funcionarios_limpeza_por_turno' => 'Funcionários de limpeza por turno'
        ];

        foreach ($perguntas as $name => $label):
        ?>
        <div class="mb-3">
            <label class="form-label"><?= htmlspecialchars($label) ?></label><br>
            <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
            <input type="radio" name="<?= $name ?>" value="Não"> Não
            <input type="radio" name="<?= $name ?>" value="NA"> NA
        </div>
        <?php endforeach; ?>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Salvar Respostas</button>
        </div>

        <div id="resultado" class="mt-3"></div>
    </form>
</div>

<script>
document.getElementById("formRH").addEventListener("submit", function(e){
    e.preventDefault();

    // Cria FormData do formulário
    const formData = new FormData(this);

    // Envia via fetch com sessão
    fetch("../controle/cadastroRH.php", {
        method: "POST",
        body: formData,
        credentials: "same-origin" // MUITO IMPORTANTE: envia cookies de sessão
    })
    .then(r => r.text())
    .then(msg => {
        document.getElementById("resultado").innerHTML =
            `<div class="alert alert-success">${msg}</div>`;
    })
    .catch(() => {
        document.getElementById("resultado").innerHTML =
            `<div class="alert alert-danger">Erro ao salvar</div>`;
    });
});
</script>

</body>
</html>
