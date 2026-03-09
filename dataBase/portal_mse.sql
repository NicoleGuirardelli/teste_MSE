-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 09/03/2026 às 17:36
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
-- Banco de dados: `portal_mse`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedores`
--

CREATE TABLE `fornecedores` (
  `id` int(11) NOT NULL,
  `cnpj` varchar(20) NOT NULL,
  `razao_social` varchar(150) NOT NULL,
  `nome_fantasia` varchar(150) NOT NULL,
  `ie` varchar(50) DEFAULT NULL,
  `icms` varchar(50) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `situacao` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `endereco` varchar(150) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `municipio` varchar(100) DEFAULT NULL,
  `fornecedor_de` varchar(50) DEFAULT NULL,
  `ramo_atuacao` varchar(150) DEFAULT NULL,
  `login_cnpj` varchar(20) NOT NULL,
  `responsavel` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fornecedores`
--

INSERT INTO `fornecedores` (`id`, `cnpj`, `razao_social`, `nome_fantasia`, `ie`, `icms`, `telefone`, `situacao`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cep`, `estado`, `municipio`, `fornecedor_de`, `ramo_atuacao`, `login_cnpj`, `responsavel`, `senha`, `data_cadastro`) VALUES
(1, '45', '25', '25', '52', '', '(52', '', 'teste@gmail.com', '2', '2', '', '1', '1111', 'AC', 'Manoel Urbano', 'Materiais', 'Eletrodutos', '65.23', '6523332', '$2y$10$H60EiMaVD8iFcvvH564YPer8X6m6cKzgLYO6bPXGMKy1Fvj9.AQlm', '2026-03-09 15:08:30'),
(2, '11.111.111/1111-11', 'teste', 'teste', 'Isento', '', '(12) 34567-8912', 'a', 'teste@gmail.com', 'Rua René Descartes', '22', 'testeop', 'Maringá', '86060-140', 'PR', 'Londrina', 'Serviços', 'Motores', '11.111.111/1111-11', 'teste', '$2y$10$MSpd8wTIvJ0W6S4GToXzhe5/NhAdf0QRZJKyBjqMdYfkBCL2mGhsu', '2026-03-09 15:19:29');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
