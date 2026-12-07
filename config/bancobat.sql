-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/12/2026 às 21:29
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bancobat`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `alternativa_questao`
--

CREATE TABLE `alternativa_questao` (
  `id` int(11) NOT NULL,
  `id_questao` int(11) NOT NULL,
  `descricao` varchar(6000) NOT NULL,
  `resposta_correta` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `alternativa_questao`
--

INSERT INTO `alternativa_questao` (`id`, `id_questao`, `descricao`, `resposta_correta`) VALUES
(1, 1, 'Modelo Entidade-Relacionamento', 1),
(2, 1, 'Modelo Estrutural Relacional', 0),
(3, 1, 'Método de Estrutura de Registros', 0),
(4, 2, 'Criar consultas SQL', 0),
(5, 2, 'Representar graficamente entidades e relacionamentos', 1),
(6, 2, 'Armazenar os dados do banco', 0),
(15, 6, 'Garantir que todos os registros de uma tabela sejam únicos.', 0),
(16, 6, 'Estabelecer um relacionamento entre duas tabelas, referenciando uma chave de outra tabela.', 1),
(17, 6, 'Criptografar os dados armazenados no banco.', 0),
(18, 6, 'Impedir que uma tabela tenha valores nulos.', 0),
(19, 7, 'Ambos verificam se duas variáveis possuem exatamente o mesmo valor e tipo.', 0),
(20, 7, 'O operador \'==\' verifica apenas o tipo, enquanto \'===\' verifica apenas o valor.', 0),
(21, 7, 'O operador \'==\' compara os valores, enquanto \'===\' compara os valores e os tipos.', 1),
(22, 7, 'O operador \'===\' é utilizado exclusivamente para comparar strings.', 0),
(23, 8, 'Permitir valores duplicados em uma tabela.', 0),
(24, 8, 'Identificar exclusivamente cada registro de uma tabela.', 1),
(25, 8, 'Armazenar apenas valores numéricos.', 0),
(26, 8, 'Estabelecer uma conexão com qualquer banco de dados.', 0),
(27, 9, 'Ordenar os resultados de uma consulta.', 0),
(28, 9, 'Filtrar registros de acordo com uma condição.', 1),
(29, 9, 'Criar uma nova tabela.', 0),
(30, 9, 'Excluir todas as colunas de uma tabela.', 0),
(31, 10, 'Não possui chaves estrangeiras.', 0),
(32, 10, 'Todos os atributos possuem valores atômicos.', 1),
(33, 10, 'Não permite valores nulos.', 0),
(34, 10, 'Possui obrigatoriamente apenas duas colunas.', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `materia`
--

CREATE TABLE `materia` (
  `id` int(11) NOT NULL,
  `nome` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `materia`
--

INSERT INTO `materia` (`id`, `nome`) VALUES
(1, 'Banco de dados'),
(2, 'Linguagem de programação 1');

-- --------------------------------------------------------

--
-- Estrutura para tabela `questao`
--

CREATE TABLE `questao` (
  `id` int(11) NOT NULL,
  `enunciado` varchar(6000) NOT NULL,
  `valor_questao` int(11) NOT NULL,
  `materia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `questao`
--

