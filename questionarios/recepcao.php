<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <title>Embarque e Desembarque</title>
    <?php include 'menuQuestionario.php'; ?>
    <style>
         body {
            background-color: #f8f9fa;
    margin: 0;
    padding-left: 260px; /* Garante espaço para o menu */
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
        .input-group-text {
            background-color: #007bff;
            color: white;
        }
        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }
        .btn-primary {
            width: 100%;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h3 class="text-center mb-4" id="mainTitle">Estrutura Físico-Funcional</h3>

    <div id="content">
        <h4 class="text-center mb-4">Área de Embarque e Desembarque</h4>

        <div class="input-group mb-4">
            <h5 class="mb-3">Buscar Estabelecimento</h5>
            <input type="text" class="form-control" id="cnesInput" placeholder="Digite o CNES do estabelecimento">
            <button class="btn btn-success" id="searchBtn">Pesquisar</button>
        </div>

        <!-- Nome do Estabelecimento e Tabela (Inicia Oculta) -->
        <div id="tableSection" style="display: none;">
            <h5 class="text-center mb-4">Estabelecimento: <span id="establishmentName"></span></h5>
            <div class="mb-3">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Sim</th>
                            <th>Não</th>
                            <th>NA</th>
                            <th>Legislação</th>
                        </tr>
                    </thead>
                    <tr>
                            <td>Sala de espera e recepção com sistema de priorização de atendimento</td>
                            <td><input type="checkbox" name="item1" value="Sim"></td>
                            <td><input type="checkbox" name="item1" value="Não"></td>
                            <td><input type="checkbox" name="item1" value="NA"></td>
                            <td>RDC 50/2002, Portaria MS 393/2020</td>
                        </tr>
                        <tr>
                            <td>Área útil para assentos (20m² Tipo I, 30m² Tipo II, 40m² Tipo III)</td>
                            <td><input type="checkbox" name="item2" value="Sim"></td>
                            <td><input type="checkbox" name="item2" value="Não"></td>
                            <td><input type="checkbox" name="item2" value="NA"></td>
                            <td>RDC 50/2002</td>
                        </tr>
                        <tr>
                            <td>Área para recepção, registro e arquivo de fichas/prontuários</td>
                            <td><input type="checkbox" name="item3" value="Sim"></td>
                            <td><input type="checkbox" name="item3" value="Não"></td>
                            <td><input type="checkbox" name="item3" value="NA"></td>
                            <td>RDC 50/2002, Portaria MS 393/2020, RDC 63/2011</td>
                        </tr>
                        <tr>
                            <td>Preparação alcoólica 70% disponível para higienização</td>
                            <td><input type="checkbox" name="item4" value="Sim"></td>
                            <td><input type="checkbox" name="item4" value="Não"></td>
                            <td><input type="checkbox" name="item4" value="NA"></td>
                            <td>RDC 42/2010, RDC 63/2011</td>
                        </tr>
                    </tbody>
                </table>
                <button class="btn btn-primary" id="cadastrarBtn">Cadastrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById("searchBtn").addEventListener("click", function() {
        let cnes = document.getElementById("cnesInput").value.trim();

        if (cnes === "") {
            alert("Por favor, digite um CNES válido.");
            return;
        }

        // Simulação de retorno de nome fictício do estabelecimento
        let nomesFicticios = {
            "123456": "Hospital São Paulo",
            "654321": "Unidade Básica de Saúde Central",
            "789101": "Clínica Médica Vida",
            "111222": "Posto de Saúde Esperança"
        };

        let nomeEstabelecimento = nomesFicticios[cnes] || "Estabelecimento Desconhecido";

        // Exibir nome do estabelecimento e mostrar a tabela
        document.getElementById("establishmentName").textContent = nomeEstabelecimento;
        document.getElementById("tableSection").style.display = "block";
    });

    document.getElementById("cadastrarBtn").addEventListener("click", function() {
        let selecionados = [];
        document.querySelectorAll('input[type="checkbox"]:checked').forEach((checkbox) => {
            selecionados.push(checkbox.closest('tr').querySelector('td:first-child').innerText + ': ' + checkbox.value);
        });

        if (selecionados.length > 0) {
            alert('Você selecionou:\n' + selecionados.join('\n'));
        } else {
            alert('Nenhuma opção selecionada!');
        }

        // Ocultar tudo, deixando apenas o título principal
        document.getElementById("content").style.display = "none";
    });
</script>

</body>
</html>