-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2019 at 11:19 PM
-- Server version: 10.1.37-MariaDB
-- PHP Version: 7.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `comibaza`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategorije`
--

CREATE TABLE `kategorije` (
  `id` int(11) NOT NULL,
  `naziv` varchar(15) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `kategorije`
--

INSERT INTO `kategorije` (`id`, `naziv`) VALUES
(1, 'Oči'),
(2, 'Usne'),
(3, 'Lice'),
(4, 'Četkice');

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

CREATE TABLE `korisnici` (
  `id` int(11) NOT NULL,
  `email` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `pass` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `admin` tinyint(1) NOT NULL,
  `ime` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `prezime` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `anketa` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`id`, `email`, `pass`, `admin`, `ime`, `prezime`, `anketa`) VALUES
(2, 'shane@hotmail.com', 'a8f5f167f44f4964e6c998dee827110c', 1, 'Miloje', 'Petrovic', 0),
(30, 'danijela@dmin.com', 'ece89e1ed092146ef6f8a86aa211a3c3', 1, 'Danijela', 'Nikitin', 0),
(35, 'milicadmin@gmail.com', '1a1dc91c907325c69271ddf0c944bc72', 0, 'Milica', 'Pavlović', 0),
(36, 'mail@hotmail.com', '1a1dc91c907325c69271ddf0c944bc72', 0, 'asd', 'asd', 0),
(38, 'nekimajl@majl.com', 'a8f5f167f44f4964e6c998dee827110c', 0, 'asd', 'asd', 0),
(39, 'danijela@korisnik.com', 'affc2dc1a3f9fb05392d3cb0a784ff61', 0, 'Danijela', 'Nikitin', 0);

-- --------------------------------------------------------

--
-- Table structure for table `proizvodi`
--

CREATE TABLE `proizvodi` (
  `id` int(11) NOT NULL,
  `idSlika` int(11) NOT NULL,
  `naziv` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `katId` int(11) NOT NULL,
  `cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `proizvodi`
--

INSERT INTO `proizvodi` (`id`, `idSlika`, `naziv`, `katId`, `cena`) VALUES
(1, 1, 'Konture ABH', 3, 1790),
(2, 2, 'Četka za konturisanje', 4, 790),
(3, 3, 'Četka za rumenilo i bronzer', 4, 690),
(4, 4, 'Puder Born This Way', 3, 3590),
(5, 5, 'Četka za nanošenje senke', 4, 690),
(6, 6, 'Paleta Brights', 1, 1380),
(7, 7, 'Četka za sencenje', 4, 790),
(8, 8, 'Paleta Mischief Brights', 1, 1680),
(9, 9, 'Četka za konturisanje', 4, 790),
(10, 10, 'Četka za puder i rumenilo', 4, 790),
(11, 11, 'Maskara BTS', 1, 2280),
(12, 12, 'Maskara BTS green', 1, 2280),
(13, 13, 'Golden rose 12', 2, 680),
(14, 14, 'Golden rose 8', 2, 680),
(15, 15, 'All nighter puder', 3, 4590),
(16, 16, 'Golden rose 23', 2, 690),
(17, 17, 'Četka za oštre konture', 4, 590),
(18, 18, 'All nighter korektor', 3, 3590),
(19, 19, 'Nude paleta', 1, 8590),
(20, 20, 'Desert dusk paleta', 1, 8590),
(21, 21, 'Faux filter puder', 3, 3590);

-- --------------------------------------------------------

--
-- Table structure for table `slike`
--

CREATE TABLE `slike` (
  `id` int(11) NOT NULL,
  `href` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `alt` varchar(40) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `slike`
--

INSERT INTO `slike` (`id`, `href`, `alt`) VALUES
(1, 'img/proizvodi/lice/abhK.jpg', 'Konture ABH'),
(2, 'img/proizvodi/cetke/konturisanjeCala.jpeg', 'Četka za konturisanje'),
(3, 'img/proizvodi/cetke/konturisanjeCala1.jpeg', 'Četka za rumenilo i bronzer'),
(4, 'img/proizvodi/lice/btw.jpg', 'Puder Born This Way'),
(5, 'img/proizvodi/cetke/sencenjeCala1.jpeg', 'Četka za nanošenje senke'),
(6, 'img/proizvodi/oci/1.jpg', 'Paleta Brihts'),
(7, 'img/proizvodi/cetke/sencenjeCala.jpeg', 'Četka za sencenje'),
(8, 'img/proizvodi/oci/3.jpg', 'Paleta Mischief Brights'),
(9, 'img/proizvodi/cetke/konturisanjeBlush.jpeg', 'Četka za konturisanje'),
(10, 'img/proizvodi/cetke/puderirumeniloBlush.jpeg', 'Četka za puder i rumenilo'),
(11, 'img/proizvodi/oci/bts.jpg', 'Maskara BTS'),
(12, 'img/proizvodi/oci/bts1.jpeg', 'Maskara BTS green'),
(13, 'img/proizvodi/usne/gr3.jpg', 'Golden rose 12'),
(14, 'img/proizvodi/usne/08.jpg', 'Golden rose 8'),
(15, 'img/proizvodi/lice/ud.jpeg', 'All nighter puder'),
(16, 'img/proizvodi/usne/23.jpg', 'Golden rose 23'),
(17, 'img/proizvodi/cetke/finoKonturisanjeCala.jpeg', 'Četka za oštre konture'),
(18, 'img/proizvodi/lice/ud1.jpg', 'All nighter korektor'),
(19, 'img/proizvodi/oci/nude.jpg', 'Nude paleta'),
(20, 'img/proizvodi/oci/dd.jpg', 'Desert dusk paleta'),
(21, 'img/proizvodi/lice/fauxfilter.jpg', 'Faux filter puder');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategorije`
--
ALTER TABLE `kategorije`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `proizvodi`
--
ALTER TABLE `proizvodi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `katId` (`katId`),
  ADD KEY `idSlika` (`idSlika`);

--
-- Indexes for table `slike`
--
ALTER TABLE `slike`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategorije`
--
ALTER TABLE `kategorije`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `korisnici`
--
ALTER TABLE `korisnici`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `proizvodi`
--
ALTER TABLE `proizvodi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `slike`
--
ALTER TABLE `slike`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `proizvodi`
--
ALTER TABLE `proizvodi`
  ADD CONSTRAINT `proizvodi_ibfk_1` FOREIGN KEY (`katId`) REFERENCES `kategorije` (`id`),
  ADD CONSTRAINT `proizvodi_ibfk_2` FOREIGN KEY (`idSlika`) REFERENCES `slike` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
