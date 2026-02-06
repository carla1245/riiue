<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Inspeção</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f6f8fa; }
        .conteudo-principal {
            margin-left: 260px; /* espaço do menu lateral */
            padding: 20px;
            box-sizing: border-box;
        }
        .form-section { margin-bottom: 20px; }
    </style>
</head>
<body>

<?php
$titulo = "Cadastro de Inspeção";
include 'menucadastros.php';
include 'faixa.php';
?>

<div class="conteudo-principal">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-4">Nova Inspeção</h4>

            <form id="formInspecao">

                <!-- CNES / Nome Fantasia -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">CNES/CNPJ</label>
                        <select class="form-select" id="cnpj_cnes" required></select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nome Fantasia</label>
                        <input type="text" class="form-control" id="dataFantasia" readonly>
                    </div>
                </div>

                <!-- Tipo de Licença e Data em duas colunas -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tipo de Licença</label>
                        <select class="form-select" id="tipoLicenca" required>
                            <option value="">Selecione</option>
                            <option value="Inicial">Inicial</option>
                            <option value="Renovação">Renovação</option>
                            <option value="Reinspeção">Re-inspeção</option>
                            <option value="Denúncia">Denúncia</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="dataInspecao" class="form-label">Data da Inspeção</label>
                        <input type="date" class="form-control" id="dataInspecao" required>
                    </div>
                </div>

                <!-- Objetivo -->
                <div class="form-section">
                    <h5 class="form-label">Objetivo</h5>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="licencaInicial">
                        <label class="form-check-label" for="licencaInicial">Licença Inicial</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="renovacaoLicenca">
                        <label class="form-check-label" for="renovacaoLicenca">Renovação da Licença</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="reinspecao">
                        <label class="form-check-label" for="reinspecao">Re-inspeção</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" class="form-check-input" id="denuncia">
                        <label class="form-check-label" for="denuncia">Denúncia</label>
                    </div>
                </div>

                <!-- Equipe de Inspeção -->
                <div class="form-section">
                    <h5 class="form-label">Equipe de Inspeção</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <select class="form-select" id="inspetor1" required></select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="inspetor2"></select>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="inspetor3"></select>
                        </div>
                    </div>
                </div>

                <!-- Profissional Responsável -->
                <div class="form-section">
                    <label class="form-label">Profissional Responsável</label>
                    <select class="form-select" id="profissionalResponsavel" required></select>
                </div>

                <!-- Botão Cadastrar verde -->
                 <div class="mt-4 d-flex justify-content-center">
               
                    <button type="submit" class="btn btn-success">Cadastrar</button>
                
    </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Carregar inspetores
    fetch("../controle/buscardados.php?tipo=inspetores")
        .then(res => res.json())
        .then(data => {
            const selects = [document.getElementById("inspetor1"), document.getElementById("inspetor2"), document.getElementById("inspetor3"), document.getElementById("profissionalResponsavel")];
            selects.forEach(select => {
                let defaultOption = document.createElement("option");
                defaultOption.text = "Selecione";
                defaultOption.value = "";
                select.appendChild(defaultOption);

                data.forEach(inspetor => {
                    let option = document.createElement("option");
                    option.value = inspetor.id;
                    option.text = inspetor.nome_tecnico;
                    select.appendChild(option);
                });
            });
        });

    // Carregar estabelecimentos
    fetch("../controle/buscardados.php?tipo=estabelecimentos")
        .then(res => res.json())
        .then(data => {
            const cnpjSelect = document.getElementById("cnpj_cnes");
            let defaultOption = document.createElement("option");
            defaultOption.text = "Selecione o CNPJ/CNES";
            defaultOption.value = "";
            cnpjSelect.appendChild(defaultOption);

            data.forEach(estab => {
                let option = document.createElement("option");
                option.value = estab.cnpj_cnes;
                option.text = estab.cnpj_cnes;
                option.setAttribute("data-nome", estab.nome_fantasia);
                cnpjSelect.appendChild(option);
            });

            // Ao selecionar o CNPJ/CNES, preencher Nome Fantasia
            cnpjSelect.addEventListener("change", function () {
                let selected = this.options[this.selectedIndex];
                document.getElementById("dataFantasia").value = selected.getAttribute("data-nome") || "";
            });
        });

    // Submissão do formulário
    document.getElementById("formInspecao").addEventListener("submit", function(e){
        e.preventDefault();

        const objetivos = [];
        ["licencaInicial","renovacaoLicenca","reinspecao","denuncia"].forEach(id => {
            if(document.getElementById(id).checked) objetivos.push(document.getElementById(id).nextElementSibling.textContent);
        });

        const dados = {
            objetivo: objetivos,
            inspetor1: document.getElementById("inspetor1").value,
            inspetor2: document.getElementById("inspetor2").value,
            inspetor3: document.getElementById("inspetor3").value,
            profissional_responsavel: document.getElementById("profissionalResponsavel").value,
            cnpj_cnes: document.getElementById("cnpj_cnes").value,
            data_inspecao: document.getElementById("dataInspecao").value,
            tipo_licenca: document.getElementById("tipoLicenca").value
        };

        fetch("../controle/salvarinspecao.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(dados)
        })
        .then(res => res.json())
        .then(res => {
            if(res.sucesso){
                alert("Inspeção cadastrada com sucesso!");
                location.reload();
            } else {
                alert("Erro ao salvar: " + res.erro);
            }
        })
        .catch(err => {
            console.error(err);
            alert("Erro ao salvar inspeção.");
        });
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
