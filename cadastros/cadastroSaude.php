<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro de Unidade de Saúde</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
   
    <style>
  .conteudo-principal {
    margin-left: 260px; /* Igual à largura do menu fixo */
    padding: 20px;
    box-sizing: border-box;
  }
</style>
 <?php
$titulo = "Atendimento em Pronto-Socorro";
include 'menucadastro.php';
include 'faixa.php';
?>
</head>
<body>
   <div class="conteudo-principal">
  <div class="content">
    <div class="container mt-5">
     
      <div class="card">
        <div class="card-body">
          <form id="formSaude" onsubmit="enviarFormulario(event)">
            <div class="mb-4">
              <label for="cnpj_cnes" class="form-label">Buscar por CNPJ/CNES:</label>
              <div class="input-group">
                <input type="text" id="cnpj_cnes" name="cnpj_cnes" class="form-control" placeholder="Digite o CNPJ para buscar" required />
                <button type="button" class="btn btn-success" onclick="buscarEstabelecimento()">Buscar</button>
              </div>
              <div id="resultadoBusca" class="mt-2"></div>
            </div>
            <div id="mensagemSucesso" class="alert alert-success mt-4 d-none" role="alert">
            Cadastro realizado com sucesso!
          </div>

                    <!-- Seção 1 -->
                    <div class="form-section">
                        <h4 align="center">CNAE 8610-1/02 - ATIVIDADES DE ATENDIMENTO EM PRONTO–SOCORRO E UNIDADES HOSPITALARES PARA ATENDIMENTO A URGÊNCIAS</h4>
                    </div>

                   <div class="mb-3">
      <br><h4>Detalhe do Estabelecimento</h4></label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="detalhe" value="115" id="ps_geral">
        <label class="form-check-label" for="ps_geral">115 - Pronto Socorro Geral</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="detalhe" value="116" id="ps_especializado">
        <label class="form-check-label" for="ps_especializado">116 - Pronto Socorro Especializado</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="detalhe" value="140" id="pa">
        <label class="form-check-label" for="pa">140 - Pronto Atendimento</label>
      </div>
    </div>
    <hr>

    <!-- TIPO DE PRONTO SOCORRO -->
    <fieldset class="mb-3">
      <legend class="fs-5">Tipo de Pronto Socorro</legend>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_adulto" value="sim" id="tipo_adulto">
        <label class="form-check-label" for="tipo_adulto">Adulto</label>
      </div>
       <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_pediatrico" value="sim" id="tipo_pediatrico">
        <label class="form-check-label" for="tipo_pediatrico">Pediátrico</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_urg_baixa" value="sim" id="tipo_urg_baixa">
        <label class="form-check-label" for="tipo_urg_baixa">Urgência de baixa e média complexidade</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_urg_alta" value="sim" id="tipo_urg_alta">
        <label class="form-check-label" for="tipo_urg_alta">Urgência de alta complexidade e emergência</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_geral" value="sim" id="tipo_geral">
        <label class="form-check-label" for="tipo_geral">Geral</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_especializada" value="sim" id="tipo_especializada">
        <label class="form-check-label" for="tipo_especializada">Especializada</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_trauma" value="sim" id="tipo_trauma">
        <label class="form-check-label" for="tipo_trauma">Trauma</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_clinica" value="sim" id="tipo_clinica">
        <label class="form-check-label" for="tipo_clinica">Clínica</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="tipo_outros" value="sim" id="tipo_outros">
        <label class="form-check-label" for="tipo_outros">Outros</label>
        <input type="text" class="form-control mt-1" name="tipo_outros_desc" placeholder="Descreva">
      </div>
     
    </fieldset>
 
    <!-- CAPACIDADE PLANEJADA -->
    <div class="row mb-3">
      <div class="col">
        <label for="cap_planejada_total" class="form-label">Capacidade Planejada Total</label>
        <input type="number" class="form-control" name="cap_planejada_total" id="cap_planejada_total">
      </div>
      <div class="col">
        <label for="cap_leitos_isolamento" class="form-label">Leitos de Isolamento</label>
        <input type="number" class="form-control" name="cap_leitos_isolamento" id="cap_leitos_isolamento">
      </div>
      <div class="col">
        <label for="cap_leitos_pressao_negativa" class="form-label">Leitos com Pressão Negativa</label>
        <input type="number" class="form-control" name="cap_leitos_pressao_negativa" id="cap_leitos_pressao_negativa">
      </div>
    </div>
<hr>
    <!-- CAPACIDADE OPERACIONAL -->
    <h5 class="mt-4">Capacidade Operacional</h5>
    <div class="row g-2">
      <div class="col-md-3">
        <label>Consultórios Existentes</label>
        <input type="number" class="form-control" name="consultorios_existentes">
      </div>
      <div class="col-md-3">
        <label>Consultórios Ativos</label>
        <input type="number" class="form-control" name="consultorios_ativos">
      </div>
      <div class="col-md-3">
        <label>Leitos Observação Existentes</label>
        <input type="number" class="form-control" name="leitos_observacao_existentes">
      </div>
      <div class="col-md-3">
        <label>Leitos Observação Ativos</label>
        <input type="number" class="form-control" name="leitos_observacao_ativos">
      </div>
    </div>

    <div class="row mt-2">
      <div class="col-md-3">
        <label>Leitos Isolamento Existentes</label>
        <input type="number" class="form-control" name="leitos_isolamento_existentes">
      </div>
      <div class="col-md-3">
        <label>Leitos Isolamento Ativos</label>
        <input type="number" class="form-control" name="leitos_isolamento_ativos">
      </div>
      <div class="col-md-3">
        <label>Leitos Extras?</label>
        <select class="form-select" name="leitos_extras">
          <option value="Sim">Sim</option>
          <option value="Não">Não</option>
        </select>
      </div>
      <div class="col-md-3">
        <label>Nº Leitos Extras</label>
        <input type="number" class="form-control" name="qtd_leitos_extras">
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-3">
        <label>Total de Pacientes</label>
        <input type="number" class="form-control" name="total_pacientes">
      </div>
      <div class="col-md-3">
        <label>Classificados</label>
        <input type="number" class="form-control" name="pacientes_classificados">
      </div>
      <div class="col-md-3">
        <label>Não Classificados</label>
        <input type="number" class="form-control" name="pacientes_nao_classificados">
      </div>
      <div class="col-md-3">
        <label>Tempo Médio de Espera</label>
        <input type="text" class="form-control" name="tempo_medio_espera">
      </div>
    </div>

    <div class="row mt-3">
      <div class="col-md-6">
        <label>Pacientes acima de 24h</label>
        <input type="number" class="form-control" name="pacientes_acima_24h">
      </div>
      <div class="col-md-6">
        <label>Pacientes Regulados</label>
        <input type="number" class="form-control" name="pacientes_regulados">
      </div>
    </div>
