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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transporte</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php include 'menuQuestionario.php'; ?>
</head>
<body>
<div class="container mt-5">
    <h4 class="text-center mb-4">Formulário: Transporte</h4>

    <!-- INFO DA INSPEÇÃO -->
     <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
    <div class="mb-4 p-3 border rounded bg-light">
        <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
        <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
        <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
    </div>

    <form id="formTransporte">
        <input type="hidden" name="id_inspecao" value="<?= $id_inspecao ?>">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">

        <div class="mb-3">
            <label>Maca com grades</label><br>
            <input type="radio" name="transporte_1" value="Sim" required> Sim
            <input type="radio" name="transporte_1" value="Não"> Não
            <input type="radio" name="transporte_1" value="NA"> NA
        </div>

        <div class="mb-3">
            <label>Transporte inter-hospitalar acompanhado de relatório médico ou prontuário?</label><br>
            <input type="radio" name="transporte_2" value="Sim" required> Sim
            <input type="radio" name="transporte_2" value="Não"> Não
            <input type="radio" name="transporte_2" value="NA"> NA
        </div>

        <button type="submit" class="btn btn-success">Salvar Respostas</button>
    </form>

    <div id="resultadoEnvio" class="mt-3"></div>
</div>

<script>
document.getElementById("formTransporte").addEventListener("submit", function(e){
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../controle/cadastroTransporte.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(msg => {
        document.getElementById("resultadoEnvio").innerHTML = `<div class="alert alert-success">${msg}</div>`;
    })
    .catch(err => {
        document.getElementById("resultadoEnvio").innerHTML = `<div class="alert alert-danger">Erro ao salvar. Tente novamente.</div>`;
        console.error(err);
    });
});
</script>
</body>
</html>
