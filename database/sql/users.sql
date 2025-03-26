-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 26, 2025 at 12:15 PM
-- Server version: 5.7.44-log
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrmsNew`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--


--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `avatar`, `name`, `password`, `division_id`, `status`, `role_id`, `email`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`, `section_id`) VALUES
(1, NULL, 'Admin HR', '$2y$12$ubnfNravSIu/1LL1qhOVkOEAnXXZ3vX42WVm8Hkc9B13zxD7bN7Di', 1, 0, 2, 'admin_hr@dica.gov.mm', NULL, 'LKLisQhVqx5C65JgWCBqFb40JbpP2n0NQ08Q72e0XaIvHzFlXt3aJTELmWvZ', '2024-12-12 22:33:31', '2025-03-04 01:50:04', NULL),
(2, NULL, 'Admin Finance', '$2y$12$AN1ofbWlAfAZP/fPYYtBT.nLkS2lla8uZhOm2k4hBupqifBoqpD2C', 1, 0, 3, 'admin_finance@dica.gov.mm', NULL, 'GVKxFmwfnyn3tlRlvuVgM4lGRcnfATCld3z2AWH11EwRy3o2sDfk2ixgnFeB', '2024-12-12 22:33:31', '2025-03-04 01:49:57', NULL),
(7, NULL, 'inv1', '$2y$12$XAs2HRdqXfrgNM0gp0/HS.dhSKPSLiPxEbNGHhOAGXgqLPsZzl4yy', 2, NULL, 4, 'inv1@dica.gov.mm', NULL, NULL, '2025-03-03 03:44:29', '2025-03-03 03:44:29', NULL),
(8, NULL, 'inv2', '$2y$12$33le/r9OJHCmeygUFtHVyOEZcbJOZygKhQVKi9Zuv4348RzFxjsmW', 3, 1, 4, 'inv2@dica.gov.mm', NULL, NULL, '2025-03-03 03:45:03', '2025-03-03 03:45:03', NULL),
(9, NULL, 'inv3', '$2y$12$yu.5xujhLVX4.QZ7rJop2unI7IMTU5roR.7pRHm4vhe8C/0J6ZuvG', 4, NULL, 4, 'inv3@dica.gov.mm', NULL, NULL, '2025-03-03 03:45:27', '2025-03-03 03:45:27', NULL),
(10, NULL, 'inv4', '$2y$12$Gaj2oqY8ibSgEqedsoKFKOFydqYqx1fpT5aobUUbRnuH69hBrGKL2', 5, NULL, 4, 'inv4@dica.gov.mm', NULL, NULL, '2025-03-03 03:45:46', '2025-03-03 03:45:46', NULL),
(11, NULL, 'pl', '$2y$12$YnZE2fnYmOCQFZEfbSUn4.AsdrBSXjgr84tbZLBNuiiRqiQOlRT5G', 6, NULL, 4, 'pl@dica.gov.mm', NULL, NULL, '2025-03-03 03:46:17', '2025-03-03 03:47:29', NULL),
(12, NULL, 'ip', '$2y$12$wCUME1ybPIxVGeTPBTT/ju1.wg/PVbdUoh9wjnL5JaLilMty6VCbe', 7, NULL, 4, 'ip@dica.gov.mm', NULL, NULL, '2025-03-03 03:47:10', '2025-03-03 03:47:10', NULL),
(13, NULL, 'im', '$2y$12$sVaCg176.D4RlNIfwNzHVOUszslQaRnoiwooTASP4tnYW3d/bmX4q', 8, NULL, 4, 'im@dica.gov.mm', NULL, NULL, '2025-03-03 03:48:02', '2025-03-03 03:48:02', NULL),
(14, NULL, 'afhr', '$2y$12$nN7knCNcOY8WMBlnLqWq3uKTjo9/d6t.dYXIb1Kjfg00ntS0YEZ8u', 1, NULL, 4, 'afhr@dica.gov.mm', NULL, NULL, '2025-03-03 03:48:58', '2025-03-09 22:49:16', 1),
(15, NULL, 'aff', '$2y$12$ubnfNravSIu/1LL1qhOVkOEAnXXZ3vX42WVm8Hkc9B13zxD7bN7Di', 1, NULL, 4, 'aff@dica.gov.mm', NULL, '379nYANd9Uny8j5zjjkSXAnfsboRnsxxOkgNonah5MSXGw5D6kYWd6UWAXoK', '2025-03-03 03:49:18', '2025-03-06 23:43:20', 2),
(16, NULL, 'afg', '$2y$12$ubnfNravSIu/1LL1qhOVkOEAnXXZ3vX42WVm8Hkc9B13zxD7bN7Di', 1, NULL, 4, 'afg@dica.gov.mm', NULL, 'dcayawNiyWXF2wOn3meB4L3UdO0HWbV1gZGBLNS4lfsJtoRiSCKbjURkNFBg', '2025-03-03 03:49:32', '2025-03-06 23:43:30', 3),
(17, NULL, 'company', '$2y$12$vAE3xq1zmsRolL0qvUmfHedbKpEunaWaNYuAM81GFmf6Tf66/KhPm', 10, NULL, 4, 'company@dica.gov.mm', NULL, NULL, '2025-03-04 01:00:55', '2025-03-04 01:00:55', NULL),
(18, NULL, 'HR', '$2y$12$RSb4LDStcp1XWHc0QfpP4O6EtB8xacE3J/TaZCOuVWjas7gXiGlh.', 11, NULL, 4, 'hr@dica.gov.mm', NULL, NULL, '2025-03-04 01:01:23', '2025-03-04 01:47:36', NULL),
(19, NULL, 'ygn', '$2y$12$XGi8/R.NqWc2.wbUpUuEnuN4Dr/MDyv.5l/a2asAJHcgiHPfoS6OS', 12, NULL, 4, 'ygn@dica.gov.mm', NULL, NULL, '2025-03-04 01:01:44', '2025-03-04 01:01:44', NULL),
(20, NULL, 'npt', '$2y$12$0eeHN55m97xBghUIPyhXoOesm4j1YijMYhufckeL/Q26xfthOmW6C', 13, NULL, 4, 'npt@dica.gov.mm', NULL, NULL, '2025-03-04 01:01:57', '2025-03-04 01:02:03', NULL),
(21, NULL, 'mdy', '$2y$12$HmXHIRoZt6JndW3B8Hbe3Oc.wyEzwDwgGFG22vqHph3mRksDeQQ9m', 14, NULL, 4, 'mdy@dica.gov.mm', NULL, NULL, '2025-03-04 01:02:17', '2025-03-04 01:02:17', NULL),
(22, NULL, 'shan', '$2y$12$6pzQ0h5XjIygxb/JHwsmU.5LDAZhz7FXxHS/Cm50mn2U1tTjBZpGi', 15, NULL, 4, 'shan@dica.gov.mm', NULL, NULL, '2025-03-04 01:02:34', '2025-03-04 01:02:34', NULL),
(23, NULL, 'mon', '$2y$12$azTGx6Zfvqv5rBOKrxnVt.aTmtubdRVLUiFx1Obi//R/DFU2Lrx8W', 16, NULL, 4, 'mon@dica.gov.mm', NULL, NULL, '2025-03-04 01:03:04', '2025-03-04 01:47:47', NULL),
(24, NULL, 'aya', '$2y$12$0alliApOsYH.ZveRFY.BA.AjUcuwWqsi995mcjpjB/eVopAGGwpAK', 17, NULL, 4, 'aya@dica.gov.mm', NULL, NULL, '2025-03-04 01:03:23', '2025-03-04 01:48:00', NULL),
(25, NULL, 'tanintharyi', '$2y$12$6p.dPjjFlc4JHOXgO18X8O8raKG94qMqapRmdHFkuuc8lppMfoSx6', 19, NULL, 4, 'tanintharyi@dica.gov.mm', NULL, NULL, '2025-03-04 01:03:54', '2025-03-04 01:48:17', NULL),
(26, NULL, 'sagaing', '$2y$12$m0mY/OKj7d4S8T0zKioyze.ErWZ/ILuCIW8Zc2V7.VqN73l5u3RC6', 18, NULL, 4, 'sagaing@dica.gov.mm', NULL, NULL, '2025-03-04 01:04:33', '2025-03-04 01:48:26', NULL),
(27, NULL, 'kayin', '$2y$12$i4HRKiN.HYyoeHteMQGZeeogkuf.tpvzoSHZpvsZSecA1W/02s0uy', 20, NULL, 4, 'kayin@dica.gov.mm', NULL, NULL, '2025-03-04 01:09:07', '2025-03-06 23:45:16', NULL),
(28, NULL, 'bago', '$2y$12$YQcr4vqQcSSwXkvSmHxA7ue5YVpxn1bSf4Wnk39nClaZRLM9LwxRm', 21, NULL, 4, 'bago@dica.gov.mm', NULL, NULL, '2025-03-04 01:09:36', '2025-03-04 01:48:40', NULL),
(29, NULL, 'magway', '$2y$12$z34THlCJBaYLmHGHYV1BcOQSFYIvJCcgA.dYlmL.F1t1cJuD0.ZJK', 22, NULL, 4, 'magway@dica.gov.mm', NULL, NULL, '2025-03-04 01:09:57', '2025-03-04 01:48:46', NULL),
(30, NULL, 'kayar', '$2y$12$Ffv9dFher0GXNwnII7Ca3Oj1cvYE0oxmpQh38P.x1ErZvrGsdxFUy', 23, NULL, 4, 'kayar@dica.gov.mm', NULL, NULL, '2025-03-04 01:10:26', '2025-03-04 01:48:55', NULL),
(31, NULL, 'kachin', '$2y$12$fnuumKaw/M6Tq6Kg9afcsuTCJ3nu.ecgqiA2wX/HWGtsyHFRB0kI6', 24, NULL, 4, 'kachin@dica.gov.mm', NULL, NULL, '2025-03-04 01:10:50', '2025-03-04 01:49:01', NULL),
(32, NULL, 'Rakhine', '$2y$12$Sl7rSfo6DZlTPM6WWDruauTw3cGPTvXgJ4jyEXv/dE6u2fzIK9tfq', 25, NULL, 4, 'rakhine@dica.gov.mm', NULL, NULL, '2025-03-04 01:11:20', '2025-03-06 23:44:56', NULL),
(33, NULL, 'chin', '$2y$12$PjDPcgNOsPusRZPc6PRGSergPz13e5ZkeUz8tjOUuvRPq7kbojJHu', 26, NULL, 4, 'chin@dica.gov.mm', NULL, NULL, '2025-03-04 01:11:33', '2025-03-04 01:49:17', NULL),
(34, NULL, 'ps', '$2y$12$VwVzxRoBWdjDWzv9tS0OOejfV.prL/sjb9CUrQyrK9ez0wwUWWWvu', 9, NULL, 4, 'ps@dica.gov.mm', NULL, NULL, '2025-03-04 01:59:23', '2025-03-04 01:59:23', NULL);
(35, NULL, 'HRRD', '$2y$12$VwVzxRoBWdjDWzv9tS0OOejfV.prL/sjb9CUrQyrK9ez0wwUWWWvu', 1, NULL, 5, 'hrrd@dica.gov.mm', NULL, NULL, '2025-03-04 01:59:23', '2025-03-04 01:59:23', NULL);

