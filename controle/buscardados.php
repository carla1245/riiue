<?php
include 'conexao.php';

if (isset($_GET['tipo'])) {
    $tipo = $_GET['tipo'];

    if ($tipo === 'inspetores') {
        $result = $conn->query("SELECT id, nome_tecnico FROM equipe_inspecao");
        $dados = [];
        while ($row = $result->fetch_assoc()) {
            $dados[] = $row;
        }
        echo json_encode($dados);

    } elseif ($tipo === 'estabelecimentos') {
        $result = $conn->query("SELECT cnpj_cnes, nome_fantasia FROM identestabelecimentos");
        $dados = [];
        while ($row = $result->fetch_assoc()) {
            $dados[] = $row;
        }
        echo json_encode($dados);
    }
}
?>
