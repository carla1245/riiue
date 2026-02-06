
<?php
// Inicia sessão
if (session_status() === PHP_SESSION_NONE) session_start();

// Conexão com o banco
include "../controle/conexao.php";

// ======================
// Garante que a sessão de inspeção está correta
// ======================
if (!isset($_SESSION['inspecao']) || $_SESSION['inspecao']['id'] == 0) {
    $sql = "SELECT i.id, i.cnpj_cnes, e.nome_fantasia AS hospital, e.municipio
            FROM inspecoes i
            LEFT JOIN identestabelecimentos e ON i.cnpj_cnes = e.cnpj_cnes
            ORDER BY i.id DESC LIMIT 1";
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        $_SESSION['inspecao'] = [
            'id' => (int)$row['id'],
            'cnpj_cnes' => $row['cnpj_cnes'],
            'hospital' => $row['hospital'] ?? '',
            'municipio' => $row['municipio'] ?? ''
        ];
    } else {
        die("Inspeção não encontrada. Cadastre a inspeção primeiro.");
    }
}

// ======================
// Pega dados da sessão
// ======================
$id_inspecao = $_SESSION['inspecao']['id'];
$cnpj_cnes   = $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
 include 'menuQuestionario.php'; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Tópicos Gerais do Funcionamento Hospitalar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
  body {
    background-color: #f8f9fa;
    margin: 0;
    padding-left: 260px;
  }
   .container {
    padding: 40px;
    width: 90%;
    max-width: none;
    background: white;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-top: 50px;
}
  .legislacao {
    font-size: 13px;
    color: #6c757d;
    font-style: italic;
    margin-bottom: 15px;
  }
  .radio-group input {
    margin-right: 5px;
    margin-left: 15px;
  }
</style>
</head>
<body>
<?php include 'menuQuestionario.php'; ?>
   
