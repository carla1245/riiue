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
<div id="content">
<div class="container mt-5">
    <h3 class="text-center mb-4" id="mainTitle">Estrutura Físico-Funcional</h3>

   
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
                    <tbody>
                        <tr>
                            <td>Área externa coberta para desembarque</td>
                            <td><input type="checkbox" name="item1" value="Sim"></td>
                            <td><input type="checkbox" name="item1" value="Não"></td>
                            <td><input type="checkbox" name="item1" value="NA"></td>
                            <td>RDC 50/2002, Portaria MS 393/2020</td>
                        </tr>
                        <tr>
                            <td>Acesso independente para urgência pediátrica</td>
                            <td><input type="checkbox" name="item2" value="Sim"></td>
                            <td><input type="checkbox" name="item2" value="Não"></td>
                            <td><input type="checkbox" name="item2" value="NA"></td>
                            <td>RDC 50/2002, Portaria MS 393/2020</td>
                        </tr>
                        <tr>
                            <td>Macas e cadeiras de rodas compatíveis</td>
                            <td><input type="checkbox" name="item3" value="Sim"></td>
                            <td><input type="checkbox" name="item3" value="Não"></td>
                            <td><input type="checkbox" name="item3" value="NA"></td>
                            <td>Portaria MS 393/2020</td>
                        </tr>
                    </tbody>
                </table>
                <button class="btn btn-primary" id="cadastrarBtn">Cadastrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Função para garantir que apenas um checkbox por linha seja selecionado
function ensureSingleSelection() {
    // Seleciona todas as linhas da tabela
    let rows = document.querySelectorAll('tr');

    rows.forEach(function(row) {
        // Seleciona todos os checkboxes na linha
        let checkboxes = row.querySelectorAll('input[type="checkbox"]');
        
        // Adiciona um ouvinte de evento para cada checkbox da linha
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                // Quando um checkbox é marcado, desmarca os outros na mesma linha
                checkboxes.forEach(function(otherCheckbox) {
                    if (otherCheckbox !== checkbox) {
                        otherCheckbox.checked = false;
                    }
                });
            });
        });
    });
}

// Chama a função para garantir o comportamento após o carregamento da página
window.onload = function() {
    ensureSingleSelection();
};

    // Função para garantir que apenas um checkbox por linha seja selecionado
function ensureSingleSelection() {
    // Seleciona todas as linhas da tabela
    let rows = document.querySelectorAll('tr');

    rows.forEach(function(row) {
        // Seleciona todos os checkboxes na linha
        let checkboxes = row.querySelectorAll('input[type="checkbox"]');
        
        // Adiciona um ouvinte de evento para cada checkbox da linha
        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                // Quando um checkbox é marcado, desmarca os outros na mesma linha
                checkboxes.forEach(function(otherCheckbox) {
                    if (otherCheckbox !== checkbox) {
                        otherCheckbox.checked = false;
                    }
                });
            });
        });
    });
}

// Chama a função para garantir o comportamento após o carregamento da página
window.onload = function() {
    ensureSingleSelection();
};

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