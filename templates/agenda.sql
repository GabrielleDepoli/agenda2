-- phpMyAdmin SQL Dump
-- version 5.1.4-dev+20220429.6af017a6ad
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 12-Ago-2023 às 02:09
-- Versão do servidor: 10.4.24-MariaDB
-- versão do PHP: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `agenda_veterinaria`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `agenda_veterinaria`
--

CREATE TABLE agenda_veterinaria (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nome_tutor VARCHAR(255) NOT NULL,
  telefone_tutor VARCHAR(20),
  nome_pet VARCHAR(255) NOT NULL,
  especie VARCHAR(50),
  raca VARCHAR(50),
  idade_pet INT,
  objetivo_da_consulta TEXT
);

--
-- Extraindo dados da tabela `agenda_veterinaria`
--

INSERT INTO `agenda_veterinaria` (
  `id`, `nome_tutor`, `telefone_tutor`, `nome_pet`, `especie`, `raca`, `idade_pet`, `objetivo_da_consulta`
) VALUES
(1, 'Ignacio Neto', '11999998888', 'Totó', 'Cachorro', 'Labrador', 5, 'Tomar vacina contra a raiva.'),
(4, 'Valéria Pontes', '(11)9999:4698', 'Lindinha', 'Gato', 'Siamês', 10, 'Consulta anual.'),
(3, 'Marielle Hadassa', '11898767899', 'Pitoco', 'Coelho', 'Holandês', 7, 'Exames de Rotina.'),
(8, 'Joãozinho Silveira', '66980986755', 'Caramelo', 'Cachorro', 'Vira-Lata', 3, 'Tomar vacinas atrasadas.');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `agenda_veterinaria`
--
ALTER TABLE `agenda_veterinaria`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `agenda_veterinaria`
--
ALTER TABLE `agenda_veterinaria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
