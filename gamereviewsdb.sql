-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2024 at 04:50 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamereviewsdb`
--

-- --------------------------------------------------------

--
-- Zastąpiona struktura widoku `gamereviews`
-- (See below for the actual view)
--
CREATE TABLE `gamereviews` (
`GameID` int(11)
,`user` varchar(255)
,`rating` int(11)
,`comment` varchar(255)
);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `games`
--

CREATE TABLE `games` (
  `GameID` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `genre` varchar(255) DEFAULT NULL,
  `publisher` varchar(255) DEFAULT NULL,
  `agecategory` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`GameID`, `title`, `genre`, `publisher`, `agecategory`) VALUES
(1, 'Dragon Age: Origins', 'Fantasy', 'EA', 18),
(2, 'Dragon Age 2', 'Fantasy', 'EA', 18),
(3, 'Dishonored', 'Immersive Sim', 'Bethesda', 16),
(4, 'Thief', 'Immersive Sim', 'Eidos Interactive', 16),
(5, 'Cities Skylines', 'City builder', 'Paradox Interactive', 8),
(6, 'Starfield', 'Sci-fi', 'Bethesda', 16),
(7, 'Fallout: New Vegas', 'Postapo', 'Bethesda', 16);

-- --------------------------------------------------------

--
-- Zastąpiona struktura widoku `gamesdisplay`
-- (See below for the actual view)
--
CREATE TABLE `gamesdisplay` (
`gameid` int(11)
,`title` varchar(255)
,`genre` varchar(255)
,`agecategory` int(11)
,`publisher` varchar(255)
,`rating` decimal(14,4)
);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `reviews`
--

CREATE TABLE `reviews` (
  `reviewid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `gameid` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`reviewid`, `userid`, `gameid`, `rating`, `comment`) VALUES
(1, 2, 1, 9, 'Great game'),
(2, 2, 6, 7, 'Could be better'),
(3, 2, 2, 6, 'Worse than Origins'),
(4, 3, 3, 9, 'Good Game'),
(5, 3, 1, 9, 'Really good game');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(255) DEFAULT NULL,
  `passsword` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `isadmin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user`, `passsword`, `email`, `isadmin`) VALUES
(1, 'adminaccount', '$2y$10$NVMPVR/PrpUf7b7ZwryBlu1nOA8WJUVcEkMS2Z78v9oQBxxZPqC3e', 'admin@gmail.com', 1),
(2, 'david1', '$2y$10$lJJRrhdeGXwKV0cN.wSuX.SfOUnrI3NL13OaYKZnByd9Lm765U8pC', 'david1@gmail.com', 0),
(3, 'test1', '$2y$10$fRadqR5iJYcDk2hFdrMW7OosDpzJEzqrd0pG70qe08k2sd18MY/9q', 'test1@gmail.com', 0);

-- --------------------------------------------------------

--
-- Struktura widoku `gamereviews`
--
DROP TABLE IF EXISTS `gamereviews`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `gamereviews`  AS SELECT `r`.`gameid` AS `GameID`, `u`.`user` AS `user`, `r`.`rating` AS `rating`, `r`.`comment` AS `comment` FROM (`reviews` `r` join `users` `u` on(`u`.`id` = `r`.`userid`)) ;

-- --------------------------------------------------------

--
-- Struktura widoku `gamesdisplay`
--
DROP TABLE IF EXISTS `gamesdisplay`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `gamesdisplay`  AS SELECT `g`.`GameID` AS `gameid`, `g`.`title` AS `title`, `g`.`genre` AS `genre`, `g`.`agecategory` AS `agecategory`, `g`.`publisher` AS `publisher`, avg(`r`.`rating`) AS `rating` FROM (`games` `g` left join `reviews` `r` on(`r`.`gameid` = `g`.`GameID`)) GROUP BY `g`.`GameID` ;

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`GameID`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Indeksy dla tabeli `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviewid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `gameid` (`gameid`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `GameID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviewid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`gameid`) REFERENCES `games` (`GameID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
