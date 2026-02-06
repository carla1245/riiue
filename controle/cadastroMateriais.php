<?php
session_start();
include "../controle/conexao.php";

// ======================
// Valida sessão de inspeção
// ======================
if (!isset($_SESSION['inspecao']) || $_SESSION['inspecao']['id'] == 0) {
    die("Inspeção inválida. Cadastre a inspeção primeiro.");
}

$id_inspecao = $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];

// ======================
// Campos da tabela
// ======================
$campos = [
    'materiais_disponiveis_emergencia',
    'cama_hospitalar',
    'ressuscitador_manual',
    'estetoscopio',
    'nebulizacao',
    'bomba_infusao',
    'fita_metrica',
    'monitor_freq_respiratoria',
    'monitor_oximetria',
    'monitor_freq_cardiaca',
    'monitor_cardioscopia',
    'monitor_temperatura',
    'monitor_pressao_arterial',
    'materiais_puncao_lombar',
    'materiais_drenagem_liquorica',
    'oftalmoscopio',
    'otoscopio',
    'negatoscopio',
    'mascara_oxigenio',
    'aspiracao_traqueal',
    'aspirador_portatil',
    'cuffometro',
    'ventilometro',
    'capnografo',
    'ventilador_pulmonar',
    'ventilador_nao_invasivo',
    'interface_ventilacao_nao_invasiva',
    'drenagem_toracica',
    'traqueostomia',
    'foco_cirurgico',
    'acesso_venoso_profundo',
    'flebotomia',
    'pressao_venosa_central',
    'monitor_pressao_arterial_invasiva',
    'puncao_pericardica',
    'monitor_debito_cardiaco',
    'eletrocardiografo',
    'carrinho_emergencia',
    'desfibrilador',
    'marcapasso_temporario',
    'glicosimetro',
    'materiais_curativo',
    'cateterismo_vesical',
    'elevador_transporte_peso',
    'poltrona_paciente',
    'maca_transporte',
    'monitor_transporte',
    'ventilador_transporte',
    'maleta_emergencia',
    'cilindro_oxigenio',
    'relogio_calendario',
    'refrigerador_medicamento',
    'equipamentos_pediatricos',
    'equipamentos_em_boas_praticas',
    'materiais_regularizados_anvisa',
    'manutencao_equipamentos'
];

// ======================
// Pega valores do POST
// ======================
$valores = [];
foreach ($campos as $campo) {
    $valores[] = $_POST[$campo] ?? 'NA'; // se não enviar, salva como 'NA'
}

// ======================
// Monta SQL dinâmico
// ======================
$colunas = implode(", ", $campos);
$placeholders = implode(", ", array_fill(0, count($campos), "?"));

$sql = "INSERT INTO recursos_materiais 
        (id_inspecao, cnpj_cnes, $colunas)
        VALUES (?, ?, $placeholders)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro no prepare: " . $conn->error);
}

// ======================
// Bind param
// ======================
$tipos = "ii" . str_repeat("s", count($campos)); // id_inspecao e cnpj_cnes = inteiros
$stmt->bind_param($tipos, $id_inspecao, $cnpj_cnes, ...$valores);

// ======================
// Executa
// ======================
if ($stmt->execute()) {
    echo "Recursos materiais cadastrados com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
