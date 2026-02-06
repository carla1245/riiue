<?php
// este arquivo assume que a session já foi iniciada
if (!isset($_SESSION['inspecao'])) {
    return;
}

$insp = $_SESSION['inspecao'];
?>

<style>
.faixa-inspecao {
    background: #ffffff;
    border-left: 6px solid #0d6efd;
    padding: 10px 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    font-size: 14px;
    margin-bottom: 15px;
    align-items: center;
}
</style>

<div class="faixa-inspecao shadow-sm">
    <div><strong>Inspeção:</strong> #<?= $insp['id'] ?></div>
    <div><strong>Hospital:</strong> <?= htmlspecialchars($insp['hospital']) ?></div>
    <div><strong>Município:</strong> <?= htmlspecialchars($insp['municipio']) ?></div>
    <div><strong>CNES:</strong> <?= $insp['cnpj_cnes'] ?></div>
    <div>
        <strong>Data:</strong>
        <?= !empty($insp['data']) ? date('d/m/Y', strtotime($insp['data'])) : '' ?>
    </div>
</div>
