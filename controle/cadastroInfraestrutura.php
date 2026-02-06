<?php
include '../controle/conexao.php'; // ajuste o caminho da conexão
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;


// Receber o CNPJ/CNES
$cnpj_cnes = $_POST['cnpj_cnes'] ?? null;
if (!$cnpj_cnes) {
    http_response_code(400);
    echo "CNPJ/CNES é obrigatório.";
    exit;
}

// Mapear nomes dos campos do form para os nomes da tabela no BD
$campos = [
    'p1' => 'monitores_multiparametricos',
    'p2' => 'equipamentos_radiografia_movel',
    'p3' => 'equipamentos_ultrassonografia_portatil',
    'p4' => 'equipamentos_ecodopplercardiografia',
    'p5' => 'gasometro',
    'p6' => 'aparelho_pressao_arterial_nao_invasivo',
    'p7' => 'protocolo_manutencao_corretiva_operacional',
    'p8' => 'equipamentos_ventilacao_mecanica',
    'p9' => 'equipamentos_bombas_infusao',
    'p10' => 'rede_gases_medicinais',
    'p11' => 'protocolo_manutencao_corretiva_2'
];

// Validar e pegar respostas
$valores = [];
foreach ($campos as $inputName => $coluna) {
    if (!isset($_POST[$inputName])) {
        http_response_code(400);
        echo "Resposta para {$inputName} é obrigatória.";
        exit;
    }
    $resposta = $_POST[$inputName];
    if (!in_array($resposta, ['Sim', 'Não', 'NA'])) {
        http_response_code(400);
        echo "Resposta inválida para {$inputName}.";
        exit;
    }
    $valores[$coluna] = $resposta;
}

// Montar query com prepared statement
$sql = "INSERT INTO tecnologias_infraestrutura_assistencial (cnpj_cnes, " . implode(", ", array_keys($valores)) . ") VALUES (?" . str_repeat(", ?", count($valores)) . ")";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    echo "Erro na preparação da query: " . $conn->error;
    exit;
}

// Preparar os parâmetros para bind_param
// Todos strings exceto cnpj_cnes que é int, então o tipo será "isssssssssss"
$tipos = "i" . str_repeat("s", count($valores));

// Criar array de valores para passar como referência no bind_param
$params = array_merge([(int)$cnpj_cnes], array_values($valores));

// Usar call_user_func_array para passar parâmetros dinamicamente
$stmt->bind_param($tipos, ...$params);

// Executar
if ($stmt->execute()) {
    echo "Respostas salvas com sucesso!";
} else {
    http_response_code(500);
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
