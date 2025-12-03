-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2025 at 02:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `starwars_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `carrinho`
--

CREATE TABLE `carrinho` (
  `idUsuario` int(11) NOT NULL,
  `idProduto` int(11) NOT NULL,
  `quantidadeProduto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrinho`
--

INSERT INTO `carrinho` (`idUsuario`, `idProduto`, `quantidadeProduto`) VALUES
(2, 5, 3),
(1, 1, 1),
(3, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pedidos`
--

CREATE TABLE `pedidos` (
  `idPedido` int(11) NOT NULL,
  `idUsuario` int(11) NOT NULL,
  `MetodoPagamento` enum('Credito','Debito','Pix') NOT NULL,
  `status` enum('Em Andamento','Concluido') NOT NULL DEFAULT 'Em Andamento'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pedidos`
--

INSERT INTO `pedidos` (`idPedido`, `idUsuario`, `MetodoPagamento`, `status`) VALUES
(1, 1, 'Pix', 'Concluido'),
(2, 3, 'Pix', 'Em Andamento');

-- --------------------------------------------------------

--
-- Table structure for table `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `imagem`, `data_criacao`) VALUES
(1, 'Sabre de Luz Clássico', 'Sabre de luz tradicional com lâmina vermelha. Perfeito para Jedis iniciantes que desejam dominar a arte do combate com sabre.', 1299.99, 'images/produtos/Sabre/SabredeLuz.png', '2025-06-19 14:36:23'),
(2, 'Sabre de Luz Avançado', 'Sabre de luz com tecnologia avançada e lâmina vermelha Sith. Forjado com cristais kyber raros do lado sombrio.', 1899.99, 'images/produtos/Sabre/SabredeLuz_2.png', '2025-06-19 14:36:23'),
(3, 'Sabre de Luz Elite', 'Sabre de luz de elite com cristal kyber raro e empunhadura personalizada. Usado pelos mestres Sith mais experientes.', 2499.99, 'images/produtos/Sabre/SabredeLuz_3.png', '2025-06-19 14:36:23'),
(4, 'Capacete Stormtrooper', 'Capacete oficial das tropas imperiais com sistema de comunicação integrado e filtros de ar avançados.', 899.99, 'images/produtos/stormtrooper/StormTrooperHelmet.png', '2025-06-19 14:36:23'),
(5, 'Blaster E-11', 'Rifle blaster padrão das forças imperiais. Precisão letal e poder devastador em suas mãos.', 1599.99, 'images/produtos/blaster/BlasterE11.webp', '2025-06-19 14:36:23'),
(6, 'Traje Sith Completo', 'Vestimenta completa de um Lord Sith. Inclui capa, túnica e cinto com detalhes em couro sintético.', 3299.99, 'images/produtos/sith/Traje Sith.png', '2025-06-19 14:36:23'),
(7, 'Sabre de Luz Jedi (Verde)', 'Arma lendária dos Jedi, forjada com cristais verdes do da Força.', 2599.99, 'https://pm1.aminoapps.com/7057/2ccba1cb360a9a60c53875c3d28ce9ba5e164c27r1-270-480v2_hq.jpg', '2025-06-19 19:33:29'),
(9, 'Capacete de Darth Vader', 'Réplica autêntica do capacete do Lorde Sith mais temido da galáxia.', 3199.99, 'https://down-br.img.susercontent.com/file/a7605e7aaa99048b2ec167e6407b0e6e', '2025-06-19 19:33:29');

-- --------------------------------------------------------

--
-- Table structure for table `produtos_pedido`
--

CREATE TABLE `produtos_pedido` (
  `idPedido` int(11) NOT NULL,
  `idProduto` int(11) NOT NULL,
  `quantidadeProduto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produtos_pedido`
--

INSERT INTO `produtos_pedido` (`idPedido`, `idProduto`, `quantidadeProduto`) VALUES
(2, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `is_admin`, `data_criacao`) VALUES
(1, 'Darth Vader', 'admin@imperio.com', '$2y$10$Vl6MiWtCRkYC7HQKe2iP9.Y0od66KKQgwejed8I7O7uv2bz8iaAYu', 1, '2025-06-19 12:59:41'),
(2, 'Mace Windu', 'mace@windu.com', '$2y$10$dfqG2Ybh3Hyww64MIpYcw.Zl8OMHqJL4RaPeWjMERa0GzrQLkcMRe', 1, '2025-06-19 13:08:50'),
(3, 'Leonardo Sadness', 'leo@triste', '$2y$10$gi04RHqmwWSB8CwTnJmeeO1Ttkd4NvUCUVHTvaSOW0HZ809.MBJ66', 0, '2025-06-19 18:37:37'),
(5, 'Ed', 'teste@user', '$2y$10$PuYdCEuMPeLDZTi8Qq/oxeVr9RNgBQANWglGl8/K6bUFUeZhCdPQO', 0, '2025-06-21 00:05:51'),
(6, 'Ed Robson', 'teste@admin', '$2y$10$q4C30GweKsjJbaqT/mqQo.p.lIREFgPzc29YKMYaaiEHr8IuFi.ES', 1, '2025-06-21 00:06:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carrinho`
--
ALTER TABLE `carrinho`
  ADD KEY `idProduto` (`idProduto`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`idPedido`),
  ADD KEY `idUsuario` (`idUsuario`);

--
-- Indexes for table `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produtos_pedido`
--
ALTER TABLE `produtos_pedido`
  ADD KEY `idPedido` (`idPedido`),
  ADD KEY `idProduto` (`idProduto`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `idPedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carrinho`
--
ALTER TABLE `carrinho`
  ADD CONSTRAINT `carrinho_ibfk_1` FOREIGN KEY (`idProduto`) REFERENCES `produtos` (`id`),
  ADD CONSTRAINT `carrinho_ibfk_2` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `produtos_pedido`
--
ALTER TABLE `produtos_pedido`
  ADD CONSTRAINT `produtos_pedido_ibfk_1` FOREIGN KEY (`idPedido`) REFERENCES `pedidos` (`idPedido`),
  ADD CONSTRAINT `produtos_pedido_ibfk_2` FOREIGN KEY (`idProduto`) REFERENCES `produtos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
