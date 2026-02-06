<?php
session_start();
include "../controle/conexao.php";

// ======================
// Verifica sessão de inspeção
// ======================
if (!isset($_SESSION['inspecao']) || $_SESSION['inspecao']['id'] == 0) {
    die("Inspeção inválida. Cadastre uma inspeção primeiro.");
}

$id_inspecao = $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];

// ======================
// Recebe os dados do POST
// ======================
$transporte_1 = $_POST['transporte_1'] ?? null;
$transporte_2 = $_POST['transporte_2'] ?? null;

if (!$transporte_1 || !$transporte_2) {
    die("Todos os campos são obrigatórios.");
}

// ======================
// Insere no banco
// ======================
$stmt = $conn->prepare("INSERT INTO transporte (id_inspecao, cnpj_cnes, transporte_1, transporte_2) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $id_inspecao, $cnpj_cnes, $transporte_1, $transporte_2);

if ($stmt->execute()) {
    echo "Transporte salvo com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
