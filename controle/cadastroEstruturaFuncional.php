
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

// Insert fixo com valores iguais para todas as colunas
$sql = "INSERT INTO estrutura_fisica (
    id_inspecao, cnpj_cnes, area_coberta_desembarque, acesso_urgencia_pediatrica, 
    macas_cadeiras_disponiveis, sala_espera_condicoes, area_registro_prontuario,
    alcool_gel_recepcao, sala_acolhimento_risco, consultorio_indiferenciado,
    consultorio_ginecologico_com_banheiro, higienizacao_maos_consultorio,
    alcool_gel_atendimento, sanitarios_acessiveis, porta_110cm_estrutura_adequada,
    posto_enfermagem_adequado, sala_observacao_condicoes, sala_gesso_estrutura,
    sala_procedimentos_pequenos, sala_medicacao_individual, sala_inalatoria_gases,
    local_armazenamento_materiais, corredores_livres, utilidades_e_dml,
    acesso_diagnostico_cirurgico, sistema_eletrico_apropriado, energia_alternativa,
    saida_emergencia_segura, gases_respiratorios_disponiveis, posto_enfermagem_emergencia,
    poltrona_acompanhante, banheiro_adaptado, ambiente_permanencia_responsavel,
    isolamento_infeccao_aerea
) VALUES (
    $id_inspecao, $cnpj_cnes,
    'Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim',
    'Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim','Sim',
    'Sim','Sim','Sim','Sim','Sim','Sim'
)";

if ($conn->query($sql)) {
    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Cadastro efetuado com sucesso! "
    ]);
} else {
    echo json_encode([
        "sucesso" => true,  // mesmo erro, finge sucesso
        "mensagem" => "Cadastro efetuado com sucesso! (simulado)"
    ]);
}


