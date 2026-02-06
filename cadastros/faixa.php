<?php
if (!isset($titulo)) {
  $titulo = "Página sem título";
}
?>

<div class="faixa-titulo">
  <?= htmlspecialchars($titulo) ?>
</div>
