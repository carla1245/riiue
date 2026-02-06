<?php
include 'conexao.php'; // Certifique-se de que o caminho está correto

if (isset($_GET['cnpj_cnes'])) {
    $rgm = $_GET['cnpj_cnes'];

    $stmt = $conn->prepare("SELECT nome_fantasia FROM identestabelecimentos WHERE cnpj_cnes = ?");
    $stmt->bind_param("s", $rgm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode(["nome_fantasia" => $row['nome_fantasia']]);
    } else {
        echo json_encode(["error" => "Estabelecimento não Encontrado"]);
    }

    $stmt->close();
    $conn->close();
}
?>