-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 12-Fev-2026 às 15:04
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `projeto_eventos`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `event_id`, `service_id`, `quantity`, `added_at`) VALUES
(10, 4, 7, NULL, 1, '2026-01-29 02:05:31'),
(11, 4, 9, NULL, 1, '2026-01-29 02:15:13'),
(12, 4, 10, NULL, 1, '2026-01-29 02:16:07'),
(16, 1, 9, NULL, 3, '2026-02-02 14:35:36'),
(18, 5, 9, NULL, 2, '2026-02-09 13:17:02'),
(21, 6, NULL, 2, 5, '2026-02-12 00:39:57');

-- --------------------------------------------------------

--
-- Estrutura da tabela `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` enum('massagem','grupo','plantas','terapia','retiro','outro') NOT NULL DEFAULT 'outro',
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(200) NOT NULL,
  `ticket_price` decimal(10,2) NOT NULL,
  `create_at` datetime DEFAULT current_timestamp(),
  `title_en` varchar(255) DEFAULT NULL,
  `title_es` varchar(255) DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `description_es` text DEFAULT NULL,
  `location_en` varchar(255) DEFAULT NULL,
  `location_es` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `events`
--

INSERT INTO `events` (`id`, `title`, `category`, `description`, `event_date`, `event_time`, `location`, `ticket_price`, `create_at`, `title_en`, `title_es`, `description_en`, `description_es`, `location_en`, `location_es`) VALUES
(7, 'Retiro de Yoga', 'retiro', 'Um dia completo dedicado ao equilíbrio corpo–mente. Inclui práticas de yoga suave, respiração consciente, relaxamento guiado.(todas as quartas)', '2026-03-04', '10:00:00', 'Lisboa (local a confirmar)', 90.00, '2025-12-17 10:32:10', 'Yoga Retreat', 'Retiro de Yoga', 'A full day dedicated to body–mind balance. Includes gentle yoga, conscious breathing, guided relaxation and integration moments.', 'Un día completo dedicado al equilibrio cuerpo–mente. Incluye yoga suave, respiración consciente, relajación guiada y momentos de integración.', 'Lisbon (location to be confirmed)', 'Lisboa (lugar por confirmar)'),
(8, 'Master Classe Auto', 'grupo', 'Master classe focada em técnicas de auto-cuidado e consciência corporal, com exercícios simples de relaxamento e bem-estar.', '2026-04-02', '18:30:00', 'Lisboa (local a confirmar)', 25.00, '2025-12-17 10:32:10', 'Self-Massage Masterclass', 'Masterclass Auto-masaje', 'A practical session focused on self-care techniques and body awareness, with simple exercises for relaxation and well-being.', 'Sesión práctica centrada en técnicas de autocuidado y conciencia corporal, con ejercicios simples de relajación y bienestar.', 'Lisbon (location to be confirmed)', 'Lisboa (lugar por confirmar)'),
(9, 'Massagem Master Classe a 2', 'grupo', 'Sessão prática em dupla para aprender técnicas básicas de massagem relaxante, ideal para casais ou amigos.', '2026-04-04', '16:00:00', 'Lisboa (local a confirmar)', 40.00, '2025-12-17 10:32:10', 'Couples Massage Masterclass', 'Masterclass de masaje en pareja', 'A hands-on duo session to learn basic relaxing massage techniques — ideal for couples or friends.', 'Sesión práctica en pareja para aprender técnicas básicas de masaje relajante — ideal para parejas o amigos.', 'Lisbon (location to be confirmed)', 'Lisboa (lugar por confirmar)'),
(10, 'Formação Introdução Massagem', 'massagem', 'Formação introdutória com componente teórica e prática sobre fundamentos da massagem, postura, pressão, segurança e sequência base.', '2026-04-05', '14:00:00', 'Lisboa (ultimos sabados do Mês) ', 65.00, '2025-12-17 10:32:10', 'Massage Introduction Training', 'Formación: Introducción al masaje', 'Introductory training with theory and practice on massage fundamentals, posture, pressure, safety, and a basic sequence.', 'Formación introductoria con teoría y práctica sobre fundamentos del masaje, postura, presión, seguridad y una secuencia base.', 'Lisbon (location to be confirmed)', 'Lisboa (lugar por confirmar)'),
(11, 'Introdução à Massagem - Sessão 1 (Fundamentos)', '', 'Sessão de introdução com bases teóricas e práticas. Ideal para iniciantes.', '2026-05-15', '18:30:00', 'Lisboa', 25.00, '2026-02-09 21:50:58', 'Massage Introduction - Session 1 (Basics)', 'Introducción al masaje - Sesión 1 (Bases)', 'Intro session with theory + practice. Great for beginners.', 'Sesión de introducción con teoría y práctica. Ideal para principiantes.', 'Lisbon', 'Lisboa'),
(12, 'Introdução à Massagem - Sessão 2 (Técnicas)', '', 'Continuação: técnicas essenciais e exercícios guiados em pares.', '2026-06-10', '18:30:00', 'Lisboa', 25.00, '2026-02-09 21:50:58', 'Massage Introduction - Session 2 (Techniques)', 'Introducción al masaje - Sesión 2 (Técnicas)', 'Continuation: essential techniques and guided partner practice.', 'Continuación: técnicas esenciales y práctica guiada en parejas.', 'Lisbon', 'Lisboa'),
(13, 'Introdução à Massagem - Sessão 3 (Rotina completa)', '', 'Aplicação prática: construir uma rotina completa de relaxamento.', '2026-07-20', '18:30:00', 'Lisboa', 25.00, '2026-02-09 21:50:58', 'Massage Introduction - Session 3 (Full routine)', 'Introducción al masaje - Sesión 3 (Rutina completa)', 'Hands-on: build a full relaxation routine.', 'Práctica: construir una rutina completa de relajación.', 'Lisbon', 'Lisboa'),
(14, 'Auto Massagem - Sessão 1 (Pescoço e Ombros)', '', 'Aprende técnicas simples para aliviar tensão no pescoço e ombros.', '2026-05-22', '19:00:00', 'Lisboa', 15.00, '2026-02-09 21:50:58', 'Self-Massage - Session 1 (Neck & Shoulders)', 'Auto-masaje - Sesión 1 (Cuello y hombros)', 'Simple techniques to relieve neck & shoulder tension.', 'Técnicas simples para aliviar tensión en cuello y hombros.', 'Lisbon', 'Lisboa'),
(15, 'Auto Massagem - Sessão 2 (Pernas e pés)', '', 'Rotinas práticas para melhorar circulação e relaxamento das pernas.', '2026-06-19', '19:00:00', 'Lisboa', 15.00, '2026-02-09 21:50:58', 'Self-Massage - Session 2 (Legs & feet)', 'Auto-masaje - Sesión 2 (Piernas y pies)', 'Practical routines for circulation and leg relaxation.', 'Rutinas prácticas para mejorar circulación y relajación de piernas.', 'Lisbon', 'Lisboa'),
(16, 'Auto Massagem - Sessão 3 (Costas e lombar)', '', 'Técnicas seguras para aliviar rigidez nas costas e zona lombar.', '2026-08-07', '19:00:00', 'Lisboa', 15.00, '2026-02-09 21:50:58', 'Self-Massage - Session 3 (Back & lower back)', 'Auto-masaje - Sesión 3 (Espalda y zona lumbar)', 'Safe techniques for back and lower-back stiffness.', 'Técnicas seguras para aliviar rigidez en espalda y zona lumbar.', 'Lisbon', 'Lisboa'),
(17, 'Masterclass a 2 - Sessão 1 (Relaxamento)', '', 'Sessão prática para aprender técnicas de relaxamento em dupla.', '2026-05-30', '18:00:00', 'Lisboa', 30.00, '2026-02-09 21:50:58', 'Partner Masterclass - Session 1 (Relaxation)', 'Masterclass en pareja - Sesión 1 (Relajación)', 'Hands-on session to learn partner relaxation techniques.', 'Sesión práctica para aprender técnicas de relajación en pareja.', 'Lisbon', 'Lisboa'),
(18, 'Masterclass a 2 - Sessão 2 (Alongamentos)', '', 'Técnicas de alongamento assistido e mobilidade em dupla.', '2026-06-27', '18:00:00', 'Lisboa', 30.00, '2026-02-09 21:50:58', 'Partner Masterclass - Session 2 (Stretching)', 'Masterclass en pareja - Sesión 2 (Estiramientos)', 'Assisted stretching and mobility in pairs.', 'Estiramientos asistidos y movilidad en pareja.', 'Lisbon', 'Lisboa'),
(19, 'Masterclass a 2 - Sessão 3 (Sequência completa)', '', 'Construção de uma sequência completa com toque consciente e postura.', '2026-08-14', '18:00:00', 'Lisboa', 30.00, '2026-02-09 21:50:58', 'Partner Masterclass - Session 3 (Full sequence)', 'Masterclass en pareja - Sesión 3 (Secuencia completa)', 'Build a full sequence with mindful touch and posture.', 'Construcción de una secuencia completa con toque consciente y postura.', 'Lisbon', 'Lisboa'),
(20, 'Retiro de Yoga - Dia 1 (Chegada e prática)', '', 'Dia 1: receção, prática suave e introdução ao programa.', '2026-05-18', '10:00:00', 'Sintra', 90.00, '2026-02-09 21:50:58', 'Yoga Retreat - Day 1 (Arrival & practice)', 'Retiro de yoga - Día 1 (Llegada y práctica)', 'Day 1: welcome, gentle practice and program introduction.', 'Día 1: recepción, práctica suave e introducción al programa.', 'Sintra', 'Sintra'),
(21, 'Retiro de Yoga - Dia 2 (Respiração e movimento)', '', 'Dia 2: foco em respiração, mobilidade e relaxamento profundo.', '2026-07-12', '10:00:00', 'Sintra', 90.00, '2026-02-09 21:50:58', 'Yoga Retreat - Day 2 (Breath & movement)', 'Retiro de yoga - Día 2 (Respiración y movimiento)', 'Day 2: breathwork, mobility and deep relaxation.', 'Día 2: respiración, movilidad y relajación profunda.', 'Sintra', 'Sintra'),
(22, 'Retiro de Yoga - Dia 3 (Fecho e integração)', '', 'Dia 3: prática final, integração e encerramento do retiro.', '2026-08-05', '10:00:00', 'Sintra', 90.00, '2026-02-09 21:50:58', 'Yoga Retreat - Day 3 (Closing & integration)', 'Retiro de yoga - Día 3 (Cierre e integración)', 'Day 3: final practice, integration and closing.', 'Día 3: práctica final, integración y cierre.', 'Sintra', 'Sintra');

