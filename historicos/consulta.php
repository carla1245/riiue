<?php
include "../controle/conexao.php";
include 'menuconsulta.php';

/* =========================
   VARIÁVEIS
========================= */
$cnpj_cnes = $_POST['cnpj_cnes'] ?? null;
$id        = $_POST['id'] ?? null;
$topico    = $_POST['topico'] ?? null;

$estabelecimento = null;
$inspecoes = [];

$estrutura = null;
$controleInfeccao = null;


 /* =========================
   BUSCA ESTABELECIMENTO
========================= */
if ($cnpj_cnes) {

    $sqlEst = "SELECT 
                  nome_fantasia,
                  municipio,
                  endereco,
                  telefone,
                  responsavel_tecnico_nome,
                  diretor_clinico_nome,
                  possui_licenca,
                  validade_licenca
               FROM identestabelecimentos
               WHERE cnpj_cnes = ?";

    $stmtEst = $conn->prepare($sqlEst);
    $stmtEst->bind_param("s", $cnpj_cnes);
    $stmtEst->execute();

    $resEst = $stmtEst->get_result();
    $estabelecimento = $resEst->fetch_assoc();


    /* =========================
       BUSCA INSPEÇÕES
    ========================= */
    $sqlInsp = "SELECT id, data_inspecao, objetivo
                FROM inspecoes
                WHERE cnpj_cnes = '$cnpj_cnes'
                ORDER BY data_inspecao DESC";

    $resInsp = $conn->query($sqlInsp);

    if ($resInsp && $resInsp->num_rows > 0) {
        while ($row = $resInsp->fetch_assoc()) {
            $inspecoes[] = $row;
        }
    }
}



/* =========================
   BUSCA ESTRUTURA FÍSICA
========================= */
$estrutura = null;

if ($id && $topico === 'estrutura_fisica') {

    $sqlEstrutura = "SELECT *
                     FROM estrutura_fisica
                     WHERE cnpj_cnes = '$cnpj_cnes'
                     LIMIT 1";

    $resEstrutura = $conn->query($sqlEstrutura);
    $estrutura = $resEstrutura ? $resEstrutura->fetch_assoc() : null;
}
$itensEstrutura = [
  'area_coberta_desembarque' => 'Área coberta para desembarque',
  'acesso_urgencia_pediatrica' => 'Acesso para urgência pediátrica',
  'macas_cadeiras_disponiveis' => 'Macas e cadeiras disponíveis',
  'sala_espera_condicoes' => 'Sala de espera em condições adequadas',
  'area_registro_prontuario' => 'Área para registro de prontuário',
  'alcool_gel_recepcao' => 'Álcool gel na recepção',
  'sala_acolhimento_risco' => 'Sala de acolhimento com classificação de risco',
  'consultorio_indiferenciado' => 'Consultório indiferenciado',
  'consultorio_ginecologico_com_banheiro' => 'Consultório ginecológico com banheiro',
  'sanitarios_acessiveis' => 'Sanitários acessíveis',
  'porta_110cm_estrutura_adequada' => 'Portas com largura mínima de 110cm',
  'saida_emergencia_segura' => 'Saída de emergência segura'
];
/* =========================
   CONTROLE DE INFECÇÃO
========================= */
if ($id && $topico === 'controle_infeccao') {

    $sqlCI = "SELECT *
              FROM controle_infeccao_e_seguranca_trabalhador
              WHERE cnpj_cnes = '$cnpj_cnes'
              LIMIT 1";

    $resCI = $conn->query($sqlCI);
    $controleInfeccao = $resCI ? $resCI->fetch_assoc() : null;
}



/* =========================
   RECURSOS HUMANOS
========================= */
$recursosHumanos = null;

if ($id && $topico === 'recursos_humanos') {

    $sqlRH = "SELECT *
              FROM recursos_humanos
              WHERE cnpj_cnes = '$cnpj_cnes'
              LIMIT 1";

    $resRH = $conn->query($sqlRH);
    $recursosHumanos = $resRH ? $resRH->fetch_assoc() : null;
}

/* =========================
   MEDICAMENTOS
========================= */
$medicamentos = null;

if ($id && $cnpj_cnes) {
    $sqlMed = "SELECT *
               FROM medicamentos
               WHERE cnpj_cnes = '$cnpj_cnes'
               ORDER BY data_registro DESC
               LIMIT 1";

    $resMed = $conn->query($sqlMed);
    $medicamentos = $resMed ? $resMed->fetch_assoc() : null;
}

