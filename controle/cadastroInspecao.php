<?php
include 'conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;


$id_estabelecimento = $_POST['id_estabelecimento'];
$nome_fantasia = $_POST['nome_fantasia'];
$data_inspecao = $_POST['data_inspecao'];
$objetivo = $_POST['objetivo'];
$profissional = $_POST['profissional_responsavel'];
$inspetor1 = $_POST['inspetor1'];
$inspetor2 = $_POST['inspetor2'] ?? null;
$inspetor3 = $_POST['inspetor3'] ?? null;

$sql = "INSERT INTO inspecoes (id_estabelecimento, nome_fantasia, data_inspecao, objetivo, profissional_responsavel, inspetor1, inspetor2, inspetor3)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isssssii", $id_estabelecimento, $nome_fantasia, $data_inspecao, $objetivo, $profissional, $inspetor1, $inspetor2, $inspetor3);

if ($stmt->execute()) {
    echo "<script>alert('Inspeção cadastrada com sucesso!'); window.history.back();</script>";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}
?>
