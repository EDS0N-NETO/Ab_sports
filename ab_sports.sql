-- --------------------------------------------------------
-- Anfitrião:                    127.0.0.1
-- Versão do servidor:           10.4.32-MariaDB - mariadb.org binary distribution
-- SO do servidor:               Win64
-- HeidiSQL Versão:              12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- A despejar estrutura da base de dados para ab_sports
CREATE DATABASE IF NOT EXISTS `ab_sports` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `ab_sports`;

-- A despejar estrutura para tabela ab_sports.addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `apelido` varchar(100) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `cep` varchar(20) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `indicativo` varchar(10) DEFAULT NULL,
  `numero_tel` varchar(20) DEFAULT NULL,
  `nif` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.addresses: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.admins: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.cart
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` varchar(10) DEFAULT NULL,
  `quantidade` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.cart: ~1 rows (aproximadamente)
REPLACE INTO `cart` (`id`, `user_id`, `product_id`, `size`, `quantidade`, `added_at`) VALUES
	(11, 8, 17, '44', 1, '2025-06-16 20:57:47'),
	(12, 9, 17, '43', 1, '2025-06-26 13:34:35'),
	(13, 10, 17, '38', 1, '2025-06-28 22:43:40');

-- A despejar estrutura para tabela ab_sports.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.categories: ~17 rows (aproximadamente)
REPLACE INTO `categories` (`id`, `name`) VALUES
	(1, 'Jordan'),
	(2, 'Air Force'),
	(3, 'AirForceHigh'),
	(4, 'Jordan4'),
	(5, 'Jordan11'),
	(6, 'JordanTravis'),
	(7, 'Jordan10'),
	(8, 'DunkLow'),
	(9, 'DunkHigh'),
	(10, 'DiorB22'),
	(11, 'DiorB30'),
	(12, 'Crocs Mcqueen'),
	(13, 'asics'),
	(14, 'LVTrainers'),
	(15, 'LVSkaters'),
	(16, 'LVRally'),
	(17, 'LvPortofino');

-- A despejar estrutura para tabela ab_sports.colors
CREATE TABLE IF NOT EXISTS `colors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.colors: ~5 rows (aproximadamente)
REPLACE INTO `colors` (`id`, `name`) VALUES
	(1, 'Preto'),
	(2, 'Branco'),
	(3, 'Azul '),
	(4, 'Amarelo '),
	(5, 'Vermelho');

-- A despejar estrutura para tabela ab_sports.items
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `produto_nome` varchar(255) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.items: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `estado` enum('pendente','enviado','entregue','cancelado') DEFAULT 'pendente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `address` varchar(255) NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `delivery_method` enum('Normal','Expresso') DEFAULT 'Normal',
  `notes` text DEFAULT NULL,
  `nome_destinatario` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `metodo_entrega` varchar(50) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `status_pedido` varchar(50) DEFAULT NULL,
  `metodo_pagamento` varchar(50) DEFAULT NULL,
  `status_pagamento` varchar(50) DEFAULT NULL,
  `data_pedido` datetime DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.orders: ~2 rows (aproximadamente)