/* =========================
   SERVIÇOS DE APOIO
========================= */
$servicosApoio = null;

if ($id && $topico === 'servicos_apoio') {

    $sqlSA = "SELECT *
              FROM servicos_apoio_diagnostico_terapeutico
              WHERE cnpj_cnes = '$cnpj_cnes'
              LIMIT 1";

    $resSA = $conn->query($sqlSA);
    $servicosApoio = $resSA ? $resSA->fetch_assoc() : null;
}

/* =========================
   GERENCIAMENTO DE RESÍDUOS
========================= */
$gerenciamentoResiduos = null;

if ($id && $topico === 'gerenciamento_residuos') {

    $sqlGR = "SELECT *
              FROM gerenciamento_residuos
              WHERE cnpj_cnes = '$cnpj_cnes'
              LIMIT 1";

    $resGR = $conn->query($sqlGR);
    $gerenciamentoResiduos = $resGR ? $resGR->fetch_assoc() : null;
}




$itensRecursosHumanos = [
  'responsavel_tecnico_especialista' =>
    'Responsável Técnico médico formalmente designado, com título de especialista em Emergência Adulto ou Pediátrica',

  'enfermeiro_coordenador_designado' =>
    'Enfermeiro coordenador formalmente designado',

  'escala_plantonista_visivel' =>
    'Escala de plantonista fixada em local visível, compatível com a LF e com atuação exclusiva na unidade',

  'tecnico_enfermagem_exclusivo' =>
    'Técnico de enfermagem exclusivo da unidade, em número compatível com a LF',

  'funcionarios_limpeza_por_turno' =>
    'Funcionários exclusivos para os serviços de limpeza da unidade, em cada turno',

  'auxiliar_administrativo_exclusivo' =>
    'Auxiliar administrativo exclusivo da unidade',

  'descricao_cargos_formalizada' =>
    'Atribuições e responsabilidades formalmente designadas e descritas (descrição de cargos)'
];



