-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2026 at 12:06 PM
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
-- Database: `pfa`
--

-- --------------------------------------------------------

--
-- Table structure for table `coaches`
--

CREATE TABLE `coaches` (
  `id_coach` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nationalite` varchar(50) DEFAULT NULL,
  `experience_ans` int(11) DEFAULT NULL,
  `equipe_actuelle` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coaches`
--

INSERT INTO `coaches` (`id_coach`, `nom`, `nationalite`, `experience_ans`, `equipe_actuelle`, `photo`) VALUES
(1, 'Sabri Lamouchi', 'Française & Tunisienne', 14, 1, 'lamouchi.png'),
(2, 'Carlo Ancelotti', 'Italienne', 34, 2, 'ancelotti.png'),
(3, 'Julian Nagelsmann', 'Allemande', 18, 3, 'nagelsmann.png'),
(4, 'Didier Deschamps', 'Française', 23, 4, 'deschamps.png'),
(5, 'Luis de la Fuente', 'Espagnole', 29, 5, 'delafuente.png');

-- --------------------------------------------------------

--
-- Table structure for table `joueurs`
--

CREATE TABLE `joueurs` (
  `id_joueur` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT 'default_player.png',
  `poste` enum('Gardien','Défenseur','Milieu','Attaquant') NOT NULL,
  `note_attaque` int(11) DEFAULT NULL,
  `note_defense` int(11) DEFAULT NULL,
  `note_equilibre` int(11) DEFAULT NULL,
  `note_globale` int(11) GENERATED ALWAYS AS ((`note_attaque` + `note_defense` + `note_equilibre`) / 3) VIRTUAL,
  `id_nation` int(11) DEFAULT NULL,
  `est_titulaire` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `joueurs`
--

INSERT INTO `joueurs` (`id_joueur`, `nom`, `photo`, `poste`, `note_attaque`, `note_defense`, `note_equilibre`, `id_nation`, `est_titulaire`) VALUES
(1, 'Aymen Dahmen', 'dahmen.png', 'Gardien', 40, 75, 90, 1, 1),
(2, 'Montassar Talbi', 'talbi.png', 'Défenseur', 45, 88, 80, 1, 0),
(3, 'Dylan Bronn', 'bronn.png', 'Défenseur', 50, 89, 83, 1, 1),
(4, 'Nader Ghandri', 'ghandri.png', 'Défenseur', 48, 88, 82, 1, 1),
(5, 'Ali Abdi', 'abdi.png', 'Défenseur', 75, 88, 85, 1, 1),
(6, 'Hannibal Mejbri', 'mejbri.png', 'Milieu', 85, 75, 78, 1, 0),
(7, 'Mortadha Ben Ouanes', 'mortadha.png', 'Milieu', 83, 73, 79, 1, 0),
(8, 'Elyes Saad', 'saad.png', 'Milieu', 85, 82, 80, 1, 1),
(9, 'Elyes Skhiri', 'skhiri.png', 'Milieu', 86, 83, 79, 1, 1),
(10, 'Ismael Gharbi', 'gharbi.png', 'Milieu', 85, 80, 78, 1, 1),
(11, 'Sebastien Tounekti', 'tounekti.png', 'Attaquant', 89, 75, 85, 1, 1),
(12, 'Sabri Ben Hassen', 'sabri.png', 'Gardien', 40, 73, 88, 1, 0),
(13, 'Moutaz Neffati', 'neffati.png', 'Défenseur', 52, 80, 79, 1, 0),
(14, 'Mohamed Ben Hmida', 'benhmida.png', 'Défenseur', 68, 82, 80, 1, 1),
(15, 'Ferjani Sassi', 'ferjani.png', 'Milieu', 85, 79, 78, 1, 1),
(16, 'Mohamed Ben Romdhane', 'benromdhane.png', 'Milieu', 80, 78, 79, 1, 0),
(17, 'Houssem Tka', 'tka.png', 'Milieu', 80, 82, 79, 1, 1),
(18, 'Elyes Achouri', 'achouri.png', 'Attaquant', 86, 75, 79, 1, 0),
(19, 'Ederson', 'ederson.png', 'Gardien', 65, 78, 92, 2, 1),
(20, 'Marquinhos', 'marquinhos.png', 'Défenseur', 65, 93, 95, 2, 1),
(21, 'Eder Militao', 'militao.png', 'Défenseur', 78, 96, 95, 2, 1),
(22, 'Douglas Santos', 'santos.png', 'Défenseur', 63, 90, 89, 2, 1),
(23, 'Ibanez', 'ibanez.png', 'Défenseur', 62, 89, 90, 2, 0),
(24, 'Matheus Cunha', 'cunha.png', 'Milieu', 88, 85, 90, 2, 1),
(25, 'Casemiro', 'casemiro.png', 'Milieu', 85, 93, 91, 2, 1),
(26, 'Danilo', 'danilo.png', 'Milieu', 89, 85, 87, 2, 1),
(27, 'Vinicius Junior', 'vini.png', 'Attaquant', 97, 85, 95, 2, 1),
(28, 'Joao Pedro', 'pedro.png', 'Attaquant', 95, 83, 89, 2, 0),
(29, 'Endrick', 'endrick.png', 'Attaquant', 93, 82, 88, 2, 0),
(30, 'Bento', 'bento.png', 'Gardien', 63, 75, 90, 2, 1),
(31, 'Leo Pereira', 'pereira.png', 'Défenseur', 63, 90, 89, 2, 0),
(32, 'Beraldo Lucas', 'beraldo.png', 'Défenseur', 90, 75, 87, 2, 1),
(33, 'Fabinho', 'fabinho.png', 'Milieu', 95, 89, 90, 2, 1),
(34, 'Carlos Augusto', 'augusto.png', 'Milieu', 85, 87, 80, 2, 0),
(35, 'Andrey Santos', 'andreysantos.png', 'Milieu', 84, 86, 89, 2, 0),
(36, 'Rodrygo', 'rodrygo.png', 'Attaquant', 95, 85, 90, 2, 1),
(37, 'Baumann Oliver', 'baumann.png', 'Gardien', 65, 78, 90, 3, 1),
(38, 'Joshua Kimmich', 'kimmich.png', 'Défenseur', 78, 92, 89, 3, 1),
(39, 'Antonio Rudiger', 'rudiger.png', 'Défenseur', 80, 97, 95, 3, 1),
(40, 'Jonathan Tah', 'tah.png', 'Défenseur', 78, 93, 92, 3, 1),
(41, 'Nico Schlotterbeck', 'schlotterbeck.png', 'Défenseur', 80, 93, 90, 3, 1),
(42, 'Pascal Gross', 'gross.png', 'Milieu', 87, 88, 90, 3, 1),
(43, 'Angelo Stiller', 'stiller.png', 'Milieu', 85, 87, 88, 3, 0),
(44, 'Kai Havertz', 'havertz.png', 'Milieu', 90, 93, 94, 3, 1),
(45, 'Serge Gnabry', 'gnabry.png', 'Milieu', 93, 87, 85, 3, 1),
(46, 'Florian Wirtz', 'wirtz.png', 'Milieu', 92, 90, 92, 3, 1),
(47, 'Leroy Sane', 'sane.png', 'Attaquant', 95, 87, 90, 3, 1),
(48, 'Alexander Nubel', 'nubel.png', 'Gardien', 60, 75, 83, 3, 1),
(49, 'Thiaw Malick', 'thiaw.png', 'Défenseur', 75, 87, 85, 3, 0),
(50, 'Anton Waldemar', 'waldemar.png', 'Défenseur', 74, 85, 86, 3, 0),
(51, 'Leon Goretzka', 'goretzka.png', 'Milieu', 83, 89, 85, 3, 0),
(52, 'Pavlovic Aleksandar', 'pavlovic.png', 'Milieu', 85, 87, 83, 3, 0),
(53, 'Andrich Robert', 'andrich.png', 'Milieu', 84, 83, 86, 3, 0),
(54, 'Karim Adeyemi', 'adeyemi.png', 'Attaquant', 80, 90, 87, 3, 1),
(55, 'Mike Maignan', 'maignan.png', 'Gardien', 65, 75, 89, 4, 1),
(56, 'Theo Hernandez', 'hernandez.png', 'Défenseur', 87, 93, 90, 4, 1),
(57, 'Jules Kounde', 'kounde.png', 'Défenseur', 90, 89, 90, 4, 1),
(58, 'William Saliba', 'saliba.png', 'Défenseur', 83, 95, 96, 4, 1),
(59, 'Dayot Upamecano', 'upamecano.png', 'Défenseur', 84, 92, 95, 4, 1),
(60, 'Eduardo Camavinga', 'camavinga.png', 'Milieu', 92, 95, 90, 4, 1),
(61, 'Michael Olise', 'olise.png', 'Milieu', 95, 87, 91, 4, 1),
(62, 'Aurelien Tchouameni', 'tchouameni.png', 'Milieu', 92, 95, 94, 4, 1),
(63, 'Warren Zaire-Emery', 'zaire.png', 'Milieu', 90, 87, 85, 4, 0),
(64, 'Adrien Rabiot', 'rabiot.png', 'Milieu', 89, 92, 95, 4, 1),
(65, 'Kylian Mbappe', 'mbappe.png', 'Attaquant', 97, 87, 95, 4, 1),
(66, 'Lucas Chevalier', 'chevalier.png', 'Gardien', 64, 73, 82, 4, 1),
(67, 'Gusto Malo', 'gusto.png', 'Défenseur', 78, 90, 87, 4, 0),
(68, 'Ibrahima Konate', 'konate.png', 'Défenseur', 77, 85, 87, 4, 0),
(69, 'Rayan Cherki', 'cherki.png', 'Milieu', 93, 78, 85, 4, 0),
(70, 'N\'Golo Kante', 'kante.png', 'Milieu', 85, 90, 87, 4, 0),
(71, 'Marcus Thuram', 'thuram.png', 'Milieu', 83, 87, 85, 4, 0),
(72, 'Ousmane Dembele', 'dembele.png', 'Attaquant', 95, 85, 90, 4, 1),
(73, 'David Raya', 'raya.png', 'Gardien', 70, 73, 89, 5, 0),
(74, 'Dean Heuijsen', 'huijsen.png', 'Défenseur', 80, 95, 93, 5, 1),
(75, 'Pau Cubarsi', 'cubarsi.png', 'Défenseur', 82, 95, 92, 5, 1),
(76, 'Marcos Llorente', 'llorente.png', 'Défenseur', 85, 90, 90, 5, 1),
(77, 'Marc Cucurella', 'cucurella.png', 'Défenseur', 90, 92, 91, 5, 1),
(78, 'Fermin Lopez', 'fermin.png', 'Milieu', 87, 92, 90, 5, 1),
(79, 'Dani Olmo', 'olmo.png', 'Milieu', 85, 93, 90, 5, 0),
(80, 'Pedri', 'pedri.png', 'Milieu', 90, 96, 87, 5, 1),
(81, 'Rodri', 'rodri.png', 'Milieu', 95, 90, 93, 5, 1),
(82, 'Fabian Ruiz', 'fabian.png', 'Milieu', 87, 90, 92, 5, 1),
(83, 'Lamine Yamal', 'yamal.png', 'Attaquant', 80, 96, 89, 5, 1),
(84, 'Simon Unai', 'simon.png', 'Gardien', 69, 70, 83, 5, 0),
(85, 'Robin Le Normand', 'normand.png', 'Défenseur', 75, 90, 92, 5, 0),
(86, 'Aymeric Laporte', 'laporte.png', 'Défenseur', 73, 89, 90, 5, 0),
(87, 'Martin Zubimendi', 'zubimendi.png', 'Milieu', 80, 90, 85, 5, 0),
(95, 'Barrios Pablo', 'barrios.png', 'Milieu', 83, 80, 81, 5, 0),
(96, 'Mikel Merino', 'merino.png', 'Milieu', 85, 83, 82, 5, 1),
(97, 'Ferran Torres', 'ferran.png', 'Attaquant', 89, 78, 83, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `login_time`, `ip_address`) VALUES
(1, 3, '2026-05-21 18:10:33', '::1'),
(2, 3, '2026-05-21 18:28:03', '::1'),
(3, 4, '2026-05-21 19:09:24', '::1'),
(4, 3, '2026-05-21 19:11:33', '::1'),
(5, 4, '2026-05-21 19:26:30', '::1'),
(6, 4, '2026-05-21 20:00:37', '::1'),
(7, 6, '2026-05-21 20:02:21', '::1'),
(8, 6, '2026-05-21 20:03:02', '::1'),
(9, 4, '2026-05-21 20:05:00', '::1'),
(10, 3, '2026-05-21 20:42:20', '::1'),
(11, 5, '2026-05-21 20:43:34', '::1'),
(12, 4, '2026-05-21 20:44:36', '::1'),
(13, 6, '2026-05-21 21:18:23', '::1'),
(14, 3, '2026-05-21 21:19:10', '::1'),
(15, 3, '2026-05-21 21:21:59', '::1'),
(17, 9, '2026-05-21 21:42:04', '::1'),
(18, 4, '2026-05-21 21:58:22', '::1'),
(19, 9, '2026-05-21 22:00:37', '::1'),
(20, 9, '2026-05-21 22:35:17', '::1'),
(21, 9, '2026-05-22 01:20:14', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `matches`
--

CREATE TABLE `matches` (
  `id` int(11) NOT NULL,
  `player1` int(11) NOT NULL,
  `player2` int(11) NOT NULL,
  `score_p1` int(11) DEFAULT 0,
  `score_p2` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `attendance` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `matches`
--

INSERT INTO `matches` (`id`, `player1`, `player2`, `score_p1`, `score_p2`, `created_at`, `attendance`) VALUES
(7, 5, 3, 4, 2, '2026-05-21 20:43:43', 67771),
(8, 5, 3, 2, 1, '2026-05-21 20:43:53', 40847),
(11, 9, 5, 0, 2, '2026-05-21 21:39:30', 43133),
(12, 9, 5, 2, 4, '2026-05-21 21:39:38', 68549),
(13, 9, 5, 4, 2, '2026-05-21 21:39:50', 66739),
(14, 9, 5, 3, 5, '2026-05-21 21:42:51', 47499),
(15, 9, 5, 3, 3, '2026-05-21 21:43:49', 58068),
(16, 9, 5, 4, 0, '2026-05-21 21:44:17', 45031),
(17, 9, 5, 3, 3, '2026-05-21 21:44:45', 49813),
(18, 9, 5, 3, 3, '2026-05-21 21:45:05', 59484),
(19, 9, 5, 1, 1, '2026-05-21 21:45:11', 79898),
(20, 9, 5, 3, 3, '2026-05-21 21:45:16', 71783),
(21, 9, 5, 0, 0, '2026-05-21 21:45:20', 66773),
(22, 9, 5, 2, 4, '2026-05-21 21:45:25', 42092),
(23, 9, 3, 0, 0, '2026-05-21 22:01:05', 48786),
(24, 9, 3, 4, 1, '2026-05-21 22:01:22', 84055);

-- --------------------------------------------------------

--
-- Table structure for table `nations`
--

CREATE TABLE `nations` (
  `id_nation` int(11) NOT NULL,
  `nom_nation` varchar(50) NOT NULL,
  `continent` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nations`
--

INSERT INTO `nations` (`id_nation`, `nom_nation`, `continent`) VALUES
(1, 'Tunisie', 'Afrique'),
(2, 'Brésil', 'Amérique du Sud'),
(3, 'Allemagne', 'Europe'),
(4, 'France', 'Europe'),
(5, 'Espagne', 'Europe');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `referees`
--

CREATE TABLE `referees` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `nationality` varchar(10) NOT NULL,
  `experience_level` int(11) DEFAULT 80,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `referees`
--

INSERT INTO `referees` (`id`, `full_name`, `nationality`, `experience_level`, `created_at`) VALUES
(1, 'AL JASSIM Abdulrahman', 'QAT', 80, '2026-05-04 15:11:17'),
(2, 'ABEIGNE Amos', 'GAB', 80, '2026-05-04 15:11:17'),
(3, 'LAKRINDIS George', 'AUS', 80, '2026-05-04 15:11:17'),
(4, 'AL-MARRI Khamis', 'QAT', 80, '2026-05-04 15:11:17'),
(5, 'AL TURAIS Khalid', 'KSA', 80, '2026-05-04 15:11:17'),
(6, 'ABOUELREGAL Mahmoud', 'EGY', 80, '2026-05-04 15:11:17'),
(7, 'LINDSAY James', 'AUS', 80, '2026-05-04 15:11:17'),
(8, 'ALSHEHRI Abdullah', 'KSA', 80, '2026-05-04 15:11:17'),
(9, 'ARAKI Yusuke', 'JPN', 80, '2026-05-04 15:11:17'),
(10, 'AKARKAD Mostafa', 'MAR', 80, '2026-05-04 15:11:17'),
(11, 'LISTKIEWICZ Tomasz', 'POL', 80, '2026-05-04 15:11:17'),
(12, 'ASHOUR Mahmoud', 'EGY', 80, '2026-05-04 15:11:17'),
(13, 'ARTAN Omar Abdulkadir', 'SOM', 80, '2026-05-04 15:11:17'),
(14, 'AL ABAKRY Mohammed', 'KSA', 80, '2026-05-04 15:11:17'),
(15, 'LOPEZ Walter', 'HON', 80, '2026-05-04 15:11:17'),
(16, 'BEBEK Ivan', 'CRO', 80, '2026-05-04 15:11:17'),
(17, 'ATCHO Pierre', 'GAB', 80, '2026-05-04 15:11:17'),
(18, 'AL HAMMADI Mohamed', 'UAE', 80, '2026-05-04 15:11:17'),
(19, 'MAIA Luciano', 'POR', 80, '2026-05-04 15:11:17'),
(20, 'BRISARD Jerome', 'FRA', 80, '2026-05-04 15:11:17'),
(21, 'BARTON Ivan', 'SLV', 80, '2026-05-04 15:11:17'),
(22, 'AL KALAF Mohammad', 'JOR', 80, '2026-05-04 15:11:17'),
(23, 'MAINWARING James', 'ENG', 80, '2026-05-04 15:11:17'),
(24, 'DANKERT Bastian', 'GER', 80, '2026-05-04 15:11:17'),
(28, 'Adem Ben Romdhaneeee', 'TUN', 25, '2026-05-21 20:29:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `score` int(11) DEFAULT 0,
  `role` enum('user','admin','super_admin') NOT NULL DEFAULT 'user',
  `id_nation_preferee` int(11) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `password`, `score`, `role`, `id_nation_preferee`, `photo`) VALUES
(3, 'adem', 'adem@gmail.com', '$2y$10$2kSDYa75w176g8kZmzUni.REnlIUocBeuCOwuqaozhggAOl12cHzG', 120, 'user', 1, 'user_3_1779388066.jpg'),
(4, 'adem_ben_romdhane', 'adembr2005@gmail.com', '$2y$10$bLWIIAPEyzIQalW8Xp609eF2TINLv0dmODWv8Ae2OBfmeu4D9sc0e', 0, 'super_admin', NULL, NULL),
(5, 'ilyes', 'ilyes@gmail.com', '$2y$10$hPlCdQvoKa8silgj/cuDx.1lr4kvRr9TzbujPH1wR/48Uvkyubrli', 0, 'user', 4, NULL),
(6, 'admin', 'admin@tactix.com', '$2y$10$7KC7FowOh6yZ/2esmPsWdufVUHDmCIYzaknc0G3FDLIrFwGXHztbC', 0, 'admin', NULL, NULL),
(9, 'adem 123', 'adem451@gmail.com', '$2y$10$xzbpCPqHv6pwL/xOlUfoTOq9w22.f96UO1PH0YS7tmjL8DxAV40g2', 120, 'user', 5, './uploads/avatars/user_9_1779399627.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_team`
--

CREATE TABLE `user_team` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL,
  `is_substitute` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `coaches`
--
ALTER TABLE `coaches`
  ADD PRIMARY KEY (`id_coach`),
  ADD KEY `fk_coach_nation` (`equipe_actuelle`);

--
-- Indexes for table `joueurs`
--
ALTER TABLE `joueurs`
  ADD PRIMARY KEY (`id_joueur`),
  ADD KEY `id_nation` (`id_nation`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matches_ibfk_1` (`player1`),
  ADD KEY `matches_ibfk_2` (`player2`);

--
-- Indexes for table `nations`
--
ALTER TABLE `nations`
  ADD PRIMARY KEY (`id_nation`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `referees`
--
ALTER TABLE `referees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_team`
--
ALTER TABLE `user_team`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `player_id` (`player_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `coaches`
--
ALTER TABLE `coaches`
  MODIFY `id_coach` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `joueurs`
--
ALTER TABLE `joueurs`
  MODIFY `id_joueur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `matches`
--
ALTER TABLE `matches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `nations`
--
ALTER TABLE `nations`
  MODIFY `id_nation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `referees`
--
ALTER TABLE `referees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_team`
--
ALTER TABLE `user_team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `coaches`
--
ALTER TABLE `coaches`
  ADD CONSTRAINT `fk_coach_nation` FOREIGN KEY (`equipe_actuelle`) REFERENCES `nations` (`id_nation`) ON DELETE SET NULL;

--
-- Constraints for table `joueurs`
--
ALTER TABLE `joueurs`
  ADD CONSTRAINT `joueurs_ibfk_1` FOREIGN KEY (`id_nation`) REFERENCES `nations` (`id_nation`) ON DELETE CASCADE;

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `matches`
--
ALTER TABLE `matches`
  ADD CONSTRAINT `matches_ibfk_1` FOREIGN KEY (`player1`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `matches_ibfk_2` FOREIGN KEY (`player2`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_team`
--
ALTER TABLE `user_team`
  ADD CONSTRAINT `user_team_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_team_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `joueurs` (`id_joueur`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