<div class="container">
  <h4 class="text-center mb-4">Formulário:Tópicos Gerais do Funcionamento Hospitalar</h4>

  <form id="formFuncionamentoHospitalar">

  <div class="card mb-4">
         
            <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>
     <div class="card">
            <div class="card-header">Tópicos</div>
            <div class="card-body">

    <!-- Perguntas -->
    <div class="pergunta mb-3">
      <label>Possui fonte alternativa de energia elétrica em condições adequadas para suprir as áreas críticas, em caso de interrupção do fornecimento pela rede pública.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p1" value="Sim" required> Sim
        <input type="radio" name="p1" value="Não"> Não
        <input type="radio" name="p1" value="NA"> NA
      </div>
      <div class="legislacao">RDC 50/2002 / ABNT - NBR 13534</div>
    </div>

    <div class="pergunta mb-3">
      <label>O serviço de saúde garante a qualidade da água bem como mantém o registro de limpeza da caixa d’água a cada seis meses.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p2" value="Sim" required> Sim
        <input type="radio" name="p2" value="Não"> Não
        <input type="radio" name="p2" value="NA"> NA
      </div>
      <div class="legislacao">RDC 63/2011 / Portaria GM/MS 888/2021</div>
    </div>

    <div class="pergunta mb-3">
      <label>São realizadas as avaliações biológica, química e física das condições do ar interior dos ambientes climatizados e promovidas as respectivas correções das condições encontradas, conforme NBR 7256.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p3" value="Sim" required> Sim
        <input type="radio" name="p3" value="Não"> Não
        <input type="radio" name="p3" value="NA"> NA
      </div>
      <div class="legislacao">RE- Nº 9, de 16 de janeiro de 2003 / ABNT - NBR 7256</div>
    </div>

    <div class="pergunta mb-3">
      <label>Há mecanismos de controle integrado de pragas e vetores (ralos escamoteáveis e programa de desinsetização, desratização e descupinização periódica).</label><br/>
      <div class="radio-group">
        <input type="radio" name="p4" value="Sim" required> Sim
        <input type="radio" name="p4" value="Não"> Não
        <input type="radio" name="p4" value="NA"> NA
      </div>
      <div class="legislacao">RDC 50/2002 / RDC 63/2011</div>
    </div>

    <div class="pergunta mb-3">
      <label>O hospital mantém programas de inspeção e manutenção preventiva e corretiva implantados, que identificam vulnerabilidades na infraestrutura (edificação e instalações), com garantia de continuidade no fornecimento de água potável, gás, aquecimento, energia elétrica, energia elétrica alternativa, gases medicinais, sistemas de ventilação, esgoto sanitário, sistemas de informação e outros, que lhe permitam atuar de forma coordenada e ágil, com o objetivo de garantir respostas rápidas e seguras diante de falhas de oferta operacional.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p5" value="Sim" required> Sim
        <input type="radio" name="p5" value="Não"> Não
        <input type="radio" name="p5" value="NA"> NA
      </div>
      <div class="legislacao">RDC 63/2011 / RDC 50/2002</div>
    </div>

    <div class="pergunta mb-3">
      <label>A unidade dispõe de ar-condicionado central, com manutenção preventiva e corretiva, incluindo a limpeza periódica.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p6" value="Sim" required> Sim
        <input type="radio" name="p6" value="Não"> Não
        <input type="radio" name="p6" value="NA"> NA
      </div>
      <div class="legislacao">RDC 7/2010</div>
    </div>

    <div class="pergunta mb-3">
      <label>Possui Serviço de Lavanderia Hospitalar próprio ou contratado que garanta o processamento, distribuição e troca das roupas hospitalares na frequência e quantidade adequadas.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p7" value="Sim" required> Sim
        <input type="radio" name="p7" value="Não"> Não
        <input type="radio" name="p7" value="NA"> NA
      </div>
      <div class="legislacao">RDC 6/2012</div>
    </div>

    <div class="pergunta mb-3">
      <label>A administração da Nutrição Enteral NE é executada de forma a garantir ao paciente uma terapia com administração segura.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p8" value="Sim" required> Sim
        <input type="radio" name="p8" value="Não"> Não
        <input type="radio" name="p8" value="NA"> NA
      </div>
      <div class="legislacao">RDC 503/2021</div>
    </div>

    <div class="pergunta mb-3">
      <label>A CCIH realiza o controle sistemático da prescrição de antimicrobianos.</label><br/>
      <div class="radio-group">
        <input type="radio" name="p9" value="Sim" required> Sim
        <input type="radio" name="p9" value="Não"> Não
        <input type="radio" name="p9" value="NA"> NA
      </div>
      <div class="legislacao">RDC 7/2010 / Portaria 2616 de 12 de maio de 1998</div>
    </div>

    <button type="submit" class="btn btn-success mt-4">Salvar Respostas</button>

    <div id="resultadoEnvio" class="mt-3"></div>
  </form>
</div>

<script>
  $('#formFuncionamentoHospitalar').on('submit', function(event) {
    event.preventDefault();

    const formData = new FormData(this);

    fetch('../controle/cadastroTopicos.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      $('#resultadoEnvio').html('<div class="alert alert-success">' + data + '</div>');
    })
    .catch(() => {
      $('#resultadoEnvio').html('<div class="alert alert-danger">Erro ao salvar. Tente novamente.</div>');
    });
  });

  function buscarEstabelecimento() {
    const cnpj = $('#cnpj_cnes').val().trim();
    const resultadoDiv = $('#resultadoBusca');

    if (!cnpj) {
      resultadoDiv.html('<div class="alert alert-warning">Informe o CNPJ/CNES.</div>');
      return;
    }

    fetch('../controle/buscarcnae.php?cnpj_cnes=' + encodeURIComponent(cnpj))
    .then(res => res.json())
    .then(data => {
      if (data.nome_fantasia) {
        resultadoDiv.html('<div class="alert alert-success"><strong>Estabelecimento encontrado:</strong> ' + data.nome_fantasia + '</div>');
      } else {
        resultadoDiv.html('<div class="alert alert-danger">Estabelecimento não encontrado.</div>');
      }
    })
    .catch(() => {
      resultadoDiv.html('<div class="alert alert-danger">Erro ao buscar o CNPJ.</div>');
    });
  }
</script>

</body>
</html>
