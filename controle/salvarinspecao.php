<?php
session_start();
header("Content-Type: application/json");

include "conexao.php";

// Recebe os dados do JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["sucesso" => false, "erro" => "JSON inválido"]);
    exit;
}

/* ================= VALIDAÇÃO ================= */
if (
    empty($data['cnpj_cnes']) ||
    empty($data['data_inspecao']) ||
    empty($data['inspetor1']) ||
    empty($data['profissional_responsavel'])
) {
    echo json_encode(["sucesso" => false, "erro" => "Campos obrigatórios não enviados"]);
    exit;
}

/* ================= DADOS ================= */
$cnpj_cnes     = (int)$data['cnpj_cnes'];
$data_inspecao = $data['data_inspecao'];
$inspetor1     = (int)$data['inspetor1'];
$inspetor2     = !empty($data['inspetor2']) ? (int)$data['inspetor2'] : null;
$inspetor3     = !empty($data['inspetor3']) ? (int)$data['inspetor3'] : null;
$responsavel   = (int)$data['profissional_responsavel'];
$objetivo      = !empty($data['objetivo']) ? implode(", ", $data['objetivo']) : null;
$tipo_licenca  = !empty($data['tipo_licenca']) ? $data['tipo_licenca'] : null;

/* ================= INSERT INSPEÇÃO ================= */
$sql = "INSERT INTO inspecoes
(objetivo, inspetor1, inspetor2, inspetor3, cnpj_cnes, data_inspecao, responsavel)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["sucesso" => false, "erro" => "Erro no prepare: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "siiiiss",
    $objetivo,
    $inspetor1,
    $inspetor2,
    $inspetor3,
    $cnpj_cnes,
    $data_inspecao,
    $responsavel
);

if (!$stmt->execute()) {
    echo json_encode(["sucesso" => false, "erro" => $stmt->error]);
    exit;
}

/* ================= BUSCA ESTABELECIMENTO ================= */
$sqlEstab = "SELECT nome_fantasia, municipio FROM identestabelecimentos WHERE cnpj_cnes = ?";
$stmt2 = $conn->prepare($sqlEstab);
$stmt2->bind_param("i", $cnpj_cnes);
$stmt2->execute();
$estab = $stmt2->get_result()->fetch_assoc();

/* ================= SALVA SESSÃO ================= */
$_SESSION['inspecao'] = [
    'id'        => $conn->insert_id,        // Agora terá o ID correto
    'cnpj_cnes' => $cnpj_cnes,
    'hospital'  => $estab['nome_fantasia'] ?? '',
    'municipio' => $estab['municipio'] ?? '',
    'data'      => $data_inspecao,
    'tipo'      => $tipo_licenca
];

/* ================= RETORNO ================= */
echo json_encode([
    "sucesso" => true,
    "id"      => $_SESSION['inspecao']['id']
]);

$stmt->close();
$stmt2->close();
$conn->close();