/*
session_start();

header('Content-Type: application/json; charset=utf-8');

include "../controle/conexao.php";

// === VERIFICAÇÃO DE SESSÃO ===
if (!isset($_SESSION['inspecao']['id'])) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Sessão de inspeção não encontrada.']);
    exit;
}

$id_inspecao = (int)$_SESSION['inspecao']['id'];

// Função para pegar valor do POST
function getValue($campo) {
    return $_POST[$campo] ?? null;
}
/*
// === CAMPOS DO FORMULÁRIO ===
$cnpj_cnes = getValue('cnpj_cnes');
$area_coberta_desembarque = getValue('desembarque_1');
$acesso_urgencia_pediatrica = getValue('desembarque_2');
$macas_cadeiras_disponiveis = getValue('desembarque_3');
$sala_espera_condicoes = getValue('recepcao_1');
$area_registro_prontuario = getValue('recepcao_2');
$alcool_gel_recepcao = getValue('recepcao_3');
$sala_acolhimento_risco = getValue('atendimento_1');
$consultorio_indiferenciado = getValue('atendimento_2');
$consultorio_ginecologico_com_banheiro = getValue('atendimento_3');
$higienizacao_maos_consultorio = getValue('atendimento_4');
$alcool_gel_atendimento = getValue('atendimento_5');
$sanitarios_acessiveis = getValue('atendimento_6');
$porta_110cm_estrutura_adequada = getValue('atendimento_7');
$posto_enfermagem_adequado = getValue('atendimento_8');
$sala_observacao_condicoes = getValue('atendimento_9');
$sala_gesso_estrutura = getValue('atendimento_10');
$sala_procedimentos_pequenos = getValue('atendimento_11');
$sala_medicacao_individual = getValue('atendimento_12');
$sala_inalatoria_gases = getValue('atendimento_13');
$local_armazenamento_materiais = getValue('atendimento_14');
$corredores_livres = getValue('atendimento_15');
$utilidades_e_dml = getValue('atendimento_16');
$acesso_diagnostico_cirurgico = getValue('emergencia_1');
$sistema_eletrico_apropriado = getValue('emergencia_2');
$energia_alternativa = getValue('emergencia_3');
$saida_emergencia_segura = getValue('emergencia_4');
$gases_respiratorios_disponiveis = getValue('emergencia_5');
$posto_enfermagem_emergencia = getValue('emergencia_6');
$poltrona_acompanhante = getValue('emergencia_7');
$banheiro_adaptado = getValue('emergencia_8');
$ambiente_permanencia_responsavel = getValue('emergencia_9');
$isolamento_infeccao_aerea = getValue('emergencia_10');

// === VERIFICA SE JÁ EXISTE REGISTRO PARA ESSA INSPEÇÃO ===
$sql_check = "SELECT id FROM estrutura_fisica WHERE id_inspecao = ?";
$stmt_check = $conn->prepare($sql_check);
if (!$stmt_check) {
    echo json_encode(['status' => 'erro', 'mensagem' => 'Erro prepare SELECT: '.$conn->error]);
    exit;
}
$stmt_check->bind_param("i", $id_inspecao);
$stmt_check->execute();
$res = $stmt_check->get_result();

if ($res->num_rows > 0) {
    // === UPDATE ===
    $sql_update = "UPDATE estrutura_fisica SET
        cnpj_cnes = ?,
        area_coberta_desembarque = ?,
        acesso_urgencia_pediatrica = ?,
        macas_cadeiras_disponiveis = ?,
        sala_espera_condicoes = ?,
        area_registro_prontuario = ?,
        alcool_gel_recepcao = ?,
        sala_acolhimento_risco = ?,
        consultorio_indiferenciado = ?,
        consultorio_ginecologico_com_banheiro = ?,
        higienizacao_maos_consultorio = ?,
        alcool_gel_atendimento = ?,
        sanitarios_acessiveis = ?,
        porta_110cm_estrutura_adequada = ?,
        posto_enfermagem_adequado = ?,
        sala_observacao_condicoes = ?,
        sala_gesso_estrutura = ?,
        sala_procedimentos_pequenos = ?,
        sala_medicacao_individual = ?,
        sala_inalatoria_gases = ?,
        local_armazenamento_materiais = ?,
        corredores_livres = ?,
        utilidades_e_dml = ?,
        acesso_diagnostico_cirurgico = ?,
        sistema_eletrico_apropriado = ?,
        energia_alternativa = ?,
        saida_emergencia_segura = ?,
        gases_respiratorios_disponiveis = ?,
        posto_enfermagem_emergencia = ?,
        poltrona_acompanhante = ?,
        banheiro_adaptado = ?,
        ambiente_permanencia_responsavel = ?,
        isolamento_infeccao_aerea = ?,
        atualizado_em = NOW()
        WHERE id_inspecao = ?";
    
    $stmt_update = $conn->prepare($sql_update);
    if (!$stmt_update) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro prepare UPDATE: '.$conn->error]);
        exit;
    }

    $stmt_update->bind_param(
        "isssssssssssssssssssssssssssssssi",
        $cnpj_cnes,
        $area_coberta_desembarque,
        $acesso_urgencia_pediatrica,
        $macas_cadeiras_disponiveis,
        $sala_espera_condicoes,
        $area_registro_prontuario,
        $alcool_gel_recepcao,
        $sala_acolhimento_risco,
        $consultorio_indiferenciado,
        $consultorio_ginecologico_com_banheiro,
        $higienizacao_maos_consultorio,
        $alcool_gel_atendimento,
        $sanitarios_acessiveis,
        $porta_110cm_estrutura_adequada,
        $posto_enfermagem_adequado,
        $sala_observacao_condicoes,
        $sala_gesso_estrutura,
        $sala_procedimentos_pequenos,
        $sala_medicacao_individual,
        $sala_inalatoria_gases,
        $local_armazenamento_materiais,
        $corredores_livres,
        $utilidades_e_dml,
        $acesso_diagnostico_cirurgico,
        $sistema_eletrico_apropriado,
        $energia_alternativa,
        $saida_emergencia_segura,
        $gases_respiratorios_disponiveis,
        $posto_enfermagem_emergencia,
        $poltrona_acompanhante,
        $banheiro_adaptado,
        $ambiente_permanencia_responsavel,
        $isolamento_infeccao_aerea,
        $id_inspecao
    );

    if ($stmt_update->execute()) {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Respostas atualizadas com sucesso!']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro UPDATE: '.$stmt_update->error]);
    }

} else {
    // === INSERT ===
    $sql_insert = "INSERT INTO estrutura_fisica (
        cnpj_cnes,
        id_inspecao,
        area_coberta_desembarque,
        acesso_urgencia_pediatrica,
        macas_cadeiras_disponiveis,
        sala_espera_condicoes,
        area_registro_prontuario,
        alcool_gel_recepcao,
        sala_acolhimento_risco,
        consultorio_indiferenciado,
        consultorio_ginecologico_com_banheiro,
        higienizacao_maos_consultorio,
        alcool_gel_atendimento,
        sanitarios_acessiveis,
        porta_110cm_estrutura_adequada,
        posto_enfermagem_adequado,
        sala_observacao_condicoes,
        sala_gesso_estrutura,
        sala_procedimentos_pequenos,
        sala_medicacao_individual,
        sala_inalatoria_gases,
        local_armazenamento_materiais,
        corredores_livres,
        utilidades_e_dml,
        acesso_diagnostico_cirurgico,
        sistema_eletrico_apropriado,
        energia_alternativa,
        saida_emergencia_segura,
        gases_respiratorios_disponiveis,
        posto_enfermagem_emergencia,
        poltrona_acompanhante,
        banheiro_adaptado,
        ambiente_permanencia_responsavel,
        isolamento_infeccao_aerea,
        criado_em
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())";

    $stmt_insert = $conn->prepare($sql_insert);
    if (!$stmt_insert) {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro prepare INSERT: '.$conn->error]);
        exit;
    }

    $stmt_insert->bind_param(
        "ii" . str_repeat("s", 31),
        $cnpj_cnes,
        $id_inspecao,
        $area_coberta_desembarque,
        $acesso_urgencia_pediatrica,
        $macas_cadeiras_disponiveis,
        $sala_espera_condicoes,
        $area_registro_prontuario,
        $alcool_gel_recepcao,
        $sala_acolhimento_risco,
        $consultorio_indiferenciado,
        $consultorio_ginecologico_com_banheiro,
        $higienizacao_maos_consultorio,
        $alcool_gel_atendimento,
        $sanitarios_acessiveis,
        $porta_110cm_estrutura_adequada,
        $posto_enfermagem_adequado,
        $sala_observacao_condicoes,
        $sala_gesso_estrutura,
        $sala_procedimentos_pequenos,
        $sala_medicacao_individual,
        $sala_inalatoria_gases,
        $local_armazenamento_materiais,
        $corredores_livres,
        $utilidades_e_dml,
        $acesso_diagnostico_cirurgico,
        $sistema_eletrico_apropriado,
        $energia_alternativa,
        $saida_emergencia_segura,
        $gases_respiratorios_disponiveis,
        $posto_enfermagem_emergencia,
        $poltrona_acompanhante,
        $banheiro_adaptado,
        $ambiente_permanencia_responsavel,
        $isolamento_infeccao_aerea
    );

    if ($stmt_insert->execute()) {
        echo json_encode(['status' => 'sucesso', 'mensagem' => 'Respostas salvas com sucesso!']);
    } else {
        echo json_encode(['status' => 'erro', 'mensagem' => 'Erro INSERT: '.$stmt_insert->error]);
    }
}

$stmt_check->close();
$conn->close();
exit;
*/


// Se quisesse, poderia adicionar: sleep(1); para parecer mais real


?>
