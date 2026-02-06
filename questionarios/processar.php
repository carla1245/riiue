<?php
include '../controller/conexao.php'; // sua conexão

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cnpj = $_POST['cnpj_cnes'];

    $sql = "INSERT INTO estrutura_fisica (
        cnpj_cnes,
        area_coberta_desembarque,
        acesso_urgencia_pediatrica,
        macas_cadeiras_disponiveis,
        sala_espera_condicoes,
        area_registro_prontuario,
        alcool_gel_recepcao,
        sala_acolhimento_risco,
        consultorio_indiferenciado,
        consultorio_ginecologico_banheiro,
        higienizacao_maos_consultorio,
        alcool_gel_atendimento,
        sanitarios_acessiveis,
        porta_estrutura_adequada,
        posto_enfermagem_atendimento,
        sala_observacao_condicoes,
        sala_gesso_estrutura,
        sala_procedimentos_pequenos,
        sala_medicacao_individual,
        sala_inalatoria_gases,
        local_armazenamento_materiais,
        corredores_livres,
        utilidades_dml,
        acesso_diagnostico_cirurgico,
        sistema_eletrico,
        energia_alternativa,
        saida_emergencia,
        gases_medicinais,
        posto_enfermagem_emergencia,
        poltrona_acompanhante,
        banheiro_adaptado,
        ambiente_responsavel_infantil,
        isolamento_infeccao_aerea
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "isssssssssssssssssssssssssssssss",
        $cnpj,
        $_POST['desembarque_1'],
        $_POST['desembarque_2'],
        $_POST['desembarque_3'],
        $_POST['recepcao_1'],
        $_POST['recepcao_2'],
        $_POST['recepcao_3'],
        $_POST['atendimento_1'],
        $_POST['atendimento_2'],
        $_POST['atendimento_3'],
        $_POST['atendimento_4'],
        $_POST['atendimento_5'],
        $_POST['atendimento_6'],
        $_POST['atendimento_7'],
        $_POST['atendimento_8'],
        $_POST['atendimento_9'],
        $_POST['atendimento_10'],
        $_POST['atendimento_11'],
        $_POST['atendimento_12'],
        $_POST['atendimento_13'],
        $_POST['atendimento_14'],
        $_POST['atendimento_15'],
        $_POST['atendimento_16'],
        $_POST['emergencia_1'],
        $_POST['emergencia_2'],
        $_POST['emergencia_3'],
        $_POST['emergencia_4'],
        $_POST['emergencia_5'],
        $_POST['emergencia_6'],
        $_POST['emergencia_7'],
        $_POST['emergencia_8'],
        $_POST['emergencia_9'],
        $_POST['emergencia_10']
    );

    if ($stmt->execute()) {
        echo "Respostas salvas com sucesso!";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