REPLACE INTO `orders` (`id`, `user_id`, `total`, `estado`, `created_at`, `address`, `recipient_name`, `phone`, `delivery_method`, `notes`, `nome_destinatario`, `endereco`, `telefone`, `metodo_entrega`, `observacoes`, `status_pedido`, `metodo_pagamento`, `status_pagamento`, `data_pedido`, `payment_method`, `payment_status`) VALUES
	(16, 6, 120.00, 'pendente', '2025-06-04 14:22:29', 'Rua Rio Guadiana, 19, 4H', 'Rodrigo', '+351 934 729 402 ', '', 'w', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(17, 2, 120.00, 'pendente', '2025-06-12 20:02:57', 'w', 'w', 'w', '', 'w', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(19, 8, 120.00, 'pendente', '2025-06-16 20:56:49', 'Rua Rio Guadiana, 19, 4H', 'Rodrigo', '+351 934 729 402 ', '', '2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- A despejar estrutura para tabela ab_sports.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `produto_nome` varchar(255) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.order_items: ~3 rows (aproximadamente)
REPLACE INTO `order_items` (`id`, `order_id`, `produto_nome`, `quantidade`, `preco_unitario`, `total`) VALUES
	(7, 16, 'Crocs McQueen', 1, 120.00, 0.00),
	(8, 17, 'Crocs McQueen', 1, 120.00, 0.00),
	(10, 19, 'Air Force 1', 1, 120.00, 0.00);

-- A despejar estrutura para tabela ab_sports.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `status` enum('pendente','pago','falhou') DEFAULT 'pendente',
  `payment_method` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.payments: ~2 rows (aproximadamente)
REPLACE INTO `payments` (`id`, `order_id`, `status`, `payment_method`, `amount`, `created_at`) VALUES
	(11, 16, 'pendente', 'paypal', 120.00, '2025-06-04 14:22:29'),
	(12, 17, 'pendente', 'cartao', 120.00, '2025-06-12 20:02:57'),
	(14, 19, 'pendente', 'cartao', 120.00, '2025-06-16 20:56:49');

-- A despejar estrutura para tabela ab_sports.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `stock` int(11) unsigned zerofill DEFAULT 00000000000,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `subcategory_id` int(11) DEFAULT NULL,
  `url_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subcategory_id` (`subcategory_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.products: ~9 rows (aproximadamente)
REPLACE INTO `products` (`id`, `nome`, `descricao`, `preco`, `imagem`, `stock`, `created_at`, `subcategory_id`, `url_path`) VALUES
	(17, 'Crocs McQueen', 'Crocs McQUeen', 120.00, NULL, 00000000500, '2025-05-13 16:58:06', 12, '../crocs/mcqueen.php'),
	(18, 'Air Force 1', 'Ténis confortáveis', 120.00, NULL, 00000000150, '2025-06-08 15:41:18', 2, '../airforce/af1.php'),
	(19, 'Air Force 1 High', 'Sapatos confortáveis', 120.00, NULL, 00000000150, '2025-06-08 15:43:56', 3, '../jordan/afhigh.php'),
	(20, 'Nike Dunk', 'Sapatos Confortáveis', 60.00, NULL, 00000000150, '2025-06-08 15:49:25', 8, '../nike/dunklow.php'),
	(21, 'Nike Dunk High', 'Sapatos Confortáveis', 90.00, NULL, 00000000150, '2025-06-08 15:50:38', 9, '../nike/dunkhigh.php'),
	(22, 'Dior B22', 'Tênis Simpaticos', 250.00, NULL, 00000000150, '2025-06-08 16:15:01', 10, '../dior/diorb22.php'),
	(23, 'Dior B30', 'Ténis Simpáticos', 250.00, NULL, 00000000150, '2025-06-08 16:18:22', 11, '../dior/diorb30.php'),
	(24, 'LV Trainners', 'Confortavel', 500.00, NULL, 00000000150, '2025-06-08 16:20:38', 14, '../lv/trainners.php'),
	(25, 'Asics', 'Muito Demasiado Confortável', 500.00, NULL, 00000000251, '2025-06-08 16:21:32', 13, '../asics/asics.php');

-- A despejar estrutura para tabela ab_sports.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_product_images_product` (`product_id`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.product_images: ~11 rows (aproximadamente)
REPLACE INTO `product_images` (`id`, `product_id`, `image_name`, `is_primary`, `image`) VALUES
	(24, 17, '', 0, '68237a1e400ae.jpg'),
	(25, 18, '', 0, '6845af1ec6987.jpg'),
	(26, 18, '', 0, '6845af1ec84b3.jpg'),
	(27, 18, '', 0, '6845af1ec8b81.jpg'),
	(28, 19, '', 0, '6845afbc6b540.jpg'),
	(29, 20, '', 0, '6845b10594753.jpg'),
	(30, 20, '', 0, '6845b10595415.jpg'),
	(31, 20, '', 0, '6845b10595fa0.jpg'),
	(32, 21, '', 0, '6845b14f06a12.jpg'),
	(33, 22, '', 0, '6845b705b23ea.jpg'),
	(34, 23, '', 0, '6845b7ce24256.jpg'),
	(35, 24, '', 0, '6845b8564adf2.jpg'),
	(36, 25, '', 0, '6845b88c2ed73.png');

-- A despejar estrutura para tabela ab_sports.product_variants
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `size_id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `color_id` (`color_id`),
  KEY `size_id` (`size_id`),
  CONSTRAINT `product_variants_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `product_variants_ibfk_2` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`),
  CONSTRAINT `product_variants_ibfk_3` FOREIGN KEY (`size_id`) REFERENCES `sizes` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=211 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.product_variants: ~125 rows (aproximadamente)
REPLACE INTO `product_variants` (`id`, `product_id`, `color_id`, `size_id`, `image`, `stock`) VALUES
	(76, 17, 2, 1, NULL, 500),
	(77, 17, 2, 2, NULL, 500),
	(78, 17, 2, 3, NULL, 500),
	(79, 17, 2, 4, NULL, 500),
	(80, 17, 2, 5, NULL, 500),
	(81, 17, 5, 1, NULL, 500),
	(82, 17, 5, 2, NULL, 500),
	(83, 17, 5, 3, NULL, 500),
	(84, 17, 5, 4, NULL, 500),
	(85, 17, 5, 5, NULL, 500),
	(86, 18, 1, 1, NULL, 150),
	(87, 18, 1, 2, NULL, 150),
	(88, 18, 1, 3, NULL, 150),
	(89, 18, 1, 4, NULL, 150),
	(90, 18, 1, 5, NULL, 150),
	(91, 18, 2, 1, NULL, 150),
	(92, 18, 2, 2, NULL, 150),
	(93, 18, 2, 3, NULL, 150),
	(94, 18, 2, 4, NULL, 150),
	(95, 18, 2, 5, NULL, 150),
	(96, 19, 1, 1, NULL, 150),
	(97, 19, 1, 2, NULL, 150),
	(98, 19, 1, 3, NULL, 150),
	(99, 19, 1, 4, NULL, 150),
	(100, 19, 1, 5, NULL, 150),
	(101, 19, 2, 1, NULL, 150),
	(102, 19, 2, 2, NULL, 150),
	(103, 19, 2, 3, NULL, 150),
	(104, 19, 2, 4, NULL, 150),
	(105, 19, 2, 5, NULL, 150),
	(106, 20, 1, 1, NULL, 150),
	(107, 20, 1, 2, NULL, 150),
	(108, 20, 1, 3, NULL, 150),
	(109, 20, 1, 4, NULL, 150),
	(110, 20, 1, 5, NULL, 150),
	(111, 20, 2, 1, NULL, 150),
	(112, 20, 2, 2, NULL, 150),
	(113, 20, 2, 3, NULL, 150),
	(114, 20, 2, 4, NULL, 150),
	(115, 20, 2, 5, NULL, 150),
	(116, 20, 3, 1, NULL, 150),
	(117, 20, 3, 2, NULL, 150),
	(118, 20, 3, 3, NULL, 150),
	(119, 20, 3, 4, NULL, 150),
	(120, 20, 3, 5, NULL, 150),
	(121, 20, 4, 1, NULL, 150),
	(122, 20, 4, 2, NULL, 150),
	(123, 20, 4, 3, NULL, 150),
	(124, 20, 4, 4, NULL, 150),
	(125, 20, 4, 5, NULL, 150),
	(126, 20, 5, 1, NULL, 150),
	(127, 20, 5, 2, NULL, 150),
	(128, 20, 5, 3, NULL, 150),
	(129, 20, 5, 4, NULL, 150),
	(130, 20, 5, 5, NULL, 150),
	(131, 21, 1, 1, NULL, 150),
	(132, 21, 1, 2, NULL, 150),
	(133, 21, 1, 3, NULL, 150),
	(134, 21, 1, 4, NULL, 150),
	(135, 21, 1, 5, NULL, 150),
	(136, 21, 2, 1, NULL, 150),
	(137, 21, 2, 2, NULL, 150),
	(138, 21, 2, 3, NULL, 150),
	(139, 21, 2, 4, NULL, 150),
	(140, 21, 2, 5, NULL, 150),
	(141, 21, 3, 1, NULL, 150),
	(142, 21, 3, 2, NULL, 150),
	(143, 21, 3, 3, NULL, 150),
	(144, 21, 3, 4, NULL, 150),
	(145, 21, 3, 5, NULL, 150),
	(146, 21, 4, 1, NULL, 150),
	(147, 21, 4, 2, NULL, 150),
	(148, 21, 4, 3, NULL, 150),
	(149, 21, 4, 4, NULL, 150),
	(150, 21, 4, 5, NULL, 150),
	(151, 21, 5, 1, NULL, 150),
	(152, 21, 5, 2, NULL, 150),
	(153, 21, 5, 3, NULL, 150),
	(154, 21, 5, 4, NULL, 150),
	(155, 21, 5, 5, NULL, 150),
	(156, 22, 1, 1, NULL, 150),
	(157, 22, 1, 2, NULL, 150),
	(158, 22, 1, 3, NULL, 150),
	(159, 22, 1, 4, NULL, 150),
	(160, 22, 1, 5, NULL, 150),
	(161, 22, 2, 1, NULL, 150),
	(162, 22, 2, 2, NULL, 150),
	(163, 22, 2, 3, NULL, 150),
	(164, 22, 2, 4, NULL, 150),
	(165, 22, 2, 5, NULL, 150),
	(166, 23, 1, 1, NULL, 150),
	(167, 23, 1, 2, NULL, 150),
	(168, 23, 1, 3, NULL, 150),
	(169, 23, 1, 4, NULL, 150),
	(170, 23, 1, 5, NULL, 150),
	(171, 23, 2, 1, NULL, 150),
	(172, 23, 2, 2, NULL, 150),
	(173, 23, 2, 3, NULL, 150),
	(174, 23, 2, 4, NULL, 150),
	(175, 23, 2, 5, NULL, 150),
	(176, 24, 1, 1, NULL, 150),
	(177, 24, 1, 2, NULL, 150),
	(178, 24, 1, 3, NULL, 150),
	(179, 24, 1, 4, NULL, 150),
	(180, 24, 1, 5, NULL, 150),
	(181, 24, 2, 1, NULL, 150),
	(182, 24, 2, 2, NULL, 150),
	(183, 24, 2, 3, NULL, 150),
	(184, 24, 2, 4, NULL, 150),
	(185, 24, 2, 5, NULL, 150),
	(186, 24, 3, 1, NULL, 150),
	(187, 24, 3, 2, NULL, 150),
	(188, 24, 3, 3, NULL, 150),
	(189, 24, 3, 4, NULL, 150),
	(190, 24, 3, 5, NULL, 150),
	(191, 24, 4, 1, NULL, 150),
	(192, 24, 4, 2, NULL, 150),
	(193, 24, 4, 3, NULL, 150),
	(194, 24, 4, 4, NULL, 150),
	(195, 24, 4, 5, NULL, 150),
	(196, 24, 5, 1, NULL, 150),
	(197, 24, 5, 2, NULL, 150),
	(198, 24, 5, 3, NULL, 150),
	(199, 24, 5, 4, NULL, 150),
	(200, 24, 5, 5, NULL, 150),
	(201, 25, 1, 1, NULL, 250),
	(202, 25, 1, 2, NULL, 250),
	(203, 25, 1, 3, NULL, 250),
	(204, 25, 1, 4, NULL, 250),
	(205, 25, 1, 5, NULL, 250),
	(206, 25, 2, 1, NULL, 250),
	(207, 25, 2, 2, NULL, 250),
	(208, 25, 2, 3, NULL, 250),
	(209, 25, 2, 4, NULL, 250),
	(210, 25, 2, 5, NULL, 250);

-- A despejar estrutura para tabela ab_sports.sizes
CREATE TABLE IF NOT EXISTS `sizes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `size` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.sizes: ~4 rows (aproximadamente)
REPLACE INTO `sizes` (`id`, `size`) VALUES
	(1, 43.00),
	(2, 42.00),
	(3, 41.00),
	(4, 40.00),
	(5, 39.00);

-- A despejar estrutura para tabela ab_sports.subcategories
CREATE TABLE IF NOT EXISTS `subcategories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.subcategories: ~17 rows (aproximadamente)
REPLACE INTO `subcategories` (`id`, `category_id`, `name`, `slug`) VALUES
	(1, 1, 'Jordan 1', 'jordan1'),
	(2, 2, 'Air Force 1', 'af1'),
	(3, 3, 'Air Force High', 'afh'),
	(4, 4, 'Jordan 4', 'jordan4'),
	(5, 5, 'Jordan 11', 'jordan11'),
	(6, 6, 'Jordan Travis', 'jordantravis'),
	(7, 7, 'Jordan 10', 'jordan10'),
	(8, 8, 'Nike Dunk Low', 'dunklow'),
	(9, 9, 'Nike Dunk High', 'dunkhigh'),
	(10, 10, 'Dior B22', 'diorb22'),
	(11, 11, 'Dior B30', 'diorb30'),
	(12, 12, 'Crocs Mcqueen', 'mcqueen'),
	(13, 13, 'Asics', 'asics'),
	(14, 14, 'Lv Trainners', 'trainners'),
	(15, 15, 'Lv Skatters', 'skaters'),
	(16, 16, 'Lv Rally', 'rally'),
	(17, 17, 'Lv Portofino', 'portofino');

-- A despejar estrutura para tabela ab_sports.support
CREATE TABLE IF NOT EXISTS `support` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `mensagem` text NOT NULL,
  `resposta` text DEFAULT NULL,
  `status` enum('aberto','respondido','fechado') DEFAULT 'aberto',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `support_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.support: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.tickets
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Aberto','Respondido','Fechado') DEFAULT 'Aberto',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.tickets: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.ticket_responses
CREATE TABLE IF NOT EXISTS `ticket_responses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `response` text NOT NULL,
  `admin_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `ticket_responses_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ticket_responses_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.ticket_responses: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `apelido` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `data_nascimento` date NOT NULL,
  `nif` varchar(20) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.users: ~6 rows (aproximadamente)
REPLACE INTO `users` (`id`, `nome`, `apelido`, `telefone`, `email`, `password`, `data_nascimento`, `nif`, `foto_perfil`, `is_admin`, `created_at`, `reset_token`, `reset_expires`) VALUES
	(2, 'w', 'w', '111111', 'admin@absports.com', '$2y$10$lI9jj0lzeHTpAzPyL/ZsTegJ3DUwLuJhv2Nw97IHMy4yh5ZkbHTMS', '2000-09-15', NULL, NULL, 1, '2025-04-22 12:19:41', NULL, NULL),
	(6, 'Rodrigo', 'Filipe', '99999999', 'afonso@gmail.comm', '$2y$10$u5ypG07vnp0DFarb13Xtr.ctsk.bGF3bcSWN092jb0NkLSXlPVKnW', '2000-09-15', NULL, NULL, 0, '2025-06-04 14:21:54', NULL, NULL),
	(8, 'Rodrigo', 'Martins', '99999999', 'afonso123@gmail.com', '$2y$10$/DAw468ZkSM3AupWVdOPzOQOIucFQJ442NpTUDpttjJw8dIoFFyNq', '2000-09-15', NULL, NULL, 0, '2025-06-16 20:56:26', NULL, NULL),
	(9, 'Afonso', 'Afonso', '999999999', 'zer03me@gmail.com', '$2y$10$5eYMsNF164AGKFQMD8gICeCdaAnkMrHSOxpOl0M6wxx6kvRjRuOvW', '2000-09-15', NULL, NULL, 0, '2025-06-26 13:21:44', NULL, NULL),
	(10, 'w', 'w', 'w', 'zer03meeeeeeeeee@gmail.com', '$2y$10$xEQgsuP832bqSvmPBK6usOSw.hGLId.VyWQMYOouq2Obg0SmgrR4i', '2000-09-15', NULL, NULL, 0, '2025-06-28 22:43:15', NULL, NULL),
	(11, 'Rodrigo', 'Martins', '934729402', 'rodrigofmartins6@gmail.com', '$2y$10$K3goJpoxHzKOrBe2cmbDr.GdyBVhtCMNFctdwTspcN1IQzOHUAQE6', '2000-09-15', NULL, NULL, 0, '2025-06-29 08:32:38', '7097d4b37795d01d30e0e462d77b3be386cb48590bcbca935d1e59f75080cead', '2025-06-29 12:51:49');

-- A despejar estrutura para tabela ab_sports.visitas
CREATE TABLE IF NOT EXISTS `visitas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text DEFAULT NULL,
  `visited_page` varchar(255) DEFAULT NULL,
  `produto_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `produto_id` (`produto_id`),
  CONSTRAINT `visitas_ibfk_1` FOREIGN KEY (`produto_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.visitas: ~0 rows (aproximadamente)

-- A despejar estrutura para tabela ab_sports.visits
CREATE TABLE IF NOT EXISTS `visits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `visited_page` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `visits_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A despejar dados para tabela ab_sports.visits: ~0 rows (aproximadamente)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
