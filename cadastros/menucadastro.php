<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de Estabelecimento</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    :root {
      --azul-escuro: #1e3a5f;
      --azul-hover: #2d6ca7;
      --azul-claro: #e4f1f9;
      --texto-claro: #fff;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--azul-claro);
      color: #444;
    }

    /* MENU LATERAL */
    nav.sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 260px;
      height: 100vh;
      background: linear-gradient(to bottom, var(--azul-escuro), #102840);
      padding: 40px 20px;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.15);
      color: var(--texto-claro);
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 1000;
    }

    nav.sidebar h2 {
      margin: 0 0 40px;
      font-size: 24px;
      text-align: center;
      user-select: none;
    }

    nav.sidebar ul.menu {
      list-style: none;
      padding: 0;
      margin: 0;
      width: 100%;
    }

    nav.sidebar ul.menu li {
      margin-bottom: 20px;
      width: 100%;
    }

    nav.sidebar ul.menu li a {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: var(--texto-claro);
      background-color: rgba(255, 255, 255, 0.1);
      padding: 16px 20px;
      border-radius: 8px;
      font-size: 18px;
      transition: background 0.3s ease, transform 0.2s ease;
      user-select: none;
    }

    nav.sidebar ul.menu li a:hover {
      background-color: var(--azul-hover);
      transform: scale(1.03);
    }

    nav.sidebar ul.menu li a i {
      margin-right: 12px;
      font-size: 20px;
    }

    /* FAIXA DE TÍTULO FIXA NO TOPO (AO LADO DO MENU) */
    .faixa-titulo {
      position: fixed;
      top: 0;
      left: 260px; /* largura do menu lateral */
      width: calc(100% - 260px);
      height: 90px;
      background: linear-gradient(to bottom, var(--azul-escuro), #102840);
      color: var(--texto-claro);
      display: flex;
      align-items: center;
      justify-content: center; /* centraliza texto horizontalmente */
      font-weight: 600;
      font-size: 28px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      box-sizing: border-box;
      z-index: 900;
      user-select: none;
      letter-spacing: 1px;
      text-align: center;
    }

    /* CONTEÚDO PRINCIPAL - abaixo da faixa e ao lado do menu */
    .conteudo-principal {
      margin-left: 260px; /* espaço do menu lateral */
      margin-top: 90px; /* altura da faixa */
      padding: 40px;
      background: #fff;
      min-height: calc(100vh - 90px);
      box-sizing: border-box;
    }

    /* RESPONSIVO */
    @media (max-width: 768px) {
      nav.sidebar {
        position: relative;
        width: 100%;
        height: auto;
        flex-direction: row;
        padding: 20px;
        justify-content: space-around;
      }

      .faixa-titulo {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 70px;
        font-size: 22px;
        padding: 0 20px;
      }

      .conteudo-principal {
        margin-left: 0;
        margin-top: 70px;
        padding: 20px;
        min-height: calc(100vh - 70px);
      }
    }
  </style>
</head>
<body>

  <!-- MENU LATERAL -->
  <nav class="sidebar">
    <h2>Roteiro de Inspeção</h2>
    <ul class="menu">
      <li><a href="../index.php"><i class="bi bi-house-door"></i> Início</a></li><br>
      <li><a href="cadastroEstabelecimentos.php"><i class="bi bi-building-add"></i> Estabelecimentos</a></li><br>
      <li><a href="cadastroSaude.php"><i class="bi bi-hospital"></i> Unidades de Saúde</a></li><br>
      <li><a href="cadastroInspetor.php"><i class="bi bi-person-lines-fill"></i> Inspetores</a></li><br>
      <li><a href="cadastroInspecao.php"><i class="bi bi-clipboard-check"></i> Inspeções</a></li><br>
    </ul>
  </nav>

  <!-- FAIXA DE TÍTULO -->
  <div class="faixa-titulo">
   
  </div>

  
</body>
</html>
