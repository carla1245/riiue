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

        .btn-submit {
            width: 100%;
        }

        .step {
            display: none;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h4 class="text-center mb-4">Formulário da Estrutura</h4>
        
        <form id="formFisicoFuncional">
            <!-- Etapa 1 -->
            <div class="step" id="step1" style="display:block;">
                <div class="pergunta">
                    <label>Possui área externa coberta para desembarque?</label>
                    <div class="radio-group">
                        <input type="radio" name="desembarque_1" value="Sim" required> Sim
                        <input type="radio" name="desembarque_1" value="Não"> Não
                        <input type="radio" name="desembarque_1" value="NA"> NA
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Próximo</button>
                </div>
            </div>

            <!-- Etapa 2 -->
            <div class="step" id="step2">
                <div class="pergunta">
                    <label>Recepção possui preparação alcoólica?</label>
                    <div class="radio-group">
                        <input type="radio" name="recepcao_1" value="Sim" required> Sim
                        <input type="radio" name="recepcao_1" value="Não"> Não
                        <input type="radio" name="recepcao_1" value="NA"> NA
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Voltar</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Próximo</button>
                </div>
            </div>

            <!-- Etapa 3 -->
            <div class="step" id="step3">
                <div class="pergunta">
                    <label>Consultório possui pia com acionamento sem uso das mãos?</label>
                    <div class="radio-group">
                        <input type="radio" name="atendimento_1" value="Sim" required> Sim
                        <input type="radio" name="atendimento_1" value="Não"> Não
                        <input type="radio" name="atendimento_1" value="NA"> NA
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Voltar</button>
                    <button type="button" class="btn btn-primary" onclick="nextStep()">Próximo</button>
                </div>
            </div>

            <!-- Etapa Final -->
            <div class="step" id="step4">
                <div class="pergunta">
                    <label>Sala de emergência com saída de segurança (AVCB)?</label>
                    <div class="radio-group">
                        <input type="radio" name="emergencia_1" value="Sim" required> Sim
                        <input type="radio" name="emergencia_1" value="Não"> Não
                        <input type="radio" name="emergencia_1" value="NA"> NA
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-secondary" onclick="prevStep()">Voltar</button>
                    <button type="submit" class="btn btn-success">Salvar Respostas</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll(".step");

        function showStep(index) {
            steps.forEach((step, i) => {
                step.style.display = i === index ? "block" : "none";
            });
            currentStep = index;
        }

        function nextStep() {
            if (currentStep < steps.length - 1) {
                showStep(currentStep + 1);
            }
        }

        function prevStep() {
            if (currentStep > 0) {
                showStep(currentStep - 1);
            }
        }

        document.getElementById("formFisicoFuncional").addEventListener("submit", function (event) {
            event.preventDefault();
            alert("Formulário enviado com sucesso!");
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
