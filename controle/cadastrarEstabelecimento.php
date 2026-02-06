<?php
include '../controle/conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;




// Coletar os dados do formulário
$nome_fantasia = $_POST['nome_fantasia'];
$razao_fantasia = $_POST['razao_fantasia'];
$cnpj_cnes = $_POST['cnpj_cnes'];
$endereco = $_POST['endereco'];
$bairro = $_POST['bairro'];
$municipio = $_POST['municipio'];
$cep = $_POST['cep'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$tipo_esfera = $_POST['tipo_esfera'];
$esfera_administrativa = ($tipo_esfera == 'Publico') ? $_POST['esfera_administrativa'] : null;
$esfera_privada = ($tipo_esfera == 'Privado') ? $_POST['esfera_privada'] : null;

$numero_cevs = $_POST['numero_cevs'];
$possui_licenca = $_POST['possui_licenca'];
$numero_licenca = $_POST['numero_licenca'] ?? null;
$tipo_licenca = $_POST['tipo_licenca'] ?? null;

$responsavel_tecnico_nome = $_POST['responsavel_tecnico_nome'];
$responsavel_tecnico_crm = $_POST['responsavel_tecnico_crm'];
$responsavel_tecnico_substituto_nome = $_POST['responsavel_tecnico_substituto_nome'];
$responsavel_tecnico_substituto_crm = $_POST['responsavel_tecnico_substituto_crm'];

$diretor_clinico_nome = $_POST['diretor_clinico_nome'];
$diretor_clinico_crm = $_POST['diretor_clinico_crm'];
$diretor_clinico_substituto_nome = $_POST['diretor_clinico_substituto_nome'];
$diretor_clinico_substituto_crm = $_POST['diretor_clinico_substituto_crm'];

$abrangencia_servico = $_POST['abrangencia_servico'];
$referencia_para = $_POST['referencia_para'];
$recebe_de = $_POST['recebe_de'];
$data_inspecao = $_POST['data_inspecao'];

$representante_nome = $_POST['representante_nome'];
$representante_cpf = $_POST['representante_cpf'];
$cargoRepresentante = $_POST['cargoRepresentante'];
$objetivo = $_POST['objetivo'];

$sql = "INSERT INTO identestabelecimentos (
    nome_fantasia, razao_fantasia, cnpj_cnes, endereco, bairro, cep, municipio,
    telefone, email, esfera_administrativa, esfera_privada, numero_cevs, possui_licenca,
    numero_licenca, tipo_licenca, responsavel_tecnico_nome, responsavel_tecnico_crm,
    responsavel_tecnico_substituto_nome, responsavel_tecnico_substituto_crm,
    diretor_clinico_nome, diretor_clinico_crm, diretor_clinico_substituto_nome,
    diretor_clinico_substituto_crm, abrangencia_servico, referencia_para, recebe_de,
    data_inspecao, representante_nome, representante_cpf, objetivo, cargoRepresentante
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da query: " . $conn->error);
}

$stmt->bind_param(
    "ssissssssssssssssssssssssssssss",
    $nome_fantasia,
    $razao_fantasia,
    $cnpj_cnes,
    $endereco,
    $bairro,
    $cep,
    $municipio,
    $telefone,
    $email,
    $esfera_administrativa,
    $esfera_privada,
    $numero_cevs,
    $possui_licenca,
    $numero_licenca,
    $tipo_licenca,
    $responsavel_tecnico_nome,
    $responsavel_tecnico_crm,
    $responsavel_tecnico_substituto_nome,
    $responsavel_tecnico_substituto_crm,
    $diretor_clinico_nome,
    $diretor_clinico_crm,
    $diretor_clinico_substituto_nome,
    $diretor_clinico_substituto_crm,
    $abrangencia_servico,
    $referencia_para,
    $recebe_de,
    $data_inspecao,
    $representante_nome,
    $representante_cpf,
    $objetivo,
    $cargoRepresentante
);

// ✅ Executar primeiro
if ($stmt->execute()) {
    // depois redireciona
    header("Location: ../cadastros/cadastroEstabelecimentos.php?msg=sucesso");
    exit();
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
