<?php
include '../controle/conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;


$cnpj_cnes = $_POST['cnpj_cnes'] ?? '';
$p1 = $_POST['p1'] ?? '';
$p2 = $_POST['p2'] ?? '';
$p3 = $_POST['p3'] ?? '';
$p4 = $_POST['p4'] ?? '';
$p5 = $_POST['p5'] ?? '';
$p6 = $_POST['p6'] ?? '';
$p7 = $_POST['p7'] ?? '';
$p8 = $_POST['p8'] ?? '';
$p9 = $_POST['p9'] ?? '';
$p10 = $_POST['p10'] ?? '';
$p11 = $_POST['p11'] ?? '';
$p12 = $_POST['p12'] ?? '';
$p13 = $_POST['p13'] ?? '';

$sql = "INSERT INTO controle_infeccao_e_seguranca_trabalhador (
    cnpj_cnes,  
    cumpre_medidas_prevencao_controle,
    profissionais_seguem_precaucoes,
    limpeza_equipamentos_superficies,
    normas_precaucoes_isolamento,
    sinalizacao_alerta_precaucao,
    procedimentos_limpeza_desinfeccao,
    higienizacao_maos_oms,
    formulario_prescricao_antimicrobianos,
    orientacao_visitantes_prevencao,
    profissionais_imunizados,
    conhecimento_fluxo_acidente_biologico,
    registro_rotinas_acidente_biologico,
    campanhas_higiene_maos
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// Verificar se a preparação deu certo
if (!$stmt) {
    die("Erro na preparação do SQL: " . $conn->error);
}

$stmt->bind_param(
    "isssssssssssss",
    $cnpj_cnes,
    $p1, $p2, $p3, $p4, $p5, $p6,
    $p7, $p8, $p9, $p10, $p11, $p12, $p13
);

if ($stmt->execute()) {
    echo "Respostas salvas com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
