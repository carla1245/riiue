<?php
include '../controle/conexao.php'; // ou ajuste para o caminho correto do seu arquivo de conexão
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cnpj = $_POST['cnpj_cnes'] ?? '';
    $pergunta1 = $_POST['pergunta1'] ?? '';
    $pergunta2 = $_POST['pergunta2'] ?? '';
    $pergunta3 = $_POST['pergunta3'] ?? '';
    $pergunta4 = $_POST['pergunta4'] ?? '';

    if ($cnpj === '') {
        echo "CNPJ/CNES é obrigatório.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO gestao 
        (cnpj_cnes, pergunta1, pergunta2, pergunta3, pergunta4) 
        VALUES (?, ?, ?, ?, ?)");

    if ($stmt === false) {
        echo "Erro na preparação da query.";
        exit;
    }

    $stmt->bind_param("issss", $cnpj, $pergunta1, $pergunta2, $pergunta3, $pergunta4);

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro ao salvar os dados.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Requisição inválida.";
}