<hr>
    <!-- UNIDADE MISTA -->
    <h5 class="mt-4">Unidade Mista</h5>
    <div class="row mb-3">
      <div class="col-md-6">
        <label>Leitos Pediátricos</label>
        <input type="number" class="form-control" name="leitos_ped">
      </div>
      <div class="col-md-6">
        <label>Leitos Adultos</label>
        <input type="number" class="form-control" name="leitos_adultos">
      </div>
    </div>

    <div class="mb-3">
      <label>Acesso Independente para Pediatria?</label>
      <select class="form-select" name="acesso_independente_pediatria">
        <option value="Sim">Sim</option>
        <option value="Não">Não</option>
      </select>
    </div>
<hr>
    <!-- ESCALA E FUNCIONÁRIOS -->
    <div class="mb-3">
      <label>Escala de Plantonista Visível?</label>
      <select class="form-select" name="escala_plantonista_visivel">
        <option value="Sim">Sim</option>
        <option value="Não">Não</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Funcionários Uniformizados e Identificados?</label>
      <select class="form-select" name="funcionarios_identificados">
        <option value="Sim">Sim</option>
        <option value="Não">Não</option>
      </select>
    </div>

    <!-- RESPONSABILIDADE TÉCNICA -->
    <h5 class="mt-4">Responsabilidade Técnica</h5>
    <div class="row">
      <div class="col-md-4">
        <label>CRM Responsável Técnico</label>
        <input type="text" class="form-control" name="crm_responsavel_tecnico">
      </div>
      <div class="col-md-8">
        <label>Nome do RT Médico</label>
        <input type="text" class="form-control" name="nome_rt_medico">
      </div>
    </div>

    <div class="row mt-2">
      <div class="col-md-4">
        <label>CRM Substituto</label>
        <input type="text" class="form-control" name="crm_rt_medico_subs">
      </div>
      <div class="col-md-8">
        <label>Nome do RT Substituto</label>
        <input type="text" class="form-control" name="nome_rt_medico_subs">
      </div>
    </div>

    <div class="row mt-2">
      <div class="col-md-4">
        <label>COREN Coordenador Enfermagem</label>
        <input type="text" class="form-control" name="coren_coord_enfermagem">
      </div>
      <div class="col-md-8">
        <label>Nome Coordenador de Enfermagem</label>
        <input type="text" class="form-control" name="nome_coord_enfermagem">
      </div>
    </div>
    <button type="submit" class="btn btn-primary w-100 rounded fs-5">
  Cadastrar Unidades
</button>

 
  </form>
   
                    
            </div>
        </div>
    </div>
</div>
</div>
<script>
 
    function buscarEstabelecimento() {
      const cnpj = document.getElementById("cnpj_cnes").value.trim();
      const resultadoDiv = document.getElementById("resultadoBusca");

      if (!cnpj) {
        resultadoDiv.innerHTML = `<div class="alert alert-warning">Informe o CNPJ/CNES.</div>`;
        return;
      }

      fetch("../controle/buscarcnae.php?cnpj_cnes=" + encodeURIComponent(cnpj))
        .then(res => res.json())
        .then(data => {
          if (data.nome_fantasia) {
            resultadoDiv.innerHTML = `
              <div class="alert alert-success">
                <strong>Estabelecimento encontrado:</strong> ${data.nome_fantasia}
              </div>
            `;
          } else {
            resultadoDiv.innerHTML = `<div class="alert alert-danger">Estabelecimento não encontrado. Verifique o CNPJ.</div>`;
          }
        })
        .catch(() => {
          resultadoDiv.innerHTML = `<div class="alert alert-danger">Erro ao buscar o CNPJ. Tente novamente.</div>`;
        });
    }

    function enviarFormulario(event) {
      event.preventDefault(); // Impede recarregamento da página

      const form = document.getElementById('formSaude');
      const mensagemSucesso = document.getElementById('mensagemSucesso');
      const resultadoBusca = document.getElementById('resultadoBusca');
      const formData = new FormData(form);

      fetch('../controle/cadastroSaude.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        // Ajuste aqui conforme resposta do seu PHP
        if (data.toLowerCase().includes('sucesso')) {
          mensagemSucesso.classList.remove('d-none');
          resultadoBusca.innerHTML = ''; // limpa mensagem da busca
          form.reset();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
          alert("Erro ao cadastrar:\n" + data);
        }
      })
      .catch(error => {
        alert("Erro na requisição: " + error);
      });
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
