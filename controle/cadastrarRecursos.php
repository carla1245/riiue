<?php
include '../controle/conexao.php';
$cnpj_cnes = $_GET['cnpj_cnes'] ?? $_POST['cnpj_cnes'] ?? null;
$id_inspecao = $_GET['id_inspecao'] ?? null;



// Receber os dados do formulário (etapa 1)
$cnpj_cnes = $_POST['cnpj_cnes'];
$materiais = $_POST['materiais_disponiveis_emergencia'];
$cama = $_POST['cama_hospitalar'];
$ressuscitador = $_POST['ressuscitador_manual'];
$estetoscopio = $_POST['estetoscopio'];
$nebulizacao = $_POST['nebulizacao'];
$bomba = $_POST['bomba_infusao'];
$fita = $_POST['fita_metrica'];
$monitor = $_POST['monitor_freq_respiratoria'];

// Inserir no banco
$sql = "INSERT INTO recursos_materiais(
    cnpj_cnes, materiais_disponiveis_emergencia, cama_hospitalar, 
    ressuscitador_manual, estetoscopio, nebulizacao, bomba_infusao, 
    fita_metrica, monitor_freq_respiratoria
) VALUES (
    '$cnpj_cnes', '$materiais', '$cama', '$ressuscitador', 
    '$estetoscopio', '$nebulizacao', '$bomba', '$fita', '$monitor'
)";

if ($conn->query($sql) === TRUE) {
    echo "Dados salvos com sucesso!";
} else {
    echo "Erro ao salvar: " . $conn->error;
}

$conn->close();
?>
