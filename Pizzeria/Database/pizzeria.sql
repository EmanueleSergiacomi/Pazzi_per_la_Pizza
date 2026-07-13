-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Lug 13, 2026 alle 11:08
-- Versione del server: 10.4.24-MariaDB
-- Versione PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pizzeria`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `menu_ristorante`
--

CREATE TABLE `menu_ristorante` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `ingredienti` text NOT NULL,
  `prezzo` decimal(5,2) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dump dei dati per la tabella `menu_ristorante`
--

INSERT INTO `menu_ristorante` (`id`, `nome`, `ingredienti`, `prezzo`, `categoria`, `foto`) VALUES
(1, 'Tagliere di Salumi', 'Selezione di salumi locali e gnocco fritto', '10.00', 'Antipasti', 'tagliere.jpg'),
(2, 'Bruschette Miste', 'Pomodoro e basilico, crema di olive, funghi', '6.00', 'Antipasti', 'bruschette.jpg'),
(3, 'Spaghetti alla Carbonara', 'Guanciale, tuorlo d\'uovo, pecorino romano, pepe', '12.00', 'Primi', 'carbonara.jpg'),
(4, 'Lasagna alla Bolognese', 'Sfoglia all\'uovo, ragù di carne, besciamella', '11.00', 'Primi', 'lasagna.jpg'),
(5, 'Tagliata di Manzo', 'Contorno di rucola, grana a scaglie e pomodorini', '18.00', 'Secondi', 'tagliata.jpg'),
(6, 'Cotoletta alla Milanese', 'Cotoletta di vitello con patatine fritte', '14.00', 'Secondi', 'cotoletta.jpg'),
(7, 'Tiramisù della Casa', 'Mascarpone, savoiardi, caffè e cacao in polvere', '5.50', 'Dessert', 'tiramisu.jpg'),
(8, 'Panna Cotta', 'Disponibile con frutti di bosco, cioccolato o caramello', '5.00', 'Dessert', 'pannacotta.jpg'),
(10, 'Pizza Margherita', 'Pomodoro, mozzarella, basilico fresco, olio EVO', '6.50', 'Pizze', 'pizza_margherita.jpg'),
(11, 'Pizza Diavola', 'Pomodoro, mozzarella, salame piccante, olio piccante', '7.50', 'Pizze', 'pizza_diavola.jpg'),
(12, 'Pizza Quattro Formaggi', 'Mozzarella, gorgonzola, fontina, parmigiano', '8.50', 'Pizze', 'pizza_quattro-formaggi.jpg'),
(13, 'Pizza Vegetariana', 'Pomodoro, mozzarella, zucchine, melanzane, peperoni grigliati', '8.00', 'Pizze', 'pizza_vegetariana.jpg');

-- --------------------------------------------------------

--
-- Struttura della tabella `prenotazioni`
--

CREATE TABLE `prenotazioni` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `persone` int(11) DEFAULT NULL,
  `data_prenotazione` date DEFAULT NULL,
  `ora` time DEFAULT NULL,
  `messaggio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dump dei dati per la tabella `prenotazioni`
--

INSERT INTO `prenotazioni` (`id`, `user_id`, `nome`, `email`, `telefono`, `persone`, `data_prenotazione`, `ora`, `messaggio`, `created_at`) VALUES
(1, 3, 'mario ', 'mario1@gmail.com', '333333333', 1, '2026-07-30', '11:11:00', '', '2026-07-01 10:05:22'),
(2, 3, 'mario ', 'mario1@gmail.com', '333333333', 1, '2026-07-30', '11:11:00', '', '2026-07-01 10:05:57'),
(3, 4, 'Matteo', 'matkerr@gmail.com', '3334233421', 1, '2026-07-16', '12:12:00', '', '2026-07-01 10:22:31'),
(4, 6, 'Chiara ', 'Chiara1234@gmail.com', '3338281818123', 2, '2026-07-11', '21:00:00', 'celiaca', '2026-07-07 07:22:30'),
(5, 7, 'Matteo', 'dfjdd@gmail.com', '345353453', 2, '2026-07-15', '12:12:00', '', '2026-07-09 10:45:44');

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id`, `nome`, `email`, `telefono`, `password`) VALUES
(1, 'mario', 'mariorossi@gmail.com', '3334343242', '$2y$10$I/ePfu/ifNwVxnSZ90.GJO3PhwHxRQBgKz5Ew9Wu9gebKn5vXUTRW'),
(2, 'Emanuele', 'efrejfir@mail.com', '3332142423', '$2y$10$vbZBOOfAilHqQGFvEs0OW.dTaordeS1ZtF/viY53CK2leMaZmiW62'),
(3, 'mario ', 'mario1@gmail.com', '333333333', '$2y$10$zi5zeaGZdtKtUm3u9EDuOOD84bW.hqEujraDlcV77pzZmhh1LGu0u'),
(4, 'Matteo', 'matkerr@gmail.com', '3334233421', '$2y$10$nZ9sb2XzuQf0/UXm8QbOIefuPQ8Rm8Y8NDI0scd7/CDQK2CvKe.Ge'),
(5, 'mario', 'marione@gmail.com', '123456', '$2y$10$Qk0B6aBTlZtfoBGiXgjCP.REBYQkn2gj50wAsq2wORU.PdtuJkKNq'),
(6, 'Chiara ', 'Chiara1234@gmail.com', '3338281818123', '$2y$10$t.6BarwrjTZok/P4TVGGSugdNIBBRn0yGs3hzOHef/zKPe8uBdDYe'),
(7, 'Matteo', 'dfjdd@gmail.com', '345353453', '$2y$10$DAHdda8Sytuo2F/IBqnjN.njPDUY2kyIQyb1.dUy4PMAOvHzI8Uz6');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `menu_ristorante`
--
ALTER TABLE `menu_ristorante`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `prenotazioni`
--
ALTER TABLE `prenotazioni`
  ADD PRIMARY KEY (`id`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `menu_ristorante`
--
ALTER TABLE `menu_ristorante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT per la tabella `prenotazioni`
--
ALTER TABLE `prenotazioni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