-- --------------------------------------------------------

--
-- Estrutura da tabela `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(40) NOT NULL,
  `title` varchar(140) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 1, 'payment_pending', 'Novo pagamento pendente', 'O utilizador Christina criou um pedido (mbway) no valor de 840,00€.', 'admin/payments.php', 0, '2026-02-02 12:34:18'),
(2, 1, 'payment_pending', 'Novo pagamento pendente', 'O utilizador Christina criou um pedido (paypal) no valor de 40,00€.', 'admin/payments.php', 0, '2026-02-02 12:42:23'),
(3, 1, 'payment_pending', 'Novo pagamento pendente', 'O utilizador Christina criou um pedido (transferencia) no valor de 40,00€.', 'admin/payments.php', 0, '2026-02-02 12:42:51'),
(4, 1, 'payment_pending', 'Novo pagamento pendente', 'O utilizador Christina criou um pedido (paypal) no valor de 40,00€.', 'admin/payments.php', 1, '2026-02-02 12:45:38');

-- --------------------------------------------------------

--
-- Estrutura da tabela `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `purchase_id` int(11) DEFAULT NULL,
  `event_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `method` varchar(50) NOT NULL,
  `reference` varchar(120) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `purchase_id`, `event_id`, `amount`, `method`, `reference`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 0, 840.00, 'mbway', NULL, 'pending', '2026-02-02 12:34:17', NULL),
(2, 1, NULL, 0, 40.00, 'paypal', NULL, 'pending', '2026-02-02 12:42:23', NULL),
(3, 1, NULL, 0, 40.00, 'transferencia', NULL, 'pending', '2026-02-02 12:42:51', NULL),
(4, 1, NULL, 0, 40.00, 'paypal', NULL, 'pending', '2026-02-02 12:45:38', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','cancelled') DEFAULT 'paid',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `purchases`
--

INSERT INTO `purchases` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(1, 2, 25.00, 'paid', '2025-12-17 11:27:44'),
(2, 2, 130.00, 'paid', '2026-01-28 12:16:23'),
(3, 2, 90.00, 'paid', '2026-01-28 12:16:57');

-- --------------------------------------------------------

--
-- Estrutura da tabela `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `event_id`, `service_id`, `quantity`, `unit_price`) VALUES
(1, 1, 8, NULL, 1, 25.00),
(2, 2, 7, NULL, 1, 90.00),
(3, 2, 9, NULL, 1, 40.00),
(4, 3, 7, NULL, 1, 90.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `price`, `is_active`) VALUES
(1, 'Massagem 60 minutos', 'Ideal para relaxamento e alívio de tensões localizadas.', 60.00, 1),
(2, 'Massagem 90 minutos', 'Sessão completa para um relaxamento profundo e duradouro.', 85.00, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp(),
  `phone` varchar(30) DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id`, `NAME`, `email`, `password_hash`, `role`, `created_at`, `phone`, `bio`) VALUES
(1, 'Christina', 'pausa.massagens@gmail.com', '$2y$10$ziWNV89ecbXV8El9.K2KiOMQvS1GQvJVFBXhAnzxx4UNvA6GFG.n6', 'admin', '2025-12-05 13:27:46', NULL, NULL),
(2, 'Arnette', 'arnettelamar21@gmail.com', '$2y$10$uZPGJK51qrjjSWYnNyLZSOj5Z5UgHsQKFcIamRXd95cPM6UVbvsTe', 'user', '2025-12-05 14:23:34', NULL, NULL),
(3, 'joana', 'joana@gmail.com', '$2y$10$HSRbV9WXXY4ljEcJgTETmeyC.Mhkc5vkrMymInehcxx1A1fr/DtX6', 'user', '2026-01-28 12:40:31', NULL, NULL),
(4, 'luis1', 'luis@gmail.com', '$2y$10$KtRXU/tOiM/BsuzcaP.Yu.ep7RSo2Zpyt84huiKLvYtV8vogIpP2K', 'user', '2026-01-28 12:47:52', NULL, NULL),
(5, 'maria', 'maria@gmail.com', '$2y$10$slBgYdhL//r9.kjZUpfmSusWIKHQ8jzlosIAlULkEgDoFujoteB42', 'user', '2026-02-09 12:17:42', '87362737273', 'experiência'),
(6, 'joana', 'matiasoeiro@hotmail.com', '$2y$10$FyAFCNAkhmDAA01luYakb.9uAxbVWvYI.mYBguTof7rBLS7S/4NEy', 'user', '2026-02-11 22:21:24', NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Índices para tabela `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Índices para tabela `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_event_id` (`event_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_purchase_id` (`purchase_id`);

--
-- Índices para tabela `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices para tabela `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `fk_purchase_items_service` (`service_id`);

--
-- Índices para tabela `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Limitadores para a tabela `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Limitadores para a tabela `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `fk_purchase_items_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`),
  ADD CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