$itensControleInfeccao = [
  'cumpre_medidas_prevencao_controle' => 'Cumpre medidas de prevenção e controle',
  'profissionais_seguem_precaucoes' => 'Profissionais seguem precauções padrão',
  'limpeza_equipamentos_superficies' => 'Limpeza de equipamentos e superfícies',
  'normas_precaucoes_isolamento' => 'Normas de precaução e isolamento',
  'sinalizacao_alerta_precaucao' => 'Sinalização de alerta',
  'procedimentos_limpeza_desinfeccao' => 'Procedimentos de limpeza e desinfecção',
  'higienizacao_maos_oms' => 'Higienização das mãos (OMS)',
  'profissionais_imunizados' => 'Profissionais imunizados',
  'campanhas_higiene_maos' => 'Campanhas de higiene das mãos'
];
$itensMedicamentos = [
  'item1' => [
    'label' => 'Medicamentos organizados, com controle de validade, rastreabilidade e rótulos'
  ],
  'item2' => [
    'label' => 'Medicamentos refrigerados sob controle (2º a 8ºC) em equipamento exclusivo'
  ],
  'item3' => [
    'label' => 'Medicamentos sujeitos a controle especial armazenados em local trancado'
  ],
  'item4' => [
    'label' => 'Unidade com KIT de derramamento para quimioterápicos antineoplásicos'
    
  ]
];
$itensServicosApoio = [
  'assistencia_nutricional' => 'Assistência nutricional',
  'terapia_nutricional' => 'Terapia nutricional',
  'assistencia_farmaceutica' => 'Assistência farmacêutica',
  'assistencia_fonoaudiologica' => 'Assistência fonoaudiológica',
  'assistencia_psicologica' => 'Assistência psicológica',
  'assistencia_odontologica' => 'Assistência odontológica',
  'assistencia_social' => 'Assistência social',
  'assistencia_clinica_vascular' => 'Assistência clínica vascular',
  'assistencia_terapia_ocupacional_uti' => 'Terapia ocupacional em UTI',
  'assistencia_clinica_cardiovascular' => 'Assistência clínica cardiovascular',
  'assistencia_clinica_neurologica' => 'Assistência clínica neurológica',
  'assistencia_clinica_ortopedica' => 'Assistência clínica ortopédica',
  'assistencia_clinica_urologica' => 'Assistência clínica urológica',
  'assistencia_clinica_gastroenterologica' => 'Assistência clínica gastroenterológica',
  'assistencia_clinica_nefrologica' => 'Assistência clínica nefrológica',
  'assistencia_clinica_hematologica' => 'Assistência clínica hematológica',
  'assistencia_hemoterapica' => 'Assistência hemoterápica',
  'assistencia_oftalmologica' => 'Assistência oftalmológica',
  'assistencia_otorrinolaringologica' => 'Assistência otorrinolaringológica',
  'assistencia_clinica_infectologia' => 'Assistência clínica em infectologia',
  'assistencia_clinica_ginecologica' => 'Assistência clínica ginecológica',
  'assistencia_cirurgica_uti_adulto' => 'Assistência cirúrgica em UTI adulto',
  'servico_laboratorio_clinico' => 'Serviço de laboratório clínico',
  'servico_radiografia_movel' => 'Radiografia móvel',
  'servico_ultrassonografia_portatil' => 'Ultrassonografia portátil',
  'servico_endoscopia_digestiva' => 'Endoscopia digestiva',
  'servico_fibrobroncoscopia' => 'Fibrobroncoscopia',
  'servico_diagnostico_morte_encefalica' => 'Diagnóstico de morte encefálica',
  'centro_cirurgico' => 'Centro cirúrgico',
  'servico_radiologico_convencional' => 'Radiologia convencional',
  'servico_ecodopplercardiografia' => 'Ecodopplercardiografia',
  'cirurgia_cardiovascular' => 'Cirurgia cardiovascular',
  'cirurgia_vascular' => 'Cirurgia vascular',
  'cirurgia_neurologica' => 'Cirurgia neurológica',
  'cirurgia_ortopedica' => 'Cirurgia ortopédica',
  'cirurgia_urologica' => 'Cirurgia urológica',
  'cirurgia_buco_maxilo_facial' => 'Cirurgia buco-maxilo-facial',
  'radiologia_intervencionista' => 'Radiologia intervencionista',
  'ressonancia_magnetica' => 'Ressonância magnética',
  'tomografia_computadorizada' => 'Tomografia computadorizada',
  'anatomia_patologica' => 'Anatomia patológica',
  'exame_fluxo_sanguineo_encefalico' => 'Exame de fluxo sanguíneo encefálico'
];
$itensGerenciamentoResiduos = [
  'plano_pgrss' => 'Possui Plano de Gerenciamento de Resíduos de Serviços de Saúde (PGRSS)',
  'segregacao_residuos_por_grupo' => 'Segregação dos resíduos por grupo',
  'descarte_perfurocortantes_seguro' => 'Descarte seguro de perfurocortantes',
  'substituicao_recipientes_perfurocortantes' => 'Substituição adequada dos recipientes de perfurocortantes',
  'transporte_interno_rota_horario' => 'Transporte interno com rota e horário definidos',
  'coletor_lavavel_tampa_articulada' => 'Coletores laváveis com tampa articulada',
  'transbordamento_coleta_residuos' => 'Ausência de transbordamento na coleta de resíduos',
  'recipientes_resistentes_sem_contato_manual' => 'Recipientes resistentes e sem contato manual',
  'identificacao_recipientes_por_categoria' => 'Identificação dos recipientes por categoria',
  'armazenamento_temporario_adequado' => 'Armazenamento temporário adequado dos resíduos'
];





?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Consulta por CNES</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background-color: #f6f8fa; }
.card { border-radius: 12px; }
.inspecao-btn { border-radius: 20px; }
</style>
</head>

<body>
<div class="conteudo-principal">
  <div class="container py-5">

<!-- ================= BUSCA ================= -->
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-9">
          <input type="text" name="cnpj_cnes"
                 value="<?= htmlspecialchars($cnpj_cnes ?? '') ?>"
                 class="form-control form-control-lg"
                 placeholder="Digite o CNES" required>
        </div>
        <div class="col-md-3 d-grid">
          <button class="btn btn-primary btn-lg">Buscar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ================= ESTABELECIMENTO ================= -->
