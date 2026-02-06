<?php
include '../controle/conexao.php'; // ajuste o caminho da conexão
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;

// Captura os dados do formulário
$cnpj_cnes = $_POST['cnpj_cnes'] ?? null;
if (!$cnpj_cnes) {
    http_response_code(400);
    echo "CNPJ/CNES é obrigatório.";
    exit;
}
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

// Prepara a SQL para inserir os dados na sua tabela
$sql = "INSERT INTO topicos_gerais_funcionamento_hospitalar (
    cnpj_cnes,
    fonte_alternativa_energia_eletrica,
    qualidade_agua_registro_limpeza_caixa,
    avaliacoes_condicoes_ar_climatizado,
    controle_integrado_pragas_vetores,
    programas_inspecao_manutencao_infraestrutura,
    ar_condicionado_central_manutencao,
    servico_lavanderia_hospitalar,
    administracao_nutricao_enteral_segura,
    ccih_controle_prescricao_antimicrobianos
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);


// Faz o bind dos parâmetros
$stmt->bind_param(
    "isssssssss",
    $cnpj_cnes,
    $p1, $p2, $p3, $p4, $p5, $p6, $p7, $p8, $p9
);

// Executa e mostra o resultado
if ($stmt->execute()) {
    echo "Respostas salvas com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
