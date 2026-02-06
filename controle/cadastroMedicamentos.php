<?php
include "../controle/conexao.php";
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;


$cnpj_cnes = $_POST['cnpj_cnes'] ?? '';
$item1 = $_POST['item1'] ?? '';
$item2 = $_POST['item2'] ?? '';
$item3 = $_POST['item3'] ?? '';
$item4 = $_POST['item4'] ?? '';

if (empty($cnpj_cnes)) {
    echo "CNPJ/CNES é obrigatório.";
    exit;
}

$sql = "INSERT INTO medicamentos
        (cnpj_cnes, item1, item2, item3, item4)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $cnpj_cnes, $item1, $item2, $item3, $item4);

if ($stmt->execute()) {
    echo "Cadastro realizado com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
