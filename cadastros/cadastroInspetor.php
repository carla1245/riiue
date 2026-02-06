<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Inspetor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 
   <style>
  .conteudo-principal {
    margin-left: 260px; /* Igual à largura do menu fixo */
    padding: 20px;
    box-sizing: border-box;
  }
</style>
</head>
<body> 
    <?php
$titulo = "Cadastro de Inspetor (a)";
include 'menucadastros.php';
include 'faixa.php';
?>
     <div class="conteudo-principal">
    <div class="content">
        <div class="container mt-5">
    
      <div class="card">
  <div class="card-body">
    <h4 class="text-center mb-4">Cadastro do Inspetor</h4>
        <form action="../controle/cadastroInspetor.php" method="POST">
            <div class="form-section">
                <label for="nomeTecnico" class="form-label">Nome do Técnico</label>
                <input type="text" class="form-control" name="nome_tecnico" id="nome_tecnico" placeholder="Digite o nome do técnico" required>

            <br></div>

            <div class="form-section">
                <label for="crm" class="form-label">CRM</label>
                <input type="text" class="form-control" name="crm" id="crm" placeholder="Digite o CRM" required>
                <br></div>

            <div class="form-section">
                <label for="categoriaProfissional" class="form-label">Categoria Profissional</label>
                <input type="text" class="form-control" name="categoria_profissional"id="categoria_profissional" placeholder="Digite a categoria profissional" required>
                <br></div>

            <div class="form-section">
                <label for="instituicao" class="form-label">Instituição</label>
                <input type="text" class="form-control" name="instituicao" id="instituicao" placeholder="Digite a instituição" required>
                <br></div>

            <div class="form-section">
                <label for="municipio" class="form-label">Município</label>
                <br><input type="text" class="form-control" name="municipio"id="municipio" placeholder="Digite o município" required>
            </div>
            <br>
<div class="form-section">
  <label class="form-label">E-mail</label>
  <input type="email" class="form-control" name="email" required>
</div>
<br>

<div class="form-section">
  <label class="form-label">Senha</label>
  <input type="password" class="form-control" name="senha" required>
</div>
<br>

          <button type="submit" class="btn btn-primary w-100 rounded fs-5">
  Cadastrar Inspetor
</button>
        </form>
    </div>
    </div>

    <!-- Link do Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    
    </body>
    </html>