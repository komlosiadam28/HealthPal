-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: localhost
-- Létrehozás ideje: 2025. Feb 10. 11:29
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
-- Tábla szerkezet ehhez a táblához `r6n53_active_ingredient`
--

CREATE TABLE `r6n53_active_ingredient` (
  `active_ingredient_id` int(10) UNSIGNED NOT NULL,
  `active_ingredient_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_activity`
--

CREATE TABLE `r6n53_activity` (
  `activity_id` tinyint(1) UNSIGNED NOT NULL,
  `activity_activity` varchar(30) NOT NULL,
  `activity_value` smallint(5) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_allergy`
--

CREATE TABLE `r6n53_allergy` (
  `allergy_id` int(10) UNSIGNED NOT NULL,
  `allergy_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_blood_glucose_measurement`
--

CREATE TABLE `r6n53_blood_glucose_measurement` (
  `blood_glucose_measurement_id` int(10) UNSIGNED NOT NULL,
  `blood_glucose_measurement_value` decimal(5,2) UNSIGNED NOT NULL,
  `blood_glucose_measurement_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_blood_glucose_measurement_type`
--

CREATE TABLE `r6n53_blood_glucose_measurement_type` (
  `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL,
  `blood_glucose_measurement_type_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_blood_pressure_measurement`
--

CREATE TABLE `r6n53_blood_pressure_measurement` (
  `blood_pressure_measurement_id` int(10) UNSIGNED NOT NULL,
  `blood_pressure_measurement_upper_value` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_lower_value` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_pulse` smallint(3) UNSIGNED NOT NULL,
  `blood_pressure_measurement_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_disease`
--

CREATE TABLE `r6n53_disease` (
  `disease_id` int(10) UNSIGNED NOT NULL,
  `disease_disease` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_gender`
--

CREATE TABLE `r6n53_gender` (
  `gender_id` tinyint(1) UNSIGNED NOT NULL,
  `gender_gender` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_goal`
--

CREATE TABLE `r6n53_goal` (
  `goal_id` tinyint(1) UNSIGNED NOT NULL,
  `goal_goal` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_medicine`
--

CREATE TABLE `r6n53_medicine` (
  `medicine_id` int(10) UNSIGNED NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `active_ingredient_size` decimal(10,3) UNSIGNED NOT NULL,
  `active_ingredient_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user`
--

CREATE TABLE `r6n53_user` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(320) NOT NULL,
  `user_birthday` date NOT NULL,
  `user_password` char(60) NOT NULL,
  `user_height` smallint(3) UNSIGNED NOT NULL,
  `user_is_doctor` tinyint(1) UNSIGNED NOT NULL,
  `gender_id` tinyint(1) UNSIGNED NOT NULL,
  `activity_id` tinyint(1) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user_allergy`
--

CREATE TABLE `r6n53_user_allergy` (
  `user_allergy_id` int(10) UNSIGNED NOT NULL,
  `user_allergy_start` date NOT NULL,
  `user_allergy_end` date NOT NULL,
  `allergy_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user_disease`
--

CREATE TABLE `r6n53_user_disease` (
  `user_disease_id` int(10) UNSIGNED NOT NULL,
  `user_disease_start` date NOT NULL,
  `user_disease_end` date NOT NULL,
  `disease_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user_goal`
--

CREATE TABLE `r6n53_user_goal` (
  `user_goal_id` int(10) UNSIGNED NOT NULL,
  `goal_id` tinyint(1) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user_medicine`
--

CREATE TABLE `r6n53_user_medicine` (
  `user_medicine_id` int(10) UNSIGNED NOT NULL,
  `user_medicine_start` date NOT NULL,
  `user_medicine_end` date NOT NULL,
  `user_medicine_dose_per_day` tinyint(2) UNSIGNED NOT NULL,
  `medicine_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `r6n53_user_weight`
--

CREATE TABLE `r6n53_user_weight` (
  `user_weight_id` int(10) UNSIGNED NOT NULL,
  `user_weight_weight` smallint(3) UNSIGNED NOT NULL,
  `user_weight_date` date NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_hungarian_ci;

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `r6n53_active_ingredient`
--
ALTER TABLE `r6n53_active_ingredient`
  ADD PRIMARY KEY (`active_ingredient_id`),
  ADD KEY `active_ingredient_id` (`active_ingredient_id`);

--
-- A tábla indexei `r6n53_activity`
--
ALTER TABLE `r6n53_activity`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `activity_id` (`activity_id`);

--
-- A tábla indexei `r6n53_allergy`
--
ALTER TABLE `r6n53_allergy`
  ADD PRIMARY KEY (`allergy_id`),
  ADD KEY `allergy_id` (`allergy_id`);

--
-- A tábla indexei `r6n53_blood_glucose_measurement`
--
ALTER TABLE `r6n53_blood_glucose_measurement`
  ADD PRIMARY KEY (`blood_glucose_measurement_id`),
  ADD KEY `blood_glucose_measurement_id` (`blood_glucose_measurement_id`,`user_id`),
  ADD KEY `blood_glucose_measurement_type_id` (`blood_glucose_measurement_type_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `r6n53_blood_glucose_measurement_type`
--
ALTER TABLE `r6n53_blood_glucose_measurement_type`
  ADD PRIMARY KEY (`blood_glucose_measurement_type_id`),
  ADD KEY `blood_glucose_measurement_type_id` (`blood_glucose_measurement_type_id`);

--
-- A tábla indexei `r6n53_blood_pressure_measurement`
--
ALTER TABLE `r6n53_blood_pressure_measurement`
  ADD PRIMARY KEY (`blood_pressure_measurement_id`),
  ADD KEY `blood_pressure_measurement_id` (`blood_pressure_measurement_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `r6n53_disease`
--
ALTER TABLE `r6n53_disease`
  ADD PRIMARY KEY (`disease_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- A tábla indexei `r6n53_gender`
--
ALTER TABLE `r6n53_gender`
  ADD PRIMARY KEY (`gender_id`),
  ADD KEY `gender_id` (`gender_id`);

--
-- A tábla indexei `r6n53_goal`
--
ALTER TABLE `r6n53_goal`
  ADD PRIMARY KEY (`goal_id`),
  ADD KEY `goal_id` (`goal_id`);

--
-- A tábla indexei `r6n53_medicine`
--
ALTER TABLE `r6n53_medicine`
  ADD PRIMARY KEY (`medicine_id`),
  ADD KEY `medicine_id` (`medicine_id`,`active_ingredient_id`),
  ADD KEY `active_ingredient_id` (`active_ingredient_id`);

--
-- A tábla indexei `r6n53_user`
--
ALTER TABLE `r6n53_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_email` (`user_email`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD KEY `user_id` (`user_id`,`gender_id`,`activity_id`),
  ADD KEY `gender_id` (`gender_id`),
  ADD KEY `activity_id` (`activity_id`);

--
-- A tábla indexei `r6n53_user_allergy`
--
ALTER TABLE `r6n53_user_allergy`
  ADD PRIMARY KEY (`user_allergy_id`),
  ADD KEY `user_allergy_id` (`user_allergy_id`,`allergy_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `allergy_id` (`allergy_id`);

--
-- A tábla indexei `r6n53_user_disease`
--
ALTER TABLE `r6n53_user_disease`
  ADD PRIMARY KEY (`user_disease_id`),
  ADD KEY `user_disease_id` (`user_disease_id`,`disease_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- A tábla indexei `r6n53_user_goal`
--
ALTER TABLE `r6n53_user_goal`
  ADD PRIMARY KEY (`user_goal_id`),
  ADD KEY `user_goal_id` (`user_goal_id`,`goal_id`,`user_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `goal_id` (`goal_id`);

--
-- A tábla indexei `r6n53_user_medicine`
--
ALTER TABLE `r6n53_user_medicine`
  ADD PRIMARY KEY (`user_medicine_id`),
  ADD KEY `user_medicine_id` (`user_medicine_id`,`medicine_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A tábla indexei `r6n53_user_weight`
--
ALTER TABLE `r6n53_user_weight`
  ADD PRIMARY KEY (`user_weight_id`),
  ADD KEY `user_weight_id` (`user_weight_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `r6n53_active_ingredient`
--
ALTER TABLE `r6n53_active_ingredient`
  MODIFY `active_ingredient_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_activity`
--
ALTER TABLE `r6n53_activity`
  MODIFY `activity_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_allergy`
--
ALTER TABLE `r6n53_allergy`
  MODIFY `allergy_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_blood_glucose_measurement`
--
ALTER TABLE `r6n53_blood_glucose_measurement`
  MODIFY `blood_glucose_measurement_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_blood_glucose_measurement_type`
--
ALTER TABLE `r6n53_blood_glucose_measurement_type`
  MODIFY `blood_glucose_measurement_type_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_blood_pressure_measurement`
--
ALTER TABLE `r6n53_blood_pressure_measurement`
  MODIFY `blood_pressure_measurement_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_disease`
--
ALTER TABLE `r6n53_disease`
  MODIFY `disease_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_gender`
--
ALTER TABLE `r6n53_gender`
  MODIFY `gender_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_goal`
--
ALTER TABLE `r6n53_goal`
  MODIFY `goal_id` tinyint(1) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_medicine`
--
ALTER TABLE `r6n53_medicine`
  MODIFY `medicine_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user`
--
ALTER TABLE `r6n53_user`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user_allergy`
--
ALTER TABLE `r6n53_user_allergy`
  MODIFY `user_allergy_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user_disease`
--
ALTER TABLE `r6n53_user_disease`
  MODIFY `user_disease_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user_goal`
--
ALTER TABLE `r6n53_user_goal`
  MODIFY `user_goal_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user_medicine`
--
ALTER TABLE `r6n53_user_medicine`
  MODIFY `user_medicine_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `r6n53_user_weight`
--
ALTER TABLE `r6n53_user_weight`
  MODIFY `user_weight_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `r6n53_blood_glucose_measurement`
--
ALTER TABLE `r6n53_blood_glucose_measurement`
  ADD CONSTRAINT `r6n53_blood_glucose_measurement_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `r6n53_blood_glucose_measurement_ibfk_2` FOREIGN KEY (`blood_glucose_measurement_type_id`) REFERENCES `r6n53_blood_glucose_measurement_type` (`blood_glucose_measurement_type_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_blood_pressure_measurement`
--
ALTER TABLE `r6n53_blood_pressure_measurement`
  ADD CONSTRAINT `r6n53_blood_pressure_measurement_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_medicine`
--
ALTER TABLE `r6n53_medicine`
  ADD CONSTRAINT `r6n53_medicine_ibfk_1` FOREIGN KEY (`active_ingredient_id`) REFERENCES `r6n53_active_ingredient` (`active_ingredient_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user`
--
ALTER TABLE `r6n53_user`
  ADD CONSTRAINT `r6n53_user_ibfk_1` FOREIGN KEY (`gender_id`) REFERENCES `r6n53_gender` (`gender_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `r6n53_user_ibfk_2` FOREIGN KEY (`activity_id`) REFERENCES `r6n53_activity` (`activity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user_allergy`
--
ALTER TABLE `r6n53_user_allergy`
  ADD CONSTRAINT `r6n53_user_allergy_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `r6n53_user_allergy_ibfk_2` FOREIGN KEY (`allergy_id`) REFERENCES `r6n53_allergy` (`allergy_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user_disease`
--
ALTER TABLE `r6n53_user_disease`
  ADD CONSTRAINT `r6n53_user_disease_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `r6n53_user_disease_ibfk_2` FOREIGN KEY (`disease_id`) REFERENCES `r6n53_disease` (`disease_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user_goal`
--
ALTER TABLE `r6n53_user_goal`
  ADD CONSTRAINT `r6n53_user_goal_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `r6n53_user_goal_ibfk_2` FOREIGN KEY (`goal_id`) REFERENCES `r6n53_goal` (`goal_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user_medicine`
--
ALTER TABLE `r6n53_user_medicine`
  ADD CONSTRAINT `r6n53_user_medicine_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Megkötések a táblához `r6n53_user_weight`
--
ALTER TABLE `r6n53_user_weight`
  ADD CONSTRAINT `r6n53_user_weight_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `r6n53_user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
