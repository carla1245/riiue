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
<title>Formulário – Medicamentos</title>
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
.card-verde {
    border: 2px solid #f6f8f6de;
}
.legislacao { font-size: 13px; color: #6c757d; font-style: italic; }
.radio-group input { margin-left: 15px; margin-right: 5px; }
</style>
</head>
<body>

<?php include 'menuQuestionario.php'; ?>

<div class="container">
    <h4 class="text-center mb-4">Formulário – Medicamentos</h4>

    <!-- INFO DA INSPEÇÃO -->
    <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>

    <!-- CARD PRINCIPAL VERDE -->
    <div class="card">
        <div class="card-header">Recursos de Medicamentos</div>
        <div class="card-body">
            <form id="formMedicamentos">
                <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
                <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

                <?php
                $itens = [
                    'item1' => 'Medicamentos de emergência disponíveis e dentro do prazo de validade',
                    'item2' => 'Desfibrilador e outros equipamentos relacionados a medicamentos emergenciais',
                    'item3' => 'Estoques controlados e registrados corretamente',
                    'item4' => 'Procedimentos de dispensação segura e rastreabilidade dos medicamentos'
                ];
                foreach ($itens as $name => $pergunta):
                ?>
                <div class="mb-3">
                    <label class="form-label"><?= $pergunta ?></label><br>
                    <div class="radio-group">
                        <input type="radio" name="<?= $name ?>" value="Sim" required> Sim
                        <input type="radio" name="<?= $name ?>" value="Não"> Não
                        <input type="radio" name="<?= $name ?>" value="NA"> NA
                    </div>
                    <p class="legislacao">RDC 63/2011, Art. 10</p>
                </div>
                <?php endforeach; ?>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-success">Salvar Respostas</button>
                </div>

                <div id="resultadoEnvio" class="mt-3"></div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById("formMedicamentos").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch("../controle/cadastroMedicamentos.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.text())
    .then(msg => {
        document.getElementById("resultadoEnvio").innerHTML =
            `<div class="alert alert-success">${msg}</div>`;
        this.reset();
    })
    .catch(() => {
        document.getElementById("resultadoEnvio").innerHTML =
            `<div class="alert alert-danger">Erro ao salvar. Tente novamente.</div>`;
    });
});
</script>

</body>
</html>
