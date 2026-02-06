

<?php
session_start();

// Verifica se a sessão tem o CNES
if (!isset($_SESSION['inspecao'])) {
    die("Sessão de inspeção não definida!");
}



// Pega dados da inspeção
$id_inspecao = (int) $_SESSION['inspecao']['id'];
$cnpj_cnes   = (int) $_SESSION['inspecao']['cnpj_cnes'];
$hospital    = $_SESSION['inspecao']['hospital'];
$municipio   = $_SESSION['inspecao']['municipio'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <title>Formulário Estrutura Físico-Funcional</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding-left: 260px;
            /* espaço para o menu lateral */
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

        .card {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0px 1px 5px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background-color: #f1f1f1;
            /* leve cinza */
            color: #333;
            font-weight: 600;
            font-size: 1.2rem;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
        }

        .card-body {
            padding: 20px;
        }

        .pergunta {
            margin-bottom: 25px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .radio-label {
            margin-right: 10px;
        }

        .legislacao {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 4px;
        }

        .btn-submit {
            width: 100%;
        }

        .text-center {
            font-weight: 700;
            color: #222;
        }

        .tab-content {
            padding: 20px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }

        .form-check-inline {
            margin-right: 15px;
        }

        .pergunta {
            margin-bottom: 20px;
        }

        .legislacao {
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .btn-navigation {
            margin-top: 20px;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .text-center {
            font-weight: 700;
            color: #222;
        }
    </style>
</head>

<body>

    <?php include 'menuQuestionario.php';?>


   <div class="container mt-5">
    <h2 class="text-center mb-4">Formulário da Estrutura</h2>
     <div class="mb-4 p-3 border rounded bg-light">
        <div class="alert alert-info">
            <strong>Hospital:</strong> <?= htmlspecialchars($hospital) ?><br>
            <strong>CNES:</strong> <?= htmlspecialchars($cnpj_cnes) ?><br>
            <strong>Município:</strong> <?= htmlspecialchars($municipio) ?>
        </div>
    </div>
       <!-- Coloque logo acima do form, por exemplo -->
<div id="resultado"></div>

       <form id="formFisicoFuncional">
  
 

            <div class="step active" id="step1">
                <div class="card">
                    <div class="card-header">2. Desembarque</div>
                    <div class="card-body">
                        <div class="pergunta">
                            <label><strong>O Serviço de Urgência e emergência possui área externa
                                    coberta...</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="desembarque_1" value="Sim"> Sim
                                <input type="radio" name="desembarque_1" value="Não"> Não
                                <input type="radio" name="desembarque_1" value="NA"> NA
                            </div>
                        </div>
                        <div class="pergunta">
                            <label><strong>Garante conforme o perfil assistencial, o acesso independente para unidade de
                                    urgência pediátrica</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="desembarque_2" value="Sim" > Sim
                                <input type="radio" name="desembarque_2" value="Não"> Não
                                <input type="radio" name="desembarque_2" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Possui macas e cadeiras de rodas para desembarque dos pacientes compatíveis
                                    com a
                                    demanda</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="desembarque_3" value="Sim" > Sim
                                <input type="radio" name="desembarque_3" value="Não"> Não
                                <input type="radio" name="desembarque_3" value="NA"> NA
                            </div>
                            <div class="legislacao">RDC 50/2002
                                Portaria MS 393/2020</div>

                        </div>
                    </div>
                    </div>
                </div>

                    <div class="step" id="step2">
                        <div class="card">
                            <div class="card-header">2.1 Recepção</div>
                            <div class="card-body">
                                <div class="pergunta">
                                    <label>Sala de espera e recepção em condições adequadas (dimensão, limpeza,
                                            iluminação etc.)</label>
                                    <div class="radio-group">
                                        <input type="radio" name="recepcao_1" value="Sim" > Sim
                                        <input type="radio" name="recepcao_1" value="Não"> Não
                                        <input type="radio" name="recepcao_1" value="NA"> NA
                                    </div>
                                </div>

                                <div class="pergunta">
                                    <label>Área para recepção, registro e arquivo de
                                            fichas/prontuários</label>
                                    <div class="radio-group">
                                        <input type="radio" name="recepcao_2" value="Sim" > Sim
                                        <input type="radio" name="recepcao_2" value="Não"> Não
                                        <input type="radio" name="recepcao_2" value="NA"> NA
                                    </div>
                                </div>
                                <div class="pergunta">
                                    <label>Preparação alcoólica 70% disponível na recepção</label>
                                    <div class="radio-group">
                                        <input type="radio" name="recepcao_3" value="Sim" > Sim
                                        <input type="radio" name="recepcao_3" value="Não"> Não
                                        <input type="radio" name="recepcao_3" value="NA"> NA
                                    </div>
                                </div>

                                <div class="pergunta">
                                    <label>É disponibilizada preparação alcoólica a 70% para higienização das
                                            mãos,
                                            fricção antisséptica, nos locais estratégicos e pontos de assistência, em
                                            local
                                            visível, de fácil acesso e em quantidade adequada.</label>
                                    <div class="radio-group">
                                        <input type="radio" name="recepcao_4" value="Sim" id="recepcao_4_sim" >
                                        Sim

                                        <input type="radio" name="recepcao_4" value="Não" id="recepcao_4_nao">Não

                                        <input type="radio" name="recepcao_4" value="NA" id="recepcao_4_na">Nd

                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>                    
                    
            <div class="step" id="step3">
                <div class="card">
                    <div class="card-header">2.2 Atendimento Inicial</div>
                    <div class="card-body">


                        <!-- ATENDIMENTO INICIAL -->

                        <div class="pergunta">
                            <label><strong>Salas para acolhimento com classificação de risco com lavabo,
                                    mobiliário
                                    e equipamentos compatíveis</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_1" value="Sim" > Sim
                                <input type="radio" name="atendimento_1" value="Não"> Não
                                <input type="radio" name="atendimento_1" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Consultório indiferenciado com no mínimo 7,5 m² em condições
                                    adequadas</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_2" value="Sim" 
                                > Sim
                                <input type="radio" name="atendimento_2" value="Não"> Não
                                <input type="radio" name="atendimento_2" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Consultório para ginecologia/proctologia/urologia com sanitário
                                    anexo</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_3" value="Sim" > Sim
                                <input type="radio" name="atendimento_3" value="Não"> Não
                                <input type="radio" name="atendimento_3" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Consultórios com pia com acionamento sem uso das mãos, sabão, papel e
                                    lixeira</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_4" value="Sim" > Sim
                                <input type="radio" name="atendimento_4" value="Não"> Não
                                <input type="radio" name="atendimento_4" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Preparação alcoólica 70% disponível em locais
                                    estratégicos</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_5" value="Sim" > Sim
                                <input type="radio" name="atendimento_5" value="Não"> Não
                                <input type="radio" name="atendimento_5" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sanitários acessíveis para cadeirantes com portas que abrem para
                                    fora</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_6" value="Sim" > Sim
                                <input type="radio" name="atendimento_6" value="Não"> Não
                                <input type="radio" name="atendimento_6" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Porta de acesso com no mínimo 110 cm, superfícies impermeáveis e
                                    limpas</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_7" value="Sim" > Sim
                                <input type="radio" name="atendimento_7" value="Não"> Não
                                <input type="radio" name="atendimento_7" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Posto de enfermagem com no mínimo 6 m² e lavabo</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_8" value="Sim" > Sim
                                <input type="radio" name="atendimento_8" value="Não"> Não
                                <input type="radio" name="atendimento_8" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala de observação separada por sexo/idade/especialidade com pontos
                                    de
                                    oxigênio e ar comprimido</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_9" value="Sim" > Sim
                                <input type="radio" name="atendimento_9" value="Não"> Não
                                <input type="radio" name="atendimento_9" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala de gesso com mínimo 10 m², pia, bancada e torneiras
                                    quente/fria</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_10" value="Sim" > Sim
                                <input type="radio" name="atendimento_10" value="Não"> Não
                                <input type="radio" name="atendimento_10" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala para pequenos procedimentos (sutura/curativo)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_11" value="Sim" > Sim
                                <input type="radio" name="atendimento_11" value="Não"> Não
                                <input type="radio" name="atendimento_11" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala para administração de medicamentos (mínimo 6 m² por
                                    leito/poltrona)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_12" value="Sim" > Sim
                                <input type="radio" name="atendimento_12" value="Não"> Não
                                <input type="radio" name="atendimento_12" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala de inalação com no mínimo 1,6 m² por paciente e rede de
                                    gases</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_13" value="Sim" > Sim
                                <input type="radio" name="atendimento_13" value="Não"> Não
                                <input type="radio" name="atendimento_13" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Ambiente exclusivo para armazenamento de materiais
                                    esterilizados</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_14" value="Sim" > Sim
                                <input type="radio" name="atendimento_14" value="Não"> Não
                                <input type="radio" name="atendimento_14" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Corredores amplos e livres de obstáculos</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_15" value="Sim" > Sim
                                <input type="radio" name="atendimento_15" value="Não"> Não
                                <input type="radio" name="atendimento_15" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Sala de utilidades (mínimo 4 m²) e DML (mínimo 2 m²)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="atendimento_16" value="Sim" > Sim
                                <input type="radio" name="atendimento_16" value="Não"> Não
                                <input type="radio" name="atendimento_16" value="NA"> NA
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- EMERGENCIA -->
            <div class="step" id="step4">
                <div class="card">
                    <div class="card-header">2.3 Emergência</div>
                    <div class="card-body">

                        <div class="pergunta">
                            <label><strong>Dispõe de acesso fácil aos serviços de apoio diagnóstico e
                                    cirúrgico</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_1" value="Sim" > Sim
                                <input type="radio" name="emergencia_1" value="Não"> Não
                                <input type="radio" name="emergencia_1" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Possui sistema elétrico com tomadas suficientes (110v, 220v,
                                    aterradas)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_2" value="Sim" > Sim
                                <input type="radio" name="emergencia_2" value="Não"> Não
                                <input type="radio" name="emergencia_2" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Fonte de energia alternativa disponível</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_3" value="Sim" > Sim
                                <input type="radio" name="emergencia_3" value="Não"> Não
                                <input type="radio" name="emergencia_3" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Saída de emergência e condições de segurança contra incêndio
                                    (AVCB)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_4" value="Sim" > Sim
                                <input type="radio" name="emergencia_4" value="Não"> Não
                                <input type="radio" name="emergencia_4" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Rede de gases medicinais (oxigênio, vácuo, ar
                                    comprimido)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_5" value="Sim" > Sim
                                <input type="radio" name="emergencia_5" value="Não"> Não
                                <input type="radio" name="emergencia_5" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Posto de enfermagem com área mínima e lavado</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_6" value="Sim" > Sim
                                <input type="radio" name="emergencia_6" value="Não"> Não
                                <input type="radio" name="emergencia_6" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Poltrona para acompanhante nas áreas pediátricas e
                                    idoso</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_7" value="Sim" > Sim
                                <input type="radio" name="emergencia_7" value="Não"> Não
                                <input type="radio" name="emergencia_7" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Banheiro adaptado para pacientes com
                                    mobilidade</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_8" value="Sim" > Sim
                                <input type="radio" name="emergencia_8" value="Não"> Não
                                <input type="radio" name="emergencia_8" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Ambiente para permanência do responsável da criança
                                    (internação)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_9" value="Sim" > Sim
                                <input type="radio" name="emergencia_9" value="Não"> Não
                                <input type="radio" name="emergencia_9" value="NA"> NA
                            </div>
                        </div>

                        <div class="pergunta">
                            <label><strong>Quartos de isolamento com pressão negativa e filtros G4 (NBR
                                    7256)</strong></label>
                            <div class="radio-group">
                                <input type="radio" name="emergencia_10" value="Sim" > Sim
                                <input type="radio" name="emergencia_10" value="Não"> Não
                                <input type="radio" name="emergencia_10" value="NA"> NA

                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success mt-4">Salvar Respostas</button>
                </div>

            </div>
            <div class="d-flex justify-content-between btn-navigation">
                <button type="button" class="btn btn-secondary" onclick="prevStep()">Voltar</button>
                <button type="button" class="btn btn-primary" onclick="nextStep()">Próximo</button>
            </div>
       
        </form>
    </div>
    </div>



    <script>
      

        let currentStep = 1;
        const totalSteps = 4;

        function showStep(step) {
            document.querySelectorAll('.step').forEach((el, index) => {
                el.classList.remove('active');
                if (index === step - 1) el.classList.add('active');
            });
        }

        function nextStep() {
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }

        
document.getElementById('formFisicoFuncional').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('../controle/cadastroEstruturaFuncional.php', {
        method: 'POST',
        body: formData,
        credentials: "same-origin"
    })
    .then(response => response.json())
    .then(data => {

        let tipo = data.sucesso ? 'success' : 'danger';

        document.getElementById('resultado').innerHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${data.mensagem}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Se quiser avançar ou limpar o form quando der sucesso
        if (data.sucesso) {
            // this.reset(); // opcional
            // nextStep();   // opcional
        }
    })
    .catch(() => {
        document.getElementById('resultado').innerHTML = `
            <div class="alert alert-danger">
                Erro inesperado ao salvar.
            </div>
        `;
    });
});


    

</script>



</script>

    



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>