<?php if ($estabelecimento): ?>
<div class="card mb-4 shadow-sm">
  <div class="card-body">

    <h5 class="fw-bold mb-3">
      <?= htmlspecialchars($estabelecimento['nome_fantasia']) ?>
    </h5>

    <p class="mb-3 text-muted">
      <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?>
    </p>

    <div class="row g-4">

      <!-- COLUNA ESQUERDA -->
      <div class="col-md-6">
        <p><strong>Município:</strong><br>
          <?= htmlspecialchars($estabelecimento['municipio']) ?>
        </p>

        <p><strong>Endereço:</strong><br>
          <?= htmlspecialchars($estabelecimento['endereco']) ?>
        </p>

        <p><strong>Telefone:</strong><br>
          <?= htmlspecialchars($estabelecimento['telefone']) ?>
        </p>
      </div>

      <!-- COLUNA DIREITA -->
      <div class="col-md-6">
        <p><strong>Responsável Técnico:</strong><br>
          <?= htmlspecialchars($estabelecimento['responsavel_tecnico_nome']) ?>
        </p>

        <p><strong>Diretor Clínico:</strong><br>
          <?= htmlspecialchars($estabelecimento['diretor_clinico_nome']) ?>
        </p>
<!--
        <p>
          <strong>Licença Sanitária:</strong><br>

          <span class="badge <?= $estabelecimento['possui_licenca'] === 'Sim' ? 'bg-success' : 'bg-danger' ?>">
            <?= htmlspecialchars($estabelecimento['possui_licenca']) ?>
          </span>
        </p>
        -->

        <?php if ($estabelecimento['possui_licenca'] === 'Sim'): ?>
          <p>
            <strong>Validade da Licença:</strong><br>
            <?= date("d/m/Y", strtotime($estabelecimento['validade_licenca'])) ?>
          </p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>
<?php endif; ?>



<!-- ================= INSPEÇÕES ================= -->
<?php if (!empty($inspecoes)): ?>
<div class="card mb-4 shadow-sm">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Inspeções realizadas</h6>

    <div class="d-flex gap-2 flex-wrap mb-3">
      <?php foreach ($inspecoes as $insp): ?>
        <form method="POST" class="m-0">
          <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
          <input type="hidden" name="id" value="<?= $insp['id'] ?>">

          <button type="submit"
            class="btn btn-outline-primary inspecao-btn
            <?= ($id == $insp['id']) ? 'active' : '' ?>">
            <?= date("d/m/Y", strtotime($insp['data_inspecao'])) ?>
          </button>
        </form>
      <?php endforeach; ?>
    </div>

    <!-- OBJETIVO DA INSPEÇÃO -->
    <?php foreach ($inspecoes as $insp): ?>
      <?php if ($id == $insp['id']): ?>
        <div class="alert alert-info">
          <strong>Objetivo da inspeção:</strong><br>
          <?= nl2br(htmlspecialchars($insp['objetivo'])) ?>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>

  </div>
</div>
<?php elseif ($cnpj_cnes): ?>
  <div class="alert alert-warning">Nenhuma inspeção encontrada.</div>
<?php endif; ?>


<!-- ================= TÓPICOS ================= -->
<?php if ($id): ?>
<h4 class="mb-4 fw-bold text-primary text-center">Tópicos da Inspeção</h4>

<div class="row g-4 mb-4">
  <div class="col-md-4">
    <div class="card h-100 shadow text-center">
      <div class="card-body">
        <i class="bi bi-hospital fs-1 text-primary"></i>
        <h5 class="mt-3">Estrutura Física</h5>

        <form method="POST">
          <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
          <input type="hidden" name="id" value="<?= $id ?>">
          <input type="hidden" name="topico" value="estrutura_fisica">
          <button class="btn btn-outline-primary w-100 mt-2">
            Visualizar
          </button>
        </form>

      </div>
    </div>
  </div>
<div class="col-md-4">
    <div class="card shadow text-center">
      <div class="card-body">
        <i class="bi bi-shield-check fs-1 text-success"></i>
        <h5 class="mt-3">Controle de Infecção</h5>
        <form method="POST">
          <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
          <input type="hidden" name="id" value="<?= $id ?>">
          <input type="hidden" name="topico" value="controle_infeccao">
          <button class="btn btn-outline-success w-100 mt-2">Visualizar</button>
        </form>
      </div>
    </div>
  </div>

<div class="col-md-4">
  <div class="card h-100 shadow text-center">
    <div class="card-body">
      <i class="bi bi-people-fill fs-1 text-warning"></i>
      <h5 class="mt-3">Recursos Humanos</h5>

      <form method="POST">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="topico" value="recursos_humanos">
        <button class="btn btn-outline-warning w-100 mt-2">
          Visualizar
        </button>
      </form>

    </div>
  </div>
  
