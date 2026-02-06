-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23/01/2026 às 00:20
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `riuue`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_infeccao_e_seguranca_trabalhador`
--

CREATE TABLE `controle_infeccao_e_seguranca_trabalhador` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `cumpre_medidas_prevencao_controle` varchar(5) DEFAULT NULL,
  `profissionais_seguem_precaucoes` varchar(5) DEFAULT NULL,
  `limpeza_equipamentos_superficies` varchar(5) DEFAULT NULL,
  `normas_precaucoes_isolamento` varchar(5) DEFAULT NULL,
  `sinalizacao_alerta_precaucao` varchar(5) DEFAULT NULL,
  `procedimentos_limpeza_desinfeccao` varchar(5) DEFAULT NULL,
  `higienizacao_maos_oms` varchar(5) DEFAULT NULL,
  `formulario_prescricao_antimicrobianos` varchar(5) DEFAULT NULL,
  `orientacao_visitantes_prevencao` varchar(5) DEFAULT NULL,
  `profissionais_imunizados` varchar(5) DEFAULT NULL,
  `conhecimento_fluxo_acidente_biologico` varchar(5) DEFAULT NULL,
  `registro_rotinas_acidente_biologico` varchar(5) DEFAULT NULL,
  `campanhas_higiene_maos` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `controle_infeccao_e_seguranca_trabalhador`
--

INSERT INTO `controle_infeccao_e_seguranca_trabalhador` (`id`, `cnpj_cnes`, `id_inspecao`, `cumpre_medidas_prevencao_controle`, `profissionais_seguem_precaucoes`, `limpeza_equipamentos_superficies`, `normas_precaucoes_isolamento`, `sinalizacao_alerta_precaucao`, `procedimentos_limpeza_desinfeccao`, `higienizacao_maos_oms`, `formulario_prescricao_antimicrobianos`, `orientacao_visitantes_prevencao`, `profissionais_imunizados`, `conhecimento_fluxo_acidente_biologico`, `registro_rotinas_acidente_biologico`, `campanhas_higiene_maos`) VALUES
(1, 12, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(3, 3636, NULL, 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim'),
(4, 3636, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(5, 2525, NULL, 'Sim', 'Não', 'Sim', 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Não', 'Sim', 'Não', 'Sim', 'Não');

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_infeccao_seguranca`
--

CREATE TABLE `controle_infeccao_seguranca` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `medidas_prevencao_infeccao` varchar(10) DEFAULT NULL,
  `medidas_precaucao_padroes` varchar(10) DEFAULT NULL,
  `limpeza_superficies_equipamentos` varchar(10) DEFAULT NULL,
  `normas_isolamento_infeccao` varchar(10) DEFAULT NULL,
  `sinalizacao_precaucao_alerta` varchar(10) DEFAULT NULL,
  `limpeza_concorrente_terminal` varchar(10) DEFAULT NULL,
  `higienizacao_maos_cinco_momentos` varchar(10) DEFAULT NULL,
  `uso_formulario_antimicrobianos` varchar(10) DEFAULT NULL,
  `orientacao_visitantes_cci` varchar(10) DEFAULT NULL,
  `imunizacao_profissionais_nr32` varchar(10) DEFAULT NULL,
  `fluxo_acidente_biologico` varchar(10) DEFAULT NULL,
  `campanhas_higienizacao_maos` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `controle_infeccao_seguranca`
--

