-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2024 at 02:58 AM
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
-- Database: `voting`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ADMIN_ID` int(11) NOT NULL,
  `EMAIL` varchar(45) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `USER_CNIC` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ADMIN_ID`, `EMAIL`, `PASSWORD`, `USER_CNIC`) VALUES
(14, 'muhammadlarosh7@gmail.com', '$2y$12$0tDCtL/LTWW.ktwPCqlAh.8iuKe2VVwogPlIbMFI7fZGYZK6Ih0uS', '111');

-- --------------------------------------------------------

--
-- Table structure for table `candidate`
--

CREATE TABLE `candidate` (
  `CNIC` varchar(15) NOT NULL,
  `PARTY_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidate`
--

INSERT INTO `candidate` (`CNIC`, `PARTY_ID`) VALUES
('111', 1),
('444', 1),
('12', 4),
('333', 4);

-- --------------------------------------------------------

--
-- Table structure for table `candidate_seat`
--

CREATE TABLE `candidate_seat` (
  `CANDIDATE_CNIC` varchar(15) NOT NULL,
  `SEAT_NO` varchar(7) NOT NULL,
  `SIGN` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidate_seat`
--

INSERT INTO `candidate_seat` (`CANDIDATE_CNIC`, `SEAT_NO`, `SIGN`) VALUES
('111', 'NA 1', 'Bat'),
('111', 'PK 1', 'Bat'),
('12', 'NA 1', 'Lion'),
('12', 'NA 2', 'Lion'),
('12', 'NA 3', 'Lion'),
('333', 'NA 1', 'Rocket'),
('444', 'NA 1', 'Bat'),
('444', 'NA 2', 'Bat'),
('444', 'NA 3', 'Bat'),
('444', 'NA 4', 'Bat');

-- --------------------------------------------------------

--
-- Table structure for table `election`
--

CREATE TABLE `election` (
  `ELECTION_ID` int(11) NOT NULL,
  `STARTING_TIME` datetime DEFAULT NULL,
  `ENDING_TIME` datetime DEFAULT NULL,
  `RESULT` varchar(45) DEFAULT NULL,
  `STARTED_BY_ADMIN` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `election`
--

INSERT INTO `election` (`ELECTION_ID`, `STARTING_TIME`, `ENDING_TIME`, `RESULT`, `STARTED_BY_ADMIN`) VALUES
(4, '2024-05-20 22:59:00', '2024-05-20 23:01:00', NULL, 14),
(5, '2024-05-20 22:59:00', '2024-05-20 23:10:00', NULL, 14),
(6, '2024-05-20 22:59:00', '2024-05-20 23:15:00', NULL, 14),
(7, '2024-05-20 22:59:00', '2024-05-20 23:18:00', NULL, 14),
(8, '2024-05-20 22:59:00', '2024-05-20 23:22:00', NULL, 14),
(9, '2024-05-20 22:59:00', '2024-05-20 23:32:00', NULL, 14),
(10, '2024-05-20 22:59:00', '2024-05-20 23:52:00', NULL, 14),
(11, '2024-05-20 22:59:00', '2024-05-21 05:49:25', 'PTI', 14),
(12, '2024-05-22 05:54:00', '2024-05-21 05:54:21', 'IND', 14),
(13, '2024-05-30 05:54:00', '2024-05-21 05:54:51', 'IND', 14);

-- --------------------------------------------------------

--
-- Table structure for table `party`
--

CREATE TABLE `party` (
  `PARTY_ID` int(11) NOT NULL,
  `PARTY_NAME` varchar(45) DEFAULT NULL,
  `SIGN` varchar(45) DEFAULT NULL,
  `CHAIRMAN` varchar(45) DEFAULT NULL,
  `CREATION_DATE` date DEFAULT NULL,
  `HEADQUARTER` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `party`
--

INSERT INTO `party` (`PARTY_ID`, `PARTY_NAME`, `SIGN`, `CHAIRMAN`, `CREATION_DATE`, `HEADQUARTER`) VALUES
(1, 'PTI', 'Bat', 'Imran', '2024-05-30', 'Peshawar'),
(3, 'PMLN', 'Lion', 'Nawaz', '2024-05-30', 'Lahore'),
(4, 'IND', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seat`
--

CREATE TABLE `seat` (
  `SEAT_NO` varchar(7) NOT NULL,
  `TYPE` varchar(45) DEFAULT NULL,
  `PLACE` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat`
--

INSERT INTO `seat` (`SEAT_NO`, `TYPE`, `PLACE`) VALUES
('NA 1', 'National Assembly', 'Peshawar'),
('NA 2', 'National Assembly', 'Hayatabad'),
('NA 3', 'National Assembly', 'kohat'),
('NA 4', 'National Assembly', 'a'),
('NA 5', 'National Assembly', 'a'),
('PK 1', 'Provincial Assembly', 'Peshawar'),
('PK 2', 'Provincial Assembly', 'Bara');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `CNIC` varchar(15) NOT NULL,
  `NAME` varchar(45) DEFAULT NULL,
  `FATHER_NAME` varchar(45) DEFAULT NULL,
  `PHONE_NO` varchar(16) DEFAULT NULL,
  `DOB` date DEFAULT NULL,
  `ADDRESS` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`CNIC`, `NAME`, `FATHER_NAME`, `PHONE_NO`, `DOB`, `ADDRESS`) VALUES
('111', 'Fayaz', 'Noor', '222', '2024-05-29', 'aaaa'),
('12', 'ali', 'khan', '34', '0000-00-00', 'value-6'),
('15', 'Aashir', 'Khan', '111', '2024-05-01', 'aaaa'),
('333', 'aaa', 'aa', '111', '2024-05-02', 'ar'),
('444', 'Aashir', 'Khan', '222', '2024-05-21', 'aaaa');

-- --------------------------------------------------------

--
-- Table structure for table `vote`
--

CREATE TABLE `vote` (
  `VOTER_CNIC` varchar(15) NOT NULL,
  `CANDIDATE_CNIC` varchar(15) NOT NULL,
  `ELECTION_ID` int(11) NOT NULL,
  `SEAT_NO` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vote`
--

INSERT INTO `vote` (`VOTER_CNIC`, `CANDIDATE_CNIC`, `ELECTION_ID`, `SEAT_NO`) VALUES
('12', '333', 6, 'NA 1'),
('15', '111', 11, 'NA 1'),
('15', '12', 6, 'NA 1'),
('15', '12', 8, 'NA 1'),
('15', '12', 9, 'NA 1'),
('15', '12', 10, 'NA 1'),
('15', '12', 11, 'NA 2'),
('15', '444', 11, 'NA 3'),
('12', '111', 11, 'PK 1');

-- --------------------------------------------------------

--
-- Table structure for table `voter`
--

CREATE TABLE `voter` (
  `CNIC` varchar(15) NOT NULL,
  `EMAIL` varchar(45) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `NA_SEAT_NO` varchar(7) DEFAULT NULL,
  `PA_SEAT_NO` varchar(7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voter`
--

INSERT INTO `voter` (`CNIC`, `EMAIL`, `PASSWORD`, `NA_SEAT_NO`, `PA_SEAT_NO`) VALUES
('12', NULL, NULL, 'NA 1', 'PK 1'),
('15', 'a@gmail.com', '$2y$12$xIS9dLpuv0nxHukzYtStD.KoX5i10eFnbdtHAG.jUS5rtxqWH6rAy', 'NA 1', 'PK 1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ADMIN_ID`),
  ADD KEY `fk_ADMIN_USER1_idx` (`USER_CNIC`);

--
-- Indexes for table `candidate`
--
ALTER TABLE `candidate`
  ADD PRIMARY KEY (`CNIC`),
  ADD KEY `fk_CANDIDATE_USER1_idx` (`CNIC`),
  ADD KEY `fk_CANDIDATE_PARTY1_idx` (`PARTY_ID`);

--
-- Indexes for table `candidate_seat`
--
ALTER TABLE `candidate_seat`
  ADD PRIMARY KEY (`CANDIDATE_CNIC`,`SEAT_NO`),
  ADD KEY `fk_CANDIDATE_SEAT_CANDIDATE1_idx` (`CANDIDATE_CNIC`),
  ADD KEY `fk_CANDIDATE_SEAT_SEAT1_idx` (`SEAT_NO`);

--
-- Indexes for table `election`
--
ALTER TABLE `election`
  ADD PRIMARY KEY (`ELECTION_ID`),
  ADD KEY `fk_ELECTION_ADMIN1_idx` (`STARTED_BY_ADMIN`);

--
-- Indexes for table `party`
--
ALTER TABLE `party`
  ADD PRIMARY KEY (`PARTY_ID`),
  ADD UNIQUE KEY `PARTY_NAME_UNIQUE` (`PARTY_NAME`);

--
-- Indexes for table `seat`
--
ALTER TABLE `seat`
  ADD PRIMARY KEY (`SEAT_NO`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`CNIC`);

--
-- Indexes for table `vote`
--
ALTER TABLE `vote`
  ADD PRIMARY KEY (`VOTER_CNIC`,`CANDIDATE_CNIC`,`ELECTION_ID`),
  ADD KEY `fk_VOTE_VOTER1_idx` (`VOTER_CNIC`),
  ADD KEY `fk_VOTE_CANDIDATE1_idx` (`CANDIDATE_CNIC`),
  ADD KEY `fk_VOTE_ELECTION1_idx` (`ELECTION_ID`),
  ADD KEY `fk_VOTE_SEAT1_idx` (`SEAT_NO`);

--
-- Indexes for table `voter`
--
ALTER TABLE `voter`
  ADD PRIMARY KEY (`CNIC`),
  ADD KEY `fk_VOTER_USER1_idx` (`CNIC`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `ADMIN_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `election`
--
ALTER TABLE `election`
  MODIFY `ELECTION_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `party`
--
ALTER TABLE `party`
  MODIFY `PARTY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_ADMIN_USER1` FOREIGN KEY (`USER_CNIC`) REFERENCES `user` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `candidate`
--
ALTER TABLE `candidate`
  ADD CONSTRAINT `fk_CANDIDATE_PARTY1` FOREIGN KEY (`PARTY_ID`) REFERENCES `party` (`PARTY_ID`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_CANDIDATE_USER1` FOREIGN KEY (`CNIC`) REFERENCES `user` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `candidate_seat`
--
ALTER TABLE `candidate_seat`
  ADD CONSTRAINT `fk_CANDIDATE_SEAT_CANDIDATE1` FOREIGN KEY (`CANDIDATE_CNIC`) REFERENCES `candidate` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_CANDIDATE_SEAT_SEAT1` FOREIGN KEY (`SEAT_NO`) REFERENCES `seat` (`SEAT_NO`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `election`
--
ALTER TABLE `election`
  ADD CONSTRAINT `fk_ELECTION_ADMIN1` FOREIGN KEY (`STARTED_BY_ADMIN`) REFERENCES `admin` (`ADMIN_ID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `vote`
--
ALTER TABLE `vote`
  ADD CONSTRAINT `fk_VOTE_CANDIDATE1` FOREIGN KEY (`CANDIDATE_CNIC`) REFERENCES `candidate` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_VOTE_ELECTION1` FOREIGN KEY (`ELECTION_ID`) REFERENCES `election` (`ELECTION_ID`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_VOTE_SEAT1` FOREIGN KEY (`SEAT_NO`) REFERENCES `seat` (`SEAT_NO`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_VOTE_VOTER1` FOREIGN KEY (`VOTER_CNIC`) REFERENCES `voter` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `voter`
--
ALTER TABLE `voter`
  ADD CONSTRAINT `fk_VOTER_USER1` FOREIGN KEY (`CNIC`) REFERENCES `user` (`CNIC`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
