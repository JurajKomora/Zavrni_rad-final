-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2026 at 10:18 PM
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
-- Database: `futsal_kup2`
--

-- --------------------------------------------------------

--
-- Table structure for table `gol`
--

CREATE TABLE `gol` (
  `id` int(11) NOT NULL,
  `igrac_id` int(11) NOT NULL,
  `utakmica_id` int(11) NOT NULL,
  `minuta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gol`
--

INSERT INTO `gol` (`id`, `igrac_id`, `utakmica_id`, `minuta`) VALUES
(1, 1, 1, 12),
(2, 1, 1, 34),
(3, 2, 1, 45),
(4, 6, 1, 67),
(5, 11, 2, 8),
(6, 14, 2, 22),
(7, 16, 2, 41),
(8, 19, 2, 55),
(9, 26, 3, 3),
(10, 27, 3, 15),
(11, 28, 3, 28),
(12, 30, 3, 52),
(13, 46, 4, 18),
(14, 56, 4, 24),
(15, 57, 4, 36),
(16, 58, 4, 58),
(17, 66, 5, 7),
(18, 68, 5, 33),
(19, 77, 5, 62),
(20, 86, 6, 5),
(21, 87, 6, 14),
(22, 88, 6, 26),
(23, 89, 6, 38),
(24, 90, 6, 49),
(25, 97, 6, 42),
(26, 98, 6, 54),
(33, 137, 8, 44),
(34, 139, 8, 65),
(35, 146, 9, 9),
(36, 147, 9, 17),
(37, 148, 9, 30),
(38, 149, 9, 52),
(39, 157, 9, 38),
(44, 186, 11, 6),
(45, 187, 11, 27),
(46, 188, 11, 45),
(47, 206, 12, 42),
(48, 216, 12, 13),
(49, 217, 12, 25),
(50, 218, 12, 39),
(51, 220, 12, 51),
(52, 226, 13, 8),
(53, 227, 13, 44),
(54, 237, 13, 61),
(61, 266, 15, 4),
(62, 267, 15, 18),
(63, 268, 15, 29),
(64, 269, 15, 41),
(65, 270, 15, 60),
(66, 277, 15, 37),
(67, 279, 15, 50),
(68, 286, 16, 12),
(69, 287, 16, 23),
(70, 288, 16, 35),
(71, 289, 16, 47),
(72, 1, 17, 16),
(73, 2, 17, 42),
(74, 11, 17, 58),
(81, 66, 19, 5),
(82, 67, 19, 19),
(83, 68, 19, 34),
(84, 70, 19, 48),
(85, 86, 19, 22),
(86, 88, 19, 51),
(87, 108, 20, 62),
(92, 186, 22, 7),
(93, 187, 22, 26),
(94, 188, 22, 39),
(95, 216, 22, 53),
(100, 266, 24, 3),
(101, 267, 24, 20),
(102, 268, 24, 36),
(103, 269, 24, 49),
(104, 286, 24, 61),
(105, 1, 25, 13),
(106, 2, 25, 27),
(107, 3, 25, 52),
(108, 38, 25, 19),
(109, 40, 25, 45),
(114, 148, 27, 36),
(115, 186, 27, 12),
(116, 187, 27, 29),
(117, 189, 27, 54),
(118, 226, 28, 5),
(119, 227, 28, 18),
(120, 228, 28, 33),
(121, 229, 28, 47),
(122, 266, 28, 60),
(127, 186, 30, 9),
(128, 187, 30, 28),
(129, 188, 30, 49),
(130, 226, 30, 38),
(131, 1, 31, 14),
(132, 2, 31, 31),
(133, 3, 31, 58),
(134, 186, 31, 23),
(135, 188, 31, 46),
(136, 38, 18, 9),
(137, 56, 18, 14),
(138, 39, 18, 27),
(139, 57, 18, 31),
(140, 40, 18, 55),
(141, 60, 18, 63),
(142, 146, 21, 11),
(143, 166, 21, 28),
(144, 149, 21, 44),
(145, 168, 21, 57),
(146, 226, 23, 15),
(147, 246, 23, 24),
(148, 227, 23, 38),
(149, 248, 23, 59),
(150, 1, 29, 17),
(151, 66, 29, 25),
(152, 3, 29, 43),
(153, 67, 29, 56),
(154, 246, 14, 10),
(155, 256, 14, 16),
(156, 247, 14, 24),
(157, 257, 14, 32),
(158, 248, 14, 53),
(159, 260, 14, 58),
(160, 106, 7, 11),
(161, 116, 7, 19),
(162, 107, 7, 23),
(163, 117, 7, 31),
(164, 119, 7, 48),
(165, 108, 7, 59),
(166, 166, 10, 21),
(167, 177, 10, 35),
(168, 169, 10, 57),
(169, 179, 10, 63),
(170, 66, 26, 8),
(171, 106, 26, 22),
(172, 68, 26, 41),
(173, 109, 26, 58);

-- --------------------------------------------------------

--
-- Table structure for table `igrac`
--

CREATE TABLE `igrac` (
  `id` int(11) NOT NULL,
  `ime` varchar(50) NOT NULL,
  `prezime` varchar(50) NOT NULL,
  `tim_id` int(11) NOT NULL,
  `broj_dresa` int(11) NOT NULL,
  `pozicija` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `igrac`
--

INSERT INTO `igrac` (`id`, `ime`, `prezime`, `tim_id`, `broj_dresa`, `pozicija`) VALUES
(1, 'Ivan ', 'Lepinjica', 1, 10, 'Vezni'),
(2, 'Jakov', 'Jozinovic', 1, 8, 'Napadač'),
(3, 'David', 'Septulete', 1, 3, 'Branič'),
(4, 'Tristan', 'Falafel', 1, 6, 'Branič'),
(5, 'John', 'Paprika', 1, 1, 'Vratar'),
(6, 'Noa', 'Burek', 2, 7, 'Napadač'),
(7, 'Ivan', 'Grah', 2, 5, 'Vezni'),
(8, 'Lucian', 'Strijelica', 2, 8, 'Branič'),
(9, 'Niko', 'Drvo', 2, 4, 'Branič'),
(10, 'Nikola', 'Ventilc', 2, 1, 'Vratar'),
(11, 'Zvonimir', 'Golac', 3, 9, 'Napadač'),
(12, 'Nino', 'Belan', 3, 6, 'Vezni'),
(13, 'Hasl', 'Petrovic', 3, 2, 'Branič'),
(14, 'Bubo', 'Bubanj', 3, 5, 'Branič'),
(15, 'Franko', 'Miletic', 3, 1, 'Vratar'),
(16, 'Marko', 'Horvat', 4, 1, 'Vratar'),
(17, 'Ivan', 'Perić', 4, 5, 'Branič'),
(18, 'Josip', 'Kovač', 4, 7, 'Vezni'),
(19, 'Luka', 'Matić', 4, 10, 'Vezni'),
(20, 'Petar', 'Jurić', 4, 9, 'Napadač'),
(21, 'Ante', 'Tomić', 4, 2, 'Branič'),
(22, 'Mario', 'Knežević', 4, 8, 'Vezni'),
(23, 'Fran', 'Šimić', 4, 11, 'Vezni'),
(24, 'Davor', 'Blažević', 4, 4, 'Branič'),
(25, 'Zoran', 'Marković', 4, 6, 'Napadač'),
(26, 'Ivan', 'Strujić', 5, 1, 'Vratar'),
(27, 'Marko', 'Voltić', 5, 5, 'Branič'),
(28, 'Josip', 'Amperić', 5, 7, 'Vezni'),
(29, 'Luka', 'Watson', 5, 10, 'Vezni'),
(30, 'Petar', 'Ohmov', 5, 9, 'Napadač'),
(31, 'Ante', 'Teslić', 5, 2, 'Branič'),
(32, 'Mario', 'Edison', 5, 8, 'Vezni'),
(33, 'Fran', 'Faraday', 5, 11, 'Vezni'),
(34, 'Davor', 'Maxwell', 5, 4, 'Branič'),
(35, 'Zoran', 'Hertz', 5, 6, 'Napadač'),
(36, 'Ivan', 'Zupčanić', 6, 1, 'Vratar'),
(37, 'Marko', 'Kotačić', 6, 5, 'Branič'),
(38, 'Josip', 'Remenić', 6, 7, 'Vezni'),
(39, 'Luka', 'Ležajević', 6, 10, 'Vezni'),
(40, 'Petar', 'Motor', 6, 9, 'Napadač'),
(41, 'Ante', 'Pumpić', 6, 2, 'Branič'),
(42, 'Mario', 'Cilindar', 6, 8, 'Vezni'),
(43, 'Fran', 'Ventil', 6, 11, 'Vezni'),
(44, 'Davor', 'Klip', 6, 4, 'Branič'),
(45, 'Zoran', 'Oprugić', 6, 6, 'Napadač'),
(46, 'Ivan', 'Latin', 7, 1, 'Vratar'),
(47, 'Marko', 'Grčki', 7, 5, 'Branič'),
(48, 'Josip', 'Matematić', 7, 7, 'Vezni'),
(49, 'Luka', 'Fizičar', 7, 10, 'Vezni'),
(50, 'Petar', 'Kemičar', 7, 9, 'Napadač'),
(51, 'Ante', 'Povjesničar', 7, 2, 'Branič'),
(52, 'Mario', 'Geograf', 7, 8, 'Vezni'),
(53, 'Fran', 'Filozof', 7, 11, 'Vezni'),
(54, 'Davor', 'Logičar', 7, 4, 'Branič'),
(55, 'Zoran', 'Retoričar', 7, 6, 'Napadač'),
(56, 'Ivan', 'Periodni', 8, 1, 'Vratar'),
(57, 'Marko', 'Molekula', 8, 5, 'Branič'),
(58, 'Josip', 'Atom', 8, 7, 'Vezni'),
(59, 'Luka', 'Kiselina', 8, 10, 'Vezni'),
(60, 'Petar', 'Baza', 8, 9, 'Napadač'),
(61, 'Ante', 'Etanol', 8, 2, 'Branič'),
(62, 'Mario', 'Metanol', 8, 8, 'Vezni'),
(63, 'Fran', 'Benzen', 8, 11, 'Vezni'),
(64, 'Davor', 'Fenol', 8, 4, 'Branič'),
(65, 'Zoran', 'Ester', 8, 6, 'Napadač'),
(66, 'Ivan', 'Newton', 9, 1, 'Vratar'),
(67, 'Marko', 'Einstein', 9, 5, 'Branič'),
(68, 'Josip', 'Tesla', 9, 7, 'Vezni'),
(69, 'Luka', 'Bohr', 9, 10, 'Vezni'),
(70, 'Petar', 'Curie', 9, 9, 'Napadač'),
(71, 'Ante', 'Feynman', 9, 2, 'Branič'),
(72, 'Mario', 'Hawking', 9, 8, 'Vezni'),
(73, 'Fran', 'Galilej', 9, 11, 'Vezni'),
(74, 'Davor', 'Kepler', 9, 4, 'Branič'),
(75, 'Zoran', 'Planck', 9, 6, 'Napadač'),
(76, 'Ivan', 'Gates', 10, 1, 'Vratar'),
(77, 'Marko', 'Jobs', 10, 5, 'Branič'),
(78, 'Josip', 'Torvalds', 10, 7, 'Vezni'),
(79, 'Luka', 'Zuckerberg', 10, 10, 'Vezni'),
(80, 'Petar', 'Wozniak', 10, 9, 'Napadač'),
(81, 'Ante', 'Bezos', 10, 2, 'Branič'),
(82, 'Mario', 'Musk', 10, 8, 'Vezni'),
(83, 'Fran', 'Cerf', 10, 11, 'Vezni'),
(84, 'Davor', 'Brin', 10, 4, 'Branič'),
(85, 'Zoran', 'Page', 10, 6, 'Napadač'),
(86, 'Ivan', 'Pitagora', 11, 1, 'Vratar'),
(87, 'Marko', 'Euklid', 11, 5, 'Branič'),
(88, 'Josip', 'Arhimed', 11, 7, 'Vezni'),
(89, 'Luka', 'Gauss', 11, 10, 'Vezni'),
(90, 'Petar', 'Riemann', 11, 9, 'Napadač'),
(91, 'Ante', 'Euler', 11, 2, 'Branič'),
(92, 'Mario', 'Fermat', 11, 8, 'Vezni'),
(93, 'Fran', 'Descartes', 11, 11, 'Vezni'),
(94, 'Davor', 'Pascal', 11, 4, 'Branič'),
(95, 'Zoran', 'Fibonacci', 11, 6, 'Napadač'),
(96, 'Ivan', 'Zidarić', 12, 1, 'Vratar'),
(97, 'Marko', 'Betonić', 12, 5, 'Branič'),
(98, 'Josip', 'Čeličić', 12, 7, 'Vezni'),
(99, 'Luka', 'Armatura', 12, 10, 'Vezni'),
(100, 'Petar', 'Kran', 12, 9, 'Napadač'),
(101, 'Ante', 'Bager', 12, 2, 'Branič'),
(102, 'Mario', 'Dizalica', 12, 8, 'Vezni'),
(103, 'Fran', 'Fasada', 12, 11, 'Vezni'),
(104, 'Davor', 'Krov', 12, 4, 'Branič'),
(105, 'Zoran', 'Temelj', 12, 6, 'Napadač'),
(106, 'Ivan', 'Plavić', 13, 1, 'Vratar'),
(107, 'Marko', 'Crtać', 13, 5, 'Branič'),
(108, 'Josip', 'Projektant', 13, 7, 'Vezni'),
(109, 'Luka', 'Maketa', 13, 10, 'Vezni'),
(110, 'Petar', 'Urbanist', 13, 9, 'Napadač'),
(111, 'Ante', 'Pejzaž', 13, 2, 'Branič'),
(112, 'Mario', 'Interijer', 13, 8, 'Vezni'),
(113, 'Fran', 'Eksterijer', 13, 11, 'Vezni'),
(114, 'Davor', 'Konstruktor', 13, 4, 'Branič'),
(115, 'Zoran', 'Rekonstruktor', 13, 6, 'Napadač'),
(116, 'Ivan', 'Doktor', 14, 1, 'Vratar'),
(117, 'Marko', 'Kirurg', 14, 5, 'Branič'),
(118, 'Josip', 'Stomatolog', 14, 7, 'Vezni'),
(119, 'Luka', 'Kardiolog', 14, 10, 'Vezni'),
(120, 'Petar', 'Neurolog', 14, 9, 'Napadač'),
(121, 'Ante', 'Pedijatar', 14, 2, 'Branič'),
(122, 'Mario', 'Radiolog', 14, 8, 'Vezni'),
(123, 'Fran', 'Anesteziolog', 14, 11, 'Vezni'),
(124, 'Davor', 'Psihijatar', 14, 4, 'Branič'),
(125, 'Zoran', 'Farmaceut', 14, 6, 'Napadač'),
(126, 'Ivan', 'Bankar', 15, 1, 'Vratar'),
(127, 'Marko', 'Financijaš', 15, 5, 'Branič'),
(128, 'Josip', 'Računovođa', 15, 7, 'Vezni'),
(129, 'Luka', 'Revizor', 15, 10, 'Vezni'),
(130, 'Petar', 'Investitor', 15, 9, 'Napadač'),
(131, 'Ante', 'Trgovac', 15, 2, 'Branič'),
(132, 'Mario', 'Menadžer', 15, 8, 'Vezni'),
(133, 'Fran', 'Marketing', 15, 11, 'Vezni'),
(134, 'Davor', 'Analitičar', 15, 4, 'Branič'),
(135, 'Zoran', 'Direktor', 15, 6, 'Napadač'),
(136, 'Ivan', 'Vodič', 16, 1, 'Vratar'),
(137, 'Marko', 'Receptor', 16, 5, 'Branič'),
(138, 'Josip', 'Agent', 16, 7, 'Vezni'),
(139, 'Luka', 'Pilot', 16, 10, 'Vezni'),
(140, 'Petar', 'Stevard', 16, 9, 'Napadač'),
(141, 'Ante', 'Kuhar', 16, 2, 'Branič'),
(142, 'Mario', 'Konobar', 16, 8, 'Vezni'),
(143, 'Fran', 'Sobarica', 16, 11, 'Vezni'),
(144, 'Davor', 'Animator', 16, 4, 'Branič'),
(145, 'Zoran', 'Recepcioner', 16, 6, 'Napadač'),
(146, 'Ivan', 'Englez', 17, 1, 'Vratar'),
(147, 'Marko', 'Nijemac', 17, 5, 'Branič'),
(148, 'Josip', 'Francuz', 17, 7, 'Vezni'),
(149, 'Luka', 'Talijan', 17, 10, 'Vezni'),
(150, 'Petar', 'Španjolac', 17, 9, 'Napadač'),
(151, 'Ante', 'Rus', 17, 2, 'Branič'),
(152, 'Mario', 'Kinez', 17, 8, 'Vezni'),
(153, 'Fran', 'Japanac', 17, 11, 'Vezni'),
(154, 'Davor', 'Arapin', 17, 4, 'Branič'),
(155, 'Zoran', 'Poljak', 17, 6, 'Napadač'),
(156, 'Ivan', 'Slikar', 18, 1, 'Vratar'),
(157, 'Marko', 'Kipar', 18, 5, 'Branič'),
(158, 'Josip', 'Grafičar', 18, 7, 'Vezni'),
(159, 'Luka', 'Fotograf', 18, 10, 'Vezni'),
(160, 'Petar', 'Keramičar', 18, 9, 'Napadač'),
(161, 'Ante', 'Glazbenik', 18, 2, 'Branič'),
(162, 'Mario', 'Pjevač', 18, 8, 'Vezni'),
(163, 'Fran', 'Glumac', 18, 11, 'Vezni'),
(164, 'Davor', 'Plesač', 18, 4, 'Branič'),
(165, 'Zoran', 'Redatelj', 18, 6, 'Napadač'),
(166, 'Ivan', 'Pijanist', 19, 1, 'Vratar'),
(167, 'Marko', 'Violinist', 19, 5, 'Branič'),
(168, 'Josip', 'Gitarist', 19, 7, 'Vezni'),
(169, 'Luka', 'Bubnjar', 19, 10, 'Vezni'),
(170, 'Petar', 'Flautist', 19, 9, 'Napadač'),
(171, 'Ante', 'Saksofonist', 19, 2, 'Branič'),
(172, 'Mario', 'Trubač', 19, 8, 'Vezni'),
(173, 'Fran', 'Violončelist', 19, 11, 'Vezni'),
(174, 'Davor', 'Klarinetist', 19, 4, 'Branič'),
(175, 'Zoran', 'Kantautor', 19, 6, 'Napadač'),
(176, 'Ivan', 'Vozač', 20, 1, 'Vratar'),
(177, 'Marko', 'Pilot', 20, 5, 'Branič'),
(178, 'Josip', 'Kapetan', 20, 7, 'Vezni'),
(179, 'Luka', 'Kondukter', 20, 10, 'Vezni'),
(180, 'Petar', 'Stroovođa', 20, 9, 'Napadač'),
(181, 'Ante', 'Mehaničar', 20, 2, 'Branič'),
(182, 'Mario', 'Dispečer', 20, 8, 'Vezni'),
(183, 'Fran', 'Logističar', 20, 11, 'Vezni'),
(184, 'Davor', 'Špediter', 20, 4, 'Branič'),
(185, 'Zoran', 'Kontrolor', 20, 6, 'Napadač'),
(186, 'Ivan', 'Traktorist', 21, 1, 'Vratar'),
(187, 'Marko', 'Kombajner', 21, 5, 'Branič'),
(188, 'Josip', 'Ratarnik', 21, 7, 'Vezni'),
(189, 'Luka', 'Vinogradar', 21, 10, 'Vezni'),
(190, 'Petar', 'Voćar', 21, 9, 'Napadač'),
(191, 'Ante', 'Povrtlar', 21, 2, 'Branič'),
(192, 'Mario', 'Stočar', 21, 8, 'Vezni'),
(193, 'Fran', 'Svinjogojac', 21, 11, 'Vezni'),
(194, 'Davor', 'Pčelar', 21, 4, 'Branič'),
(195, 'Zoran', 'Ribar', 21, 6, 'Napadač'),
(196, 'Ivan', 'Pekar', 22, 1, 'Vratar'),
(197, 'Marko', 'Mesar', 22, 5, 'Branič'),
(198, 'Josip', 'Slastičar', 22, 7, 'Vezni'),
(199, 'Luka', 'Kuhar', 22, 10, 'Vezni'),
(200, 'Petar', 'Mlinar', 22, 9, 'Napadač'),
(201, 'Ante', 'Sirare', 22, 2, 'Branič'),
(202, 'Mario', 'Pivar', 22, 8, 'Vezni'),
(203, 'Fran', 'Vinari', 22, 11, 'Vezni'),
(204, 'Davor', 'Konzervir', 22, 4, 'Branič'),
(205, 'Zoran', 'Prerađivač', 22, 6, 'Napadač'),
(206, 'Ivan', 'Doktor', 23, 1, 'Vratar'),
(207, 'Marko', 'Kirurg', 23, 5, 'Branič'),
(208, 'Josip', 'Stomatolog', 23, 7, 'Vezni'),
(209, 'Luka', 'Internist', 23, 10, 'Vezni'),
(210, 'Petar', 'Dermatolog', 23, 9, 'Napadač'),
(211, 'Ante', 'Oftalmolog', 23, 2, 'Branič'),
(212, 'Mario', 'Radiolog', 23, 8, 'Vezni'),
(213, 'Fran', 'Anesteziolog', 23, 11, 'Vezni'),
(214, 'Davor', 'Patolog', 23, 4, 'Branič'),
(215, 'Zoran', 'Farmaceut', 23, 6, 'Napadač'),
(216, 'Ivan', 'Drvosječa', 24, 1, 'Vratar'),
(217, 'Marko', 'Sjekač', 24, 5, 'Branič'),
(218, 'Josip', 'Pilar', 24, 7, 'Vezni'),
(219, 'Luka', 'Šumar', 24, 10, 'Vezni'),
(220, 'Petar', 'Lovac', 24, 9, 'Napadač'),
(221, 'Ante', 'Ekolog', 24, 2, 'Branič'),
(222, 'Mario', 'Arborist', 24, 8, 'Vezni'),
(223, 'Fran', 'Dendrolog', 24, 11, 'Vezni'),
(224, 'Davor', 'Botaničar', 24, 4, 'Branič'),
(225, 'Zoran', 'Rasadničar', 24, 6, 'Napadač'),
(226, 'Ivan', 'Mjeritelj', 25, 1, 'Vratar'),
(227, 'Marko', 'Kartograf', 25, 5, 'Branič'),
(228, 'Josip', 'Geometar', 25, 7, 'Vezni'),
(229, 'Luka', 'Topograf', 25, 10, 'Vezni'),
(230, 'Petar', 'Katastar', 25, 9, 'Napadač'),
(231, 'Ante', 'Nivelir', 25, 2, 'Branič'),
(232, 'Mario', 'Teodolit', 25, 8, 'Vezni'),
(233, 'Fran', 'GPS', 25, 11, 'Vezni'),
(234, 'Davor', 'Snimatelj', 25, 4, 'Branič'),
(235, 'Zoran', 'Parcelator', 25, 6, 'Napadač'),
(236, 'Ivan', 'Kopač', 26, 1, 'Vratar'),
(237, 'Marko', 'Bušač', 26, 5, 'Branič'),
(238, 'Josip', 'Mineralog', 26, 7, 'Vezni'),
(239, 'Luka', 'Geolog', 26, 10, 'Vezni'),
(240, 'Petar', 'Ugljenokop', 26, 9, 'Napadač'),
(241, 'Ante', 'Naftaš', 26, 2, 'Branič'),
(242, 'Mario', 'Rudar', 26, 8, 'Vezni'),
(243, 'Fran', 'Draguljar', 26, 11, 'Vezni'),
(244, 'Davor', 'Metalurg', 26, 4, 'Branič'),
(245, 'Zoran', 'Topioničar', 26, 6, 'Napadač'),
(246, 'Ivan', 'Talioničar', 27, 1, 'Vratar'),
(247, 'Marko', 'Kovač', 27, 5, 'Branič'),
(248, 'Josip', 'Ljevač', 27, 7, 'Vezni'),
(249, 'Luka', 'Valjaoničar', 27, 10, 'Vezni'),
(250, 'Petar', 'Galvanizer', 27, 9, 'Napadač'),
(251, 'Ante', 'Zavarivač', 27, 2, 'Branič'),
(252, 'Mario', 'Brusilac', 27, 8, 'Vezni'),
(253, 'Fran', 'Toplinski', 27, 11, 'Vezni'),
(254, 'Davor', 'Metalograf', 27, 4, 'Branič'),
(255, 'Zoran', 'Čeličar', 27, 6, 'Napadač'),
(256, 'Ivan', 'Krojač', 28, 1, 'Vratar'),
(257, 'Marko', 'Šnajder', 28, 5, 'Branič'),
(258, 'Josip', 'Tkalac', 28, 7, 'Vezni'),
(259, 'Luka', 'Pletač', 28, 10, 'Vezni'),
(260, 'Petar', 'Vezilac', 28, 9, 'Napadač'),
(261, 'Ante', 'Bojadisač', 28, 2, 'Branič'),
(262, 'Mario', 'Modist', 28, 8, 'Vezni'),
(263, 'Fran', 'Obućar', 28, 11, 'Vezni'),
(264, 'Davor', 'Kožar', 28, 4, 'Branič'),
(265, 'Zoran', 'Krznaš', 28, 6, 'Napadač'),
(266, 'Ivan', 'Kožar', 29, 1, 'Vratar'),
(267, 'Marko', 'Štavitelj', 29, 5, 'Branič'),
(268, 'Josip', 'Galenterist', 29, 7, 'Vezni'),
(269, 'Luka', 'Remenar', 29, 10, 'Vezni'),
(270, 'Petar', 'Torbars', 29, 9, 'Napadač'),
(271, 'Ante', 'Postolar', 29, 2, 'Branič'),
(272, 'Mario', 'Sedlar', 29, 8, 'Vezni'),
(273, 'Fran', 'Tašnar', 29, 11, 'Vezni'),
(274, 'Davor', 'Pojasničar', 29, 4, 'Branič'),
(275, 'Zoran', 'Novčar', 29, 6, 'Napadač'),
(276, 'Ivan', 'Tiskar', 30, 1, 'Vratar'),
(277, 'Marko', 'Dizajner', 30, 5, 'Branič'),
(278, 'Josip', 'Layout', 30, 7, 'Vezni'),
(279, 'Luka', 'Tipograf', 30, 10, 'Vezni'),
(280, 'Petar', 'Ilustrator', 30, 9, 'Napadač'),
(281, 'Ante', 'Fotoreporter', 30, 2, 'Branič'),
(282, 'Mario', 'Korektor', 30, 8, 'Vezni'),
(283, 'Fran', 'Prepress', 30, 11, 'Vezni'),
(284, 'Davor', 'Binder', 30, 4, 'Branič'),
(285, 'Zoran', 'Knjigoveža', 30, 6, 'Napadač'),
(286, 'Ivan', 'Fotograf', 31, 1, 'Vratar'),
(287, 'Marko', 'Snimatelj', 31, 5, 'Branič'),
(288, 'Josip', 'Kameraman', 31, 7, 'Vezni'),
(289, 'Luka', 'Rasvjeta', 31, 10, 'Vezni'),
(290, 'Petar', 'Montažer', 31, 9, 'Napadač'),
(291, 'Ante', 'Retušer', 31, 2, 'Branič'),
(292, 'Mario', 'Laborant', 31, 8, 'Vezni'),
(293, 'Fran', 'Studio', 31, 11, 'Vezni'),
(294, 'Davor', 'Portretist', 31, 4, 'Branič'),
(295, 'Zoran', 'Pejzažist', 31, 6, 'Napadač'),
(296, 'Ivan', 'Dizajner', 32, 1, 'Vratar'),
(297, 'Marko', 'Kreativac', 32, 5, 'Branič'),
(298, 'Josip', 'Ilustrator', 32, 7, 'Vezni'),
(299, 'Luka', 'Vizualist', 32, 10, 'Vezni'),
(300, 'Petar', 'Oblikovatelj', 32, 9, 'Napadač'),
(301, 'Ante', 'Kolorist', 32, 2, 'Branič'),
(302, 'Mario', 'Tipograf', 32, 8, 'Vezni'),
(303, 'Fran', 'WebDizajner', 32, 11, 'Vezni'),
(304, 'Davor', 'UXDizajner', 32, 4, 'Branič'),
(305, 'Zoran', 'UIDizajner', 32, 6, 'Napadač');

-- --------------------------------------------------------

--
-- Table structure for table `karton`
--

CREATE TABLE `karton` (
  `id` int(11) NOT NULL,
  `vrsta` enum('Žuti','Crveni') NOT NULL,
  `igrac_id` int(11) NOT NULL,
  `utakmica_id` int(11) NOT NULL,
  `minuta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karton`
--

INSERT INTO `karton` (`id`, `vrsta`, `igrac_id`, `utakmica_id`, `minuta`) VALUES
(1, 'Žuti', 4, 1, 28),
(2, 'Žuti', 9, 2, 35),
(3, 'Žuti', 14, 3, 42),
(4, 'Žuti', 19, 4, 51),
(5, 'Žuti', 24, 5, 18),
(6, 'Žuti', 29, 6, 63),
(8, 'Žuti', 39, 8, 47),
(9, 'Žuti', 44, 9, 26),
(11, 'Žuti', 54, 11, 33),
(12, 'Žuti', 59, 12, 41),
(13, 'Žuti', 64, 13, 22),
(15, 'Žuti', 74, 15, 49),
(16, 'Žuti', 79, 16, 57),
(17, 'Žuti', 84, 17, 11),
(19, 'Žuti', 94, 19, 36),
(20, 'Žuti', 99, 20, 44),
(22, 'Žuti', 109, 22, 31),
(24, 'Žuti', 119, 24, 53),
(25, 'Žuti', 124, 25, 16),
(27, 'Žuti', 134, 27, 42),
(28, 'Žuti', 139, 28, 21),
(30, 'Žuti', 149, 30, 46),
(31, 'Crveni', 8, 2, 67),
(32, 'Crveni', 23, 5, 72),
(33, 'Crveni', 38, 8, 65),
(34, 'Crveni', 53, 11, 70),
(36, 'Crveni', 83, 17, 64),
(37, 'Crveni', 98, 20, 73),
(39, 'Žuti', 89, 18, 29),
(40, 'Žuti', 104, 21, 25),
(41, 'Žuti', 114, 23, 48),
(42, 'Crveni', 113, 23, 69),
(43, 'Žuti', 144, 29, 33),
(44, 'Žuti', 69, 14, 38),
(45, 'Crveni', 68, 14, 68),
(46, 'Žuti', 34, 7, 12),
(47, 'Žuti', 49, 10, 54),
(48, 'Žuti', 129, 26, 37);

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ime` varchar(50) NOT NULL,
  `prezime` varchar(50) NOT NULL,
  `uloga` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`id`, `username`, `password`, `ime`, `prezime`, `uloga`, `created_at`) VALUES
(5, 'admin', 'admin123', 'Admin', 'Admin', 'admin', '2026-02-08 14:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `tim`
--

CREATE TABLE `tim` (
  `id` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL,
  `trener_ime` varchar(50) NOT NULL,
  `trener_prezime` varchar(50) NOT NULL,
  `broj_pobjeda` int(11) DEFAULT 0,
  `broj_poraza` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tim`
--

INSERT INTO `tim` (`id`, `naziv`, `trener_ime`, `trener_prezime`, `broj_pobjeda`, `broj_poraza`) VALUES
(1, 'Majmuni', 'Darko', 'Malek', 5, 0),
(2, 'Sirnica', 'Marko', 'Kos', 0, 1),
(3, 'Spinat', 'Bob', 'Dilanic', 1, 1),
(4, 'Tehničari', 'Ivan', 'Horvat', 0, 1),
(5, 'Električari', 'Marko', 'Kovačević', 1, 0),
(6, 'Strojari', 'Josip', 'Babić', 1, 2),
(7, 'Gimnazijalci', 'Tomislav', 'Marić', 0, 1),
(8, 'Kemijari', 'Petar', 'Novak', 1, 1),
(9, 'Fizičari', 'Stjepan', 'Knežević', 3, 1),
(10, 'Informatičari', 'Ante', 'Pavlović', 0, 1),
(11, 'Matematičari', 'Ivan', 'Božić', 1, 1),
(12, 'Građevinari', 'Luka', 'Lovrić', 0, 1),
(13, 'Arhitekti', 'Davor', 'Vidović', 2, 1),
(14, 'Medicinski', 'Zoran', 'Grgić', 0, 1),
(15, 'Ekonomski', 'Mario', 'Filipović', 0, 1),
(16, 'Turistički', 'Dražen', 'Mandić', 1, 1),
(17, 'Jezični', 'Hrvoje', 'Šimić', 2, 1),
(18, 'Umjetnički', 'Robert', 'Blagojević', 0, 1),
(19, 'Glazbeni', 'Darko', 'Krstić', 1, 1),
(20, 'Prometni', 'Željko', 'Jurić', 0, 1),
(21, 'Poljoprivredni', 'Igor', 'Tomić', 4, 1),
(22, 'Prehrambeni', 'Branko', 'Vuković', 0, 1),
(23, 'Veterinarski', 'Mladen', 'Bošnjak', 0, 1),
(24, 'Šumarski', 'Sanja', 'Kolar', 1, 1),
(25, 'Geodetski', 'Maja', 'Horvat', 3, 1),
(26, 'Rudarski', 'Ana', 'Matić', 0, 1),
(27, 'Metalurški', 'Ivana', 'Janković', 1, 1),
(28, 'Tekstilni', 'Karla', 'Popović', 0, 1),
(29, 'Kožarski', 'Petra', 'Tomić', 2, 1),
(30, 'Grafički', 'Martina', 'Lukić', 0, 1),
(31, 'Fotografski', 'Nina', 'Brkić', 1, 1),
(32, 'Dizajnerski', 'Tea', 'Kovač', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `utakmica`
--

CREATE TABLE `utakmica` (
  `id` int(11) NOT NULL,
  `tim1_id` int(11) NOT NULL,
  `tim2_id` int(11) NOT NULL,
  `golovi_tim1` int(11) DEFAULT 0,
  `golovi_tim2` int(11) DEFAULT 0,
  `faza` enum('Šesnaestina','Osmina','Četvrtfinale','Polufinale','Finale') NOT NULL,
  `datum` datetime NOT NULL,
  `zavrsena` tinyint(1) DEFAULT 0,
  `pobjednik_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utakmica`
--

INSERT INTO `utakmica` (`id`, `tim1_id`, `tim2_id`, `golovi_tim1`, `golovi_tim2`, `faza`, `datum`, `zavrsena`, `pobjednik_id`) VALUES
(1, 1, 2, 3, 1, 'Šesnaestina', '2026-03-01 16:00:00', 1, NULL),
(2, 3, 4, 2, 2, 'Šesnaestina', '2026-03-01 17:30:00', 1, NULL),
(3, 5, 6, 4, 0, 'Šesnaestina', '2026-03-01 19:00:00', 1, NULL),
(4, 7, 8, 1, 3, 'Šesnaestina', '2026-03-01 20:30:00', 1, NULL),
(5, 9, 10, 2, 1, 'Šesnaestina', '2026-03-02 16:00:00', 1, NULL),
(6, 11, 12, 5, 2, 'Šesnaestina', '2026-03-02 17:30:00', 1, NULL),
(7, 13, 14, 3, 3, 'Šesnaestina', '2026-03-02 19:00:00', 1, 13),
(8, 15, 16, 0, 2, 'Šesnaestina', '2026-03-02 20:30:00', 1, NULL),
(9, 17, 18, 4, 1, 'Šesnaestina', '2026-03-03 16:00:00', 1, NULL),
(10, 19, 20, 2, 2, 'Šesnaestina', '2026-03-03 17:30:00', 1, 19),
(11, 21, 22, 3, 0, 'Šesnaestina', '2026-03-03 19:00:00', 1, NULL),
(12, 23, 24, 1, 4, 'Šesnaestina', '2026-03-03 20:30:00', 1, NULL),
(13, 25, 26, 2, 1, 'Šesnaestina', '2026-03-04 16:00:00', 1, NULL),
(14, 27, 28, 3, 3, 'Šesnaestina', '2026-03-04 17:30:00', 1, 27),
(15, 29, 30, 5, 2, 'Šesnaestina', '2026-03-04 19:00:00', 1, NULL),
(16, 31, 32, 4, 0, 'Šesnaestina', '2026-03-04 20:30:00', 1, NULL),
(17, 1, 3, 2, 1, 'Osmina', '2026-03-08 16:00:00', 1, NULL),
(18, 6, 8, 3, 3, 'Osmina', '2026-03-08 17:30:00', 1, 6),
(19, 9, 11, 4, 2, 'Osmina', '2026-03-08 19:00:00', 1, NULL),
(20, 13, 16, 1, 0, 'Osmina', '2026-03-08 20:30:00', 1, NULL),
(21, 17, 19, 2, 2, 'Osmina', '2026-03-09 16:00:00', 1, 17),
(22, 21, 24, 3, 1, 'Osmina', '2026-03-09 17:30:00', 1, NULL),
(23, 25, 27, 2, 2, 'Osmina', '2026-03-09 19:00:00', 1, 25),
(24, 29, 31, 4, 1, 'Osmina', '2026-03-09 20:30:00', 1, NULL),
(25, 1, 6, 3, 2, 'Četvrtfinale', '2026-03-13 17:00:00', 1, NULL),
(26, 9, 13, 2, 2, 'Četvrtfinale', '2026-03-13 19:00:00', 1, 9),
(27, 17, 21, 1, 3, 'Četvrtfinale', '2026-03-14 17:00:00', 1, NULL),
(28, 25, 29, 4, 1, 'Četvrtfinale', '2026-03-14 19:00:00', 1, NULL),
(29, 1, 9, 2, 2, 'Polufinale', '2026-03-18 18:00:00', 1, 1),
(30, 21, 25, 3, 1, 'Polufinale', '2026-03-19 18:00:00', 1, NULL),
(31, 1, 21, 3, 2, 'Finale', '2026-03-22 19:30:00', 1, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gol`
--
ALTER TABLE `gol`
  ADD PRIMARY KEY (`id`),
  ADD KEY `igrac_id` (`igrac_id`),
  ADD KEY `utakmica_id` (`utakmica_id`);

--
-- Indexes for table `igrac`
--
ALTER TABLE `igrac`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tim_id` (`tim_id`);

--
-- Indexes for table `karton`
--
ALTER TABLE `karton`
  ADD PRIMARY KEY (`id`),
  ADD KEY `igrac_id` (`igrac_id`),
  ADD KEY `utakmica_id` (`utakmica_id`);

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tim`
--
ALTER TABLE `tim`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utakmica`
--
ALTER TABLE `utakmica`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tim1_id` (`tim1_id`),
  ADD KEY `tim2_id` (`tim2_id`),
  ADD KEY `pobjednik_id` (`pobjednik_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gol`
--
ALTER TABLE `gol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT for table `igrac`
--
ALTER TABLE `igrac`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=306;

--
-- AUTO_INCREMENT for table `karton`
--
ALTER TABLE `karton`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tim`
--
ALTER TABLE `tim`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `utakmica`
--
ALTER TABLE `utakmica`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gol`
--
ALTER TABLE `gol`
  ADD CONSTRAINT `gol_ibfk_1` FOREIGN KEY (`igrac_id`) REFERENCES `igrac` (`id`),
  ADD CONSTRAINT `gol_ibfk_2` FOREIGN KEY (`utakmica_id`) REFERENCES `utakmica` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `igrac`
--
ALTER TABLE `igrac`
  ADD CONSTRAINT `igrac_ibfk_1` FOREIGN KEY (`tim_id`) REFERENCES `tim` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `karton`
--
ALTER TABLE `karton`
  ADD CONSTRAINT `karton_ibfk_1` FOREIGN KEY (`igrac_id`) REFERENCES `igrac` (`id`),
  ADD CONSTRAINT `karton_ibfk_2` FOREIGN KEY (`utakmica_id`) REFERENCES `utakmica` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `utakmica`
--
ALTER TABLE `utakmica`
  ADD CONSTRAINT `utakmica_ibfk_1` FOREIGN KEY (`tim1_id`) REFERENCES `tim` (`id`),
  ADD CONSTRAINT `utakmica_ibfk_2` FOREIGN KEY (`tim2_id`) REFERENCES `tim` (`id`),
  ADD CONSTRAINT `utakmica_ibfk_3` FOREIGN KEY (`pobjednik_id`) REFERENCES `tim` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
