<?php
include '../controle/conexao.php'; // Ajuste o caminho conforme seu projeto
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;


// Captura os dados do formulário (via método POST)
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

// Prepara a query SQL com os campos que estão na tabela
$sql = "INSERT INTO gerenciamento_residuos (
    cnpj_cnes,
    plano_pgrss,
    segregacao_residuos_por_grupo,
    descarte_perfurocortantes_seguro,
    substituicao_recipientes_perfurocortantes,
    transporte_interno_rota_horario,
    coletor_lavavel_tampa_articulada,
    transbordamento_coleta_residuos,
    recipientes_resistentes_sem_contato_manual,
    identificacao_recipientes_por_categoria,
    armazenamento_temporario_adequado
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepara a execução
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "Erro ao preparar a query: " . $conn->error;
    exit;
}

// Faz o bind dos parâmetros
$stmt->bind_param(
    "issssssssss", // 1 int (cnpj_cnes) + 10 strings
    $cnpj_cnes,
    $p1, $p2, $p3, $p4, $p5,
    $p6, $p7, $p8, $p9, $p10
);

// Executa
if ($stmt->execute()) {
    echo "Respostas salvas com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

// Finaliza
$stmt->close();
$conn->close();
?>
