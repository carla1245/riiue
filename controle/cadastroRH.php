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
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];

// ======================
// Campos do formulário RH
// ======================
$campos = [
    'responsavel_tecnico_especialista',
    'escala_plantonista_visivel',
    'tecnico_enfermagem_exclusivo',
    'auxiliar_administrativo_exclusivo',
    'descricao_cargos_formalizada',
    'enfermeiro_coordenador_designado',
    'funcionarios_limpeza_por_turno'
];

// Recebe os dados via POST
$dados = [];
foreach ($campos as $campo) {
    $dados[$campo] = $_POST[$campo] ?? null;
}

// ======================
// Validação básica
// ======================
foreach ($campos as $campo) {
    if ($dados[$campo] === null) {
        die("Campo obrigatório não enviado: $campo");
    }
}

// ======================
// Prepara insert
// ======================
$sql = "INSERT INTO recursos_humanos (
    id_inspecao, cnpj_cnes,
    responsavel_tecnico_especialista,
    escala_plantonista_visivel,
    tecnico_enfermagem_exclusivo,
    auxiliar_administrativo_exclusivo,
    descricao_cargos_formalizada,
    enfermeiro_coordenador_designado,
    funcionarios_limpeza_por_turno
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Erro no prepare: " . $conn->error);
}

// ======================
// Bind dos parâmetros
// ======================
// i = integer, s = string
$stmt->bind_param(
    "iisssssss",
    $id_inspecao,
    $cnpj_cnes,
    $dados['responsavel_tecnico_especialista'],
    $dados['escala_plantonista_visivel'],
    $dados['tecnico_enfermagem_exclusivo'],
    $dados['auxiliar_administrativo_exclusivo'],
    $dados['descricao_cargos_formalizada'],
    $dados['enfermeiro_coordenador_designado'],
    $dados['funcionarios_limpeza_por_turno']
);

// ======================
// Executa
// ======================
if ($stmt->execute()) {
    echo "Recursos Humanos salvos com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