INSERT INTO `controle_infeccao_seguranca` (`id`, `cnpj_cnes`, `medidas_prevencao_infeccao`, `medidas_precaucao_padroes`, `limpeza_superficies_equipamentos`, `normas_isolamento_infeccao`, `sinalizacao_precaucao_alerta`, `limpeza_concorrente_terminal`, `higienizacao_maos_cinco_momentos`, `uso_formulario_antimicrobianos`, `orientacao_visitantes_cci`, `imunizacao_profissionais_nr32`, `fluxo_acidente_biologico`, `campanhas_higienizacao_maos`) VALUES
(1, 12, 'sim', 'sim', 'sim', 'sim', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'não', 'sim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `dado_gerais`
--

CREATE TABLE `dado_gerais` (
  `id_dados_gerais` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `detalhe_ps_geral` varchar(100) DEFAULT NULL,
  `detalhe_ps_especializado` varchar(100) DEFAULT NULL,
  `detalhe_pa` varchar(100) DEFAULT NULL,
  `tipo_adulto` varchar(100) DEFAULT NULL,
  `tipo_urg_baixa` varchar(1) DEFAULT NULL,
  `tipo_urg_alta` varchar(100) DEFAULT NULL,
  `tipo_geral` varchar(100) DEFAULT NULL,
  `tipo_especializada` varchar(1) DEFAULT NULL,
  `tipo_trauma` varchar(100) DEFAULT NULL,
  `tipo_clinica` varchar(100) DEFAULT NULL,
  `tipo_outros` varchar(100) DEFAULT NULL,
  `tipo_outros_desc` varchar(255) DEFAULT NULL,
  `tipo_pediatrico` varchar(100) DEFAULT NULL,
  `cap_planejada_total` int(11) DEFAULT NULL,
  `cap_leitos_isolamento` int(11) DEFAULT NULL,
  `cap_leitos_pressao_negativa` int(11) DEFAULT NULL,
  `consultorios_existentes` int(11) DEFAULT NULL,
  `consultorios_ativos` int(11) DEFAULT NULL,
  `leitos_observacao_existentes` int(11) DEFAULT NULL,
  `leitos_observacao_ativos` int(11) DEFAULT NULL,
  `leitos_isolamento_existentes` int(11) DEFAULT NULL,
  `leitos_isolamento_ativos` int(11) DEFAULT NULL,
  `leitos_extras` varchar(100) DEFAULT NULL,
  `qtd_leitos_extras` int(11) DEFAULT NULL,
  `total_pacientes` int(11) DEFAULT NULL,
  `pacientes_classificados` int(11) DEFAULT NULL,
  `pacientes_nao_classificados` int(11) DEFAULT NULL,
  `tempo_medio_espera` varchar(50) DEFAULT NULL,
  `pacientes_acima_24h` int(11) DEFAULT NULL,
  `pacientes_regulados` int(11) DEFAULT NULL,
  `leitos_ped` int(11) DEFAULT NULL,
  `leitos_adultos` int(11) DEFAULT NULL,
  `acesso_independente_pediatria` varchar(100) DEFAULT NULL,
  `escala_plantonista_visivel` varchar(100) DEFAULT NULL,
  `funcionarios_identificados` varchar(100) DEFAULT NULL,
  `crm_responsavel_tecnico` varchar(20) DEFAULT NULL,
  `nome_rt_medico` varchar(255) DEFAULT NULL,
  `crm_rt_medico` varchar(20) DEFAULT NULL,
  `nome_rt_medico_subs` varchar(255) DEFAULT NULL,
  `crm_rt_medico_subs` varchar(20) DEFAULT NULL,
  `nome_coord_enfermagem` varchar(255) DEFAULT NULL,
  `coren_coord_enfermagem` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `dado_gerais`
--

INSERT INTO `dado_gerais` (`id_dados_gerais`, `cnpj_cnes`, `id_inspecao`, `detalhe_ps_geral`, `detalhe_ps_especializado`, `detalhe_pa`, `tipo_adulto`, `tipo_urg_baixa`, `tipo_urg_alta`, `tipo_geral`, `tipo_especializada`, `tipo_trauma`, `tipo_clinica`, `tipo_outros`, `tipo_outros_desc`, `tipo_pediatrico`, `cap_planejada_total`, `cap_leitos_isolamento`, `cap_leitos_pressao_negativa`, `consultorios_existentes`, `consultorios_ativos`, `leitos_observacao_existentes`, `leitos_observacao_ativos`, `leitos_isolamento_existentes`, `leitos_isolamento_ativos`, `leitos_extras`, `qtd_leitos_extras`, `total_pacientes`, `pacientes_classificados`, `pacientes_nao_classificados`, `tempo_medio_espera`, `pacientes_acima_24h`, `pacientes_regulados`, `leitos_ped`, `leitos_adultos`, `acesso_independente_pediatria`, `escala_plantonista_visivel`, `funcionarios_identificados`, `crm_responsavel_tecnico`, `nome_rt_medico`, `crm_rt_medico`, `nome_rt_medico_subs`, `crm_rt_medico_subs`, `nome_coord_enfermagem`, `coren_coord_enfermagem`) VALUES
(1, 12, NULL, 'sim', NULL, NULL, 'sim', NULL, NULL, NULL, NULL, 'sim', NULL, 'sim', '', NULL, 2, 2, 2, 2, 2, 2, 2, 2, 2, 'Sim', 2, 100, 2, 2, '30', 2, 2, 2, 2, 'Sim', 'Sim', 'Sim', '123', 'Larissa Santos Frozzen', NULL, '', '', 'Ana Paula Frozen', '123'),
(5, 3636, NULL, 'Pronto Socorro', NULL, NULL, 'Sim', 's', NULL, 'Sim', NULL, 'Sim', 'Sim', NULL, NULL, NULL, 20, 10, 10, 20, 20, 15, 10, 10, 10, 'Não', 0, 2, 2, 0, '30', 2, 2, 10, 10, 'sim', 'sim', 'sim', '1234', 'Douglas', '4563', 'Gabriel', '5689', 'Thomas', '36589'),
(6, 3636, NULL, 'Pronto Socorro', NULL, NULL, 'Sim', 's', NULL, 'Sim', NULL, 'NULL', 'Sim', NULL, NULL, NULL, 20, 10, 10, 20, 20, 15, 10, 10, 10, 'Não', 0, 2, 2, 0, '30', 2, 2, 10, 10, 'sim', 'sim', 'sim', '1234', 'Douglas', '4563', 'Gabriel', '5689', 'Thomas', '36589'),
(9, 13, NULL, NULL, 'sim', NULL, NULL, NULL, NULL, NULL, 's', NULL, NULL, NULL, '', '0', 12, 2, 12, 12, 12, 2, 2, 2, 2, 'Sim', 2, 2, 2, 2, '30', 2, 2, 1, 2, 'Sim', 'Sim', 'Sim', '123', 'Lucas Freitas', NULL, '', '', 'Daiane Santos', '123'),
(10, 13, NULL, 'sim', NULL, NULL, 'sim', NULL, 'sim', NULL, NULL, NULL, 'sim', NULL, '', '0', 12, 2, 12, 12, 12, 2, 2, 2, 2, 'Sim', 2, 2, 2, 2, '30', 2, 2, 1, 2, 'Sim', 'Sim', 'Sim', '123', 'Lucas Freitas', NULL, '', '', 'Daiane Santos', '123'),
(11, 13, NULL, 'sim', NULL, NULL, 'sim', NULL, NULL, 'sim', NULL, NULL, NULL, NULL, '', NULL, 12, 2, 12, 12, 12, 2, 2, 2, 2, 'Sim', 2, 2, 2, 2, '30', 2, 2, 1, 2, 'Sim', 'Sim', 'Sim', '123', 'Lucas Freitas', NULL, '', '', 'Daiane Santos', '123'),
(12, 4545, NULL, 'sim', NULL, NULL, NULL, NULL, NULL, 'sim', NULL, NULL, NULL, 'sim', '', '0', 2, 2, 2, 2, 2, 2, 2, 2, 2, 'Sim', 2, 10, 2, 2, '30', 2, 2, 2, 2, 'Sim', 'Sim', 'Sim', '2525', 'Lucas Freitas', NULL, '', '', 'Paulo Freitas', '2525'),
(13, 2525, NULL, NULL, 'sim', NULL, NULL, NULL, NULL, NULL, 's', NULL, NULL, NULL, '', '0', 10, 10, 10, 10, 10, 2, 2, 2, 2, 'Sim', 2, 4, 1, 0, '30', 0, 0, 0, 0, 'Sim', 'Sim', 'Sim', '', '', NULL, '', '', '', '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `equipe_inspecao`
--

CREATE TABLE `equipe_inspecao` (
  `id` int(11) NOT NULL,
  `nome_tecnico` varchar(100) DEFAULT NULL,
  `crm` varchar(50) NOT NULL,
  `categoria_profissional` varchar(100) DEFAULT NULL,
  `instituicao` varchar(150) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `equipe_inspecao`
--

INSERT INTO `equipe_inspecao` (`id`, `nome_tecnico`, `crm`, `categoria_profissional`, `instituicao`, `municipio`, `id_inspecao`) VALUES
(4, 'Larrisa Frozzen', '123', 'Técnico', NULL, NULL, NULL),
(5, 'Roberto Santos', '1234', 'Técnico', NULL, 'São Paulo', NULL),
(6, 'Cintia Medeiros', '123', 'Supervisora', 'Teste', 'São Paulo', 51),
(9, 'Luana Gilles Silva', '123', 'Técnico', 'Teste', 'São Paulo', NULL),
(10, 'Sandra Monica Silva', '2525', 'Supervisora', 'Teste', 'São Paulo', NULL),
(13, 'James Silva', '3535', 'Técnico', 'Hospital', 'São Paulo', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `estrutura_fisica`
--

CREATE TABLE `estrutura_fisica` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `area_coberta_desembarque` varchar(10) DEFAULT NULL,
  `acesso_urgencia_pediatrica` varchar(10) DEFAULT NULL,
  `macas_cadeiras_disponiveis` varchar(10) DEFAULT NULL,
  `sala_espera_condicoes` varchar(10) DEFAULT NULL,
  `area_registro_prontuario` varchar(10) DEFAULT NULL,
  `alcool_gel_recepcao` varchar(10) DEFAULT NULL,
  `sala_acolhimento_risco` varchar(10) DEFAULT NULL,
  `consultorio_indiferenciado` varchar(10) DEFAULT NULL,
  `consultorio_ginecologico_com_banheiro` varchar(10) DEFAULT NULL,
  `higienizacao_maos_consultorio` varchar(10) DEFAULT NULL,
  `alcool_gel_atendimento` varchar(10) DEFAULT NULL,
  `sanitarios_acessiveis` varchar(10) DEFAULT NULL,
  `porta_110cm_estrutura_adequada` varchar(10) DEFAULT NULL,
  `posto_enfermagem_adequado` varchar(10) DEFAULT NULL,
  `sala_observacao_condicoes` varchar(10) DEFAULT NULL,
  `sala_gesso_estrutura` varchar(10) DEFAULT NULL,
  `sala_procedimentos_pequenos` varchar(10) DEFAULT NULL,
  `sala_medicacao_individual` varchar(10) DEFAULT NULL,
  `sala_inalatoria_gases` varchar(10) DEFAULT NULL,
  `local_armazenamento_materiais` varchar(10) DEFAULT NULL,
  `corredores_livres` varchar(10) DEFAULT NULL,
  `utilidades_e_dml` varchar(10) DEFAULT NULL,
  `acesso_diagnostico_cirurgico` varchar(10) DEFAULT NULL,
  `sistema_eletrico_apropriado` varchar(10) DEFAULT NULL,
  `energia_alternativa` varchar(10) DEFAULT NULL,
  `saida_emergencia_segura` varchar(10) DEFAULT NULL,
  `gases_respiratorios_disponiveis` varchar(10) DEFAULT NULL,
  `posto_enfermagem_emergencia` varchar(10) DEFAULT NULL,
  `poltrona_acompanhante` varchar(10) DEFAULT NULL,
  `banheiro_adaptado` varchar(10) DEFAULT NULL,
  `ambiente_permanencia_responsavel` varchar(10) DEFAULT NULL,
  `isolamento_infeccao_aerea` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionamento_assistencial`
--

CREATE TABLE `funcionamento_assistencial` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `identificacao_paciente` varchar(10) DEFAULT NULL,
  `prontuario_completo` varchar(10) DEFAULT NULL,
  `avaliacao_risco_queda` varchar(10) DEFAULT NULL,
  `medidas_prevencao_queda` varchar(10) DEFAULT NULL,
  `avaliacao_upp` varchar(10) DEFAULT NULL,
  `assistencia_nutricional` varchar(10) DEFAULT NULL,
  `dieta_adequada` varchar(10) DEFAULT NULL,
  `fornecimento_epi` varchar(10) DEFAULT NULL,
  `informacao_familia` varchar(10) DEFAULT NULL,
  `prontuario_assinado` varchar(10) DEFAULT NULL,
  `eventos_adversos_notificados` varchar(10) DEFAULT NULL,
  `enxoval_adequado` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionamento_assistencial`
--

INSERT INTO `funcionamento_assistencial` (`id`, `cnpj_cnes`, `id_inspecao`, `identificacao_paciente`, `prontuario_completo`, `avaliacao_risco_queda`, `medidas_prevencao_queda`, `avaliacao_upp`, `assistencia_nutricional`, `dieta_adequada`, `fornecimento_epi`, `informacao_familia`, `prontuario_assinado`, `eventos_adversos_notificados`, `enxoval_adequado`) VALUES
(1, 12, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(3, 3636, NULL, 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'não', 'não', 'sim', 'sim', 'não'),
(4, 2525, NULL, 'Sim', 'Sim', 'Não', 'Sim', 'Sim', 'Não', 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Sim'),
(5, NULL, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(6, NULL, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(7, 13, 111, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `gerenciamento_residuos`
--

CREATE TABLE `gerenciamento_residuos` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `plano_pgrss` varchar(10) DEFAULT NULL,
  `segregacao_residuos_por_grupo` varchar(10) DEFAULT NULL,
  `descarte_perfurocortantes_seguro` varchar(10) DEFAULT NULL,
  `substituicao_recipientes_perfurocortantes` varchar(10) DEFAULT NULL,
  `transporte_interno_rota_horario` varchar(10) DEFAULT NULL,
  `coletor_lavavel_tampa_articulada` varchar(10) DEFAULT NULL,
  `transbordamento_coleta_residuos` varchar(10) DEFAULT NULL,
  `recipientes_resistentes_sem_contato_manual` varchar(10) DEFAULT NULL,
  `identificacao_recipientes_por_categoria` varchar(10) DEFAULT NULL,
  `armazenamento_temporario_adequado` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `gerenciamento_residuos`
--

INSERT INTO `gerenciamento_residuos` (`id`, `cnpj_cnes`, `id_inspecao`, `plano_pgrss`, `segregacao_residuos_por_grupo`, `descarte_perfurocortantes_seguro`, `substituicao_recipientes_perfurocortantes`, `transporte_interno_rota_horario`, `coletor_lavavel_tampa_articulada`, `transbordamento_coleta_residuos`, `recipientes_resistentes_sem_contato_manual`, `identificacao_recipientes_por_categoria`, `armazenamento_temporario_adequado`) VALUES
(1, 12, NULL, '', '', '', '', '', '', '', '', '', ''),
(2, 12, NULL, '', '', '', '', '', '', '', '', '', ''),
(3, 12, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(4, 3636, NULL, 'sim', 'sim', 'sim', 'não', 'não', 'sim', 'sim', 'sim', 'sim', 'sim'),
(5, 2525, NULL, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Não', 'Sim', 'Não');

-- --------------------------------------------------------

--
-- Estrutura para tabela `gestao`
--

CREATE TABLE `gestao` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `pergunta1` enum('Sim','Não','NA') DEFAULT NULL,
  `pergunta2` enum('Sim','Não','NA') DEFAULT NULL,
  `pergunta3` enum('Sim','Não','NA') DEFAULT NULL,
  `pergunta4` enum('Sim','Não','NA') DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `gestao`
--

INSERT INTO `gestao` (`id`, `cnpj_cnes`, `id_inspecao`, `pergunta1`, `pergunta2`, `pergunta3`, `pergunta4`, `data_cadastro`) VALUES
(1, 12, NULL, 'Sim', 'Não', 'Sim', 'Não', '2025-07-08 23:05:26'),
(2, 2525, NULL, 'Sim', 'Sim', 'Não', 'Não', '2026-01-19 23:56:42');

-- --------------------------------------------------------

--
-- Estrutura para tabela `identestabelecimentos`
--

CREATE TABLE `identestabelecimentos` (
  `id_estabelecimento` int(11) NOT NULL,
  `nome_fantasia` varchar(150) DEFAULT NULL,
  `razao_fantasia` varchar(150) DEFAULT NULL,
  `cnpj_cnes` int(30) NOT NULL,
  `endereco` text DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `esfera_administrativa` varchar(50) DEFAULT NULL,
  `esfera_privada` varchar(100) DEFAULT NULL,
  `numero_cevs` varchar(50) DEFAULT NULL,
  `possui_licenca` varchar(100) DEFAULT NULL,
  `numero_licenca` varchar(50) DEFAULT NULL,
  `validade_licenca` varchar(20) DEFAULT NULL,
  `tipo_licenca` varchar(50) DEFAULT NULL,
  `responsavel_tecnico_nome` varchar(150) DEFAULT NULL,
  `responsavel_tecnico_crm` varchar(50) DEFAULT NULL,
  `responsavel_tecnico_substituto_nome` varchar(150) DEFAULT NULL,
  `responsavel_tecnico_substituto_crm` varchar(50) DEFAULT NULL,
  `diretor_clinico_nome` varchar(150) DEFAULT NULL,
  `diretor_clinico_crm` varchar(50) DEFAULT NULL,
  `diretor_clinico_substituto_nome` varchar(150) DEFAULT NULL,
  `diretor_clinico_substituto_crm` varchar(50) DEFAULT NULL,
  `abrangencia_servico` varchar(1000) DEFAULT NULL,
  `referencia_para` text DEFAULT NULL,
  `recebe_de` text DEFAULT NULL,
  `data_inspecao` date DEFAULT NULL,
  `representante_nome` varchar(150) DEFAULT NULL,
  `representante_funcao` varchar(100) DEFAULT NULL,
  `representante_cpf` varchar(20) DEFAULT NULL,
  `objetivo` varchar(100) NOT NULL,
  `EquipeInspecao` varchar(1000) NOT NULL,
  `cargoRepresentante` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `identestabelecimentos`
--

INSERT INTO `identestabelecimentos` (`id_estabelecimento`, `nome_fantasia`, `razao_fantasia`, `cnpj_cnes`, `endereco`, `bairro`, `cep`, `municipio`, `telefone`, `email`, `esfera_administrativa`, `esfera_privada`, `numero_cevs`, `possui_licenca`, `numero_licenca`, `validade_licenca`, `tipo_licenca`, `responsavel_tecnico_nome`, `responsavel_tecnico_crm`, `responsavel_tecnico_substituto_nome`, `responsavel_tecnico_substituto_crm`, `diretor_clinico_nome`, `diretor_clinico_crm`, `diretor_clinico_substituto_nome`, `diretor_clinico_substituto_crm`, `abrangencia_servico`, `referencia_para`, `recebe_de`, `data_inspecao`, `representante_nome`, `representante_funcao`, `representante_cpf`, `objetivo`, `EquipeInspecao`, `cargoRepresentante`) VALUES
(1, 'Hospital Cura Pura', 'Hospital', 12, 'Rua Japão,380', 'São Miguel', '12', 'São Paulo', '11965892238', 'debi@gmail.com', 'Municipal', NULL, '123', 'Sim', '12', NULL, 'Propria', 'Ana Paula', '12', '', '', 'Larissa Motta', '12', '', '', 'LOCAL', 'teste', 'Geral', '2025-07-01', 'Larissa Motta', NULL, '12', 'RenovacaoLicenca', '', 'Médico'),
(2, 'Hospital São Lucas', 'Hostipal', 13, 'Rua Papa João XX, 390', 'Vila Nova Curuça', '0865988', 'São Paulo', '1148596389', 'hospital@gmail.com', 'sim', NULL, '12', NULL, '12', NULL, NULL, 'Larissa Silva Santos', 'Lemos Silva', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', ''),
(3, 'Hospital São Joaquim', 'Hospital', 14, 'Rua Japão,380', 'São Miguel', '121212-12', 'São Paulo', '(11) 96589-2238', 'debi@gmail.com', '', NULL, '123', 'Nao', '', NULL, NULL, 'Ana Paula', '12', '', '', 'Larissa Motta', '12', '', '', '', 'teste', 'Geral', '2025-07-01', 'Larissa Motta', NULL, '121.236.655-55', '', '', 'Médico'),
(4, 'Hospital São Bento', '21', 4545, 'Rua Cinco,490', 'Vila Ré,320', '085654-698', 'São Paulo', '(11) 96588-9988', 'hosp@gmail.com', NULL, 'naofilantropico', '25', 'Sim', '666', NULL, 'Propria', 'Vanessa Sandis', '3535', '', '', 'Paula Penna', '3636', '', '', 'LOCAL', 'teste', 'Geral', '2025-07-02', 'Maria Silva', NULL, '121.236.655-55', 'LicencaInicial', '', 'Médico'),
(6, 'Hospital Santa Rita', 'Hospital Santa Rita', 2020, 'Rua Santa Rita,416', 'Pari', '0800-000', 'São Paulo', '112525-8796', 'hosp@gmail.com', 'Municipal', NULL, '1212', 'sim', '1010', '28/08/2030', 'Propria', 'Lucas Sandes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', ''),
(266, 'Hospital São Carlos', 'Hospital São Carlos', 266, 'Rua: Margaridas', 'Santa Luzia', '086555', 'Santa Bárbara', '(11)25256985', 'hospital@gmail.com', NULL, '', '', 'Sim', '1234', '2030-10-10', 'Pública', 'Antônio Bells', '1232', NULL, NULL, 'Carlos Santos', NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', 'JuLiano Prates', 'Técnico', '12345', 'rotina', 'Juliana', ''),
(1226, 'Hospital São Carlos', 'Hospital São Carlos', 1226, 'Rua: Margaridas', 'Santa Luzia', '086555', 'Santa Bárbara', '(11)25256985', 'hospital@gmail.com', NULL, '', '', 'Sim', '1234', '01/10/2030', 'Pública', 'Antônio Bells', '1232', NULL, NULL, 'Carlos Santos', NULL, NULL, NULL, NULL, NULL, NULL, '0000-00-00', 'JuLiano Prates', 'Técnico', '12345', 'rotina', 'Juliana', ''),
(1227, 'Hospital São Miguel', 'Hospital São Miguel', 3636, 'Rua São Miguel Arcanjo,490', 'Santa Branca', '086580-000', 'Salesópolis', '(11)2567-8022', 'hospital@gmail.com', 'Municipal', NULL, '3535', 'Sim', '3535', '28/08/2030', 'Propria', 'Juliana Prates', '2525', 'Paulo Torrens', '3636', 'Ana Paula Souza', '2525', '', '', 'DISTRITAL', 'teste', 'teste', '2025-09-18', 'Breno Salles', NULL, '252.569.878-52', 'LicencaInicial', '', 'Diretor'),
(1228, 'Hospital  Santa Luzia', 'Hospital  Santa Luzia', 2525, 'Rua Pedro Antônio,490', 'Perdizes', '086580-000', 'São Paulo', '(11) 25256-9936', 'hosp@gmail.com', 'Municipal', NULL, '12', 'Sim', '3535', NULL, 'Propria', 'Douglas Silva', '2525', 'Tatiana Marques', '3636', 'Sandra Silva', '1212', 'Fernando Souza', '1313', 'LOCAL', 'teste', 'teste', '2026-01-06', 'Douglas', NULL, '123.456.987-89', 'RenovacaoLicenca', '', 'Diretor');

-- --------------------------------------------------------

--
-- Estrutura para tabela `inspecao`
--

CREATE TABLE `inspecao` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` varchar(20) DEFAULT NULL,
  `data_inspecao` date DEFAULT NULL,
  `responsavel` varchar(100) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `parecer_final` text DEFAULT NULL,
  `assinatura` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `inspecao`
--

INSERT INTO `inspecao` (`id`, `cnpj_cnes`, `data_inspecao`, `responsavel`, `observacoes`, `parecer_final`, `assinatura`) VALUES
(1, '12', '2025-03-12', 'Juliana Cortez', NULL, 'Tudo ok', NULL),
(2, '3636', '2025-09-10', 'Juliana Prates', 'Ok', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `inspecao_inspetores`
--

CREATE TABLE `inspecao_inspetores` (
  `id` int(11) NOT NULL,
  `id_inspecao` int(11) NOT NULL,
  `id_inspetor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `inspecao_inspetores`
--

INSERT INTO `inspecao_inspetores` (`id`, `id_inspecao`, `id_inspetor`) VALUES
(1, 96, 5),
(2, 97, 6),
(3, 98, 5),
(4, 99, 9),
(5, 100, 4),
(6, 101, 4),
(7, 102, 10),
(8, 103, 4),
(9, 104, 5),
(10, 105, 4),
(11, 106, 13),
(12, 107, 10),
(13, 108, 5),
(14, 109, 5),
(15, 110, 5),
(16, 111, 4),
(17, 112, 5),
(18, 113, 5),
(32, 97, 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `inspecoes`
--

CREATE TABLE `inspecoes` (
  `id` int(11) NOT NULL,
  `objetivo` text DEFAULT NULL,
  `inspetor1` varchar(100) DEFAULT NULL,
  `inspetor2` varchar(100) DEFAULT NULL,
  `inspetor3` varchar(100) DEFAULT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `data_inspecao` date DEFAULT NULL,
  `responsavel` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `inspecoes`
--

INSERT INTO `inspecoes` (`id`, `objetivo`, `inspetor1`, `inspetor2`, `inspetor3`, `cnpj_cnes`, `data_inspecao`, `responsavel`) VALUES
(96, 'Licença Inicial', '5', NULL, NULL, 13, '2026-01-09', '4'),
(97, 'Renovação da Licença', '4', '5', '6', 2525, '2026-01-15', '4'),
(98, 'Renovação da Licença', '10', '9', '10', 13, '2026-01-05', '4'),
(99, 'Renovação da Licença', '4', NULL, NULL, 13, '2026-01-14', '5'),
(100, 'Licença Inicial', '4', NULL, NULL, 12, '2026-01-09', '5'),
(101, 'Licença Inicial', '4', NULL, NULL, 12, '2025-12-31', '4'),
(102, 'Renovação da Licença', '5', NULL, NULL, 12, '2026-01-15', '5'),
(103, 'Renovação da Licença', '4', NULL, NULL, 12, '2026-01-09', '4'),
(104, 'Renovação da Licença', '5', NULL, NULL, 4545, '2026-01-17', '6'),
(105, 'Renovação da Licença', '4', NULL, NULL, 4545, '2026-01-16', '5'),
(106, 'Licença Inicial', '5', NULL, NULL, 14, '2026-01-10', '4'),
(107, 'Licença Inicial', '5', NULL, NULL, 13, '2026-01-07', '4'),
(108, 'Renovação da Licença', '13', NULL, NULL, 12, '2026-01-21', '4'),
(109, 'Renovação da Licença', '5', NULL, NULL, 12, '2026-01-21', '4'),
(110, 'Renovação da Licença', '13', NULL, NULL, 12, '2026-01-21', '4'),
(111, 'Licença Inicial', '4', NULL, NULL, 13, '2026-01-21', '4'),
(112, 'Licença Inicial', '5', NULL, NULL, 2020, '2026-01-08', '5'),
(113, 'Licença Inicial', '5', NULL, NULL, 2525, '2026-01-11', '6'),
(114, 'Renovação da Licença', '4', '5', NULL, 12, '2021-05-05', '5'),
(115, 'Licença Inicial', '5', NULL, NULL, 12, '2026-01-22', '4'),
(116, 'Licença Inicial', '5', NULL, NULL, 266, '2026-01-22', '4'),
(117, 'Licença Inicial', '4', NULL, NULL, 2020, '2026-01-22', '5');

-- --------------------------------------------------------

--
-- Estrutura para tabela `medicamentos`
--

CREATE TABLE `medicamentos` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) NOT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `item1` varchar(10) DEFAULT NULL,
  `item2` varchar(10) DEFAULT NULL,
  `item3` varchar(10) DEFAULT NULL,
  `item4` varchar(10) DEFAULT NULL,
  `data_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `medicamentos`
--

INSERT INTO `medicamentos` (`id`, `cnpj_cnes`, `id_inspecao`, `item1`, `item2`, `item3`, `item4`, `data_registro`) VALUES
(1, 4545, NULL, 'Sim', 'Não', 'Sim', 'Sim', '2025-07-08 19:33:46'),
(3, 3636, NULL, 'Sim', 'Sim', 'Sim', 'Sim', '2025-12-03 14:30:30'),
(4, 3636, NULL, 'Sim', 'Sim', 'Não', 'Não', '2026-01-19 19:23:25'),
(5, 3636, NULL, 'Sim', 'Sim', 'Sim', 'Sim', '2026-01-19 19:28:33'),
(6, 3636, NULL, 'Sim', 'Não', 'Não', 'Não', '2026-01-19 19:43:56'),
(7, 2525, NULL, 'Sim', 'Sim', 'Não', 'Sim', '2026-01-20 14:16:38'),
(8, 2020, NULL, 'Sim', 'Sim', 'Sim', 'Sim', '2026-01-21 11:55:54');

-- --------------------------------------------------------

--
-- Estrutura para tabela `recursos_humanos`
--

CREATE TABLE `recursos_humanos` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `responsavel_tecnico_especialista` varchar(50) DEFAULT NULL,
  `enfermeiro_coordenador_designado` varchar(50) DEFAULT NULL,
  `escala_plantonista_visivel` varchar(10) DEFAULT NULL,
  `tecnico_enfermagem_exclusivo` varchar(10) DEFAULT NULL,
  `funcionarios_limpeza_por_turno` varchar(10) DEFAULT NULL,
  `auxiliar_administrativo_exclusivo` varchar(10) DEFAULT NULL,
  `descricao_cargos_formalizada` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `recursos_humanos`
--

INSERT INTO `recursos_humanos` (`id`, `cnpj_cnes`, `id_inspecao`, `responsavel_tecnico_especialista`, `enfermeiro_coordenador_designado`, `escala_plantonista_visivel`, `tecnico_enfermagem_exclusivo`, `funcionarios_limpeza_por_turno`, `auxiliar_administrativo_exclusivo`, `descricao_cargos_formalizada`) VALUES
(11, 12, 69, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(12, 13, 73, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(13, 1226, 91, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(14, 13, 111, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(15, 2020, 112, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `recursos_materiais`
--

CREATE TABLE `recursos_materiais` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `materiais_disponiveis_emergencia` varchar(10) DEFAULT NULL,
  `cama_hospitalar` varchar(10) DEFAULT NULL,
  `ressuscitador_manual` varchar(10) DEFAULT NULL,
  `estetoscopio` varchar(10) DEFAULT NULL,
  `nebulizacao` varchar(10) DEFAULT NULL,
  `bomba_infusao` varchar(10) DEFAULT NULL,
  `fita_metrica` varchar(10) DEFAULT NULL,
  `monitor_freq_respiratoria` varchar(10) DEFAULT NULL,
  `monitor_oximetria` varchar(10) DEFAULT NULL,
  `monitor_freq_cardiaca` varchar(10) DEFAULT NULL,
  `monitor_cardioscopia` varchar(10) DEFAULT NULL,
  `monitor_temperatura` varchar(10) DEFAULT NULL,
  `monitor_pressao_arterial` varchar(10) DEFAULT NULL,
  `materiais_puncao_lombar` varchar(10) DEFAULT NULL,
  `materiais_drenagem_liquorica` varchar(10) DEFAULT NULL,
  `oftalmoscopio` varchar(10) DEFAULT NULL,
  `otoscopio` varchar(10) DEFAULT NULL,
  `negatoscopio` varchar(10) DEFAULT NULL,
  `mascara_oxigenio` varchar(10) DEFAULT NULL,
  `aspiracao_traqueal` varchar(10) DEFAULT NULL,
  `aspirador_portatil` varchar(10) DEFAULT NULL,
  `cuffometro` varchar(10) DEFAULT NULL,
  `ventilometro` varchar(10) DEFAULT NULL,
  `capnografo` varchar(10) DEFAULT NULL,
  `ventilador_pulmonar` varchar(10) DEFAULT NULL,
  `ventilador_nao_invasivo` varchar(10) DEFAULT NULL,
  `interface_ventilacao_nao_invasiva` varchar(10) DEFAULT NULL,
  `drenagem_toracica` varchar(10) DEFAULT NULL,
  `traqueostomia` varchar(10) DEFAULT NULL,
  `foco_cirurgico` varchar(10) DEFAULT NULL,
  `acesso_venoso_profundo` varchar(10) DEFAULT NULL,
  `flebotomia` varchar(10) DEFAULT NULL,
  `pressao_venosa_central` varchar(10) DEFAULT NULL,
  `monitor_pressao_arterial_invasiva` varchar(10) DEFAULT NULL,
  `puncao_pericardica` varchar(10) DEFAULT NULL,
  `monitor_debito_cardiaco` varchar(10) DEFAULT NULL,
  `eletrocardiografo` varchar(10) DEFAULT NULL,
  `carrinho_emergencia` varchar(10) DEFAULT NULL,
  `desfibrilador` varchar(10) DEFAULT NULL,
  `marcapasso_temporario` varchar(10) DEFAULT NULL,
  `glicosimetro` varchar(10) DEFAULT NULL,
  `materiais_curativo` varchar(10) DEFAULT NULL,
  `cateterismo_vesical` varchar(10) DEFAULT NULL,
  `elevador_transporte_peso` varchar(10) DEFAULT NULL,
  `poltrona_paciente` varchar(10) DEFAULT NULL,
  `maca_transporte` varchar(10) DEFAULT NULL,
  `monitor_transporte` varchar(10) DEFAULT NULL,
  `ventilador_transporte` varchar(10) DEFAULT NULL,
  `maleta_emergencia` varchar(10) DEFAULT NULL,
  `cilindro_oxigenio` varchar(10) DEFAULT NULL,
  `relogio_calendario` varchar(10) DEFAULT NULL,
  `refrigerador_medicamento` varchar(10) DEFAULT NULL,
  `equipamentos_pediatricos` varchar(10) DEFAULT NULL,
  `equipamentos_em_boas_praticas` varchar(10) DEFAULT NULL,
  `materiais_regularizados_anvisa` varchar(10) DEFAULT NULL,
  `manutencao_equipamentos` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `recursos_materiais`
--

INSERT INTO `recursos_materiais` (`id`, `cnpj_cnes`, `id_inspecao`, `materiais_disponiveis_emergencia`, `cama_hospitalar`, `ressuscitador_manual`, `estetoscopio`, `nebulizacao`, `bomba_infusao`, `fita_metrica`, `monitor_freq_respiratoria`, `monitor_oximetria`, `monitor_freq_cardiaca`, `monitor_cardioscopia`, `monitor_temperatura`, `monitor_pressao_arterial`, `materiais_puncao_lombar`, `materiais_drenagem_liquorica`, `oftalmoscopio`, `otoscopio`, `negatoscopio`, `mascara_oxigenio`, `aspiracao_traqueal`, `aspirador_portatil`, `cuffometro`, `ventilometro`, `capnografo`, `ventilador_pulmonar`, `ventilador_nao_invasivo`, `interface_ventilacao_nao_invasiva`, `drenagem_toracica`, `traqueostomia`, `foco_cirurgico`, `acesso_venoso_profundo`, `flebotomia`, `pressao_venosa_central`, `monitor_pressao_arterial_invasiva`, `puncao_pericardica`, `monitor_debito_cardiaco`, `eletrocardiografo`, `carrinho_emergencia`, `desfibrilador`, `marcapasso_temporario`, `glicosimetro`, `materiais_curativo`, `cateterismo_vesical`, `elevador_transporte_peso`, `poltrona_paciente`, `maca_transporte`, `monitor_transporte`, `ventilador_transporte`, `maleta_emergencia`, `cilindro_oxigenio`, `relogio_calendario`, `refrigerador_medicamento`, `equipamentos_pediatricos`, `equipamentos_em_boas_praticas`, `materiais_regularizados_anvisa`, `manutencao_equipamentos`) VALUES
(3, 3636, NULL, 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim'),
(4, 2525, NULL, 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'Sim', 'Sim', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA'),
(5, 13, 111, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(6, 2020, 112, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'NA', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `respostas_inspecao`
--

CREATE TABLE `respostas_inspecao` (
  `id` int(11) NOT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `cnpj_cnes` varchar(20) NOT NULL,
  `topico` varchar(100) NOT NULL,
  `item` varchar(255) NOT NULL,
  `resposta` enum('Sim','Não','NA','Conforme','Não Conforme') NOT NULL,
  `observacao` text DEFAULT NULL,
  `data_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `resposta_inspecao`
--

CREATE TABLE `resposta_inspecao` (
  `id` int(11) NOT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `secao` varchar(100) DEFAULT NULL,
  `pergunta` varchar(255) DEFAULT NULL,
  `resposta` varchar(3) DEFAULT NULL,
  `legislacao` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos_apoio_diagnostico_terapeutico`
--

CREATE TABLE `servicos_apoio_diagnostico_terapeutico` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `id_inspecao` int(11) DEFAULT NULL,
  `assistencia_nutricional` varchar(10) DEFAULT NULL,
  `terapia_nutricional` varchar(10) DEFAULT NULL,
  `assistencia_farmaceutica` varchar(10) DEFAULT NULL,
  `assistencia_fonoaudiologica` varchar(10) DEFAULT NULL,
  `assistencia_psicologica` varchar(10) DEFAULT NULL,
  `assistencia_odontologica` varchar(10) DEFAULT NULL,
  `assistencia_social` varchar(10) DEFAULT NULL,
  `assistencia_clinica_vascular` varchar(10) DEFAULT NULL,
  `assistencia_terapia_ocupacional_uti` varchar(10) DEFAULT NULL,
  `assistencia_clinica_cardiovascular` varchar(10) DEFAULT NULL,
  `assistencia_clinica_neurologica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_ortopedica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_urologica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_gastroenterologica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_nefrologica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_hematologica` varchar(10) DEFAULT NULL,
  `assistencia_hemoterapica` varchar(10) DEFAULT NULL,
  `assistencia_oftalmologica` varchar(10) DEFAULT NULL,
  `assistencia_otorrinolaringologica` varchar(10) DEFAULT NULL,
  `assistencia_clinica_infectologia` varchar(10) DEFAULT NULL,
  `assistencia_clinica_ginecologica` varchar(10) DEFAULT NULL,
  `assistencia_cirurgica_uti_adulto` varchar(10) DEFAULT NULL,
  `servico_laboratorio_clinico` varchar(10) DEFAULT NULL,
  `servico_radiografia_movel` varchar(10) DEFAULT NULL,
  `servico_ultrassonografia_portatil` varchar(10) DEFAULT NULL,
  `servico_endoscopia_digestiva` varchar(10) DEFAULT NULL,
  `servico_fibrobroncoscopia` varchar(10) DEFAULT NULL,
  `servico_diagnostico_morte_encefalica` varchar(10) DEFAULT NULL,
  `centro_cirurgico` varchar(10) DEFAULT NULL,
  `servico_radiologico_convencional` varchar(10) DEFAULT NULL,
  `servico_ecodopplercardiografia` varchar(10) DEFAULT NULL,
  `cirurgia_cardiovascular` varchar(10) DEFAULT NULL,
  `cirurgia_vascular` varchar(10) DEFAULT NULL,
  `cirurgia_neurologica` varchar(10) DEFAULT NULL,
  `cirurgia_ortopedica` varchar(10) DEFAULT NULL,
  `cirurgia_urologica` varchar(10) DEFAULT NULL,
  `cirurgia_buco_maxilo_facial` varchar(10) DEFAULT NULL,
  `radiologia_intervencionista` varchar(10) DEFAULT NULL,
  `ressonancia_magnetica` varchar(10) DEFAULT NULL,
  `tomografia_computadorizada` varchar(10) DEFAULT NULL,
  `anatomia_patologica` varchar(10) DEFAULT NULL,
  `exame_fluxo_sanguineo_encefalico` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `servicos_apoio_diagnostico_terapeutico`
--

INSERT INTO `servicos_apoio_diagnostico_terapeutico` (`id`, `cnpj_cnes`, `id_inspecao`, `assistencia_nutricional`, `terapia_nutricional`, `assistencia_farmaceutica`, `assistencia_fonoaudiologica`, `assistencia_psicologica`, `assistencia_odontologica`, `assistencia_social`, `assistencia_clinica_vascular`, `assistencia_terapia_ocupacional_uti`, `assistencia_clinica_cardiovascular`, `assistencia_clinica_neurologica`, `assistencia_clinica_ortopedica`, `assistencia_clinica_urologica`, `assistencia_clinica_gastroenterologica`, `assistencia_clinica_nefrologica`, `assistencia_clinica_hematologica`, `assistencia_hemoterapica`, `assistencia_oftalmologica`, `assistencia_otorrinolaringologica`, `assistencia_clinica_infectologia`, `assistencia_clinica_ginecologica`, `assistencia_cirurgica_uti_adulto`, `servico_laboratorio_clinico`, `servico_radiografia_movel`, `servico_ultrassonografia_portatil`, `servico_endoscopia_digestiva`, `servico_fibrobroncoscopia`, `servico_diagnostico_morte_encefalica`, `centro_cirurgico`, `servico_radiologico_convencional`, `servico_ecodopplercardiografia`, `cirurgia_cardiovascular`, `cirurgia_vascular`, `cirurgia_neurologica`, `cirurgia_ortopedica`, `cirurgia_urologica`, `cirurgia_buco_maxilo_facial`, `radiologia_intervencionista`, `ressonancia_magnetica`, `tomografia_computadorizada`, `anatomia_patologica`, `exame_fluxo_sanguineo_encefalico`) VALUES
(1, 12, NULL, 'Sim', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', ''),
(2, 12, NULL, 'Sim', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', ''),
(3, 12, NULL, 'Sim', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', ''),
(5, 3636, NULL, 'sim', 'não', 'sim', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'não', 'não', 'não', 'não', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim'),
(6, 2525, NULL, 'Sim', 'Sim', 'Sim', 'Não', 'Não', 'Sim', 'Sim', 'Não', 'Sim', 'Não', 'Não', 'Não', 'Não', 'Não', 'Não', 'Sim', 'Não', 'Sim', 'Não', 'Sim', 'Não', 'Não', 'Não', 'Não', 'Não', 'Não', 'Não', '', 'Sim', 'Sim', '', '', '', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tecnologias_infraestrutura_assistencial`
--

CREATE TABLE `tecnologias_infraestrutura_assistencial` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `monitores_multiparametricos` varchar(10) DEFAULT NULL,
  `equipamentos_radiografia_movel` varchar(10) DEFAULT NULL,
  `equipamentos_ultrassonografia_portatil` varchar(10) DEFAULT NULL,
  `equipamentos_ecodopplercardiografia` varchar(10) DEFAULT NULL,
  `gasometro` varchar(10) DEFAULT NULL,
  `aparelho_pressao_arterial_nao_invasivo` varchar(10) DEFAULT NULL,
  `protocolo_manutencao_corretiva_operacional` varchar(10) DEFAULT NULL,
  `equipamentos_ventilacao_mecanica` varchar(10) DEFAULT NULL,
  `equipamentos_bombas_infusao` varchar(10) DEFAULT NULL,
  `rede_gases_medicinais` varchar(10) DEFAULT NULL,
  `protocolo_manutencao_corretiva_2` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tecnologias_infraestrutura_assistencial`
--

INSERT INTO `tecnologias_infraestrutura_assistencial` (`id`, `cnpj_cnes`, `monitores_multiparametricos`, `equipamentos_radiografia_movel`, `equipamentos_ultrassonografia_portatil`, `equipamentos_ecodopplercardiografia`, `gasometro`, `aparelho_pressao_arterial_nao_invasivo`, `protocolo_manutencao_corretiva_operacional`, `equipamentos_ventilacao_mecanica`, `equipamentos_bombas_infusao`, `rede_gases_medicinais`, `protocolo_manutencao_corretiva_2`) VALUES
(1, 4545, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(3, 3636, 'sim', 'sim', 'sim', 'não', 'não', 'sim', 'sim', 'sim', 'sim', 'sim', 'sim'),
(4, 2525, 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Sim', 'Sim', 'Sim', 'Não', 'Sim', 'Sim');

-- --------------------------------------------------------

--
-- Estrutura para tabela `topicos_gerais_funcionamento_hospitalar`
--

CREATE TABLE `topicos_gerais_funcionamento_hospitalar` (
  `id` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `fonte_alternativa_energia_eletrica` varchar(10) DEFAULT NULL,
  `qualidade_agua_registro_limpeza_caixa` varchar(10) DEFAULT NULL,
  `avaliacoes_condicoes_ar_climatizado` varchar(10) DEFAULT NULL,
  `controle_integrado_pragas_vetores` varchar(10) DEFAULT NULL,
  `programas_inspecao_manutencao_infraestrutura` varchar(10) DEFAULT NULL,
  `ar_condicionado_central_manutencao` varchar(10) DEFAULT NULL,
  `servico_lavanderia_hospitalar` varchar(10) DEFAULT NULL,
  `administracao_nutricao_enteral_segura` varchar(10) DEFAULT NULL,
  `ccih_controle_prescricao_antimicrobianos` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `topicos_gerais_funcionamento_hospitalar`
--

INSERT INTO `topicos_gerais_funcionamento_hospitalar` (`id`, `cnpj_cnes`, `fonte_alternativa_energia_eletrica`, `qualidade_agua_registro_limpeza_caixa`, `avaliacoes_condicoes_ar_climatizado`, `controle_integrado_pragas_vetores`, `programas_inspecao_manutencao_infraestrutura`, `ar_condicionado_central_manutencao`, `servico_lavanderia_hospitalar`, `administracao_nutricao_enteral_segura`, `ccih_controle_prescricao_antimicrobianos`) VALUES
(1, 12, 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim', 'Sim'),
(3, 3636, 'sim', 'sim', 'sim', 'não', 'sim', 'sim', 'sim', 'sim', 'não');

-- --------------------------------------------------------

--
-- Estrutura para tabela `transporte`
--

CREATE TABLE `transporte` (
  `id` int(11) NOT NULL,
  `id_inspecao` int(11) NOT NULL,
  `cnpj_cnes` int(11) DEFAULT NULL,
  `transporte_1` enum('Sim','Não','NA') DEFAULT NULL,
  `transporte_2` enum('Sim','Não','NA') DEFAULT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `transporte`
--

INSERT INTO `transporte` (`id`, `id_inspecao`, `cnpj_cnes`, `transporte_1`, `transporte_2`, `data_cadastro`) VALUES
(1, 0, 12, 'Sim', 'Não', '2025-07-08 22:47:12'),
(2, 0, 3636, 'Sim', 'Não', '2026-01-19 12:01:57'),
(3, 0, 2525, 'Sim', 'Sim', '2026-01-19 23:53:53'),
(4, 111, 13, 'Sim', 'Sim', '2026-01-21 13:11:45');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`) VALUES
(1, 'gestor', 'gestao@gmail.com', '123456');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `controle_infeccao_e_seguranca_trabalhador`
--
ALTER TABLE `controle_infeccao_e_seguranca_trabalhador`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `controle_infeccao_seguranca`
--
ALTER TABLE `controle_infeccao_seguranca`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `dado_gerais`
--
ALTER TABLE `dado_gerais`
  ADD PRIMARY KEY (`id_dados_gerais`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `equipe_inspecao`
--
ALTER TABLE `equipe_inspecao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `estrutura_fisica`
--
ALTER TABLE `estrutura_fisica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `funcionamento_assistencial`
--
ALTER TABLE `funcionamento_assistencial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `gerenciamento_residuos`
--
ALTER TABLE `gerenciamento_residuos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `gestao`
--
ALTER TABLE `gestao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `identestabelecimentos`
--
ALTER TABLE `identestabelecimentos`
  ADD PRIMARY KEY (`id_estabelecimento`),
  ADD UNIQUE KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `inspecao`
--
ALTER TABLE `inspecao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `inspecao_inspetores`
--
ALTER TABLE `inspecao_inspetores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inspecao` (`id_inspecao`),
  ADD KEY `id_inspetor` (`id_inspetor`);

--
-- Índices de tabela `inspecoes`
--
ALTER TABLE `inspecoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_medicamentos_estabelecimento` (`cnpj_cnes`);

--
-- Índices de tabela `recursos_humanos`
--
ALTER TABLE `recursos_humanos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `recursos_materiais`
--
ALTER TABLE `recursos_materiais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `respostas_inspecao`
--
ALTER TABLE `respostas_inspecao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_inspecao` (`id_inspecao`),
  ADD KEY `idx_cnes` (`cnpj_cnes`),
  ADD KEY `idx_topico` (`topico`);

--
-- Índices de tabela `resposta_inspecao`
--
ALTER TABLE `resposta_inspecao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inspecao` (`id_inspecao`);

--
-- Índices de tabela `servicos_apoio_diagnostico_terapeutico`
--
ALTER TABLE `servicos_apoio_diagnostico_terapeutico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `tecnologias_infraestrutura_assistencial`
--
ALTER TABLE `tecnologias_infraestrutura_assistencial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `topicos_gerais_funcionamento_hospitalar`
--
ALTER TABLE `topicos_gerais_funcionamento_hospitalar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `transporte`
--
ALTER TABLE `transporte`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cnpj_cnes` (`cnpj_cnes`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `controle_infeccao_e_seguranca_trabalhador`
--
ALTER TABLE `controle_infeccao_e_seguranca_trabalhador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `controle_infeccao_seguranca`
--
ALTER TABLE `controle_infeccao_seguranca`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `dado_gerais`
--
ALTER TABLE `dado_gerais`
  MODIFY `id_dados_gerais` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `equipe_inspecao`
--
ALTER TABLE `equipe_inspecao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `estrutura_fisica`
--
ALTER TABLE `estrutura_fisica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `funcionamento_assistencial`
--
ALTER TABLE `funcionamento_assistencial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `gerenciamento_residuos`
--
ALTER TABLE `gerenciamento_residuos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `gestao`
--
ALTER TABLE `gestao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `identestabelecimentos`
--
ALTER TABLE `identestabelecimentos`
  MODIFY `id_estabelecimento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1229;

--
-- AUTO_INCREMENT de tabela `inspecao`
--
ALTER TABLE `inspecao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `inspecao_inspetores`
--
ALTER TABLE `inspecao_inspetores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de tabela `inspecoes`
--
ALTER TABLE `inspecoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT de tabela `medicamentos`
--
ALTER TABLE `medicamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `recursos_humanos`
--
ALTER TABLE `recursos_humanos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `recursos_materiais`
--
ALTER TABLE `recursos_materiais`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `respostas_inspecao`
--
ALTER TABLE `respostas_inspecao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `resposta_inspecao`
--
ALTER TABLE `resposta_inspecao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `servicos_apoio_diagnostico_terapeutico`
--
ALTER TABLE `servicos_apoio_diagnostico_terapeutico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `tecnologias_infraestrutura_assistencial`
--
ALTER TABLE `tecnologias_infraestrutura_assistencial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `topicos_gerais_funcionamento_hospitalar`
--
ALTER TABLE `topicos_gerais_funcionamento_hospitalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `transporte`
--
ALTER TABLE `transporte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `controle_infeccao_e_seguranca_trabalhador`
--
ALTER TABLE `controle_infeccao_e_seguranca_trabalhador`
  ADD CONSTRAINT `controle_infeccao_e_seguranca_trabalhador_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `controle_infeccao_seguranca`
--
ALTER TABLE `controle_infeccao_seguranca`
  ADD CONSTRAINT `controle_infeccao_seguranca_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `dado_gerais`
--
ALTER TABLE `dado_gerais`
  ADD CONSTRAINT `dado_gerais_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `estrutura_fisica`
--
ALTER TABLE `estrutura_fisica`
  ADD CONSTRAINT `estrutura_fisica_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `funcionamento_assistencial`
--
ALTER TABLE `funcionamento_assistencial`
  ADD CONSTRAINT `funcionamento_assistencial_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `gerenciamento_residuos`
--
ALTER TABLE `gerenciamento_residuos`
  ADD CONSTRAINT `gerenciamento_residuos_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `gestao`
--
ALTER TABLE `gestao`
  ADD CONSTRAINT `gestao_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `inspecao_inspetores`
--
ALTER TABLE `inspecao_inspetores`
  ADD CONSTRAINT `inspecao_inspetores_ibfk_1` FOREIGN KEY (`id_inspecao`) REFERENCES `inspecoes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inspecao_inspetores_ibfk_2` FOREIGN KEY (`id_inspetor`) REFERENCES `equipe_inspecao` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `inspecoes`
--
ALTER TABLE `inspecoes`
  ADD CONSTRAINT `inspecoes_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`) ON UPDATE CASCADE;

--
-- Restrições para tabelas `medicamentos`
--
ALTER TABLE `medicamentos`
  ADD CONSTRAINT `fk_medicamentos_estabelecimento` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `recursos_humanos`
--
ALTER TABLE `recursos_humanos`
  ADD CONSTRAINT `recursos_humanos_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `recursos_materiais`
--
ALTER TABLE `recursos_materiais`
  ADD CONSTRAINT `recursos_materiais_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `respostas_inspecao`
--
ALTER TABLE `respostas_inspecao`
  ADD CONSTRAINT `fk_respostas_inspecao` FOREIGN KEY (`id_inspecao`) REFERENCES `inspecoes` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `resposta_inspecao`
--
ALTER TABLE `resposta_inspecao`
  ADD CONSTRAINT `resposta_inspecao_ibfk_1` FOREIGN KEY (`id_inspecao`) REFERENCES `inspecao` (`id`);

--
-- Restrições para tabelas `servicos_apoio_diagnostico_terapeutico`
--
ALTER TABLE `servicos_apoio_diagnostico_terapeutico`
  ADD CONSTRAINT `servicos_apoio_diagnostico_terapeutico_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `tecnologias_infraestrutura_assistencial`
--
ALTER TABLE `tecnologias_infraestrutura_assistencial`
  ADD CONSTRAINT `tecnologias_infraestrutura_assistencial_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `topicos_gerais_funcionamento_hospitalar`
--
ALTER TABLE `topicos_gerais_funcionamento_hospitalar`
  ADD CONSTRAINT `topicos_gerais_funcionamento_hospitalar_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);

--
-- Restrições para tabelas `transporte`
--
ALTER TABLE `transporte`
  ADD CONSTRAINT `transporte_ibfk_1` FOREIGN KEY (`cnpj_cnes`) REFERENCES `identestabelecimentos` (`cnpj_cnes`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
