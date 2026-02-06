<?php
// Inicia sessão
if (session_status() === PHP_SESSION_NONE) session_start();

// Conexão com o banco
include "../controle/conexao.php";

// ======================
// Verifica sessão ou pega a última inspeção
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
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes']; // Pega direto da sessão, mais seguro

// ======================
// Recebe dados do formulário
// ======================
$identificacao_paciente          = $_POST['identificacao_paciente'] ?? '';
$prontuario_completo             = $_POST['registro_prontuario'] ?? '';
$avaliacao_risco_queda           = $_POST['risco_queda'] ?? '';
$medidas_prevencao_queda         = $_POST['prevencao_queda'] ?? '';
$avaliacao_upp                   = $_POST['risco_upp'] ?? '';
$assistencia_nutricional         = $_POST['assistencia_nutricional'] ?? '';
$dieta_adequada                  = $_POST['dieta_adequada'] ?? '';
$fornecimento_epi                = $_POST['fornecimento_epi'] ?? '';
$informacao_familia              = $_POST['informacoes_familiares'] ?? '';
$prontuario_assinado             = $_POST['comunicacao_registro'] ?? '';
$eventos_adversos_notificados    = $_POST['eventos_adversos'] ?? '';
$enxoval_adequado                = $_POST['enxovais_disponiveis'] ?? '';

// ======================
// Prepara e executa o insert
// ======================
$sql = "INSERT INTO funcionamento_assistencial(
    id_inspecao,
    cnpj_cnes,
    identificacao_paciente,
    prontuario_completo,
    avaliacao_risco_queda,
    medidas_prevencao_queda,
    avaliacao_upp,
    assistencia_nutricional,
    dieta_adequada,
    fornecimento_epi,
    informacao_familia,
    prontuario_assinado,
    eventos_adversos_notificados,
    enxoval_adequado
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação do SQL: " . $conn->error);
}

// Tipos: "is" -> i=inteiro (id_inspecao), s=string
$stmt->bind_param(
    "isssssssssssss",
    $id_inspecao,
    $cnpj_cnes,
    $identificacao_paciente,
    $prontuario_completo,
    $avaliacao_risco_queda,
    $medidas_prevencao_queda,
    $avaliacao_upp,
    $assistencia_nutricional,
    $dieta_adequada,
    $fornecimento_epi,
    $informacao_familia,
    $prontuario_assinado,
    $eventos_adversos_notificados,
    $enxoval_adequado
);

if ($stmt->execute()) {
    echo "Cadastro realizado com sucesso!";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