INSERT INTO `questao` (`id`, `enunciado`, `valor_questao`, `materia`) VALUES
(1, 'O que significa a sigla MER?', 1, 1),
(2, 'Qual é a principal finalidade de um DER?', 1, 1),
(6, 'Qual é a principal finalidade de uma chave estrangeira (Foreign Key) em um banco de dados relacional?', 1, 1),
(7, 'Qual é a diferença entre os operadores \'==\' e \'===\' no PHP?', 1, 2),
(8, 'Qual é a principal finalidade de uma chave primária (PRIMARY KEY)?', 2, 1),
(9, 'Qual é a finalidade da cláusula WHERE?', 3, 1),
(10, 'Qual é a principal característica de uma tabela que está na primeira forma normal (1FN)?', 2, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `questionario`
--

CREATE TABLE `questionario` (
  `id` int(11) NOT NULL,
  `titulo` varchar(500) NOT NULL,
  `materia` int(11) NOT NULL,
  `data_criacao` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `questionario`
--

INSERT INTO `questionario` (`id`, `titulo`, `materia`, `data_criacao`) VALUES
(3, 'Questionário básico de banco de dados', 1, '2026-12-01');

-- --------------------------------------------------------

--
-- Estrutura para tabela `questionario_questao`
--

CREATE TABLE `questionario_questao` (
  `id` int(11) NOT NULL,
  `id_questionario` int(11) NOT NULL,
  `id_questao` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `questionario_questao`
--

INSERT INTO `questionario_questao` (`id`, `id_questionario`, `id_questao`) VALUES
(4, 3, 1),
(5, 3, 6),
(6, 3, 8),
(7, 3, 9),
(8, 3, 10),
(9, 3, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tentativa_questao`
--

CREATE TABLE `tentativa_questao` (
  `id` int(11) NOT NULL,
  `id_questao` int(11) NOT NULL,
  `id_tentativa` int(11) NOT NULL,
  `resposta` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tentativa_questao`
--

INSERT INTO `tentativa_questao` (`id`, `id_questao`, `id_tentativa`, `resposta`) VALUES
(19, 1, 22, 1),
(20, 6, 22, 16),
(21, 8, 22, 25),
(22, 9, 22, 30),
(23, 10, 22, 32),
(24, 2, 22, 4),
(25, 1, 23, 3),
(26, 6, 23, 17),
(27, 8, 23, 25),
(28, 9, 23, 29),
(29, 10, 23, 31),
(30, 2, 23, 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tentativa_usuario`
--

CREATE TABLE `tentativa_usuario` (
  `id` int(11) NOT NULL,
  `id_questionario` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tentativa_usuario`
--

INSERT INTO `tentativa_usuario` (`id`, `id_questionario`, `id_usuario`) VALUES
(22, 3, 7),
(23, 3, 7);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `id` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `data_nascimento` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` text NOT NULL,
  `tipo_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`id`, `nome`, `data_nascimento`, `email`, `senha`, `tipo_usuario`) VALUES
(4, 'teste', '2026-11-12', 'teste@email.com', '$2y$10$k6nRk51wEyd/XQKRvEoJo.82fRVMH1jHOsOXg9F3Es7EZeAfp0rGS', 0),
(6, 'Carlos', '1999-03-12', 'carlos@email.com', '$2y$10$9I8yW5A.78TkeFBACWKdvu7XNxUDb30KG8O36k3M5Pbs4Aal/RajC', 0),
(7, 'Otávio de Moraes', '2006-06-14', 'otavio@email.com', '$2y$10$QyhuLBHKOk5ZtFfg5aLzbOcBaWtQjP/XskCp8LIHa3BLodrBcvup.', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `alternativa_questao`
--
ALTER TABLE `alternativa_questao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_questao` (`id_questao`);

--
-- Índices de tabela `materia`
--
ALTER TABLE `materia`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `questao`
--
ALTER TABLE `questao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materia` (`materia`);

--
-- Índices de tabela `questionario`
--
ALTER TABLE `questionario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_questionario_materia` (`materia`);

--
-- Índices de tabela `questionario_questao`
--
ALTER TABLE `questionario_questao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_questionario` (`id_questionario`),
  ADD KEY `id_questao` (`id_questao`);

--
-- Índices de tabela `tentativa_questao`
--
ALTER TABLE `tentativa_questao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_questao` (`id_questao`),
  ADD KEY `id_tentativa` (`id_tentativa`);

--
-- Índices de tabela `tentativa_usuario`
--
ALTER TABLE `tentativa_usuario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_questionario` (`id_questionario`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alternativa_questao`
--
ALTER TABLE `alternativa_questao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `materia`
--
ALTER TABLE `materia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `questao`
--
ALTER TABLE `questao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `questionario`
--
ALTER TABLE `questionario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `questionario_questao`
--
ALTER TABLE `questionario_questao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `tentativa_questao`
--
ALTER TABLE `tentativa_questao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `tentativa_usuario`
--
ALTER TABLE `tentativa_usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `alternativa_questao`
--
ALTER TABLE `alternativa_questao`
  ADD CONSTRAINT `alternativa_questao_ibfk_1` FOREIGN KEY (`id_questao`) REFERENCES `questao` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `questao`
--
ALTER TABLE `questao`
  ADD CONSTRAINT `questao_ibfk_1` FOREIGN KEY (`materia`) REFERENCES `materia` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `questionario`
--
ALTER TABLE `questionario`
  ADD CONSTRAINT `fk_questionario_materia` FOREIGN KEY (`materia`) REFERENCES `materia` (`id`);

--
-- Restrições para tabelas `questionario_questao`
--
ALTER TABLE `questionario_questao`
  ADD CONSTRAINT `questionario_questao_ibfk_1` FOREIGN KEY (`id_questionario`) REFERENCES `questionario` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `questionario_questao_ibfk_2` FOREIGN KEY (`id_questao`) REFERENCES `questao` (`id`);

--
-- Restrições para tabelas `tentativa_questao`
--
ALTER TABLE `tentativa_questao`
  ADD CONSTRAINT `tentativa_questao_ibfk_1` FOREIGN KEY (`id_questao`) REFERENCES `questao` (`id`),
  ADD CONSTRAINT `tentativa_questao_ibfk_2` FOREIGN KEY (`id_tentativa`) REFERENCES `tentativa_usuario` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `tentativa_usuario`
--
ALTER TABLE `tentativa_usuario`
  ADD CONSTRAINT `tentativa_usuario_ibfk_1` FOREIGN KEY (`id_questionario`) REFERENCES `questionario` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tentativa_usuario_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
