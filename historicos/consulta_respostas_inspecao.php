<?php
include "../controle/conexao.php";

$cnpj_cnes = $_GET['cnpj_cnes'] ?? null;

if (!$cnpj_cnes) {
    die("CNES / CNPJ não informado.");
}

/* ================= MAPA REAL DO SEU BANCO ================= */

$mapaNaoConformidades = [

  'Estrutura Física' => [
    ['tabela' => 'estrutura_fisica', 'coluna' => 'area_coberta_desembarque', 'descricao' => 'Área coberta para desembarque'],
    ['tabela' => 'estrutura_fisica', 'coluna' => 'acesso_urgencia_pediatrica', 'descricao' => 'Acesso à urgência pediátrica'],
  ],

  'Recursos Humanos' => [
    ['tabela' => 'recursos_humanos', 'coluna' => 'responsavel_tecnico_especialista', 'descricao' => 'Responsável técnico especialista'],
    ['tabela' => 'recursos_humanos', 'coluna' => 'enfermeiro_coordenador_designado', 'descricao' => 'Enfermeiro coordenador designado'],
    ['tabela' => 'recursos_humanos', 'coluna' => 'escala_plantonista_visivel', 'descricao' => 'Escala plantonista visível'],
  ],

  'Medicamentos' => [
    ['tabela' => 'medicamentos', 'coluna' => 'item2', 'descricao' => 'Condições adequadas de armazenamento'],
  ],

  'Transporte' => [
    ['tabela' => 'recursos_materiais', 'coluna' => 'maca_transporte', 'descricao' => 'Disponibilidade de transporte adequado'],
  ],

  'Controle de Infecção' => [
    ['tabela' => 'controle_infeccao_e_seguranca_trabalhador', 'coluna' => 'profissionais_seguem_precaucoes', 'descricao' => 'Profissionais seguem precauções padrão'],
  ],
];

/* ================= CONSULTA ================= */

$naoConformidades = [];

foreach ($mapaNaoConformidades as $categoria => $itens) {

    foreach ($itens as $item) {

        $sql = "
            SELECT 1
            FROM {$item['tabela']}
            WHERE cnpj_cnes = ?
              AND (
                   {$item['coluna']} IS NULL
                OR TRIM({$item['coluna']}) = ''
                OR LOWER(TRIM({$item['coluna']})) IN ('não','na','n')
              )
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            echo "<pre>Erro SQL ({$item['tabela']}.{$item['coluna']}):\n{$conn->error}</pre>";
            continue;
        }

        $stmt->bind_param("i", $cnpj_cnes);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $naoConformidades[$categoria][] = $item['descricao'];
        }

        $stmt->close();
    }
}
?>

<!-- ================= RESULTADO ================= -->

<h4>Consulta de Não Conformidades</h4>
<p><strong>CNES / CNPJ:</strong> <?= htmlspecialchars($cnpj_cnes) ?></p>

<?php if (empty($naoConformidades)): ?>
    <p style="color:green"><strong>✔ Nenhuma não conformidade encontrada</strong></p>
<?php else: ?>
    <?php foreach ($naoConformidades as $categoria => $lista): ?>
        <h5><?= $categoria ?></h5>
        <ul>
            <?php foreach ($lista as $desc): ?>
                <li><?= $desc ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
<?php endif; ?>
