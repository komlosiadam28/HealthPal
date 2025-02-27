-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: localhost
-- Létrehozás ideje: 2025. Feb 27. 11:23
-- Kiszolgáló verziója: 10.4.28-MariaDB
-- PHP verzió: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `health_pal`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `active_ingredient`
--

CREATE TABLE `active_ingredient` (
  `active_ingredient_id` int(10) UNSIGNED NOT NULL,
  `active_ingredient_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `activity`
--

CREATE TABLE `activity` (
  `activity_id` tinyint(1) UNSIGNED NOT NULL,
  `activity_activity` varchar(30) NOT NULL,
  `activity_value` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

--
-- A tábla adatainak kiíratása `activity`
--

INSERT INTO `activity` (`activity_id`, `activity_activity`, `activity_value`) VALUES
(1, 'Kevés', 1),
(2, 'Normál', 2),
(3, 'Magas', 3);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `allergy`
--

CREATE TABLE `allergy` (
  `allergy_id` int(10) UNSIGNED NOT NULL,
  `allergy_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `blood_glucose_measurement`
--

CREATE TABLE `blood_glucose_measurement` (
  `blood_glucose_measurement_id` int(10) UNSIGNED NOT NULL,
  `blood_glucose_measurement_value` decimal(5,2) UNSIGNED NOT NULL,
  `blood_glucose_measurement_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `blood_glucose_measurement_type`
--

CREATE TABLE `blood_glucose_measurement_type` (
  `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL,
  `blood_glucose_measurement_type_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `blood_pressure_measurement`
--

CREATE TABLE `blood_pressure_measurement` (
  `blood_pressure_measurement_id` int(10) UNSIGNED NOT NULL,
  `blood_pressure_measurement_upper_value` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_lower_value` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_pulse` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `disease`
--

CREATE TABLE `disease` (
  `disease_id` int(10) UNSIGNED NOT NULL,
  `disease_disease` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `gender`
--

CREATE TABLE `gender` (
  `gender_id` tinyint(1) UNSIGNED NOT NULL,
  `gender_gender` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

--
-- A tábla adatainak kiíratása `gender`
--

INSERT INTO `gender` (`gender_id`, `gender_gender`) VALUES
(1, 'Férfi'),
(2, 'Nő');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `goal`
--

CREATE TABLE `goal` (
  `goal_id` tinyint(1) UNSIGNED NOT NULL,
  `goal_goal` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

--
-- A tábla adatainak kiíratása `goal`
--

INSERT INTO `goal` (`goal_id`, `goal_goal`) VALUES
(1, 'Fogyás'),
(2, 'Csak nyomonkövetés'),
(3, 'Tömegnövelés');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `medicine`
--

CREATE TABLE `medicine` (
  `medicine_id` int(10) UNSIGNED NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `active_ingredient_size` decimal(10,3) UNSIGNED NOT NULL,
  `active_ingredient_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user`
--

CREATE TABLE `user` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(320) NOT NULL,
  `user_birthday` date NOT NULL,
  `user_password` char(60) NOT NULL,
  `user_password_salt` char(64) NOT NULL,
  `user_height` smallint(3) UNSIGNED NOT NULL,
  `user_is_allergic` tinyint(1) UNSIGNED NOT NULL,
  `user_is_allergic_to_medicines` tinyint(1) UNSIGNED NOT NULL,
  `user_is_taking_medicine` tinyint(1) UNSIGNED NOT NULL,
  `user_is_have_health_problem` tinyint(1) UNSIGNED NOT NULL,
  `user_is_have_chronic_illness` tinyint(1) UNSIGNED NOT NULL,
  `user_is_doctor` tinyint(1) UNSIGNED NOT NULL,
  `gender_id` tinyint(1) UNSIGNED NOT NULL,
  `activity_id` tinyint(1) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user_allergy`
--

CREATE TABLE `user_allergy` (
  `user_allergy_id` int(10) UNSIGNED NOT NULL,
  `user_allergy_start` date NOT NULL,
  `user_allergy_end` date NOT NULL,
  `allergy_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user_disease`
--

CREATE TABLE `user_disease` (
  `user_disease_id` int(10) UNSIGNED NOT NULL,
  `user_disease_start` date NOT NULL,
  `user_disease_end` date NOT NULL,
  `disease_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user_goal`
--

CREATE TABLE `user_goal` (
  `user_goal_id` int(10) UNSIGNED NOT NULL,
  `goal_id` tinyint(1) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user_medicine`
--

CREATE TABLE `user_medicine` (
  `user_medicine_id` int(10) UNSIGNED NOT NULL,
  `user_medicine_start` date NOT NULL,
  `user_medicine_end` date NOT NULL,
  `user_medicine_dose_per_day` tinyint(2) UNSIGNED NOT NULL,
  `medicine_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `user_weight`
--

CREATE TABLE `user_weight` (
  `user_weight_id` int(10) UNSIGNED NOT NULL,
  `user_weight_weight` smallint(3) UNSIGNED NOT NULL,
  `user_weight_date` date NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `active_ingredient`
--
ALTER TABLE `active_ingredient`
  ADD PRIMARY KEY (`active_ingredient_id`),
  ADD KEY `active_ingredient_id` (`active_ingredient_id`);

--
-- A tábla indexei `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `activity_id` (`activity_id`);

--
-- A tábla indexei `allergy`
--
ALTER TABLE `allergy`
  ADD PRIMARY KEY (`allergy_id`),
  ADD KEY `allergy_id` (`allergy_id`);

--
-- A tábla indexei `blood_glucose_measurement`
--
ALTER TABLE `blood_glucose_measurement`
  ADD PRIMARY KEY (`blood_glucose_measurement_id`),
  ADD KEY `blood_glucose_measurement_id` (`blood_glucose_measurement_id`,`user_id`),
  ADD KEY `blood_glucose_measurement_type_id` (`blood_glucose_measurement_type_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `blood_glucose_measurement_type`
--
ALTER TABLE `blood_glucose_measurement_type`
  ADD PRIMARY KEY (`blood_glucose_measurement_type_id`),
  ADD KEY `blood_glucose_measurement_type_id` (`blood_glucose_measurement_type_id`);

--
-- A tábla indexei `blood_pressure_measurement`
--
ALTER TABLE `blood_pressure_measurement`
  ADD PRIMARY KEY (`blood_pressure_measurement_id`),
  ADD KEY `blood_pressure_measurement_id` (`blood_pressure_measurement_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `disease`
--
ALTER TABLE `disease`
  ADD PRIMARY KEY (`disease_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- A tábla indexei `gender`
--
ALTER TABLE `gender`
  ADD PRIMARY KEY (`gender_id`),
  ADD KEY `gender_id` (`gender_id`);

--
-- A tábla indexei `goal`
--
ALTER TABLE `goal`
  ADD PRIMARY KEY (`goal_id`),
  ADD KEY `goal_id` (`goal_id`);

--
-- A tábla indexei `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`medicine_id`),
  ADD KEY `medicine_id` (`medicine_id`,`active_ingredient_id`),
  ADD KEY `active_ingredient_id` (`active_ingredient_id`);

--
-- A tábla indexei `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD KEY `user_id` (`user_id`,`gender_id`,`activity_id`),
  ADD KEY `gender_id` (`gender_id`),
  ADD KEY `activity_id` (`activity_id`);

--
-- A tábla indexei `user_allergy`
--
ALTER TABLE `user_allergy`
  ADD PRIMARY KEY (`user_allergy_id`),
  ADD KEY `user_allergy_id` (`user_allergy_id`,`allergy_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `allergy_id` (`allergy_id`);

--
-- A tábla indexei `user_disease`
--
ALTER TABLE `user_disease`
  ADD PRIMARY KEY (`user_disease_id`),
  ADD KEY `user_disease_id` (`user_disease_id`,`disease_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- A tábla indexei `user_goal`
--
ALTER TABLE `user_goal`
  ADD PRIMARY KEY (`user_goal_id`),
  ADD KEY `user_goal_id` (`user_goal_id`,`goal_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `goal_id` (`goal_id`);

--
-- A tábla indexei `user_medicine`
--
ALTER TABLE `user_medicine`
  ADD PRIMARY KEY (`user_medicine_id`),
  ADD KEY `user_medicine_id` (`user_medicine_id`,`medicine_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `user_weight`
--
ALTER TABLE `user_weight`
  ADD PRIMARY KEY (`user_weight_id`),
  ADD KEY `user_weight_id` (`user_weight_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `active_ingredient`
--
ALTER TABLE `active_ingredient`
  MODIFY `active_ingredient_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `activity`
--
ALTER TABLE `activity`
  MODIFY `activity_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT a táblához `allergy`
--
ALTER TABLE `allergy`
  MODIFY `allergy_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `blood_glucose_measurement`
--
ALTER TABLE `blood_glucose_measurement`
  MODIFY `blood_glucose_measurement_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `blood_glucose_measurement_type`
--
ALTER TABLE `blood_glucose_measurement_type`
  MODIFY `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `blood_pressure_measurement`
--
ALTER TABLE `blood_pressure_measurement`
  MODIFY `blood_pressure_measurement_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `disease`
--
ALTER TABLE `disease`
  MODIFY `disease_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `gender`
--
ALTER TABLE `gender`
  MODIFY `gender_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT a táblához `goal`
--
ALTER TABLE `goal`
  MODIFY `goal_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT a táblához `medicine`
--
ALTER TABLE `medicine`
  MODIFY `medicine_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT a táblához `user_allergy`
--
ALTER TABLE `user_allergy`
  MODIFY `user_allergy_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `user_disease`
--
ALTER TABLE `user_disease`
  MODIFY `user_disease_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `user_goal`
--
ALTER TABLE `user_goal`
  MODIFY `user_goal_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT a táblához `user_medicine`
--
ALTER TABLE `user_medicine`
  MODIFY `user_medicine_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `user_weight`
--
ALTER TABLE `user_weight`
  MODIFY `user_weight_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `blood_glucose_measurement`
--
ALTER TABLE `blood_glucose_measurement`
  ADD CONSTRAINT `blood_glucose_measurement_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `blood_glucose_measurement_ibfk_2` FOREIGN KEY (`blood_glucose_measurement_type_id`) REFERENCES `blood_glucose_measurement_type` (`blood_glucose_measurement_type_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `blood_pressure_measurement`
--
ALTER TABLE `blood_pressure_measurement`
  ADD CONSTRAINT `blood_pressure_measurement_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `medicine`
--
ALTER TABLE `medicine`
  ADD CONSTRAINT `medicine_ibfk_1` FOREIGN KEY (`active_ingredient_id`) REFERENCES `active_ingredient` (`active_ingredient_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_2` FOREIGN KEY (`activity_id`) REFERENCES `activity` (`activity_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_ibfk_3` FOREIGN KEY (`gender_id`) REFERENCES `gender` (`gender_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user_allergy`
--
ALTER TABLE `user_allergy`
  ADD CONSTRAINT `user_allergy_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_allergy_ibfk_2` FOREIGN KEY (`allergy_id`) REFERENCES `allergy` (`allergy_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user_disease`
--
ALTER TABLE `user_disease`
  ADD CONSTRAINT `user_disease_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_disease_ibfk_2` FOREIGN KEY (`disease_id`) REFERENCES `disease` (`disease_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user_goal`
--
ALTER TABLE `user_goal`
  ADD CONSTRAINT `user_goal_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_goal_ibfk_2` FOREIGN KEY (`goal_id`) REFERENCES `goal` (`goal_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user_medicine`
--
ALTER TABLE `user_medicine`
  ADD CONSTRAINT `user_medicine_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `user_weight`
--
ALTER TABLE `user_weight`
  ADD CONSTRAINT `user_weight_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
