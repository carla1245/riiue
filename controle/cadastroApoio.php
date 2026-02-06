<?php
include '../controle/conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;

// Recebe dados do formulário via POST
$cnpj_cnes = $_POST['cnpj_cnes'] ?? '';

// Lista das colunas do formulário (mesmo nome das colunas no banco)
$campos = [
    'assistencia_nutricional',
    'terapia_nutricional',
    'assistencia_farmaceutica',
    'assistencia_fonoaudiologica',
    'assistencia_psicologica',
    'assistencia_odontologica',
    'assistencia_social',
    'assistencia_clinica_vascular',
    'assistencia_terapia_ocupacional_uti',
    'assistencia_clinica_cardiovascular',
    'assistencia_clinica_neurologica',
    'assistencia_clinica_ortopedica',
    'assistencia_clinica_urologica',
    'assistencia_clinica_gastroenterologica',
    'assistencia_clinica_nefrologica',
    'assistencia_clinica_hematologica',
    'assistencia_hemoterapica',
    'assistencia_oftalmologica',
    'assistencia_otorrinolaringologica',
    'assistencia_clinica_infectologia',
    'assistencia_clinica_ginecologica',
    'assistencia_cirurgica_uti_adulto',
    'servico_laboratorio_clinico',
    'servico_radiografia_movel',
    'servico_ultrassonografia_portatil',
    'servico_endoscopia_digestiva',
    'servico_fibrobroncoscopia',
    'servico_diagnostico_morte_encefalica',
    'centro_cirurgico',
    'servico_radiologico_convencional',
    'servico_ecodopplercardiografia',
    'cirurgia_cardiovascular',
    'cirurgia_vascular',
    'cirurgia_neurologica',
    'cirurgia_ortopedica',
    'cirurgia_urologica',
    'cirurgia_buco_maxilo_facial',
    'radiologia_intervencionista',
    'ressonancia_magnetica',
    'tomografia_computadorizada',
    'anatomia_patologica',
    'exame_fluxo_sanguineo_encefalico'
];

// Preparar os dados para inserção (evitar SQL injection)
$valores = [];
foreach ($campos as $campo) {
    // Se não veio no POST, salvar NULL ou string vazia, aqui uso ''
    $valores[$campo] = $conn->real_escape_string($_POST[$campo] ?? '');
}

// Montar a query INSERT
$sql = "INSERT INTO servicos_apoio_diagnostico_terapeutico (cnpj_cnes, " . implode(", ", $campos) . ") VALUES (?, " . rtrim(str_repeat("?, ", count($campos)), ", ") . ")";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

// Criar array com tipos e valores para bind_param
// Todos varchar(10) + cnpj_cnes que é int, então "i" + muitos "s"
$tipos = "i" . str_repeat("s", count($campos));

// Montar array para passar via call_user_func_array
$params = [];
$params[] = & $tipos;
$params[] = & $cnpj_cnes;

foreach ($campos as $campo) {
    $params[] = & $valores[$campo];
}

// Bind dos parâmetros (importante usar referência)
call_user_func_array([$stmt, 'bind_param'], $params);

// Executar
if ($stmt->execute()) {
    echo "Respostas salvas com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
