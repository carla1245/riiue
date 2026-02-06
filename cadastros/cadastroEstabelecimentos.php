<?php
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Estabelecimento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
  <style>
  .conteudo-principal {
    margin-left: 260px; /* Igual à largura do menu fixo */
    padding: 20px;
    box-sizing: border-box;
  }
</style>
    
       <script>
        function toggleSelect() {
            let esferaPublico = document.getElementById("esferaPublico");
            let esferaPrivado = document.getElementById("esferaPrivado");

            if (document.getElementById("radioPublico").checked) {
                esferaPublico.style.display = "block";
                esferaPrivado.style.display = "none";
            } else {
                esferaPublico.style.display = "none";
                esferaPrivado.style.display = "block";
            }
        }

        function toggleLicenca() {
            let licencaDetalhes = document.getElementById("licencaDetalhes");
            licencaDetalhes.style.display = document.getElementById("licencaSim").checked ? "block" : "none";
        }
    </script>
</head>
<body>
    <?php
$titulo = "Cadastro de Estabelecimento";
include 'menucadastros.php';
include 'faixa.php';
?>
  
    <div class="conteudo-principal">
<div class="content">
    <div class="container mt-5">
                <?php if ($msg === 'sucesso'): ?>
            <div class="alert alert-primary">Estabelecimento cadastrado com sucesso!</div>
        <?php endif; ?>
        <div class="card">
  <div class="card-body">
    <h4 class="text-center mb-4">Cadastro de Estabelecimento de Saúde</h4>
        <form action="../controle/cadastrarEstabelecimento.php" method="POST">
            <div class="mb-3">
                <label for="nomeFantasia" class="form-label">Nome Fantasia</label>
                <input type="text" class="form-control" id="nome_fantasia" name="nome_fantasia" required>
            </div>
            <div class="mb-3">
                <label for="razaoSocial" class="form-label">Razão Social</label>
                <input type="text" class="form-control" name="razao_fantasia" id="razao_fantasia" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cnpj_cnes" class="form-label">CNPJ ou CNES</label>
                        <input type="text" class="form-control" name="cnpj_cnes" id="cnpj_cnes" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="mb-3">
                    <label for="endereco" class="form-label">Endereço</label>
                    <input type="text" class="form-control" name="endereco" id="endereco" required>
                </div>
                <div class="mb-3">
                    <label for="bairro" class="form-label">Bairro</label>
                    <input type="text" class="form-control" name="bairro" id="bairro" required>
                </div>

                <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                           <label for="municipio" class="form-label">Município</label>
                    <input type="text" class="form-control" name="municipio" id="municipio" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="cep" class="form-label">CEP</label>
                    <input type="text" class="form-control" name="cep" id="cep" required>
                    </div>
                </div>
            </div>





            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" name="telefone" id="telefone" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>
                </div>
            </div>

            <!-- Esfera administrativa -->
            <div class="d-flex gap-4">
                <div>
                    <input type="radio" id="radioPublico" name="tipo_esfera" value="Publico" onclick="toggleSelect()" checked>
                    <label for="radioPublico"><strong>Público</strong></label>
                    <select class="form-select mt-2" id="esferaPublico" name="esfera_administrativa">
                        <option value="">Selecione uma opção:</option>
                        <option value="Municipal">Municipal</option>
                        <option value="Estadual">Estadual</option>
                        <option value="Federal">Federal</option>
                    </select>
                </div>
                <div>
                    <input type="radio" id="radioPrivado" name="tipo_esfera" value="Privado" onclick="toggleSelect()">
                    <label for="radioPrivado"><strong>Privado</strong></label>
                    <select class="form-select mt-2" name="esfera_privada" id="esferaPrivado" style="display: none;">
                        <option value="">Selecione uma opção:</option>
                        <option value="filantropico">Filantrópico</option>
                        <option value="naofilantropico">Não Filantrópico</option>
                        <option value="ies">IES Universitário</option>
                    </select>
                </div>
            </div>

            <div class="mb-3 mt-3">
                <label for="numero_cevs" class="form-label">Número CEVS do Equipamento</label>
                <input type="text" class="form-control" name="numero_cevs" id="numero_cevs" required>
            </div>

            <!-- Licença sanitária -->
            <fieldset class="mb-3">
                <label>Possui licença sanitária?</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="possui_licenca" id="licencaSim" value="Sim" onclick="toggleLicenca()">
                    <label class="form-check-label" for="licencaSim">Sim</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="possui_licenca" id="licencaNao" value="Nao" onclick="toggleLicenca()" checked>
                    <label class="form-check-label" for="licencaNao">Não</label>
                </div>
            </fieldset>

            <div id="licencaDetalhes" style="display: none;">
                <div class="mb-3">
                    <label for="numero_licenca" class="form-label">Número</label>
                    <input type="text" class="form-control" name="numero_licenca" id="numero_licenca">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_licenca" id="licencaPropria" value="Propria">
                    <label class="form-check-label" for="licencaPropria">Própria</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_licenca" id="licencaVinculada" value="Vinculada">
                    <label class="form-check-label" for="licencaVinculada">Atividade inserida na licença do estabelecimento ao qual está instalado</label>
                </div>
            </div>

            <!-- Responsáveis Técnicos -->
            <fieldset class="mb-3 mt-4">
                <h5>Responsáveis Técnicos</h5>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Nome do Responsável Técnico</label>
                        <input type="text" class="form-control" name="responsavel_tecnico_nome">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CRM do Responsável Técnico</label>
                        <input type="text" class="form-control" name="responsavel_tecnico_crm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nome do Responsável Técnico Substituto</label>
                        <input type="text" class="form-control" name="responsavel_tecnico_substituto_nome">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CRM do Responsável Técnico Substituto</label>
                        <input type="text" class="form-control" name="responsavel_tecnico_substituto_crm">
                    </div>
                </div>
            </fieldset>

            <!-- Diretor Clínico -->
            <fieldset class="mb-3">
                <h5>Diretor Clínico</h5>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Nome do Diretor Clínico</label>
                        <input type="text" class="form-control" name="diretor_clinico_nome">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CRM do Diretor Clínico</label>
                        <input type="text" class="form-control" name="diretor_clinico_crm">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nome do Diretor Clínico Substituto</label>
                        <input type="text" class="form-control" name="diretor_clinico_substituto_nome">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">CRM do Diretor Clínico Substituto</label>
                        <input type="text" class="form-control" name="diretor_clinico_substituto_crm">
                    </div>
                </div>
            </fieldset>

            <!-- Abrangência -->
            <fieldset class="mb-3">
                <h5>Abrangência do Serviço</h5>
                <select class="form-select" name="abrangencia_servico">
                    <option value="">Selecione...</option>
                    <option value="LOCAL">LOCAL</option>
                    <option value="DISTRITAL">DISTRITAL</option>
                    <option value="MUNICIPAL">MUNICIPAL</option>
                    <option value="INTERMUNICIPAL">INTERMUNICIPAL</option>
                    <option value="ESTADUAL">ESTADUAL</option>
                    <option value="FEDERAL">FEDERAL</option>
                </select>
            </fieldset>

            <!-- Referência -->
            <fieldset class="mb-3">
                <h5>Referência e Contra-Referência</h5>
                <div class="mb-3">
                    <label class="form-label">Com quem se referencia?</label>
                    <input type="text" class="form-control" name="referencia_para">
                </div>
                <div class="mb-3">
                    <label class="form-label">De quem recebe casos?</label>
                    <input type="text" class="form-control" name="recebe_de">
                </div>
            </fieldset>

            <!-- Dados da Inspeção -->
            <fieldset class="mb-3">
                <h5>Dados da Inspeção</h5>
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Data da Inspeção</label>
                        <input type="date" class="form-control" name="data_inspecao">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nome do Representante do Hospital</label>
                        <input type="text" class="form-control" id="representante_nome" name="representante_nome">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Função/Cargo</label>
                        <input type="text" class="form-control" name="cargoRepresentante">
                    </div>
                </div>
<br>


  <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                         <label class="form-label">CPF do Representante do Hospital</label>
                        <input type="text" class="form-control" id="representante_cpf" name="representante_cpf" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                         <label class="form-label">Qual o objeto da Inspeção:</label>
                    <select class="form-select" name="objetivo">
                        <option value="">Selecione...</option>
                        <option value="LicencaInicial">Licença Inicial</option>
                        <option value="RenovacaoLicenca">Renovação da Licença</option>
                        <option value="ReInpecao">Re-Inspeção</option>
                        <option value="denuncia">Denúncia</option>
                    </select>
                    </div>
                </div>
            </div>
<button type="submit" class="btn btn-primary w-100 rounded fs-5">
  Cadastrar Estabelecimento
</button>
        </form>
    </div>
</div>
</div>
<script>
  $(document).ready(function(){
    $('#representante_cpf').mask('000.000.000-00');
    $('#telefone').mask('(00) 00000-0000');
    $('#cep').mask('000000-000');
  });
  </script>
</body>
</html>
