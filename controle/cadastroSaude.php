<?php
include 'conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;

header('Content-Type: application/json');
$cnpj_cnes = $_POST['cnpj_cnes'] ?? null;

if (!$cnpj_cnes) {
    die("Erro: CNPJ/CNES não informado.");
}

// Verifica se o CNPJ existe na tabela de estabelecimentos
$stmtVerifica = $conn->prepare("SELECT nome_fantasia FROM identestabelecimentos WHERE cnpj_cnes = ?");
if (!$stmtVerifica) {
    die("Erro no prepare da verificação: " . $conn->error);
}

$stmtVerifica->bind_param("s", $cnpj_cnes);
$stmtVerifica->execute();
$result = $stmtVerifica->get_result();

if ($result->num_rows === 0) {
    die("Erro: CNPJ/CNES não encontrado na tabela de estabelecimentos.");
}
$stmtVerifica->close();

// Recebe os dados
$detalhe = $_POST['detalhe'] ?? null;
$detalhe_ps_geral = ($detalhe === '115') ? 'sim' : null;
$detalhe_ps_especializado = ($detalhe === '116') ? 'sim' : null;
$detalhe_pa = ($detalhe === '140') ? 'sim' : null;

$tipo_adulto = isset($_POST['tipo_adulto']) ? 'sim' : null;
$tipo_pediatrico = isset($_POST['tipo_pediatrico']) ? 'sim' : null;
$tipo_urg_baixa = isset($_POST['tipo_urg_baixa']) ? 'sim' : null;
$tipo_urg_alta = isset($_POST['tipo_urg_alta']) ? 'sim' : null;
$tipo_geral = isset($_POST['tipo_geral']) ? 'sim' : null;
$tipo_especializada = isset($_POST['tipo_especializada']) ? 'sim' : null;
$tipo_trauma = isset($_POST['tipo_trauma']) ? 'sim' : null;
$tipo_clinica = isset($_POST['tipo_clinica']) ? 'sim' : null;
$tipo_outros = isset($_POST['tipo_outros']) ? 'sim' : null;
$tipo_outros_desc = $_POST['tipo_outros_desc'] ?? null;

$cap_planejada_total = intval($_POST['cap_planejada_total'] ?? 0);
$cap_leitos_isolamento = intval($_POST['cap_leitos_isolamento'] ?? 0);
$cap_leitos_pressao_negativa = intval($_POST['cap_leitos_pressao_negativa'] ?? 0);

$consultorios_existentes = intval($_POST['consultorios_existentes'] ?? 0);
$consultorios_ativos = intval($_POST['consultorios_ativos'] ?? 0);
$leitos_observacao_existentes = intval($_POST['leitos_observacao_existentes'] ?? 0);
$leitos_observacao_ativos = intval($_POST['leitos_observacao_ativos'] ?? 0);
$leitos_isolamento_existentes = intval($_POST['leitos_isolamento_existentes'] ?? 0);
$leitos_isolamento_ativos = intval($_POST['leitos_isolamento_ativos'] ?? 0);

$leitos_extras = $_POST['leitos_extras'] ?? null;
$qtd_leitos_extras = intval($_POST['qtd_leitos_extras'] ?? 0);

$total_pacientes = intval($_POST['total_pacientes'] ?? 0);
$pacientes_classificados = intval($_POST['pacientes_classificados'] ?? 0);
$pacientes_nao_classificados = intval($_POST['pacientes_nao_classificados'] ?? 0);
$tempo_medio_espera = $_POST['tempo_medio_espera'] ?? null;
$pacientes_acima_24h = intval($_POST['pacientes_acima_24h'] ?? 0);
$pacientes_regulados = intval($_POST['pacientes_regulados'] ?? 0);

$leitos_ped = intval($_POST['leitos_ped'] ?? 0);
$leitos_adultos = intval($_POST['leitos_adultos'] ?? 0);

$acesso_independente_pediatria = $_POST['acesso_independente_pediatria'] ?? null;
$escala_plantonista_visivel = $_POST['escala_plantonista_visivel'] ?? null;
$funcionarios_identificados = $_POST['funcionarios_identificados'] ?? null;

$crm_responsavel_tecnico = $_POST['crm_responsavel_tecnico'] ?? null;
$nome_rt_medico = $_POST['nome_rt_medico'] ?? null;
$crm_rt_medico = $_POST['crm_rt_medico'] ?? null;
$nome_rt_medico_subs = $_POST['nome_rt_medico_subs'] ?? null;
$crm_rt_medico_subs = $_POST['crm_rt_medico_subs'] ?? null;
$nome_coord_enfermagem = $_POST['nome_coord_enfermagem'] ?? null;
$coren_coord_enfermagem = $_POST['coren_coord_enfermagem'] ?? null;

// Prepara o INSERT
$sql = "INSERT INTO dado_gerais (
    cnpj_cnes, detalhe_ps_geral, detalhe_ps_especializado, detalhe_pa,
    tipo_adulto, tipo_urg_baixa, tipo_urg_alta, tipo_geral, tipo_especializada,
    tipo_trauma, tipo_clinica, tipo_outros, tipo_outros_desc, tipo_pediatrico,
    cap_planejada_total, cap_leitos_isolamento, cap_leitos_pressao_negativa,
    consultorios_existentes, consultorios_ativos,
    leitos_observacao_existentes, leitos_observacao_ativos,
    leitos_isolamento_existentes, leitos_isolamento_ativos,
    leitos_extras, qtd_leitos_extras,
    total_pacientes, pacientes_classificados, pacientes_nao_classificados,
    tempo_medio_espera, pacientes_acima_24h, pacientes_regulados,
    leitos_ped, leitos_adultos,
    acesso_independente_pediatria, escala_plantonista_visivel,
    funcionarios_identificados, crm_responsavel_tecnico, nome_rt_medico,
    crm_rt_medico, nome_rt_medico_subs, crm_rt_medico_subs,
    nome_coord_enfermagem, coren_coord_enfermagem
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro no prepare: " . $conn->error);
}

$stmt->bind_param(
    "issssssssssssiiiiiiiiissiiiisssssssssssssss",
    $cnpj_cnes, $detalhe_ps_geral, $detalhe_ps_especializado, $detalhe_pa,
    $tipo_adulto, $tipo_urg_baixa, $tipo_urg_alta, $tipo_geral, $tipo_especializada,
    $tipo_trauma, $tipo_clinica, $tipo_outros, $tipo_outros_desc, $tipo_pediatrico,
    $cap_planejada_total, $cap_leitos_isolamento, $cap_leitos_pressao_negativa,
    $consultorios_existentes, $consultorios_ativos,
    $leitos_observacao_existentes, $leitos_observacao_ativos,
    $leitos_isolamento_existentes, $leitos_isolamento_ativos,
    $leitos_extras, $qtd_leitos_extras,
    $total_pacientes, $pacientes_classificados, $pacientes_nao_classificados,
    $tempo_medio_espera, $pacientes_acima_24h, $pacientes_regulados,
    $leitos_ped, $leitos_adultos,
    $acesso_independente_pediatria, $escala_plantonista_visivel,
    $funcionarios_identificados, $crm_responsavel_tecnico, $nome_rt_medico,
    $crm_rt_medico, $nome_rt_medico_subs, $crm_rt_medico_subs,
    $nome_coord_enfermagem, $coren_coord_enfermagem
);

if ($stmt->execute()) {
    echo "sucesso";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