</div>
<div class="col-md-4">
  <div class="card h-100 shadow text-center">
    <div class="card-body">
      <i class="bi bi-capsule fs-1 text-danger"></i>
      <h5 class="mt-3">Medicamentos</h5>

      <form method="POST">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="topico" value="medicamentos">
        <button class="btn btn-outline-danger w-100 mt-2">
          Visualizar
        </button>
      </form>
    </div>
  </div>
</div>

<div class="col-md-4">
  <div class="card h-100 shadow text-center">
    <div class="card-body">
      <i class="bi bi-activity fs-1 text-info"></i>
      <h5 class="mt-3">Serviços de Apoio</h5>

      <form method="POST">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="topico" value="servicos_apoio">
        <button class="btn btn-outline-info w-100 mt-2">
          Visualizar
        </button>
      </form>

    </div>
  </div>
</div>
<div class="col-md-4">
  <div class="card h-100 shadow text-center">
    <div class="card-body">
      <i class="bi bi-recycle fs-1 text-success"></i>
      <h5 class="mt-3">Gerenciamento de Resíduos</h5>

      <form method="POST">
        <input type="hidden" name="cnpj_cnes" value="<?= $cnpj_cnes ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="topico" value="gerenciamento_residuos">
        <button class="btn btn-outline-success w-100 mt-2">
          Visualizar
        </button>
      </form>

    </div>
  </div>
</div>









<?php endif; ?>
<?php
function exibeLista($dados, $itens) {
  foreach ($itens as $campo => $label) {
    $valor = $dados[$campo] ?? 'Não informado';
    $status = in_array(strtolower($valor), ['sim','conforme','ok']);
    echo "<div class='list-group-item d-flex justify-content-between'>
            <span>$label</span>
            <span class='badge bg-".($status?'success':'danger')."'>$valor</span>
          </div>";
  }
}
?>

<!-- ================= ESTRUTURA FÍSICA ================= -->
<?php if ($topico === 'estrutura_fisica'): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-warning mb-0">Estrutura Física</h5>
      <button class="btn btn-sm btn-outline-primary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php exibeLista($estrutura, $itensEstrutura); ?>
    </div>
  </div>
</div>
<?php endif; ?>

  

<?php if ($topico === 'controle_infeccao' && $controleInfeccao): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">

   <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-success mb-0">Controle de Infecção</h5>
      <button class="btn btn-sm btn-outline-secondary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php exibeLista($controleInfeccao, $itensControleInfeccao); ?>
    </div>

  </div>
</div>
<?php endif; ?>
<?php if ($topico === 'recursos_humanos' && $recursosHumanos): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-warning mb-0">Recursos Humanos</h5>
      <button class="btn btn-sm btn-outline-secondary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php exibeLista($recursosHumanos, $itensRecursosHumanos); ?>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($topico === 'medicamentos' && $medicamentos): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-danger mb-0">       
        Medicamentos e Produtos      </h5>

      <button class="btn btn-sm btn-outline-secondary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php foreach ($itensMedicamentos as $campo => $info): ?>
        <div class="list-group-item d-flex justify-content-between align-items-center">
       <?= $info['label'] ?>

          <span class="badge 
            <?= strtoupper($medicamentos[$campo] ?? '') === 'SIM' ? 'bg-success' :
               (strtoupper($medicamentos[$campo] ?? '') === 'NA' ? 'bg-secondary' : 'bg-danger') ?>">
            <?= $medicamentos[$campo] ?? '—' ?>
          </span>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</div>
</div>
<?php endif; ?>
<?php if ($topico === 'servicos_apoio' && $servicosApoio): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-info mb-0">
       
        Serviços de Apoio Diagnóstico e Terapêutico
      </h5>

      <button class="btn btn-sm btn-outline-secondary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php exibeLista($servicosApoio, $itensServicosApoio); ?>
    </div>

  </div>
</div>
<?php endif; ?>
<?php if ($topico === 'gerenciamento_residuos' && $gerenciamentoResiduos): ?>
<div class="card mt-4 shadow-sm">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center">
      <h5 class="fw-bold text-success mb-0">
       
        Gerenciamento de Resíduos
      </h5>

      <button class="btn btn-sm btn-outline-secondary"
              onclick="this.closest('.card').remove()">
        Fechar
      </button>
    </div>

    <div class="list-group list-group-flush mt-3">
      <?php exibeLista($gerenciamentoResiduos, $itensGerenciamentoResiduos); ?>
    </div>

  </div>
</div>
<?php endif; ?>









</div>
</body>
</html>
