<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Roteiro de Inspeção</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #99d9d9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .main-content {
      display: flex;
      flex-direction: column;
      gap: 40px;
      width: 100%;
      max-width: 1200px;
      padding: 40px;
    }

    .title {
      font-size: 47px;
      color: #1e3a5f;
      font-weight: bold;
      text-align: center;
    }

    .cards-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .card-link {
      text-decoration: none;
    }

    .card-option {
      height: 220px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      text-align: center;
      padding: 20px;
    }

    .card-option:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .card-option i {
      font-size: 50px;
      color: #007bff;
      margin-bottom: 20px;
    }

    .card-option span {
      font-size: 20px;
      color: #333;
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 20px;
      }

      .title {
        text-align: center;
      }

      .cards-row {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <div class="main-content">
    <!-- Título -->
    <div class="title">Roteiro Informatizado para Inspeção Sanitária em Serviços de Urgência e Emergência</div>
    <br>    <br>    <br>    <br>


    <!-- Cards -->
    <div class="cards-row">
      <a href="cadastros/menucadastros.php" class="card-link">
        <div class="card-option">
          <i class="bi bi-clipboard-check"></i>
          <span>Cadastros </span>
        </div>
      </a>

      <a href="historicos/menuconsulta.php" class="card-link">
        <div class="card-option">
          <i class="bi bi-building-gear"></i>
          <span>Consultas</span>
        </div>
      </a>

      <a href="relatorios/menuRelatorios.php" class="card-link">
        <div class="card-option">
          <i class="bi bi-clock-history"></i>
          <span>Relatórios</span>
        </div>
      </a>
    </div>
  </div>

</body>

</html>
