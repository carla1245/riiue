
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Roteiro de Inspeção</title>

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

    .menu-vertical {
      position: fixed;
      top: 0;
      left: 0;
      width: 360px;
      height: 100vh;
      background: linear-gradient(to bottom, var(--azul-escuro), #102840);
      padding: 40px 20px;
      box-sizing: border-box;
      list-style: none;
      margin: 0;
      color: var(--texto-claro);
      overflow-y: auto;
      font-size: 18px;
    }

    .menu-vertical li {
      margin-bottom: 15px;
    }

    .menu-vertical a {
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      color: var(--texto-claro);
      background-color: rgba(255 255 255 / 0.1);
      border-radius: 8px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .menu-vertical a:hover {
      background-color: var(--azul-hover);
      transform: scale(1.03);
      color: var(--texto-claro);
    }

    .menu-vertical::-webkit-scrollbar {
      width: 6px;
    }

    .menu-vertical::-webkit-scrollbar-thumb {
      background-color: rgba(255 255 255 / 0.2);
      border-radius: 3px;
    }

    .info-inspecao {
      font-size: 14px;
      margin-bottom: 20px;
      color: #cfe6ff;
      line-height: 1.4;
    }
  </style>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</head>

<body>

  <ul class="menu-vertical">
    <h2>Roteiro de Inspeção</h2>

    

    <li><a href="../cadastros/cadastroInspecao.php"><i class="bi bi-house-door"></i> Início</a></li>

    <li><a href="formularioEstrutura.php">Estrutura Físico-Funcional</a></li>
    <li><a href="recursosHumanos.php">Recursos Humanos</a></li>
    <li><a href="recursosMateriais.php">Recursos e Materiais</a></li>
    <li><a href="medicamentos.php">Medicamentos e outros Produtos</a></li>
    <li><a href="processosGerenciais.php">Funcionamento / Processos Assistenciais</a></li>
    <li><a href="transporte.php">Transporte</a></li>
    <li><a href="gestao.php">Gestão de Qualidade</a></li>
    <li><a href="controleInfeccao.php">Controle da Infecção Hospitalar</a></li>
    <li><a href="residuos.php">Gerenciamento de Resíduos</a></li>
    <li><a href="apoio.php">Serviços de Apoio Diagnóstico</a></li>
    <li><a href="tecnologia.php">Tecnologias Assistenciais</a></li>
    <li><a href="topicos.php">Tópicos Gerais</a></li>
    <li><a href="embasamento.php">Embasamento Legal</a></li>
  </ul>

</body>
</html>
