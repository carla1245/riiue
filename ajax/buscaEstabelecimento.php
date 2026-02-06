<?php
include "../../controle/conexao.php";

$cnes = $_GET['cnes'] ?? '';

$retorno = [
    'municipio' => '',
    'tipos' => []
];

if ($cnes) {

    $stmt = $conn->prepare("
        SELECT municipio 
        FROM identestabelecimentos 
        WHERE cnpj_cnes = ?
    ");
    $stmt->bind_param("s", $cnes);
    $stmt->execute();
    $stmt->bind_result($municipio);
    $stmt->fetch();
    $stmt->close();

    $retorno['municipio'] = $municipio;

    $stmt = $conn->prepare("
        SELECT DISTINCT objetivo 
        FROM inspecoes 
        WHERE cnpj_cnes = ?
    ");
    $stmt->bind_param("s", $cnes);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($r = $res->fetch_assoc()) {
        $retorno['tipos'][] = $r['objetivo'];
    }
}

header('Content-Type: application/json');
echo json_encode($retorno);
