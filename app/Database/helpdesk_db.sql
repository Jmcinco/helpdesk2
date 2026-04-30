-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 04:06 AM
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
-- Database: `helpdesk_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblapplication`
--

CREATE TABLE `tblapplication` (
  `application_id` int(11) NOT NULL,
  `monitoring_date` date NOT NULL,
  `application_server` varchar(255) NOT NULL,
  `hardware_inspection1` varchar(255) NOT NULL,
  `hardware_inspection2` varchar(255) NOT NULL,
  `software_update1` varchar(255) NOT NULL,
  `software_update2` varchar(255) NOT NULL,
  `accomplished_by` int(11) NOT NULL,
  `remarks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblapplication`
--

INSERT INTO `tblapplication` (`application_id`, `monitoring_date`, `application_server`, `hardware_inspection1`, `hardware_inspection2`, `software_update1`, `software_update2`, `accomplished_by`, `remarks`) VALUES
(1, '2026-04-06', 'ESXi Server 1 - iLO1', 'Passed', '70', 'Updated', 'Updated', 3, '');

-- --------------------------------------------------------

--
-- Table structure for table `tblasset_custom_fields`
--

CREATE TABLE `tblasset_custom_fields` (
  `field_id` int(11) NOT NULL,
  `field_name` varchar(100) NOT NULL,
  `field_label` varchar(150) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `hardware_type_filter` varchar(255) DEFAULT NULL,
  `field_type` enum('text','number','date','textarea','select','checkbox','lookup') NOT NULL DEFAULT 'text',
  `field_options` text DEFAULT NULL,
  `lookup_table` varchar(100) DEFAULT NULL,
  `lookup_value_column` varchar(100) DEFAULT NULL,
  `lookup_label_column` varchar(100) DEFAULT NULL,
  `lookup_ui_type` enum('dropdown','select','search') DEFAULT NULL,
  `apply_hardware_ids` text DEFAULT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `is_immutable` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblasset_custom_values`
--

CREATE TABLE `tblasset_custom_values` (
  `value_id` int(11) NOT NULL,
  `asset_id` int(11) NOT NULL,
  `field_id` int(11) NOT NULL,
  `field_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblaudit_trail`
--

CREATE TABLE `tblaudit_trail` (
  `audit_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `action_type` enum('PAGE_ACCESS','LOGIN','LOGOUT','TICKET_CREATE','TICKET_VIEW','TICKET_ACCEPT','TICKET_UPDATE_STATUS','TICKET_RESOLVE','KB_CREATE','KB_UPDATE','KB_SUBMIT_APPROVAL','KB_APPROVE','KB_REJECT','KB_PUBLISH','ASSET_CREATE','ASSET_UPDATE','ASSET_DELETE') NOT NULL,
  `action_description` text NOT NULL,
  `ip_address` varchar(45) NOT NULL COMMENT 'IPv4 or IPv6',
  `user_agent` text DEFAULT NULL,
  `page_url` varchar(500) DEFAULT NULL,
  `ticket_id` int(10) UNSIGNED DEFAULT NULL,
  `knowledge_id` int(10) UNSIGNED DEFAULT NULL,
  `asset_id` int(10) UNSIGNED DEFAULT NULL,
  `session_id` varchar(64) DEFAULT NULL COMMENT 'Session identifier',
  `request_id` varchar(48) DEFAULT NULL COMMENT 'Per-request UUID or trace ID',
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Previous state (for UPDATE actions)',
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'New state (for CREATE/UPDATE actions)',
  `created_at` timestamp(3) NOT NULL DEFAULT current_timestamp(3) COMMENT 'Action timestamp with millisecond precision'
) ;

-- --------------------------------------------------------

--
-- Table structure for table `tblbrand`
--

CREATE TABLE `tblbrand` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblbrand`
--

INSERT INTO `tblbrand` (`brand_id`, `brand_name`) VALUES
(1, 'iMac'),
(2, 'Macbook'),
(3, 'LENOVO'),
(4, 'ACER'),
(5, 'DELL'),
(6, 'HP'),
(7, 'ASUS'),
(8, 'MSI'),
(9, 'Xiaomi'),
(10, 'Toshiba'),
(11, 'Fujifilm');

-- --------------------------------------------------------

--
-- Table structure for table `tblbrand_hardware`
--

CREATE TABLE `tblbrand_hardware` (
  `brand_id` int(11) NOT NULL,
  `hardware_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcategory`
--

CREATE TABLE `tblcategory` (
  `cat_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcategory`
--

INSERT INTO `tblcategory` (`cat_id`, `category_name`) VALUES
(1, 'HARDWARE'),
(3, 'SOFTWARE'),
(4, 'NETWORK / CONNECTIVITY'),
(5, 'APPLICATION SYSTEM'),
(6, 'PRINTERS / SCANNERS'),
(8, 'OTHERS');

-- --------------------------------------------------------

--
-- Table structure for table `tblchatmessages`
--

CREATE TABLE `tblchatmessages` (
  `message_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblchatsessions`
--

CREATE TABLE `tblchatsessions` (
  `session_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `support_user_id` int(11) DEFAULT NULL,
  `support_team` varchar(10) DEFAULT NULL COMMENT 'NMT, SDT, or DMT',
  `status` enum('waiting','active','closed') DEFAULT 'waiting',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `closed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblcpm_checklist`
--

CREATE TABLE `tblcpm_checklist` (
  `checklist_id` int(11) NOT NULL,
  `asset_id` int(11) DEFAULT NULL,
  `end_user_id` int(11) DEFAULT NULL,
  `control_number` varchar(50) DEFAULT NULL,
  `inspection_date` date DEFAULT NULL,
  `computer_property_number` varchar(50) DEFAULT NULL,
  `printer_property_number` varchar(50) DEFAULT NULL,
  `scanner_property_number` varchar(50) DEFAULT NULL,
  `computer_hostname` varchar(100) DEFAULT NULL,
  `physical_condition` text DEFAULT NULL,
  `login_system` text DEFAULT NULL,
  `startup_programs` text DEFAULT NULL,
  `hard_drive_condition` varchar(255) DEFAULT NULL,
  `hard_drive_status` varchar(255) DEFAULT NULL,
  `backup_data` text DEFAULT NULL,
  `system_update` text DEFAULT NULL,
  `pmis_accessible` text DEFAULT NULL,
  `office_productivity_tool` text DEFAULT NULL,
  `time_sync` text DEFAULT NULL,
  `lan_speed` decimal(6,2) DEFAULT NULL,
  `wifi_speed` decimal(6,2) DEFAULT NULL,
  `mac_address_lan` char(17) DEFAULT NULL,
  `mac_address_wifi` char(17) DEFAULT NULL,
  `ip_address_lan` varchar(45) DEFAULT NULL,
  `ip_address_wifi` varchar(45) DEFAULT NULL,
  `printer_connected` varchar(100) DEFAULT NULL,
  `scanner_connected` varchar(100) DEFAULT NULL,
  `findings_recommendations` text DEFAULT NULL,
  `inspected_by` int(11) DEFAULT NULL,
  `technical_signed_file` varchar(255) DEFAULT NULL,
  `technical_signature_data` text DEFAULT NULL,
  `technical_signed_date` datetime DEFAULT NULL,
  `email_sent_to_employee` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblcpm_checklist`
--

INSERT INTO `tblcpm_checklist` (`checklist_id`, `asset_id`, `end_user_id`, `control_number`, `inspection_date`, `computer_property_number`, `printer_property_number`, `scanner_property_number`, `computer_hostname`, `physical_condition`, `login_system`, `startup_programs`, `hard_drive_condition`, `hard_drive_status`, `backup_data`, `system_update`, `pmis_accessible`, `office_productivity_tool`, `time_sync`, `lan_speed`, `wifi_speed`, `mac_address_lan`, `mac_address_wifi`, `ip_address_lan`, `ip_address_wifi`, `printer_connected`, `scanner_connected`, `findings_recommendations`, `inspected_by`, `technical_signed_file`, `technical_signature_data`, `technical_signed_date`, `email_sent_to_employee`) VALUES
(1, NULL, 2, NULL, '2026-04-30', 'dsadsa', NULL, NULL, 'dasda', 'dasdad', 'asdasdsa', 'dasdsa', 'dasdasd', 'dasdadad', 'adadadadsasd', 'dadsadaasdasdsadsa', 'dsasdasdasdsadada', 'sdasdasdasdsada', 'asdadasdadasd', 200.00, 200.00, 'AA:BB:CC:DD:EE:FF', 'AA:BB:CC:DD:EE:FF', '192.168.56.1', '192.168.29.143', NULL, NULL, 'dsadsada', 3, '1777513389_3825cad7efa119498575.pdf', 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAj0AAAG0CAYAAADZxpaMAAAQAElEQVR4AeydB4AVxf3HfzPb99XrR+9dkSYCNoid2A0XSzRqjCS2RFNM0fiM+dtL1GiisWvUHLErdsFGUUBA6R2O6+3V7TP/WZQEkXJcfXc3y1vee7szv/n9PrNv57u/2fcOA184AU6AE+AEOAFOgBPoBgS46MmaTkZZ4wl3hBPgBDiB7kWAR9tdCHDRkzU9TbPGk451hIu/juXPW+cEOAFOoOsS4KKn6/ZtJ42Mi79O2nFdx+1ddHfXCYpH0ioE+LHRKhg70ggXPR1Jn7fNCXAC2UeA6+7s65Ns8YgfG9nSE832g4ueZqPjFbsvAR45J8AJcAKcQGckwEVPZ+w17jMn0IkJUEqzY5IgO7zoxD3JXT8gAll0vGWRKweEsDUKc9HTGhS/scGfOAFOYP8EEELZMUnQAV601mCTNcJx/93NS+wk0MzjrbWOmZ1u+M/NdMWv2ulXLno6fRfyADgBTqCzEGitwSZrhGNnAd+J/WytY6YdEWR1U1z0ZHX3cOc4AU6AE+AEOAFOoLUIcNHTWiS5HU6AE+AEOIG9E+B7OIEsIMBFTxZ0AneBE+AEOAFOgBPgBNqeABc9bc+Yt8AJcAJ7J8D3cAKcACfQbgS46Gk31LwhToAT4AQ4AU6AE+hIAlz0dCR93vbeCfA9nAAn0I4E2uKL0e3oPm+qfQlk8+GyH9+46GnfQ4W3xglwApxAFhJovS9G72fM2Wfs/PeH9okne3a23uHSrJj2eYztx7fOJnqaBYhX4gQ4AU6AE2gfAvsZc/bpBP/9oX3i4Tu/IdCSY4yLnm8g8idOgBPgBDgBTqBzEOBeNpcAFz3NJcfrcQKcACfACXACnECnIsBFT6fqrs7jLJ+b7zx9xT3tOgR4JJwAJ7BvAlz07JsP39tMAnxuvpngeDVOgBPgBDiBNiPARU+boeWG24TAPm/bb5MWu4BRHgInwAlwApyAT4CLHp9Cl1q7uCpoyW37XaqfeTCcACfQFAJd/IzYFAS8zC4EuOjZBUbXeNl0VdA14uVR7I8Av79qf4T4/q5MgJ8Ru3LvHnhsXPQcODNegxPoVAT4/VWdqru4s5wAJ9CGBPYgetqwNW6aE+AEOAFOgBPgBDiBDiLARU8HgefNcgKcACfACWQxAe5alyTARU+X7NbsCorfU5Jd/cG9+TYBfqPrt3nwd5xAVybARU9X7t0siY3fU5IlHcHd2COBA7zRdY82+EZOgBPoHAS46Okc/cS97AgCPAXQEdR5m5wAJ8AJtBkBLnraDC033OkJHEgKoNMHywPgBDgBTqDrE+Cip+v3MY+QE+AEOAFOgBPgBBgBLnoYhDZ8cNOcACfACXACnAAnkCUEuOjJko7gbnACnAAnwAlwAl2TwNdRZcM3ebuF6OH3o359wPH/OQFOgBPgBDiBjiKQDd/k7Raih9+P2lGHOG+XE+AEOIG9E+B7OIGWEjjQ7FG3ED0thcrrcwKcACfACXACnED2ETjQ7BEXPdnXh9wjTqCbE+DhcwKcACfQNgS46GkbrtwqJ8AJ7IsAv9FuX3T4Pk6AE2gjAlz0tBFYbrb1CXCLXYhAW99ox0VV9hwsvC+ypy+4J8BFDz8IOAFOoOsRaGtR1fWItV1EvC92YcsV4C4wOuRlFxA9HcKNN8oJcAKcACfACRwgAa4ADxBYqxfnoqfVkXKDnAAnwAlwApxAOxPgzTWJABc9TcLU9EI8edl0VrwkJ8AJcAKcACfQngS46Gll2h2TvORSq5W7kZvjBLoKAR4HJ8AJ7EKAi55dYHTelx0jtTovL+45J8AJcAKcQHckwEVPd+x1HjMnwAlwApxAlyFwoH+KocsE3oxAuOhpBjRehRPgBLKXAB8AsrdvuGdtQ+BA/xRD23jROaxy0dM5+qm9vOzW7fDBsmt0Px8AukY/ZlsU/M7JbOuR5vnDRU/zuPFaXZBA5xss+Wm4Cx6GPKQsJcDvnMzSjjlAt5omeg7QKC/OCXAC7UGAn4bbgzJvgxPgBLoOAS56uk5f8kg4AU6AE+AE2pAAN935CXDR0/n7sMtFwO+t6XJdygPiBDgBTiArCHDRkxXdwJ3YlUDnu7cGoF3urmmXRoAvB0yAV+AEOIHOQoCLns7SU9zPrCbQLnfXtEsjWY2ZO8cJcAKcQIsIcNGzB3z8gnoPUPimAybAK3ACnAAnwAlkFwEuevbQH53xgprfB7OHjuSb/keAK/n/seCvOIGOIMA/gx1B/TttctHzHSRtvaFt7HfG+2DahkQ3tNqUk2lnVPLdsCt5yF2YAP8MZkXnctGTFd3AneAEWkCAn0xbAI9XbR6Bpijt5lnmtboJgQ4Kk4ueDgLPm+UEOAFOoPMS4Eq7/fuuawnNjoqGi572P3J5i5wAJ8AJcAJ7JtDMrR01hDbT3WZV24/Q7GQI9hNNswg1pRIXPU2hxMtwApwAJ8AJZDGBjhpCswjJASDI3i++tL1y46Ini45Z7gon0J4E2v700orRcFOcQCcmkG2ftez94st+lFsrgMxO0dMKgXXizwd3nRNoMoGWfFT2c3ppsg+8ICfACeybAP+s7ZtPk/e2Asimi56WnF2bHNE3BVshsG8s8aeuTaDbR8c/Kt3+EOAAOAFO4AAINF308LPrAWDlRTkBToAT4AQ4AU4g2wg0XfRkm+f78ofv4wQ4AU4gKwi0Z4o8KwLmTnACWU2Ai56s7h7uHCfACXRuAjxF3rn7r3N7z73/LgEuer7LpFNu4deTnbLbuNOcACfACXAC7UiAi552hN2WTfHrybaky21nLQGu9pvRNbxK9hHgB3J79QkXPe1FmrfDCXACrU+Aq/3WZ8otdgABfiC3F3QuetqLNG+HE8hyAtw9ToAT4AS6OgEuerp6D7dTfP7PmpeWrpAf/Fdjzn3PNw76+3/ssXf+q2b8Xc81jH34VWvU/c+le973TF24tJTKsRht9+PO96+dUPBmOAFOgBPgBLKUQLsPPlnKodu51XQRsG80voD5ze2LBv3kj8tm3Pbs5t8+MmvJX/71+vo7H/z3x3+d9d7avz7xyoJ7/vbUe3c+9cr82158Y+mf7332jWs/Xv7iRb/40+fH3fL3L/qXlpYK+26hdfZm78+ut0583AonwAlwApzA/glw0bN/Rl2yRGuIgLtLt2kvLJt15BsL0r9dURb6S4IO/G0K9b+4Nh0+yZGKJzba8hgLhcaaQmBSytWmNzjB82yh15VEG/bnVZukO96dl77h0Tn5Pzz9N+8Pai0R1iU7iwfFCXACnAAn0CoEmi16WqV1bqRTEvAFyn2PJQueeXbZWY406E8ZyP9xeaPbW43kVhNM52DJ/TuG1E2eWf8nGSWvD2rejQhSt7he+kGsCi9alK7IUEUDqeDEpBG+IZGK/PmoH71+yVE//OeIdeuo0imhcKc5AU6AE+AEsp4AFz1Z30XZ5+Ads9JFDzz/4Q/SpM9MG6KTE5bjejj5UUP8q1vN5Bc3YmPRfeOHqo+ccnjvJ489VH3q+Inyk6dN7fv497/X86ERA7y7PG/TnwSl9rqMW/ukroS2SzQyJhQddIUeGXbtxdc/f+y5P389xxdW2Rc594gT4AQ4gW8R4G86GQEuejpZh3W0u7GHyvVHnvjgZFfsfYFJoxNSSUcIKeizvkXiw+ed971Z294+67M1r12w6enYIdX3XDOq/q9XT2u89bIjG265YkTd7VcOL3/iL2PXLXj+lIVnnVX8ajhY8wDJbP6Lna54xjKT5QSrU0AvuLLMoqdcfsfnRVz4dHRv8/Y5gXYiwH+mpp1A82ZaJHr4cdq9DqC7S6n2/MuLj4inci4kgR5j4hlHjmBxnZJueK4wknr3thIURwjR/VHxy1w1fYj1zoOnb7v+4uM/OuvYgQ+LaOPNVEi9KYZyBtFQ8aXzV1SfceZv3inYny2+nxPISgLcqQMjsN+zxoGZ46U5gb0RaJHo4cfp3rB2ve2xUirf9+AzRyeMnN/o0UETq+sSSkgXykh620u9w8nZr95+RLI5UU+bhtwrfty77q1/nj1vaA96NxjJpyQq54bDvS6sTyvfn3FZabA5dnkdToAT4AQ4AU5gdwItEj27G+PvuyYBNs2E129aM6AGRS+kavGRjY2WKCFc7WUqXsPm0mffLz25vKWRs+yP98B1x2wZ01N+IJyKP4zSRKck+rOtRuj0GVeXai21nyX1uRucACfACXACHUiAi54OhN9Zmv7NncvzZ3+yejrRekyiUkgWFdlQBfMTzyl7cczkXpuZYGm1pN/dN0xuOGRo3oshlT4JhFJZy7tsY5UwKRZbIXcWXtxPTiB7CfCbErK3b7hn7UGAi572oLy/NrJ4/xxKxWdeXTjCzISPDypFxY3xJMiSs8U2y2YfdfjgL0vvnmG2pvu+gBo1cOT2dN36lwTU8I6dSQzIDeddsDGR6u9nnFqzLW6LE+h+BFrt+qT7oeMRdwkCXPR0iW5suyAevHyWKgYGT8wLDx5lZ5AcCARoMln1oW1vnT9j7Nh6X6S0duslJcg76qyDt5mpja9rorvQc+B7m7ZWTb/gN+/kt3Zb3B4nkG0EmLjn6Zhs6xTuT7sQaI9GuOhpD8qduI1PvjL7OLRgfCIpFHi2gBzbTiOUnHvSiYO3+eKkrUKLlYyyz5l09DLXij8qgACBUN6M6sr0uNn8xwvbCjm3myUE2uJCIktC425wAh1OAHe4B9yB/RDouIs+/4pTjvYe4YiR4a4rqIqigSJBjS6Y60fB1Mx+HG/x7quuGmIde8K4D4Ha71NBGpRxpOO2L9/Ov8beYrLcACfQmQhwXzmB1iPARU/rsWwjSx03Bz/lx7N6VifQkRYS+znUBU1FkEiWr83JJzWxGCJtFPC3zKL1g1PEbfjAdgxDUMJHP/ufT6c8ULqCf439W5T4m30R8MV7LEZFtvLz3b5A8X2cQDcgwE8C3aCTmxtiZaMyUg72ONxxUViQMBhWfUKg9YsKA16iuTb3Vs8fmPa0j94AcOZZRy1Ipes+lBStGEv5x73x8vy8PZXl27oXgaZGO3PmYvG5dx/TFta9KTW1Di/HCXACXZMAFz1ds19bHNWld67JT6RzJlAcHEKRgD3kgmFUbg1pmYVzHj893uIGdjOwt/sYYgiRqYMLtmoaLrUtdw1F+lhQexy2W3X+lhP4DoGpM0qDx1/4+XELtts349DwBzaul/98+pULjp9x9Vu5exPZ3zHCN3ACnECXIsBFT5fqztYLJl4f7KtG+kzyHDlMHABdly0AYzE4m1fsTaC0XuvftjRqFLLzwmQhk17vyJIWsVzpuMt//+Jesj3frsvfdU8Ck0+4O7eyUf3Bpir9T9Vm0RWNpOePUrTHz1dvx3/5arN93aSz/3XcSSfdp3RPOjxqTqD7EviW6OFXP933QNg18vtmr1Pe/WjhoIwpDPBcEfmix3OcOEaZzyYOH161a9n2en3iRWckEsmtX3qe3SDi4JTqhDKOH6/tRb9ztVNazMpz2gAAEABJREFUSoUqO3+SgYp+2OCExqdxgVpr5qAk7RHKoLyD6gxtalUyMN6I5oc6V2TcW06AE2gpgW+Jnva+gm+p8wdSn5dtOgHSGI6GCnuPdjyhB/EwhEMBANtowG58w6sPnWw23VLrlZw5ATlTxg3dKiBrc8a0etQ0kCm/e3hxuPVa4Ja6CoGH35sVlLSCcUQMH+xgSbMpBk8MAhWCxAOlKhTOW0yItN7RAlZXiZnHwQlwAk0j8C3R07QqHVGq47623RHRdmSbfvbkxbc+6GkkndEIUBCQixA1HRmb291EXTUTxqSj/Bs8JFrl2MmlkXDUMRxh8taVjf06yhfebvYSEMDSqUsLBUTDth0Hkc3MIpIC6iVdBZN1Vrz6BdVMzDnu0VPT2RsF94wTaBMC3d5oJxE9tNt3VHsBmDsXhC9X1/R0PWmgIkmyR0xAKGOosrsmGhFq28uPPbWjNMQbHTOxKJlKbIzkFg9es6l8sD+VsaeyfFv3JRB2FBcRM+E5ibQspSixKmlEt6iO07aXrKoqUM2ta+acU+ffJN99KfHIOYHuSaCTiJ7u2TkdEXWNApKgFPXRlWheOp7EwZDki550Y92WtTdcf1mrf1X9QGKcOXOCM+nQ8SspJQsIFvJA0sdtTy/l92UcCMRuUHZUv4IG5Na9p+PEKzkBc0munlkte9VfQmbbezix5e1cHK9iGUt+JbXrscBfcwLdhAAXPd2kow8gTM30Qr1tR9ZkWQPHSlOErGRQgypZhA6/B0I34vXUS6zMZDKOHgoPevqlt/IppegA4uNFuziBWGyae9TUsZ+ZjSvutao+u05MLf01TSy8RrNX/fmgfvZbM8+5oLGLI+DhcQKcwF4IcNGzFzDddfNTs5ZpjlxQbBFd8ogKiGIiibTOdKqqAzXgdDSXG24Yb/TrEdgsCajBdtWeJo7m3gjARQ+0ydJpjT4cm5DZPP+Xq2fePPa9i/40+J37rw7PveiEnyx77blza9vyb8Z1WmDccU6gmxDgoqcNO7ozjsTvfrRQdVwlBFgXbHvHPcsEU5KkjpmaMQN2bGhDZPs17U9LWEaqMp1KbJED4SJZzO9x9FzI7uO4Mx4I++2J7C/gHyuxadNcfy0pKfFisfb50yl7JMOPgT1i4Rs5gfYmkN2DRXvTaOX2OuNNA5ZpKaquhVxKBCQIPhFKwUurmmr6g4i/ATr4v4gWrMYIb8ykzRxK5UGXP/ig2sEu7bv5zngg7DsivvdACfBj4ECJ8fKcQJsQ4KKnTbB2TqP+vTHRvAIFEAo5tidIkgyBQJCmk0nbtV03W6KqTm7JaKpcbhmuisXQYLsmFc0W37gfnAAnwAlwAtlLoDVFT/ZGyT1rMgGExKDrkrCiacijBCzLpoIg2hPGjvK+a6RjcvZOoIedSCYaAAQvGbd75YSKIr5g+65/fAsnwAlwAp2PQCxGcWzOHPGhhxZJ/nOMUj5Wt1I3cpCtBLKLmMEuQXmKHAgrioJsiyV32GctJxJxhx80eA+ih3ZI2MHKlCuJUkISlYyq5kRqGlJB5ghiK39wApwAJ9DBBA6s+dLSUuHqu+dpv73tk9Dv71tX8OPrPh1UuvQfE/593+Zp97+99Pgnb1k8bdEV/x5z9d1v5bbk4o6fIL/uFy56vubA/2cEZq0EgYA4AGMxmMqYIAgCsA8ZVFdXyfPmzFFi7OqDFevwRxmUyaZlSJmMaVuWlxcN5vedm+03M3c4Ne4AJ8AJtDuB3ZTGjBmlwvHnvx049RcLis74/cKhx1/+wWHXPePMmP3hlqve+KLxxlc/33z/go2ZBxu9fvdSffgdtjD49nDBuNu3bIebPvlk00UnnX/70Fgs1qxxm7Z78NnZYLPgZWco3KvWIKDIQUQIFc20AYquAcv4kKCuxl0rnerQb7/sEty80qtN6nhrg4FQnSAp1MWCMXUqdPPP9G5n11148ZfZQYB70TUJsAtDVEqpMG8b1VbX0NAXDTT62OyKghMv/Hv/Y85/cvQxP33h0Gk/m334tJkfTl+v5J+XEKO/3B6XbtpYJt4bdwv+oeUPvSNYPPQPYrDw50QInqwG8g8t6tmnn6RrUiAYSQcCIRrOydFEQXVVUa5ioqfDv0XbmXuSi57O3Hut7Pttv7tRZMohz6NIljQNbNvd0QLG2D3tjNOy6oMWCActQsBUZFkDIDpztJuP+qznGAT+4AQ4gbYlsEPklFJh9myq/OtjmtPvxH+O/N1Jj0798U+fuuDMn/7nmnMuevGm+5/88h+V5tDnEzD03/WZnv+OZwqeTXu5jyh6jzs8IXA1FdUSSVMPBQHnCSJqJGB/qUjO+wLUPxNQ4rfaxsbfB3Hlr7C77ZpE/ZdXGKmtvxnWP/Dvlx7/ZYf+Kn7bkm0f61z0tA/nTtGKTQoVAMG/KVgCwDtTJxQocZDAJEYWRYHpDn88x3UxZfNwc7PItwNzpeuW9geHzhsd6ryuc89bTMA/dh9/fJP64L+W59z2zLrefy2tGXbX8w2HjD7pwUkHTX9k2s3PPH/itQ+9ctZNf507EylDb8L68BshMORXSnDIz2St33mCWnwMlvIGOZ6iugQbrudWWGZqpWnWLTCs2nep1/gCRvVPembZ/UGovSVAqmKStTU2oLd42yknjvnnT04eV3rhuPz3T7n4lAV/Krlo4amjLvniiTtKKhHqwN+aajHV7DDARU929ENWeOG6lspmtnIoYIH+75xPBUptibp7uJG549x2EWEuUo9iJLiOJ3ScJ7zlvRFgJ+hOnH7qxK7vrUP49n0SiMXmiFfevKTgV/etG3naLz6c+tdXFv/g0VfKL37l/bpfPjZrxZ+efGXlzXLhobeRyNDb4jjvlowQvlGSAlcGJHVaSFGGhVVZ8ozGShVbS1yj8mUZah7SUPVdulh5ky5V/k6RK34lkk2/1byNf9Tw5j/rQsUdv73k+Edv/MUJr171y9M++sWJZ3/x2l9O2PT7k6MN15T0Mfy/NRibhlz/F8RjMS529tl5B7CTi54DgNWeRTuiLSTpEkUowtre8QkjLNfDrnjY2Z9mEDFstj1rHiL1EKUidl2CRFHBU7PGM+4IJ8AJZDsBdl7DMy4rDZ4be2/gGdd+fMQp13x88ltbzR8t25L+1adf1N20tVq7BZTBN1q017XV9dpMD4rOSBvqMSZRD0ubZIQUUAqUADaIU70qKCVek0jl40Gx7vaCaOZGBcpuCOOy648+YuAdd91ywqPP/OnUl655/PSPFz56xvJFz5y/5vNnL94479Hztsx9sKSyZAqqnzYKpUpGIdsXN9nOrSv4h7tCEDyG1iHgIcwyJnSH6GEnha+NIkJYRjVlp4j19Ybs+Z8CYf8wpkjCc+dmj1/cE06AE2gdAjFK8Zw5VFy0iEqlK6jsP/vv/bW01E9CU8zOVXsdx9g+5NvwbzS+8r51yrDj7u95xPlvHHbsTz8+d0si79fry8J3ViSCD5TH9fuJ1OO2hoz687QjHy+puUNdkAVR0KrBoysAvHm6TF+jdu3fg2ryZgkq/9QjP/3bMQfjq4aPTl09ckTtnz588oS/v//o9Jc//tcPP/3o+Yu33TZzUHxKH2QMGYKsEoS8zp35bJ3+bIaVVq+y14Ol1VviBrOfgINlAEHzHaUIgLDVf+15LtJU4Zt3/paOXylBLNODkSCI4DgePPfcw1nlX8cT4h5wAp2XQCxG8e8eXJ7zzHH3H3L+Tf887pTfPHHKVVc8c/rJV//rtLNjT5x0Tuyp4379wDPf6zXpsSk9Jzwwpu8R9wy8MrYu/NAiKu1YX6P6jN+8UdzviJtGPjHt/om/Pv7JqXPnbjhLyhl7eUUqcn21Gb0+g4quSBnKsQ11dg9KBSedSa6gND2bkPonjfTmu4zk2j9kGlf9NqzW/gZn1l3r1K3446TDCm86ZsqIu0aehh57/57vv/Wv2PSVT/3hzLonYheZkNULPz3u7B4uenaS4M9ARVABqMqujsBfdj77r7NtZfkdjBEg1wGQxABavDjbPOT+cAKcQHMIxEqp/Mh7jxz1r5fKrs6gibcZMOm2NJp8awom3ZKSJt6SwhNvT8sT7kgq4+90o4fd6eUecXtaOvSmVz9v/O11v373smuvfPWyux7+9NoFy/S/eMqRd6DglDtcYcStCVr8B1suKEGByEhbEWyswmpNIC+GFfe2RM3q3wjpzb8e3CNz3c8uPOTmSy8ad/+tF57273MnnfzW4lnHfPLlG2csXv3+j9c+es2o+vuvGmLNKinJqnsc98+Z7r9INymBu0mcPMwmEBAACYiCgP5blrBXBARMCZYs/w17n10PEYkIiAAwPrv84t5wAq1LwM+9+mvrWs0ma+wiC824+q3cF559c7ojDftj0ut3VcLpMc3EvQ4GtW9/NTo4X4sMKRb1oUNd3G9UxusxOun2mBi38qYatOdZSa/gKkEbdr0SPfhPCbvoagf1/ZEjDTw+bkamgFY8hkgB1bRTC4nT+LAT3/x7J7Hm1zi18s/nnzD8n/+85odvLH/x/CUv3zF9w5XHF5RfNT0v4d9jE4shllNmZ8VsAsV9aRGBLiV6/A9Ni2h088qEUIwcirGHwL+7BzAF8DzAQGnYKGBvIGsWTdPAsixAIIIAUtb4xR3pUAJdqvE5lIq/vGdlj8nnf3DCkOmzZw478a2Lh0174fDSOdT/sytdKlY/mFmzytRlX1VPqssUXG5I/Y5MobyIiVSRShTkoOtqQWLJMtjsM0+IqwAhOjsH6EgSooKERJnaboASMWJbNJQ0TTXt2mKGnc9A1tkpzUtrOnlb8Bpuv/Y3R9y3Ydb0N1c+f+bCz188b+NVP8pLTJuGXN8HvnZ9ArgrhYgQV+Qt6U+HTRWBhxAmFAilQIGAqslgZDI4odWglthu7br1iToIBHWWhQIwjFRW+dbasXJ73YsAu3jD9z+3uudN5/3njA8/rf1T2u13K9XHxmz14BtMafB1V99QetbsdTTcHlRWrKDyKefcmf+vjxtzfBHWlm1KBUEFIG+AC5HhFgkoBOngskkk1yXAzkFaKtlY4Fp2LtgZEbwUKKJDwxqxECQSQdWuCMqZL+305vdDuvmijJMvK9j6MKgIWz3TMAOaLopULIyomlKRZMIJ8RuL27Ivs9l2lxI92Qy6M/gmCv5dMoAIZRqCsNksQiGVMZAq66KCdSGbYpBAAs9xkEdNqgURuXT8Pua3sslx7gsnsB8Cx/7oX8NfnL3px0mn6BdELDwz4ygDGtNITzlKzwwEjg7lj7z4ml/856jH51B1P6aavZsJL3THU8sC1/9j4bj1iYEz/3j9KxfcfNELA2KUttqYUVpK5QdKq4OxOVT0HU3aUcdxocaxraqIJjpg2xCUdZAcETQSpIIFTqpuiynimsaCaLoce5vWaNKWD4Py1meDyrY7wFrxpxxl0/Uzju/750kHFcSkxu03utUb7y9UhA8y1fUJYuCJitRjxnuPfzLQjxVokXEAABAASURBVA/40i0JtNoB3C3pdbGgXRYPOxkAy5gBYHYewhgEgckLVZPSCUNgu7PmgWSVJf8Jpcj2sOC5Qy8d32bTb4wJyprAuSNdloB/nP3xge190tBvpiv2OR/k4lGEStUeIW9hCb/LkrBVSA2ptSn5UJMMOvnjD9f1bCsYM298XXvimTWHLVpNf5ywh/0UAmN/umarPKnu/vVBaIVPw4xL34389v5Zk+/8+6fTn7zp2XH33UeVjfPBsJ3apbpQ8YrgblnSJ98qKwqaNcVhZ2sI6lfotPKzPK3uA5msfQGZy/5eGN7yf258/k2HjSZ3/uZnU5/6zW/OfnvDe+ctuuuq0Mo37x+yMnbJ9PkjBqKn7PoVd4YF5yVq2dR1hO87njR9+lVvhtqKHbeb3QS6s+jJ7p7pAO+YzAEqYCD+SY0yDcEyPp5HqWG4yJJz/K0d4NWem8wYBniuixB2rWSq1pgKbDZuz0VbvJWJQAajxWa4gXYnkFWH7D6jp5SiaT9/ud+rH2+60BZ7XBBPS30IFb5y3fiDtlnxp4xV8TeCjCVp13XitqA5YsHhnywoG1BaSlv9YmRGaanw1ofxsQ3Q7ydxt/eZadSrj0V7DWRtDlMFUW/pJ62UUuH9RRWTbKHfDSbtGbO9gqsffuvVg31Az9x0wcbxBxkPq97866XMJ7/XnCW/C5LFv42Sxb9EjXOu0r3FV//o1L5/euqW6X976v7vv/DAJxfPf/mOwzdcciKqv2o6snb9rM6ciZyPZx1Vc8dj3/+UxDc/4hnJDxnnnkTUT0OCONBvj6/djwAXPd2vz/casU1s7Loem95iRfzxAiEQRBkBxqqVqWn1kyu0YNH8G3ow1bHo2VpAsFtgqoOr+qA72IUu23zn0KpsIBZufKKyX2MifCFSe/wonvJUSuzF1K17iJLNpfdcOHGD4Ca3eF660rQdV1DCYBGllwnaqCUbvgy3VvcxP9C6dVSpf6twohQaelWK5Ez3lLyChCnilMUuLzwph+VWlZa29/sTns4T8wcf62o9D6Nar+FY7XNUwlQnb7Q+y/FvKH713tOqNr498711b5Y8++Xrxz+x9LWTSpe8efoHWxZcsWT1+1esvf3K4eXTxqJG/4f//B/9258//q8dx64/dYMm0nmJRKKhoSHVt2x7sq//Zyf2V7d77M+uKP3jsC094qKnLel2MttuJqN5nrfjmECiCFhSgLDLzXTa1hct3SZlSzgls2Zhy8r0tR0zv6G+1qGO4/8icydVD51jYM6Wvu9qfvgn+CnH3FP80ivLzkobOeemEs4gEdmLFFzzVO9e6QVHHdbXfe2zd1QF6oMqJhgDogLGYFgp3XLJpH/P/qCPb6M1uNz59HL9nN++dFRVIufqBjdwKtIj0ZSRYdlUD0QBUDgk6qZV00LRQ1FtUjs4YetHVydtPW4pKO3pRYanHPHhwmXD/CyTHwtCiLKVfLP6r6m/vbnrm2++CbX15TUsIRz3iBpFKG/QRsvzf32+uSZ5vTYiwPq8RX39tVt7Hw7w1wX4/5wAgKIHk5IouT4L6hAgtg3EAwjl5dFDD5vSCgeib7nl6wyYAYKqgaRJSk4kmpYlXDN1KpCWW+YWOIH2JTAXQHDDQ4aLWt9pGEV6IhfVKl7ynyMLyCuv3D11w8O/mxB/+s4T0iGBNmAiJgNSiGbSNghIFCQ52BuJRQU3zgWhpV77GZ71Zd5oKTzoTKQVTJL0sOlQL6VpGgFKQBYFSDfGzZAeblFWdcaMlZIc6NXPFcJ95XAhOKCDCUEBtLxBLlJyRxUUoJbGsqf6Q+47KRXNkcoFUUi6HlDHlh2aW5Dlv6K8p0j4tqYR2PtwxUVP0wh2i1IyItTxHE+Qv0nqYAGQoCBEVLZF+GZjx6N4/OP7RRBwmJ0dZf+il3iOf/La+1He8S5zDziBPRJ4+eav8tI0emzGxeMtx7bAS3/Qo0B+98m/HVOPEPrfMc2OcNkNEoEqBBOFZV5CGLxAnueFi3qkQN6j8SZujD0+R73z2ZVHrN0AMx1XPcm/bUgUrJcFMBexK59MQFbBTht+jkkURY197JpoeA/FGosa8h0qTwYcynOpDi5IYGEVDAjmOGJ+Dmzu799auIeaLd9EICkgTGRVD0qegAWJKHz8aznWTmeBd3qn67K2c9h0DTeg6Y7ruqwRAkD98xuGjGFJL733nsA2ZsXDa4yKAhXDLvFkWRYTtuGmssKxbuEED7I1Cby3aN0oEsg/zABagCWnLCSbL4UbNlZ/S/CwBgXHJgLGFqUCG69lcBwBeaCFPSGaH0SgsCLNesRiFL8/1zl8/Sb4OXWj33fMNLEzZa+IpO5hVTCWsTema5uABYxCoagMRMPNauibSraj90NSaCxGkkj8nBG7nPIQ029iIGgTPVfLDUrfFP3Wk38m+taGA3wzchYgwKJsI6xYjn9+A7CMxpaaBb50PgItOoA7X7jc430RCCuiCeCkJIxBEtm5hxBgV31IECVp84bsuZE5IqsKO23laZrCrj6dbQW50YbdBwngS6cm4N+n4v8w3kOvlesXxh5X2fsud666NPaa7miRo+ota1TaMUyKUssQqvhs1qwSb/fOk8JgxJNV9aaVsEFCYHkE2SAHPTE4aG0dNOvr11fet055Y/0Hk5JO0S/rG5WpqcZ0ZUiKP3nYiNBjN18/cTVKV8WjIdXzE06GayKL0PC2soS6u29NfX/5zQvz1m+pmWQ73iDqEaZCCEAiAWAaoAhqQJJCA5xGFN6TPbqnjQe2TTC9cA51g5rnSbaH2MzagdXnpbsIgS53Iun0/dKB1x6IsJluETdkjBRx2IyRJItAXXZuAkkNBENMBe2dbnvukfMKdFmRiwh1LUrsbYdNHJZpz/a7RVsdeBxSSlHJNY/mHPOzWybf/beXf/jRBzXf+/WNc3M7I/cYpXs9x67eZg1LmsIUCyBPUZVqWbHnHzR5cO2e4jx88kDTJfX1FGUsYDkel30wHUAaEkMD773/qTyf2Z7q7W3br+9YFljyyfYpBsmfmXbEqZTQeFgj/xkxQHzuX7ccvFn3gKpM5hipekoQAawKKGFZkQ8/Xhw60LZ8H/yvqVekQ0OQmHeUroVDiuiRsE6daH6YKpICRiYjscxy32016Ta5ufjah57LEVHOKEKFHCx6mXRDeVwCw881+e7xtRsR2OsHshsxyK5Qace5Y2PHpMSpyo2EHVkSWc4nDYKAcSqTidguDjbnZNcW0WDAIVnVipkwSyPsVE+cPtppi3a6tc1mHoetoZV+9/Di8IcLU9OQOuwKAw38lRQY9IOX3v64R2frj8tvfi/vH0fdOHxGbE6xP+jv6v/Vd8/TNpbDBNOSh4JDPRnoJitZ98VTvx5t7Fpu5+vTJ473Alo6Ict2GpBFqeiC59/Z7NJCJRjJmwsg7Cy7v+c5m6j6yaflh1ok72KXCN+nXtLW1IY3hwwXZx138xEbWNaURKMATqbGU2RKsET8thBlqRjDRMG5zbhx+vmrPy78bGHNVIwKxtu2A6qa3haUUyusRDKNXUKDkoQwlaMvvzQ/3NrnGWYPU0Hvn/aEyVS0opQ2lPfsCVv63zCVi579HSxdcD9u25i49c5EwIvTtEuc7fUNDQZxXFCCQUBIwOxSr9A27aJZsyA7sj0Eh23bKtR0JUlcowpGwnemAzoT967kK21hMLPXUWXB3LqJYmjsBVQZdjzR+gzJ0GAPpEZadLNuC9064OqxWAy/887GU4KhKb+e8/62c5696uX+bPBFOw1l3MG9HZI/SUKhImSSDDUyX513xknbfcGxs8yuz4WFQIx0QyO4dlLAQDESgH1EMYhqjivoxbAZmnQDsO/Dnfe8Mzgj5J2bssXjjZTBJomtDzPx5U/1OLp6bQlCX3+WGgFkSSDJeCOx/W9xIgFhUQ+4ghTe3MS24JvltUVU/2Jl6vBgZOhJDlGKEIKEhBMvuFbFv8MBVCYgQgzDwIIcitheTs7cZoiqb5ra49MlN86PUjH3KIfAmEwm6Xp241c5mrs1hlgKa481+MauTICLnq7cuwcY27/u/a1ppzNboznhDBaATW154DiOoOmhIiUQ6F1T0LJviRygO3stbns44jpeWJSFpEtSDTMAyF4L8x2dhgAbkPEfL3pp+Pbyggs9OuLo+mQ0lHQVAnogLkg43WkCYY7OXdovTMRR011h9NmByOSLv1oVP/7N9V9/fmIxit987/P+otJ7pOSGRc2VtgmW+fmk0Vodq7rHx8aNQGRBqaE2qZFAJpiq4HkSchEqoBgf6pkQ2GPF3Tae8fO3+m3fJv/MRdqpDtjBglDwMw3Sd50xedCS2LRp7q7FsSegcCCKMFLAyiBwPTkqaqFejVFo8n09rE9RLPbacDUw9NzKOmtcyjJQNCp/AqjxXwjVzXdpfQWWPWK6HraJ1jtYMOSIy259u2BXP5r7urSUCsee/3Hf9z6xLrYh72IkqXmyCEtDKn5DUiqrmmu3WfV4pawhwEVP1nRFxzsyfjx4wYi61TWNOHFd6n+Ly3MIkgQ1LIjRvjXbUnqHe0kpqqyuCShMhWHXSyuym0II0Q73qyMd+G/+oCOdaHnbo4/8e6SB5J1hy32mJU09Isg5oAhyOt5Ys+qKSy7cqyBoecutbyGUPy7HhcKeKSugpcxgX0HuP+53v316x/0qqUCVFreDAx1PK3ZsTDVRalBIqtzYCNbePCkpQd7AfrkVuiJsZfkJh7gIRCwD8WhQCeQNv/DCe3vtre7O7ef84ZWiTZWUCYDo6ZZDQ7qCPgOj/OFxJxR+Fot9W/AAm96yPYe6hFIBayDLYYRAVzNp6FtbWReAJixM8OCJ57zT21OH/ChpqofrwYCaExLXIbf6tZlnH/nVRT8+ssq0K8s8MGxFC6CMhXNStnZioxc6+ZnZdI83NDehWZg9myq3P15dfOMzrx61oUr5lRYdcQVFUj9BsNZRu/o/TnLr/Dfvv2qvrJvSBi/TeQlw0dN5+64tPKd2pqoe03SNhF1PwggErAIlARXLhf3vuffxZn1LBFpxid04VyByJKDIYZEaVkPIiJutaL5zmuoCki8Wo7gWFx3coOaekpDUAlAkwK4BkpHZlkOtL+tha7wzdU7GphJWQxKoIpiAQyYUDJHxiB3C5NnX5uRKSsFwB6QoFUQiq7h88KhojS9s9hXjD884JmHZjVuAYkMVJIo9BNQDkZJQf0vqP56JDLS3+v604bZG/YQ0CpzlIJzPrhNWayjx76OPiLz78MwJzu713DqgoiRbFETHdj1g78BIE1lEBUWPPTl7v/fd+FmWaZfPHZj0ii6rdZSzM8TLE0S7PACNb/TUU2/HSpCtkEQ1uLWLBcmuIoSAaXgSQsHhLi28+E/3vn3c316keTFKmzRG+bHfx8TObc/Rnhfc/K/jHn5jyy/rYcCNdrD4R41mulhX0fogTfw7BHVvTpgZ2ePN4t9isFeS3yrF33RCAk2UhVHlAAAQAElEQVQ6oDphXJ3GZf/Dmi3OInYmBJpOImLUEc/2LMsCx/bAdpHiUL03CkSaffXVWjFWFxSqshYoqqttJJoobp96+MRMa9nmdjqOwLKaz3Jctfh4R4kMT1MqGlYaVNmzsNf4xfDBhWtiJaPs1vJuzhwq/uKvXxYdes7Do/7496W9/PetZXunHQO5HpsrIhnHAiopyPYihfUpbeCMGVRIpwMFGUfsa9meqgV0N5Gq2Txl/LCGr+vufbTtDWCLgrVJlEida2fALymCBnUNbgFS+0045IJ3dNjDUrqCynf9Y97ojRXkdE/Q+gOQcuzFX88ky96981fj6/dQBbQgMB1CGihyUxQIZXVAUlTJBaW3R0N9Vq6EPd7f55/Prr11UeS+9xZM2FShXxp3wufFM26xFsANnrv9E8dY9dIvTjliu9/mSAjH84PpzxK1Gz7TBSejSSK4tqDHM9oYCw++8oZ73ix554K5Iy+MfRG99KFFrD3KpsoonjGjVIjF5ohX3jdb+eU9m6JX3LR6wGlXfjb+vntfO/GOh9+dKeYe/Nt6M3IRVgomIQE0RTRWYmf7c9ja/J9zpxyycVbJd38SwPfnWyv91rtu+cbvy64YOBc9HdyrO4RGB/uwa/NXXnJpQlZpjSyLjqJooKo6UIRZ3gdHPRN3+De4crAYcVx3QEBXiGmmto0fPiC1q/+t9dofUFrL1gHb6WYVYqUr5IVfbRknyvknUpA0hCkoisdEj1Xu2dWfDupVtKW1kPgZiGvve2rgG2+vOKchUfj75/696Ec3/ePJfuwE36rnwoyV9Aj2PN9v4mdkcCA3Y6sj36n4JEykSG8CSj/PowLxrISqCFsNgIRfFmDvo62fCVLA2IK8ZDkTEWzqyQHXUyAc7ht2HH1MQOjRB3Zb/LjuvWvOgNVr3XNZsuUI5GnYSjZ8EpKTs688ffBWdv4hO6uwsv897HEAXHCc7ZjY5RgZngMpMNy0hDR1gKcUjbvotvdDO+v5zz7XUy6dk3/4jz+b9Pxc47xtVTm/Me3C811b7hXS5Dikyz7UyZbSq6+d8aUfh1/Hfx45ILiiZ9h4WSJVX2lgWa5JWL/3VE279yQ5OPlXX66P/PqNucaPnvvn9pMCh754zB2vv3TMS2udY++a3XDiU885pz7x/PIfvzav+ppFq8yYiXr8ORDqexmm6iTRJjnYaKySreq3sL3+wSDe9Nx5R/RZF4u1nnj2Y+jKK/IvgrtggK36Qe+CfLpdSINHQaqxvmKDIiF2HgYwLYet7KwtCAFBVHPnAggdCSWRcQsRRsMUGRuyjLcsXtzDbAt/9j70tEVr3dvmlmXpIlHpeUo8jUYTpCE7lWaX555ppsuXjztk4KIHY6NaTdhuitf3SJu9zrZh8C8Mt2eJqA+9ePN267BZs8qU1uwFSQkEHOqqgiiBzSaPXCrlISl8hECjE0S1cCTCSn+MsWjZqRo9QLdBr+WZprR/4vTDqyWc3EZp2nFdh9mmYLP8jweBoWVbk5O/zoj8z9Jhx76UU1Ee+D4lBWcSV81L1SfX5ofl10/53qErZu42rbXrIGetB0fRyHpME8tElEkJ2KRyQEJUVoscOXf6porAKQOPfePgAYc/OmziGW8d8seH55y+dGP42rVlob/WWT3/Ynj5pyfSbpGIbEMl9W/lhRr//pufH/7u5dPQt/ryzfunJw4f2+Mt3Sl7DOyqRbrkpgEotYiiVNTRgUJo4Hmm0Pd2Rxv+mBA+5EkxOvpxMWfMIzQ68mESHPIPIW/kbQm34GcZyD/RpIFRWFRC1DYrFNT4nuKW3V0cqfvT0RMjzyx9+aLNsdhu9y39DxN/1Y0IcNHTeTq7XTxNi2Dk5ApbbTuVodQDJIoAWGJX3qGwokQHfvhwhdwujuyhkdicOeIXXywrwggXW0YiPnHMqLpYDP33SnUPVfimLCfgZwhen7u+X8KKHCapxaLtYBBVBSRs1upS4nMPtm6CVlr8aZ4nSueNrknmndBo5PS2cA/Jwz2DSCwKmRGpVc+FJjh5CSsVtVwPCLAPlY1ETwgMz+01ZDqVQoc6Hg0LAkKSDFVjx4ys3P2bU3sLWVO8Oiddtk4QzJQWkoBNj0EybUI4pzjXctTJNV9IOTvrxmIUb87IwzwoOsZ21R5MIzUW5kbfpjS+MHZ54bfEx846O5+nTgWvIE8vHzwo+qlrVW2UMKFmOg0py9M8JWdC3M39fT0acFdSPPjONRXhv9Y5vW+x1UGXGUKviSaN5JgexeEArnNSG14J4G1/v7DkxHkzT+mZ2Wl/1+dZt02IH3pw9MWoUvsQw7GQkupGh9R5wXwFJT1HTHpYM3E4z8A5PdMo1MuRgr0tWeyRwZCbolixsCIiJegiLG6prtj4qibV33Lc0cU3HTdGfeLTp45f8URsmrlre/x19ybQqh/07o2ya0Q/NMkus5w6k3qWwU7KBCgG26FgmE4kZaPRjz71QrSjIg1vUMKECEOxgPMsI9VY31Bu7JqS7yi/eLvNJ7AykYiA1OsQT8ztG096AJQN5BL2ko1lZZqUWfXm/Sclm2/92zU/eHt+QW1anoyDvQYSOU9MmgqtjyMr7cKOrOa3Szf/3YyrS7XVG8oGY1nLsVmmVJJ1sFwMlicW2Eg+hojqOJdSCQsUFNFr2Lx2uR2j7IPWhCbz6hN2JOBtcZ1kfTrZyD6XSQBRgGTGxUlLHDf/i3UTTrpyQTjGpgz/M+/5XqD0Os7CgXEpw5SoZ6wz09s+Hjy6f8X+mvKzPvNLZ5hRpWFNQdhZgu1EWhYk8L/Y4NGQZru5Q5N2wXGO1P9kovWdaorRIVXxjG5RjyoaJIlTu8ZJb3ohX695ePg4a8E1JWifjEfl5cVlvOnDoLLtKVXY+qqMq9aY6bKErrJ0mSJSRdYACGIrZeEKICFCRdE1RGRu0TVrCYbaN2xz40PF0dS9wZxtTz/2h/7z/37rkfzP0+yvozvl/pY5jVtWndfuagQ+/BCI58QTquI0UM/2AFMQJHblrYSk3JyevdMp9N8ryfaOXREisqwFCk3T1DUFKiw3VdXePvD2viaAvn5q8f8ffLg0YguR0SCGg7ISRtQm4FrpZG5Y+gKly1cCIAqttMx+40MFacHeKYcEQVIBseNa1SMmUMk0bNJq7WSU4SqW8g9yqBAGrIBLWABMMJgeqLXJzHAH4d4IE2C5E5JM1m4PsJTWDQBNav/oo/u7xfnaRgTWtkBYcUF0AJANpusCFQL9TZQ7PJo3Ul74sYw2J8RBVA8dnbSSBYqGnWDY/TwSiS8rvWEkqwT7XxCiPUN15aJd/mqQmF/hTNoOSUEwK9IgyvmgaflgEyboiAguskDRDZITzpTJ7sY3g3Tzrbla5X2/+dlxS0bBDHd/jY0cOdKL/fnSmqlTom+o8OWdqrfuz2FS9YhXu3GOkKxcqVuN6yNeclMOZDZGvfQizUi/EjDiD0vmxhvN+s9/YzZ8GJPp8qd+ds5hS6875Xye2dkf8G68/1uih181d+Mj4ZvQY2y66NKLZpRjMDepquBQIOyk7UHGsMFwhb7h/IFDvina7k84EBYCwUiOLEnYtpIbBvUZUoXYibndHeENNm2E3g8nf7ppc2VioAfBkS4VVZb9AIwxBBSxEqz6z6654+fb9mOiybv9c5tJAiFRjeSwg1pKmxYTHYiatue4VEhbQtprsrF9FPTbWfrFlr5ECI5xiCQKogY0ZQMSBGDtoozhSi5gUWSzacTJJDBy1oaKw7WoicfxtGnIzS2iq2QZljuumd5RDSGgIAJWo4pBAr0//ugr5ZOVW4JaZPAhGRcNFTUFE2KWYTs+/6FrZ1SgHZX2EcQuux67/bTkuL7axxqpeihfNd5BmapteQWapWOgZtIksuBaimRUhTVjSUSqe45klt4akTbc/eOSw15eN/u8VT85rSAZY+eUXUzu8aV/U3PJFGQ8HJtQu3XOT1aOGtjwikpW3Zuvb78xV9hyne6t/qNsrP6DbK76vWyt/aNqronliOvuGpFnPP/Yh+d/mJp39Yqaub+t/M0FxWnf1h4b4Rs5AUbgW6LnQD4MrG4LHqgFdXnVtibQowiVC5D+QhTMBKUOO4+zy1AkASC9pyOER0yeUapBS5Zmdn9Dox3AWC0QBIHIEt0GFW1zE3NLQuN1m04gxwDNpuoICmpvQRJFSglg5HmuZZQL1FmfMx6splvbb0lEaU4Py3MLQCASdV2QBJlN14jEs1woTg2m+7XQhAK3/j0eTafU71EUPggjFTymdECUgLC6BAkAmH2OMGuXiRTiOnUSsstgxQqD7W7yY3zow3oRnJWKKDVSGwD57RAJLAfLgh4eYcjqcEkqHGoQaRIVtEKMxIyC8eei27h8/HjYb9YFdltefuKMxtGDvReDdE2sKLT1OppadksQyu+PiFUPSO7m2/LVmuuDzoZfDc5L3jClL33iwolnf37bzNx4c8cTVo/MfeIis/zTmVu3zjnr00nFxmtTeiZeOLxvfNb2T6fP2vbRKe9s/+TsZRveuXjb/Fklhv+nM/w6u7nN33ICeyTwLdGzxxJtsrFVzi9t4hk3ClCv5WbAq1+PwSiXJApYwOB6ABQrgZSJB4sQDLaIUzO6n1KK3vtoXtChKMJOcOloQCmPxRBpkR+8cocSeGfhZo0ipaekyIF0OsVmUh1A4BHqWAnLTsRnAEtgtNjDrw3MmgVIlHILXCLmyLKKA3oE0vE0y/Z4yCWWUBlcj74u2fz/2TGKV1VbfaiUdxhCWpg4zCRiQkdCLCpm1z9aiQBOygKHCa2AKsVDAZycNauEfbrY/iY+YrEYCSiwRRZovchElIgkxg0DElRR1MIDJa3gKDFQdJygRA8SJVX0XLM+R4PFEw8eXIkOIMuzqzuvPnZa8uyjV35x5BHaK6NH2o/m4C/vj6qr7xvUs+GfJx6u/uf4Mwo+nffkMRtee/iUTGt/Ln0+O1cARKHZC+uPZtflFbsKAdxVAuFxtB6BGEuhjxrar8xz6soQtSghbDBiJ2+PyAjLwVFUy8tpvdaaZulGAGTZJIIkJcyGwupevQtbbeoD+NLuBHyB8MQTs4ptV/J/r0bzx2KBCWxFACJiNxNQkH9fRgsGuG+H9IfH3xQ9Eu2BhGAombTATBPIz8kFWaaSqoEc0sQWj4iz5oL+7txloz2qHazIQUnAEoBtgcR0DztmAQgCUVRAkQKgSqorUKdMIkb9tz1t2jvqpMrBNWpEij1wMVDiAcIIUxTqQ3DODzwS+KFH9YFG2nQ1iay3jfLPf3XO+HjTrO+5lC+2Hv7dhPjcR6aVrXj7xPUb2LrwX9PK/v770Q0P7/b19z1b6OitrXY4dXQgvP0WEOCipwXwunLVQw7pWaeI9nZJ8jzEztgClnbc1wNCoO/2umSR/1Xj9oz/6LnA9FY0lEpaAZdNCzhuslmDxU6f+XPHEpgLgBW9Zw9BCPU0LU9RNRnYPBPYjsHmt1yDUigopwAAEABJREFUCNhpTQ9zVTnokNBgivWIpkcBs+O5sTGNHM8OmK4VaKhpuei597HXcqkSHiPIwWImcLAqCCBImGVhWCRMlGCMAHkAHhNC1DVTjtG4il0+1LC9B/xQdCvhpGurMTENzC5KKPXAY2O67YpqxpSHZQxhqGUSLSek29iNr3FSWzZMmIBalekBO80rcAJZQABngQ/chSwk4KYqGlyrfhOiZlxkF6yEEHCY/HGQFKlrMPu99tk7aru63d+/SA6EDcvW2ExXEtvpdLu2zxtrVQIhYFpAjOaxzEs+BVn0PA/YvBYAuJ4kQ8a1bQehr6cyWFYIsR0temRwaICg5o3N2ELQBREQsyjKAjI9UxMUJUcpUISWNOD/bavKhDTeJOpkDwkh8Fw7EJTLdB07jp0GRF1QZQQCsQE5BsjIqQtqdI1WteGbPz8BB7TITl1CQo1rFJSuF5FJMXZZTIjRk5FpCYLnyCKiIhjJmqTgVq369S+mN0tcHZBTvDAn0AkIcNHzrU7ib3YSmNJrTDISgg2Ok64T2BWqbbsgySpQLKlIDYxScnq27L6enQ018dlOgGAYXljXg6qsCpYrk9a8ybWJXnTtYv7foJq9gIbP/u07PYccc8/AYcffNGDGlaUFixZRJntbN/bq9YApzilyiRJR5CCyTJNlRURQVZklLDzTSqZYTgR2LOgb8bPjTTP+i8ViuCHuHuqANADLAeTYLmCRGRIIYFlVBSVatP6Lmhb96OZlv3gipzGlHi1peSOQgMVwNLAFHON9RK06QSRUlj1w7QwI1IZwUCJAM5sso2LN7NlX2syTA348ct2F6WjAWSyi5GqEM6bIRBwCNjfIsrIeJeAviiTQSFAqI1bjpsTK3pa/ja+cQHcnwEVPdz8C9hK//7XPgf17lIkCrdox5lAKFCFwXA8oiH0rq9LhvVRtk80ZAlIkmpPHLmnVurpaUzYc2iYNdUOjvti5+8lMr5/d8vRRV/zfnJ98+JV+fVKZeGtKmHLz8i2Bmaf88q7RpSuo3Jpofnf50yLIkQhCAQWQAr4KYRkdlu0hJJPJ2BFV81qrvRXx46MGESZ6WM5xCALwRTxJge1lwCaqksgoxa/MXhRk7aPmtqnKA0dTsXhsyiBh9jmxjXTic9dNvAZgrlAUYslMNjpMuWOwmDQxko5VvVJTnQq048N14K2OHw8uYTZUNblIFswd35RCCLPPpgUUZQCwCWyGkFIrtX7wgOLNsRi/6f/AKXfjGl049BaJHtSFwfDQAKgVr1BEr8wjliuIInguAlFQkSgH+69Ysan4oYcWsVN5+5D6cO5izXFxMSFIkkU1JWrQaoNi+0SQna288gkN/favr0x89KXPf5YRRlxvuX1/IUgDz3aF3idK0REnOFK/86XgiLOee+az/kwUtOh8sSsBNdBT9Vwx38OKms44oEpB8H8LEyFC9YBCvnfaiXTX8s19XVpK5VXrUxOoFB2TsV1MmDAAduJiqRaQJAU8S5CikV696urtglkAuDntHHTac32SJHKCJwSGCbIkIDBrREi8h9LVC0S7+i3BqlmtoEw6qgPJC3kJBWo+L46k58w47pDq5rTn1/HF0o/PmlwXUBKLdTm9TsGmKyAbRLYKTFhhMEGiyUbs1n01fvTA7X4dvnYPAuxzirpHpM2Lslkf8p1NtcpZaacx/px1BFSzsZHYqXKWnrc84gClCCzDA1nO6+GJOf0bxX7tdl/P0sWrAtRVCzVRR5TQeA2AnXXAOplDZ/zs08Ib7v/81Era91dVbvGlFi6eQly5j50xZFUX61NWut4iYk8b5077aGHZYW+uh1YTuZ4o9URyYABWZJ2lD9lgLYMuspdmAjleGq9asbTFJ27/5P9/z73Uf2tcOcMRw4NBYoermQZg2UpdC4GVFkBFOvYyqADjUOHAxQcuei6/eVXediNysiEET7IQ5Ftu2gwHvWU6rVpw5fWHVMnGmtkRUv10GFJvq17j56Jb/lZULHv8J98f8PEdvx7NUjLNP2huuGxkRjbLvtCkxrc1oXarLjRS7JgQkmTQUNoSvOqlqlC5MJJYn2h+K9+qyd90AgK+IO4EbnaYi7jDWuYNZz0BJWllQhpUySJkBJbpkUQFNCmEbAtF0obUV8nP19sjCH/wEsRIjuWgokRjwgDXqZoVm8G/idJM+KWUCgOPeX7oZxvxT+vc/GtrMsHvp51Qge2JjuuYy6jV+EQ6VX0zsY1nXVuqw0LRICr0mnbRVe+NLZj+rzE9j31k7KCpDww++IhbclgmRThQNy69dJFUHTePdCge0ZBMCDiigc0krJGxmaCWBSautdWbqg7Y7u5+3DarIbxhO50mBfoe5xIlQAwLlFAQwLEgU5MCRdV3ZC8ti+RKSrTfxiQou9vY1/uY//etPlx1BNb6/Mgh6lBJxDRXJ2vd5IZXIrlbtvo//XDflaetOSg//nSBvPbmIcXVf+5TVH37WScOff0PV4yoa+ngxOqTy8+6pEwXt81SyPq/6WTT7Dw1vjKE61dJzta3ctS6Jw8d23NxLDbN3Vcc3Wlfi5V0d4LVRWPloqeLdmxrhDVrVokngFdlZjJxjPy8HoK0YQMgSdEi0b4b1mxjIwi0+TIXQKCCWIwlXBiKhBoVTawAQL5D0JzFF1HNqdcV6vgi5fbTXh2cQb1/auCimVV16CAEQUVAsuGZiY+xV/dgUa5898BeYx6HdGYZMgU3VQs5mtbvONsruNF1et8sqSP+nDEGXx83h/701oeeGlV6gPf7ZAqlgUgMfi+ZSfdEAkWEErCtDGBZAZcy0YP1oOvgFt1D5Au7Bx58fYga7HuM68g9bYNAMBK1rHTSQapEQZeBigCOSEGO5OWaOHfSL/7076FNPTZ8jo/cv2i45/b4QVjpM8ZrcLGQTMcjpP7DwwaIc5Y9df6OLI5/b9ybs6bXLHz5hMUfPXv07DlPnrA4dtWQVsu8zJyJnKUv/nDd98aFHw2gVbEoXv1Hmlhwfa606faxowKvP3vrkc36dlhXONb3FEOzTxp7Msa3dUoCXPR0ym5rP6cViZYFA2K9wlLmnkcBIxkUOSg5NvT6z6uvR2OUtvkx1H8ziHoo1JcKKLe2rjKeztQ1toQAQs0XTC1pt6Pr+n31t9de61uRjpSkUGGJI0T7CHIICRibGnKXOYnyfx00IPrSly8dtPGUc4AS2x0JjpIjilExkSS9RbngeGoXnujYxdNt3O+Hjjz88rK6Ppfee/2n4+6+e1uT/jSJ78OmbY2HpG18iKaFJNYXTHmYABiDogaZ6FEl0xKiWAroTRUge+L66b3V+Q7t+T0CkfG2TZWgLCeQnZlXENFWyNhOA7WoL7SogCFlEz1hSpNTXu6xh535Uu6e7O26zffrtRUVvVxx0OmS0ueoivJ6LS8Y8go0tB6Sm+f89OKp5Syudhtf/bYeu/2I5Op3Ll5840Wnv3b3lee8vOrtH83ngmfXXuOvOYGvCeCvn/j/nMCeCcSTlWWYWGWubTrUA9BUDeobUoJpkgIlGMkfuXKluOea0Gqbq8IgV9XH+zjgCkik1cQ2qlrNeDcyNPecl/uu3iZd0EAjP/bU3F5J0wLLzVjISy5t3L7yH6MP0t98/6mvp11ef3T5IFWPHu1hNSzIATDZxJdtQaOMCuKZRMDyULFClP59XH3IjA3VkV/cNmv5MYdf/EpofziTD2zqs7XKPFqQ8opSKReITUEQVcCCBJm0AwhCkijm9QtGhw5YvBiad2xRikpfXTbFEwaeSnCwjyyLSEaZRTRV8bdM3ZZnRC+5RcQOkRQJqEsBYQWrwaJ+GRI5Y32jMnVGbMVeM5ixGBX7HP3C4NfeWvtjkHudF7dxT0FTkGXXlBO7/MWjJg2Yd8oEtCPLsz8Wrb0fMTHvZ5b81X/d2va5PU6gKxDgoqcr9GIbxiBKyaSZqI6z+Q+b2B6k0wQAqVgL5ec1JN0+yYZCBdp4ueWGJ/pRQR1Zl4jjdKq2joBh7LlJtOfN3XxrjGXjJp3+Uv/l64UzQO9X4krRAYZLBKwIIKJUvdG4dk6OtPXT6QPf3DEVMvXC0uLqusbTDU861MJEqE/XOY5nrvIs819uov5JZJoLKaapNPGAKLkFGVp4Usbpfdmq5c7x42c8FNkTbj87MuMnj+S+9/GyEzxJn8ayOmpIDXsiwkBZ2lCRBJBliYkeGXue3q+i3Dj88rve32/WBXZfKEVFRz9xkA3FZ9pCZIzH5mJts95M1a9dJLrbFmtCxRIrsWmjCGmbOCnA2AHbtgFLYUXQeo5Le71++sIbm2YWHvfC4Udd9GGfiRe8mDfxjCfzps4oLZ48463BT3705kkpM+f6YHTApbVxZ7DheqKgUc9wti11yZbPcT+xfneX+HtOgBPwCSD/vw5f21/0dHjI3IEDIfDsQxfGc6N0iZVJNQYDEkgyBpsAIojleXJ69k6Xu+qB2GtO2Uw6kGt78lBFVaolCT66586Ze/m7W7Q55rt8nZFzQd9amzNZyhlbknQCg20PYSAeKGAkFafq1SE9yONVi368MRaLESZOcO9e4wbWZ7RTiR4NmUoaiVHbVGTvs1T11jsLepPrFXfTjSJsfcf2KpM2YlNTgWBEzek9Tc0ZObOiKnJYjIms3aH6mYdxR5wVbjTQBBCUqOc4H0Q09d89ckKbRUKIkcmAy8SPaRgQCOQU9ugxfGp5JR6zu539vZ/xhy/yPWXg8RAsPtZEEAAgJKh7q4rynFca5x2z5YqLjl7cI898VsOJpRq2XU12ATwTXFcEQvNkrAw4rsfAab9Lo+F3fb5RunXlpsLr1tUOunbp1qLflzUW32RAjxvD+QN+aFpu73A4hANhxU0b5QsUufLRE0pGLXx45gRnfz7y/ZxA9yRAsyJsnBVecCeyloBcBS6y68pyImKD57KLcoeCJCmQMWjI9oLD7n2wtIgNlG0m4X3bhhcaT5BcaBmZbcRrXFXTH/jAcgBHzC+ue2Ssp/YuscW8gwxHkVU1BFFddsVM9WrB3Pj2XfecvNUXJT7rq25f3nPOxytOCuT2GJW0HWQ7aXBpBiw77hYXCOk1rw5PThwoLUb2phdUpXEly7p5BhMrFpFVk0Qnp70+l/zr5Bf7+7Z2dTH2+Cb1+Vc/HQdCzjiMcV1IsktVWvt8snH7V7pCTBG7IDJBLcoiO7YsnEp6Q203cNSxl74b2dXOvl7HSquDH39eMc1BPX6Q8aCYgEMwtqoFt+ED7Gza6Ne94TxIDio2F6hu1RsKTpRbRh1rVwRKRGApG7AdDW/fbuRjufdhrtj3LKoMu4gqo2ZK4dE/SVj5ZxGcN8Ylsux5lHpu2nIyVStDUnpWv3xh3sMzJ2T8NvjKCTSFAC/TMQS46OkY7p2m1Y3j2QWwV10FDsvp2BlPVRF4hADCqgo0MsRFRUMXA4htFdDMGxdrBOVN8VyMJYFu9jL1VTMASFu119Xs3l26TRMjg053NGVKmk2S+r8AABAASURBVJIgIA2wiaiQaqgKkerZxx1e+NlJg8H2477ilvdz531afowU7HccFURdlBCb9tFBoJKgCqKkCkkB2PLqq0ckDx0tfyTYVXNUyDQIlIDtUnBoMChofadV1gTPOur8F4sppf8Vw6+VLu1FvF5Hek6gQMVoWUSu/2TKlJ6LdbFhMULxeiw61HYyQEUCHgZIO14OUqJHbd/uHTp7NlVYs/t8rFtHlQUfVU3wxIE/wFr+QYaZBiykDWrXfa5Bw2s/vm5wnW8AIUTPueL07cMHotcVr/INWfTqJEmimFBwDQoCa1yRg2Ax1YRAVVyqRizQWIYKByyqSQSpyHMRlf0bo63kQs2qfpw2rn190bPn7LDvt8FXToATyF4C7PSSvc5xzzqeQAlC3tklU7erOLlelb2MYSbA/+OQroexB4FeBoke9OC1n6pt4ak/aK7dXNfXJeoYNp+WNhJ1a3JkI+4PXG3RXlez6X+t+p/Pf3FIVRofn/Qg36YeCCBBQJSIYtaumnrogA9K7z650ue5aBGV5i2oOdyG4h9iMW8YkznbcwKB7TqWANk21ZkuoF49gm+Wi/55UsXoQaE5otu4VhPBcS0XKKhgeIE8NTrs3HXbAife+Ggixy8ei62QLRydbBPtcE0IZbCTmS8FKit+cCbUCaRsvoDjq10nYytMRxOmk5jgAo+lfAwaGJNwcs684u5ZQ/1YfFt7Wtlxgi+68ZPhX62F8wnKm2rYNKAoIgmIdnVYSb1TcvyRy2LT/vdbNTMnIOfnv5q2KqKUP6Wh2tfZVNf2gJBxg6IJQYmA6FogEg+I4wDTSGAYcdCDMogSS89TEzBJ12G7bk5Iqvt70F076+r/u3SLz3BPvh34Nl6DE+AE2pIAFz1tSXcvttlJ+r+Dx16KZNXm8UMH1ptWxVJJyjToqgCqJoNHBbAcOYTFHgMXrCzfMbi1ttO/uXO5brmBo9l42gsjsiUSEL78+annpFu7na5q749PPttvS418nhrtP5yKKgZCQKEioHSDqdJti/vmu1+ywdrz47/pyY+HmLj/qUlHH0uI2oDS9HXJIF9onuuo1KXgWWyz+N/j1hfDg3PMxTmK/TaYyfJwQKeuC0wQKyhl6SMcNPC8Z15Yf/hDr1F97uZET4OIR5l2uid1vGUaJfM+efTU9PQhyDrnh0evIE7V/HBEjZuGRQWJHVugMBUlgCOEA0mSd3K9UTjjhn++O9D/G2G+r7uu/mdpzJmzB6/aGLyICINPbciQfDbvhFTXsbDRsEwmlQtuvTYnsWsd/3XJKGT/584fLinUKx7Q3A1Ph8Vtn2lkW1UAGlwd0oSJHxLSgEpiggYCaaLKDURX6g0V16+RScW/NSj72zkn9X5j27yflcemIRa5b5WvnAAnkO0EuOjpgB5iAw27ZOyAhpvbZA0Y/XsFlllG5VbHSRLLMgCY6KFY0y1PP6jR0Ic21/S+6rmuXOAK+jEEI88xE0sVsNZvubC/va86XXXfgcZ1ZWxduLY2epISHHxy2lZEN+WAKIigYNeTIbX20PF9P7n196MbgC3n/uqNfl9uSp6fsJVjREl1gJivaaL7qOSZW1lxVxFYtgcAUc/+r+gBtjx6z4n1Gmp8KaJZ8xDJJIhrsnlHESQlT0lbOZMSdtEFtz+89ugttepxLg5NRkDqMUm8nJNLVrHPAGEmQI9o1TpufN81apeGgpLnxpMALgFRDUDGxsik0Z4G7vXjcqPol2f/4d2je0x5pF/PqQ/lR8fcEy2a8lRh/uTnJ26tDl+D1MHnNhpCvqbrKKyz4yVZuVyya/5zwenHrGZt7fHzNooJnxWvnfX5iEHObQVq+R8CsPF20dn4r5BY9wnY5V9KXs0qldStzlHTK6zE6o9RZu3TKPPlbeNHiXdccMzJc26/dnhyb7b92PjKCXAC2UeAi57s65Os86ikBHknHDd6q6qmN4jYdqhHwJ+GcD0B6ZH8ng7RR46/dJHUmo6z6Qz5w8/XDDZcOsqhZlyXnUXnnHtMdQyhHYNla7bV1WwxdsK7n2zup4QPmtqQ0np4bhBADINMKAgk3iDg+rljhhV/6sf99jIaqGoMnmiCflogJxSibs0CL73lP+ltW9e6dj1IEmI9TrDnyIJKgt8SPX79Y048ZAM4G99xrcoNikwdSaCQSdsgyjm6IPecRtUev0Fajx8btlbguO4qGTaunPP4VMuv66+xEmQX5ZsrwkL8dTuxvUzXBUDEBdf0mEgLgM0kF9Z69XGg948cadStRJp4g01H/TZv2Am/dsOjrxMj427C2uBz01QqcJAHhGTAiJfV5iqJl0YU4bmxywtTfjv7Wt97+Lj4Z68e99H3zi+4/8gJuX8kxpd/0uimP9P0mhiNb/4zJDfdmIMr/nT4aHzTT44d968XHzh8SyzGj8N9MeX7OIFsJYCz1THuV1MItGMZyco4bv0GXZdMRVGAEsQuyCmkDDuHCIFD+umQD6241ECNrId7DE6aZoEWkDZZqca19alKsxWb6LKm7L4QiFvKpIwXOEQQcyRRDIKG2bSWmyaKmCwTxeRnv7+sX4M/NXTPg/NGb6ywTpH0YL+MUbkGyNYXT582YtnhAzdaFJuQtNMUKQrWAkFMZeE7oufuq3ubdmrNfElo/NCxaquJ5xCEMJv6JKgumcmrrLePND3lUAJKEqix4OijBm3fPTtyyrPn1PfLMd/M01NvSG59RsU2yALrHibSgGUUbU9ERIiEbZo/XtSHnGPRfpdVNub90hb6/jRu5xyTsOUQqAoQ0QUjU5/Ij6IPC8OpN48qPbmCWWnSw/fp4ZkTnKfuGbb99qvP+eQP553x2gNX/+CVB3916ouX/PyU12772bmfvnDfSdtjsVF2kwzyQpwAJ5CVBLjoycpuyUKn5EpTwOmlRiaxlQ2WAGxgE0UZCBYUWc09dNGXWw9i278zKEIzl7c/KgtbXnAks643pmtWYKFhyw0zRjrNNNdtqrE+wE/+492BWA4dJUhSDyyq2LUc8JwU6LJtGpmyNZJClvhAjrjgtT5rtlg/UCP9DsuYccO1N7971vdHfnTfDbnJWaNW0hRJYlMRSApRZDqWYJhsWtOvuMuKEKK//u1ZWwkpe1OS7cW6zBJDtgV6QALHs8EiRKyuaxC1ANrs0bovCiZPjO9SfcfLGELk6hlTN6l04/PI3jIvKKUSASZ8wDEgGFTAs1KAJQE8JKCaelclQmHAdPMCSUNTBS2KHRGBYdcDCGY6J6QsSDZsfu7hP521yre7o4ED/M/PbM6ciRz2bPtrjGWj2LPnx3qApnhxToATaA8CB9AGFz0HAKs7F42VjLKPnDh0SVD1FrOrcBcDBdPy2PQDu66XwoOT8eChN964WWkNRv70TOXWip6U4KGUehLLEHw+9ojB9Qc66KDWcKaT2Zg7F+RN28nBrhAYk7asgGOZEA5KoCCPmqm6elWyV957y/TtT71NA5VxPM0VoycnUlZUxmTppAnD5952xbAKn/OMFSORqIhIkhTsWC6WAwFBlb+b6fHxXFPSx7jqghO/UKHmvVTjtoqgKtB4MgGyHgAsKKAFw2DaVsPRU4+sje3lpl9fVORoNUuiSs0D2Nj6FnZqKqM6cR2DTbEpGBD1QBAEdtQJAEgGzwMAJEA6mYSggqiMk5bsbl+JrE2lBTmJjydMQFwgA184AU5gdwJ49w38PSewNwLfH0RqdNqwUAAjjjDdMQARGoC0qUm2nDd6dcIr2FvdA9muDWRjtIwHswRAX7DtuE6cZWa/+AFPbdEDabSLlL3oxieicVIwPOPKBViUEZIRpFP+zcHgqR7aBmZmWVwE59e3vzoo5UVPM1zUyzJSG1TLfVmD1FcIof9ic9IpQXQcJABLpYCOKQmgvWG64dJQXXGgfm4Qx+chkvYESQXbYw15FGyLgIxDeZ9++FleaSllqmXPVha/NjNz6Mjoe6MGoQdy9IYnRa/2Cx1nkiq1XezaAGxVFASEpEAS08xmAsKy7QVIYzzXq1zYW9j+2IS+3jurXrygYc8t8K3djAAPlxP4DgEuer6DhG/YG4GZMyc4PXvIi0VIV1HPpIIsAQIJkhkPy1rh0NfmfD70oYeotLf6Td0+b8FnmigqQxB18jQRb0WmXTmrpMRrav3uXE4M5eURIdjXJVLAdQGYiAHCyFGKPFXXq1myZMP8t0FQAn0mNKTxWAqeG1KcT3Sx8b1nb5haB98sNaMKELb8nIoIET0IjYkE8hAVvtn9nSfWDj1h2oCNAsTnOmY84SsnKmCQFD/bI6OGpN3PsJTRDTkNQdjHMuvBaanbrzx0fr9eyYdlWH2fira+HkDlqwKoojIk1DYExbp4SKyNB8Xt9SGxrCIkVK2UjA0v5iuVD44ZBC+//djx/j1DZB9N8F2cQIcSoOzD2JYOtLX9tvS9PWxz0dMelLtQG7KMNyE3vgEhy6Keza7mDaCIIIqEYkkLj7IC9VpLw33nrfkBkISeDnEU17I29OvZe7/fwGlpm12lPiUkYnm0gIKsIKQBBQVENQSKFvQyHjSectYZ8dfendczadCpgUCoCFmpKje19dNrrjlnsy9c/sthLoAmBrCVsLCf3gnpouhBSvzv/j28uPM3h6R7FAU/iUS0bZrG9JHlgMOmnxCWgQpqIehFhz78r8977O+k7E9NvffoEZtuuPHEVwLSF3cExS//kiN+eXuuuPKBqLD6kRxx1T/zhJV/Y893yGTpX3oV1d919c9Om136wPQqFsP+Bc8efOebOIH2IsCOUf+aoM2aa2v7beZ4OxnmoqedQHeZZtYmG12j8nNVdBpkiX12kQdYENj/KBfjyNEPPvtqPzaoNfu4YnURCJGI7eFCQJ4rYXdt2nC/ewct8GVPBFwkFAGSChQ5JGoqExsWBTY/BXV1NQ6oenzh0gokBELjUml3kmNTSQ8F13nUWnrhVLB2tZccGkIIyUJeQS6k03Fk2GlFRGJg1zJ7ei33kLc6bmaDR0wAXyJJGjg2IEENB6hcMLGsTB33xFymxPZUeZdtCCH6kyNQct3sK5fd97cfvfL8Xac9/ORDx975z7uO+b9Hbj/p5r/fd9bdD/zz7Icf+PuPX1lQOmPVT05DSb/OLib4S06AE+AEvkMAf2cL38AJ7IPA3LnT3KKI/WlAtreaRoOL2BHk+vMnWFawmjOmIaVOfHBWjb4PE/vcNWslSKGcnoOUUKg/CBAPKuLGgjQbsPdZq1V2trsRX+DNoVT0/27UihVUZu8Zzea74ddXgnk9WVYlN51xUKLeBjmEwDYs0IpyLFCk5JaGqoFxE52ck1fUG2Gpvj5lLEBS7la/VVbfT+r4LyHUkFSoKAQrGiqY9iGCqAiqYVNtx859/IcbkmEPOSEksjaDAshYAidDIZWmOO1o/WqNaMnvrntxzJw51JdEsL+FCRni/3LzIYeg9IRBKH7kaNTgr8ex1ycUo7S/j5Wh+7PD93MCnAAn4BOKeKolAAAQAElEQVRo0UnWN8DX7kdg8CB9s2NUfCVLbhwRjwqCAi4bw1KWUGyR3Mk33/l0z+ZSeTj2sGZ66qi6eKKHZaQaEsntVaNGjWJzJc212Lb1YnPmiP56oK3E5lCx/1F/Lf7p4Y8deuyPnjz57CtfPubgox/sta8bfffXRsnls/Tt5fUD0oYRESQFgjkyEzysFnbBRR6Wg3rfcG7f0zMuPiKdNgQJvC+JXbdsypHD6FVXvSlfdf+bcizG4onFcFnKKPJAKNKDmqgFZWo7JsaIKLsKI2b5W48r75utbK6pP4JKZKhHDDASdeDaFgSCTAOzjJOs5aiC2vNIW+p9+uU3Ppj/rcr8DSfACXAC7UCgjUUPalEILavdoqb/V5m/+g6BG39yTCWmNR+GNbpVVSTPMxywHQxYzlWJVDzMQD2aPcWV0ApEUY/kRqL5qijBNpUkVsRi2fODcP6gH3ugOnjTE42Drvpr9RFP/KXi5Kf+sv3Ea27deMhtj64OfQfWHjbEHt+krnpz+YRAzvgLUWTCr4TIYb+xhGFXu9KoGW8vWTKAtSHsodp+N6UM0MLRoqgaDCkucSDD+gWwDUhGIMmS7GFpaDIDRytyTs+cYLSWZirf+cGRPebNio2qv//+6db9V023YrFpbiwWI8P79seqrIRt24W0mSJKwEumSIN/zwzdmyMrV8m9hEDeUVQRc0JhPaXpkhtQETgGc4wJn2SDBYqSmwNKj8Maca+BsRht4/PP3jzl2zkBTqC7Emjjkw5tEdeW1W5R07zyPgiMHw+m5DR+SayatZ7F5k6wChhr4IGGqZg3lCoF42f+bnGTBMDuzehKsA+zOMxxHFcAd7NhJbLmJubf3vZJ6Kxfzpvw6vvLz3t59vpfv/7WphstNPzPVB7155ffWX/d86VfnnHz38ryYB9LLEbxrKc/n/LZ0pqfNzqRmY1m6KR6Qx9v4qIjbaH3pR8trDuz5PK5zfrqv6aH+5imNxCoqGIBQBDYx5s6QF3b/wZXQJbUg1xXHmFbRErUlG/WnPiSk8dObNyTu8lkhk1/BfMFIQjUEz3TtIz8gJLZU1l/2wOl1cFkUjxMC+ceTahXqavkTVWylgFJGRhZQAkBUZQhnfYQxdGxVOrz/SW1nxb7dfnKCXAC2U+gq3jIzopdJZQsjQNlqV8tcAshRC6/5AfbBa/hC12kjeARdskugMWyPTbo+ZLW46jPlpUPPeAmKEX1DdZoQZZGeq7TSMzkF3+/7vfpA7bTBhVOu+jlPnMWWGdvKtevM7ziPzUm1PMEqcdEQgtH2FA82kB9Tknigdc98+KyU295sDFnby68t+rtgw3c/2Ib9zrJgnBvIRRVUUAX621bTVJtsIl6nfrFl5nDZswoZbJlb1b2vN2wSZGi6EVMX2DH9oD1E4iUHYAeAtekQn2NETAzrqIIoqegzFdnnDx2XUkJ8na35k9TlVWZQ01HjximBopaSDBVDEpFa/ey/vtFi6j0wttLRma84PexqA7QBJgr0/S9Kkk+I9DkJkKZ0hFtJoxZaSKAkcHhpBuavnxj6tDYQ+U628ofnAAnwAm0GQHKxpadxrno2UmirZ5pWxkGYMMZdNQyOBis799TmQ9m3YqgjFwrbTB/RKBYwxYNjIub2tEXXfnRAWUsLrxxbkQP5RxKiNcjHa+rlEV79dTdvlX03XjbloL/YZl+2RvF21N5MzOo+PeGrZ2AsByQRGu9kdr+tiDa80zHrc8gTapNBwfU270uffz5ecffdtt3p7rOi80Ob28I/MCWio93cSggyYFVBKP3PUxqHBGBiWSBZXxGN7qF06sg0hcOcNFVXfRcJNgpB2RZZ9kVn40IYFMQmNgQqS840izrk6oAUvl5gWvs8W9TOfWRSEWjNZ5IumYTDIZpuYosZxwr4+zJpRXlZo/6pDLDw/pUL5Oqiyjpt6KJmi/6F8OHAPFFgZCYMjKNYKfjoCoYJDGAJClvcG1KOXFDRc1Axpifh6CzLtxvTiD7CbALwP+OxPxkk/39tVcP/9uLey3Rdjv8DMEREwZuCMmZBQJNNyoqZtMpAngs55M0oCDlBqZWp8QhB3JjbjKBB3gEHWKZKScvrH01oEdh5a4H656jaTsKbDBGJdd80HNTjfRDN1hQEnesQsvLfGEmNt478WDhTxecNfjmg4d5dzvOlndBhLgrRQTQB4x2cL8ZT740b+Su31AqpVSoqS0+POnp0w0qskwQ3ZrJJGe5VvJRxzGXCxIGiwmMDNFCWs7AI9ZV2GMuvXSRtOeY97zVyFhxYqLGcLiIeI4Ajs3KeSLrF5VlelywTQM0zbMdZ/uS/r3Q4j3dK0UpwUu3mL2FnIKDG50MiAEBRMmzwEvHVRG+I3oef3yT+ujLH04lcvR403DUADXeyxeT8xa/NiFzwhH5m1Qp84FhNKyXAyLFIQVYGXAsB2xH0GWlzxFvv1d+1Mwb1+YyT/mDE+AEOIE2J8BFT5sj7roNnHdU7+r+PaUPJdq4Nqhh8DwXPMuCQLgAI63okM9WVo5dWbl+v7/t4hPyxVFZuXEQwuJAm2ULUnXbF13y/WP/+wvBfpn2Xh99uyxnc4N7GpUKLi2vSfRTVLRBojX/OO37o+596pYxr998RcGS7x0z+ANJqHnLMBLbPEGhtQlPN1DuRBAHHpabC8pOn1c+ncpbtLz2RFHLG2G7huXZiSUB2X4DvPi8sAorEZvPsy0PHKRChiqDLBQa25CHozvrN+VZlshWCdBmx7RshIBNJyEgFIEkKYCpCJKA2Da32iWNH0p9yWrYw3Ln09Xa6rUNByMp2pcJWIQ9YFkiL0ndRPUFvzjlO6Ln5SWrBiY97VSHiAMkYq6KKqnSBc8eU+2bjl2U0zh8cM6nsmB86jppU8AUsEBBlCXwQMIEQgMJ6nXCa+8uH7GrQPTr8pUT4AQ4gbYggNvCKLfZPQj4v5zbN89ZFQkm5qWS2zMiG8bUYBCSaRMspOcLoT5HvvTeskG+oNkfkSW1W8NUCB/MBv5QRJPWIC++av58MPZXr632z15Hw6+9v+1kCwd/bHjWEBnjLU6q5tkjDu337j3X9Knf2e5vT4XU9yb2XamL7hYmNqgY0MDCWj4KDhx37b2Levvl/HteXnl73cEeKT6MyR1Zl0k9WJWfnztt+Ja+PYNJmqgvQ45naFoQbNsGgwiKqOeO/urLTX38+k1dpbpkFSKJDUZ9ZZJpHWA6hykWBDbLrEgi01+EeoC9DbImLZp/T8ke2RInFImGBo7zMlokgHNBdVUXpYwKjWS2zBjYw93Vl9gjK3K3NHgzLBqYhIhXn6PTd6TU5i8QQnRnuYJC2KpAzceil9kKtkk0RYB0JgVM/YCLNE2L9B1v0+jRtz4zK7yzDn/mBNqUAGpT69x4lhPoXKKHH6xZdzg9c8/4StvY9r4iOlsR8sBMpZmPApggKo6Uc2RNY+CEOhG++UYT27WXx7yPVvQX5OB4jGVqm+lFPzzl2LJYDJG9FG/Tzf6PBd5x21vHbt0Ov7AseSybd6rVUfKxoND43KM3DKvYtXF/gC/OEauImdygqZJHmPCLG5Zak6SHbNhsjqOUomUmqDU1MArh3L4CYJSJV20Ny8mvQn0h0SPkGmGc3qxQu57YFmBZBoIxEz7ymOokPuzahzZEdm1vX69nzSoxJMlYU9Q3XOUZtR5lnxfieYAEERDC4LkCwaKawKJW5/u1u62HXqP6P//zwXgXwpM9kFXiEKaRLCso020ySm8aORLcnXX8+hvLzClILjg7YzghCXnziVn91mXnX9qws4z/PCs2yh5UQBYFsPWhk0wkXJeAqKjgMX8Ml6JGC4qVcJ9pi1Y0DPFt+nX4ygm0KQHapta58SwngLPcv2+718UP1k550mdX9cVFsNI06+brqmSB7QBm0ylE1lDKlvJFdeDx113/yEFz6I68w7f785t3r71WrqcITLAcPEwUpOpMJvllgdjYIVNb/r03Z/36mYn1ibxL02ZkhJcM1EPCeDlHTL2w4rUZ2xCL9xu3//uUJ5NUCHnbEJu2sjNxCOdGkCuIfW2cM2Vcycf5mzZCvuMFRyqqHiKW54YUtKpHLtoWK0H2m/cPsSJy/XozUbVNAIcSsMAlTHJoucUBve8xyVrF/90eJl/+29y+X6DyDan01s0QZB0hmKysA5KCmeABkMSg5FjKcNsInjKlZO6g0jk0OGcOFWOU4sfnUPV3sefGmbj3OWksDae6KFgQp1huyHhe2aYBPeRqFjthBnc8br73q8JVK2uPSyRwP0VS11G78dWfXXPKav9erx0Fdvmvz5nJbSFkvJcXiq4HDxOERXDYNKgnAKQcTzCRNkIP9j/yibnA0lG7VOQvOQFOgBNoZQJ4z/aafo7dc/0D29odSjeFKBtUaGdk8f3hQ6oiavJNM1O2PpSrEuJY4KQsJn7CsivmjIwUDT/qnVvW5+wttg9XrytSA5FJDvFyGuP16/Ny1E0VFePNvZVvq+3+4P/Qee/3I6T/RZYbnmSkPBtbmQ8Lwnbpr3548sa99U+dUGE4TnwLeJkGmWUx4vE0SMFoKOWo4xoz0anPlq6ZgqTI2HQmoyqKGCdueumYsUNrd8aRSm2p1FV7DaZMqBAmejwXkhlBcoX8g16a/cWo118HbWfZ/T2zybVN1Kpdrkq0HohLQVXAtABMj8kpX7KgUD/Py7lw/Tbv6suvfe6sM3/32KR7Jj059tob5h2lFUz8cdyJfC9DpaBFDaACmyWj8RrJbVxzyZXnJXa2PWcTVbel5CmuEDlaFDTLMeIf9S/Cn198OLB5q52l/vc8q6TEk4yaLwSn9jMJOSmXMkckduoRJRAUDQgK5NdbytF/ve+lA/7G2v9a4a84AU6AE9g/AXbm2VOhTjn27imQrNnWlYn63wK6YMahn4XVmnnEqWYDn0N1NQy2icEAJTctFx/70CtfjNnTvT0su4Xnf765v+vS0ZSkHE0li8OF2raOmNpq/Ovm8IZ6OC5FcqebhqfporlCsre8csEPJi7ZUwZj58F135Un2fk9AhsAnEpquiDRABgWSETJHY5Dg8/G4f4/MIkyhIqiaFNvm6p7KwrsL5M7659zwVmNIjZXUGKnBfAAKGI5nyBOktxCS+k3/pE5X+13enCnrctPubgupNgLJItsAEtw2TwZIJ3tFV0wsceySILskMgwW+pTYsojrna08X9CwcNioj7gOpvmnm6RnAKLaAhEGwgkHGqm1gWwu7KXARlmBfz+evyBhUM/WLL+jBTQQdQz1ytO8uNxh4TK9yYK/XpnnHlYhSJsXwSouoaSOAV2FYBY8g+7ChhM4EmBHsOrLeXgPR0jfn2+cgLdgAAPsR0I7EX0tEPLvImOIcAGm7Zo+LBx0WonsXquSOrXRnTZydTXgywFIWmAZNHQIa7c78xrH3o1nw2a3/LgzfVsv5A/NGM6/T3HWIdIw/zJUaWmLXzcl82HFlFpwaJNozwUYFZy6QAAEABJREFUPTNt0jzPsSudTN27VKj95Mrzcv8rUPZkwx/sC/PDtUy0VApIBEVWmHQRwHSFqOGqJ9hEOdZDQkRWJWCzfit7FQQ3xmIl9k5bN1zaw3Sc1AbB81IBXaGSJAN1MdiOErCRfsi8Jav6lVIq7Cy/r+errkJWvLb2K1lE63RVcZAuADUJgMw+6giB58kAOCok7XAekXof5Ir9j240o8elbH1yKgX5shjFbAoKwEpBVHfrdbnu4x+UTN44bRpy/XZPnfm6+ukXtZMcnH+E7SBC3MSHwwYHv7jh0vGGv39v68RfF5nU3rJCIPENAvI8EUtAHQyeQ1kyKgQWkXtUVDVOenrl68rebPDt3YkA6k7B8ljbkQA7E7Zja7ypjidA28aFkinI+Mt1F34g2/GXqZ2q0CJBaqTTbEALs+kVJRAIFJWkXeG0mbct/ta3dG689l8FHtInBJSIFJLho6ieXBKLTdsxwLaNp9+16gux+/74aL/GBC6RNPkwSXIsphTezYmILzzwx0v3mcHYaS0gOWnTMMsJIZQ9wDRtsD0XJzPpQH19Y9B1Xey6dqKhrmq1FHLrd9b75plKRKrImMntlpEkrpkBScCgICRpmnIQcaUTpKUQ+qbsPp/8WAJRWaXY020nhakZB8AOgE+UCSnKprqwL8yCRciBoGC6iixruYrriqIoKEzrWKARTAOCmKZGzSvjxwVfvuWqITtEKLONt25xD1L1PqdYKa3INeFT0a17QZpSs8d7nXZ1tAQh7/IrLlinSe4XAUk0XMMDDAIAEsByHSAe6JG8HmPUdNG3jg/oiAV1RKP7aLNb7mqjE1W3ZMmD3pUAFz270uCvW0TgsulQNain+J7o1C7BNOWIsghmmrLBLYAMW8gR5PzTt9fIg3dmLfyvckM4bzTF+qGJ+obqeHXVyqn9+3/nb0HNnk2VOXNo9K1FtMcPL31+0Jijbhrywqe0X+lHyYKn3q4MtHRKZO5KCJh2cAoIedMSyWTIMuvLPbv6vaOOPnb9tG8yHPsDk0auI0ioUZIky6MEKEYgKxqk0mxeyLJAENhISt1MSIXtUAjmrvYQQpTamdo+vQrWESdjRYIaEMsAzzIRsVAOwrnHXf7zf4xiooMZ2bXmd1/f/ioELTs4FQvaeAxU1QMiEzwpkAWAAEvyACHA9BSbUjKAMGsIUxBFDLZng8L6K8TyLJKTSKlmw5wQqntizHS8ZWcrJ14yKyrqBSd6oE5wDNqgY3h7ypE9v/Lv2dlZZl/PxT3BSDRu2ULMdEJTZEosArIEYNoOWKaFJCmcW1lr9qSU4n3ZafN9tM1b4A1wApxABxHo2JNLBwXNm20bAogN3mMPiazF7rb5otdYRZwUuI4DWJAgYwvIxbkTlqyqO/3p3yzv+9BDVLrs//45IG2qp7AkSC/wzLVshF8PIwtJLEZxrHRF8PYnqgZN/dFLU395z9OXXHPXO7/93Q1zbly2teDWBnHS7Zde+/bNV96w4PfXXPfpz6667eETr7nryz6xOXPYCH9gsbEBFr3w2uIBWO37vYYU9KMUQBDsldGgs6as9yy7qdbkpE1FJJgeJa7tURBEGYg/diMB9EAAXOqBaSUSikQakuUhtLtdNWqa8ZrNWzSRJKmVprLgAnE9QCgiqdrgYRYMPeXgY58r3KXed14+9NAi6e67Xjo0HD5oupER+yiKCsg2SFB2N7ip7WuxVV8roVqbkhQN5QpAUQYorQOP1EM4JFJMDUdy6rdHcOI9NbPlqYOHRZbGpn2ddXtgTnUwnhCOSDroJNO2QprsfUXM8i8f/e3h6e84spcNW2Cum6O4GxTB3k6sDBGY+jIyHmh6EEI5RWDZYo/Fy7aOv/b2NU36Qcu9NMM3cwKcACewVwJc9OwVDd/RHALTBh2cGNKHvAdexcehgBfPzZVZFsEDhwhAxGhOMhM55vMVyeGr0yCG8kb3c239sHhdMgWe9f75Z/9w7UgY6bF28dv/3tj7lTkbSiqt3BtRZNh1SZp3WQYV/NBGOScRufhEMTjyTMMb9FNRH/NbMTzhN8++uurkJS97Tb7hl7Wx4zEXQHh/3vpRVM0dZzkQ1HWtwfPi7/UMko2lM2aQHYWa8J8Q9VwKKOk4tkOB7hB6LHsBlFCw/ekb4oKuiY3YSVac8tB4b3eTV516bFwSaxaKJL3GSacdTVIAYxGSaRdsHIkYXv4Jcbt4zJX3rVN2r7vz/b8/i/f0oM8pBglNAiSp1GHZHLOmhhpbHugRargFmWue1oXKjzxj0yZiVtYJNF4fDdA67NRXO5nyzWBvnRMSKh91E8v/+sdfnPHe7PtO+q/om/fhxmiDrR1pEhhJUKYMw/aXPXv9SiZ0yc729/fsC6hxY4avwjT9JaYZWxQoCKoABgOfTLEZRRSKFBUddDBAXmh/tvh+ToAT4ASaQ4CLnuZQa+06qBUNdrAp/1tOVz936vKeOfZ/RGhc0Rjf5ro0BbKmg+PpgiD2HSSiAdPWbTXGJK3wRMfARaokr5AlYa5zqV71+MdvimsTa45M0IIr417+Ja6ScxjVNNcV7PkWrfu3A9VPC0LyVTOTWK2pQSYntHwb5R7miQMvXbVZPX/iD98YOmcObXLG587L3u8Lcv/v1SbMvnJA9TJWctHIAfkfvDerJM4GdNpUnEae5gmI2lgSqCCJTLCwTsUSSHoAbI+AJAtUU3CdZdTUxxAiu9u95po+xo9LJi6V3NS8gnC00TEIdT0BRFWDpOWhQEG/EXVOaMbs17cdFNstPkopGnvmG/3WbtdKTDH6fVcQcpHogSimUgpUf9yv2H7hpz8YU6pJK+5XvRW35Gl1t4h2xe2K3Xi7V19xu+bFbw/i2psFsu5W6i195N7flyy47DzUsDP++2avU75cU36QHC443BOQKCuJeZqy8f0L5/ymevc49vd+bCGu8szKFbl5YtJ24wA+CoQBizrLagXleAqPnP3R8v4H0ofAF06AE+AEmkiAi54mgmrTYrRNrbe78RKEvOE9Ap9KXuXHmpppVFUKDpuqsR0JSUJeLqH5J6/dnvp1IqOc7ngIm+nMwjNOP3XNimvKlGRV6Mz1W1PXURQ41zCsiGumPk03bvtLVIv/aVg/dNPwQfimAX3NP2netj9KVvnDomCtoCAiIuSMTlsFv9hWmf+z8//wrxGllAr7C/zC2Bx15UbrpPqkdJykBcOi7FYFde+dYNDesL+6u+8vWFGIHYdIgCl2XQtMxwUkSuABAqCUbQbXMhtrcvKIsXvdne/1g3tVKl7jvFRtxRaWBaFIEMHyAExCIekQWQgUf7/OyPnRg797YeR9s6niix3/uWjSIwdXJMOXpSD3Z44QGmwTgl3PIhJNb1Sg4cVRULE9NhNlqj766aaqeed+cERezePHF4f/2qfH+nv69Ar+dcBw8b6ZU997rPLTs+Zs+OjibUy4/jfDA2zZtNrug+Wckw0iHaKqah1Q44Mf/uqqTXsSb6z4Ph833DDSKc4XNsYbyur848IjztflkQwe1QQq5gzZXm2PWbi2gU9xfU2G/88JcALNILC3Klz07I0M394iAn/8+5QGCcoWaHJyjWPXs6kMDJhpAiMFYiYjDErb2jH1aTLMoaSsqF+v5ZADboNTd1SDg39ieHSiQDMNQah/XstsvnXG+J7/Pn3EiYvfefDobe/+7fjyOX//3ppTRxW8e+hQ61FsbXie0MQGLMlQb6CeoPQ/Q9CHn77u4dp93v/iB7d5m9IblH5TLTfUkxBqu25yDbGrPt91Wscv15S1JlCNRRFLCDGRI4pACdlRjTgOiLIMCFGbWKlqyWFzTjv2fPe/2DTkDusVXh1U04uAJNOAHHABAxU1MG0bEVnJJ1L+dBIYcUHsxneOiox9YfCNt3x8hC2Pv8SW+/zQAL2fZXsICRiYB/XYNT4Au3bBrFklHuyy+O9nzRplr5xVwtZR9uKHJzixWOxrh3cp57/0byJ//8NlIwgOjDcsUyQu+kJ2xa98X/39B7oiBmJQ/2C5rlm1AjYpeBnAGAOiTPQQCVmeEMVy7vD7Hn6qyX9+40B94OU5AU6g+xLA3Td0HnlbEhgP4E6bNuhzK7N1dlAnlY6Vpq7rgv8lJjYqy0mDREw2C2VTtEgMBtbOXbRt9OaK+AUuVSYQSsvBqXl68rhe/7jxwnM+/GtsbGMs5s+D/M/jh9lA/eLDE9ePGRX9N3jlL1lGY42shXDSFXrZYv6Zf33ynRNij29S/1fj269iMSpuq3LGG15wjKxFZTbwxkWa/kJDFXv95eVvW/j2u5AcwhRRlSAisBGc7cQAlAkgQQI20LPXriUgp3LGmdO/9c0tVhD8jI3/7K8//fNRW/oU09meU/eVKmNXwgIAEkDUApA2XDHtyAMzbsF5tjjiBk8b/xdbHB5LC8VnNxhiH5eqgqzrICPHDKv2YuRsf/XPPxlbBi1YZn/2RZ4e7TcxZTgDZFGsDcn4rVH9+69vgUlQA7BNBHMDdTOOoohAqAeewQSey+JUI6onqgMEpbioKdm6lvjB63ZHAjzm7k6AnZm7OwIef1sQQAjRiw6fXBVE6Xcy8colmgi27B9tTLtYjgkZ2wGs6CmsRlaVV6Xxps2N5zo4fJxho4xnp16YNL73v/7+h0Grdp9q2dVX1gaZ/dD4TSMGe7OoW7PQsROuhdNSBsSRwchhP3r26TWjKfWVx661vn5t96gtsAV8JJuG6mkYlksdp0z00st+euW5jV+XOLD/3bQrUuqxKRl/Ws1PmiBAvgnK9A5xgbi2g8CrPXl8j2/mc/ydX68sDlbq69clo5Cdk5tYkB+CdwXHqpYps5U2wU3boMlRULQ8UdQLijNu3iRb6HF6mmhTsJZTICpRzGa0QPI8F9m1X9qpr/5zzkWHLJs5c8J32vu6pf3/X0qp8NlXWwelHTRREpWQYzQsNRs3zJv14KjU/mvvo0Rgc71txzeripixjCRoigSCIoPnUjA9KqVdoa+S07d/cD1LWO3DDN/FCXACnMCBEvCHoQOtw8tzAk0iMI1N18y85PtrFWh8T6Lp2kymnhJkg6hJILFBzqEClfS8fBDzTjEc9WTLRhFdlxcg2vDqcSMP2cDEgLe/hlgZ0qNvYlVQMT6QBHe7JCEqKJpsODlHGVbPi8/99dq83W08tGiR9OoHc8enHe8IRddUz81kggpdZKerl/z6+CJj9/JNeU9UIiIKYQAi+799g4H8txrxp7oQdQTqpMaP32XHf0t8+8VrD0+rVZWal0RS/bbiNtRFFURCkgKeZUMmk4RUxmIiQRewrMhIwdijNhDLgaAkE82zl0lm9aOqtPXNu3/Su+Hblg/s3bMXPRGykD5NVqMHO4bZEBS8Dw47ONCiLI/vwaxYiZ0blpfJiNSEg0Fq1NSCZ1PQgjKAKCFRj/aoTsDwa3/5rO6Xb4+Vt9FNCey4MummsXfTsHE3jZuH3U4EbjgvN9krar2jCslPdRNBNpAAABAASURBVJ04LA0BGccAh2JwPak4kYKLKApeYaSgt2e4S1KNW/81uE+/5SzD4zXVRX8QDWDzY9eoX55Jxs1kygEX6ZIn50+dt6By4tVXz9N2tbXli9zcyjrpKCwW9K9rrEOhiNBIzdqFE4fk+b8s/D+1smul/bymEhVZukZjgofNR31tArMN/gdMACbEEE27tpVkZthW9v9+Hkf0Dq3IkbY+EsY1pQG3sUwjtitRC6IRJqe8WtBUl+mrBAiYrZAEHSyLxutWy2bNvweHyNuXHPWzCiYIm9TW3lzZUhsYgeT846trkhHJI4u8VPUnT91xfGZv5Q9kuyqRVYi4W4hjeEo4BJiBMhI2OEwTUlEJSlrOsLgZ6HEgNnlZTuCACbToE3LArfEKWUCAnWra1gsupNuWb7Zb9wfen1921taQbrwjiXYdETwgIjvs2CyQbQFGWO5VUV7dw7NxFfLc2UBqF7z28IQDHlhPnjxuoy6mlkRDmv9Va0iZJiAp3IeKRWe88Xnl0J1fgaaUokceebVIlHqPch0tEAzp1DRrKox0xbZx55+6W5an6XSpTUUA7IsrFjJigQGb3qLA2gPEdAqlbtyxWZoGoEmn2YcfnuAcfIj2hWyveCIAm//DklirNJyKO2aDpwcQCJAECaWoIhi2AskaBeoX9st3n86TKl+76Iyp22Mx9LXyguYtM2aUykgtnsamG4dhgZRL1PkkJ0DXIzZt2TyL366lBNS4ayXLZP9uZtdhrJi7AgLKniyPKEjS+1Mk9vl2Lf6OE+AEOIGWEWCjT8sM7K92k87w+zPC93dqAldNR1ZRvrggEMLVoioCoQhcF4OEZPA8iw2jLsti0FXYS358/Q8vOODffgG2nHZD/xR1q5fZRs1WYCkjlbWTNCyVCtGpJiqcdt9/3o+wYrB4MZtAkfP6AMnvCyQsUkpcEWVWhSSz4oap0OTskm9r11XEIkYACrBMBQvov7soIcCmvYhnuY0istP/3dGEF7PumWL85eoZSw8ekfqnRFc/AHR7aVgT56sI1qXjZZt0xf4KrOQ7Iml4MqpWPuAk5pRecefxG2bORE4TzO+ziFc8rNCjgaNd5Kqqjr4SvPiCn5x4QWKflQ5gZ3rzypSInW2ebadVhWFj3IDhFzUVKBZwxnF7ykqk36WXPiQdgFlelBPgBDiBfRJoc9Gz59bZ8LDnHZ1iK3fywAlIkhK3iWFKqgxYUtn4hoF6GGzTg1AoQgSQq92UW3HppcDmbeCAl6nMInW2r1GxuRp5TsayLJZRknGaCL08Ke/IjxdX9ItRiisAJBsXDjJModCxKchYsF3HWH3C9PG1LcliONjBFBEBM5WP2LojACbugCWAEIgEe25SlETjQNtg03z2fx46fu2zj/7g2Rxx2600ueRmzV1/1/De9r2K+eXdEW/dX/Llsr+efvbIN9Z+/PPNMye0XPDcd986pbLOGI9k/RDWSUnRblyCre0bW0NM7eDC/os9cJkto1SZpkHKMNLANCMITPy4yQRgxk3XgrkpgwxYaxcGWHH+4AQ4AU6gVQjgVrFywEZ2jgoHXJFX6IQEYrE54oqybZOxEihKxuOAXBdkIoDgsqyPKbBMSEB2hEA/VwsUzwLAzQnRFxP/eOD32zUrszAsKtWOh6hFBbAEQc1geaQX6D0CngD5/OsWFFpi77Eg62FRoMwHqJJte+OAYjcJLVhE7Po/CIiZSRAoBowEltES2GAug21QGmAjvOSyCb1mtMFiI0cMR8l175+3sWLuKW/dM/OoR3LrXn9gUoH59LYPzvps7esl2++8oDjtl2uG+e9UWZZwiuOecErStnNF01kjpuo+u/sPV9R/p2ALNswYCZ5rbdxmmXU1RCAe078sz0OZdAWQ/T/kYdIQm+IaBBCNtqAZXpUT4ATajkCntIw7pdfc6U5FYF613cPD2oxEJt0zEgkQjc3PUH+IoxSikTyob8hgSZRGep5y2M1nPNH8v7u0EVIKGIuQZ6wIBDXbsS0wHBc5WOtho9CY2577vABLvYamDHkspUi1LTbb5Nor8wsjG9IbRxsthaqomDiWDcRl0XlspkwAIOxJ0wVCodEcNCLfaWkbTNhQlv3x5s6NubNmlXj++5ba3LX+Q6+V659/teHQ6njyewRoWqDm530KQqumTgVr13LNeo2+VYsERHe7rgvbBAls4rlM8FCQsAQyiIBYDk4UAsVEVXK+VYu/4QQ4AU6gBQRwC+ryqpzAfgncN3udsn5j+lDiBcaoSlgIRhUTKS4BiYCHCdQnGyEQ0sF0rBxJ0cYYZqBov0b3UsAXA+MnHlxBIb45k66xBRWDJCkASFIp0QcaKXKYkXZHB0M5BZZrgR5QnGSqem3vnjmVsVjLbvxNppPEcTN2KBIESRGBsH+CCEz1NIAoNVBRbjCvvPRMl23J6senyzbnZEw0Sdci+VY6scW1yucffdzEulYRVyyRszN4395xR06qde10FQJqg8AUIlsFLIFHMNgs20OQlFtTn8mLUcrPUzvBNfn52wqzydVaoyC3wQlkMQF+MsnizmkN1zry1Od/Y+q10k0jMlbwVEqDPYqKij1AhE0DZRBIHngCAS0YgJSRBodSSQnkTLS90Oj77lvHlErzoh83YWhGVc0tLklYGHmABQlSCVuS9ZyDCosHny1K0VPYgJqPBAwetRpFyV6j2qRZP0i4q4dqrm4Rz2owMkmPsAwTRhRsMwGi6gH14iahqdq0B86udbLt9aJFVPr8s5WDBDE0RhZVVaLuZ+PG9/3i1+cXHfC36ZoS2wknj2UZHrtREpCDMGaHBgBFGAgILPUDYLkQ2Vpe06Pu/vX8ZuamAP1WGfqtd/wNJ8AJfE0Af/3E/++qBDrq1EcpRVff+4/eK7faP8By76mhcJ6uyUDMlK14DmGTW+xSXvCowQSCrAUBiyokM7Rfwo2edPOsjweVlpYKzemTOm+5bRjbKkIhoY5QhxKCQFIi2HP0gekkPklSopM8JMmEJXYsJ5EQxHRDOSx2mtPWrnU2LvgKJES2SOAmJeRRcEzQJQFE1/TASddYqcYqkqj1dq2TTa/9/rrqjvv7BiN9jnOJNMIxTVOTvbW5Ksv7IKbgWu7sdywYtUBUBkjErgP+9JbjPxGgmB0oSAbTFYIU9IFlFVuC36nc5htQm7fAG+AEOIH2J8BFT/sz7xYtPrwYxHgmcjAVeh8NUl6PnGgBTiZM1TMMImNUi4m5VhTdRlEWwPEQuB67wke6KGmFhyGlcPjKhiOale254/zRmcI8fbVlxss9x6L+PTWKGoBkioggBPQ0a14QNCCUgih49bpGty5+eGaLRc+mBb+oJnb1G9ir/VRw6uM9QrKr0ZSbo9q1Eql9NySan/zktIJktnb+jhvI1bxe9Ul6qOMJeapIvrDN6lceuGF6VZv5HAYjna5f79qZelGghMoSy/KwY4FQJnwkYGkyTQvl5OdEezfrWGiZ3x11udAyr3ltToAT2DcBvO/dfC8n0DwCt//h8eIM6X88lXseRMWgbNs2JOprCDUzNYKVel2DzBMCySx1bQcokxyCEASP6mB4Sp+EJR+2YltNkZ99ONDW/XtFphw+No6pk5CVrwfRVNwAQQqA7UlsxWCaJoiyxKZPTKKILOl0oI3sqTzLhpxdcvQ6bG58XLbLXxaMrYvCuH4xJFf/q2cw/p+/3f3LLXuqli3btrxTpSYMbaIcKhgpyaJNSWL+qAHh7T7PNvOxDOxIQKwQwKzD4BGR6RyMMRPABDwqMOGjyjZV+q3bWl3cZj5ww5wAJ9CtCHDR0626u32Cvbt0m5ahvad6cs8jEpYQBjZdUVdbCdSsT1CrcoGb2vhvFTW+INr182TkmUARUBfAMgFsLGlYz5/43gcrRz4xF5p1hS+Cm/Zsu0EARDEbREFWAdiI6lgusHwCKIEwgICBNUpcK0Fai8pj1w5PnnfykHclsuxejXz1f5Ba+H89w2X/vP53535+ygSUaa122sLOC4/PKfBw5JBk0slFyN2Qjm+aO77nyaxH2qK1r236N56PHjWgIRJWGi0z4bkmE8CYgiBLQAWBTW8RkJVA3hdfrIg2RwB/3Qr/nxPgBDiB/xFgZ/7/vcmiVwfmCjqw4rx02xHwB6e7/75wtI16zbBIcLjLZEcmkwArk3TBqftch42lpx096LO+A7zNiluzWPbS5aoggn8gIkEBJOoCkYIjsFp85NP//KBZ2R4znbQxodsFJLrE9ViwFDyXqSpf6CAMDps+IY7L2sSm6CGWZ2JFWulxf2xSouyzy5bf/YcfvPvAny58Z9Grl64tmYKMVjLfJmZKS6mQckPjbC8wWlV117Ub5wekuuWxGCJt0qBv9JvP7KTJBxvpZG1SkQWCBNZPngeU7adsXpJQxDJzQkBVgsFZs2b5hwjbwx+cACfACTSfQNc4kfhnyX0w8Afifezmu1qRwEU3bi7KeHknCUrR4cmMpwJGYGTqiS5kVhBz62MnTev/9rO39mtY/PAEp1+u+aXi1i8QwcxYqQwIIoJM2kAuUXKxWnTkF2srR81aCdKBupcfwI4IUMWEDVM6/rjNVsQOkm8GWkr9gdVjQ6qXIk6qVUWP7ytCiEyfjix/9V/727J5fXXpx4UgRI5HgjrQttIVMkp/dM/Vv61rU59Zd+ywL4GLBMcA1uuwQ2Pt3MH2MoFqOUQ1Xaw3NAzsGucqFhZ/cAJNJ8BLtjaBbnEiYQPPLmfS1kbI7e0kcGVsQfituctPIGLh6dWNRjQcjQA4aTcnSFbYqfUPlhw/8fVHY1P++8u+p47rs5UJoTckUr06FKSegD0ArIDlsLkoMTo0EBk09bcXPpi7035Tny1Fd1mmIK4qCtkxkPqCR0AAbOoEWB4BMdEDxPPYc4McDNpNtdsVy80oLRUWf7V9nE3kIzyP4oBCl4PTsOqkk6DVxeCe+EnEpJS4LusL6ncT+6yCv/r9BBSDJCoKRUipyNEQ8IUT4AQ4gRYS6Baip4WMDqg6pbRbnpxnr6PKM2/MO9qVii52cXBEIBTGmVQdCcpmmRvf+Nzp3xv10oOxUaldYcZio+zpxwz/iNpb5yhiMmOZjSCrGgBRoTFBohYNTbFxj4NjMTb67VpxP68tJU5CumaambSDKAFAFHYsiHUNyyZQJnoQeA5Cbo2VrDR27Oum/43afmhIlHPHeiD1kUWh0khVfjp+wkD/BmYGru2hsCkt1o5jAyH0W6190+WSpMmUyhqkdX6u2gUQf8kJcALNI8BPJM3jttdaCO0cYfdapMvt8IXe4w8vHQHawT90xcKxJsEyJSYERCuF7IpPkLPl3ZNuHvvfDM+uAE778eDqkFLzuW2VbVck2yMOAVnKgUCwWKRi7ggi9Tpx7ua54V3r7O91w3sbiWknTVnELuzsDjZVAv5AihDgHdke26WeHSeBYMv/vAJ03sXSQ8VUjo42bUty3dRSXbAWTj15ary9ItqR4iGCRAl5AAAQAElEQVTUohQ8PxEnABOmOxtnfea6niSCqAUETdi5uSOed/GqI5rnbXICnEArEeCip5VAdmczJ858sfiDz6pmEKX/8TaEg5IaAiMZd3XRWKWjmtd+M/OsNSUIeXtiVDIK2adOH/WVrqWWBgOC6ZoW2IYHloHB8fQoaIUnrN7QODQW8xXLnix8d9us0hkEU8Mk1LGw/+0tJnTAT8D5KxtUd4gecFxEjKSRrm6XaZzvetkWWw7Mpv+L2XM/XjzcpsJIRddsRJ3PJh89et3MCajdmGgWcZDnJgghNv16gguQ30+suxHFCHmirGmBXCQSlgI8sPhaszRtTWPcFifACXQYAS56Ogx912j4/F+/HVi0Eo51hL4zPKk4P2NpyHFFKMgNJlyz8j3JK59/7U/2/aN840YUbvXs2ndSqdr1qqISSRTBshAQCGIqBobaKHrSwrqP85pMjGXbDjlkZJwSp0Fkl+iYCR3wB9IdBhCw3YCIm/GIWV9QMLLb3tPzxda1RQahUx2K+hDP2eqQ5Fd9xo5M7MDUTv8Zimm6lFaBCxkgrG92qgvWXwgJIAiiKAlyYcqyOuBXmdsJAm+GE+AE2o0AbreWeEMdRmCvDaO97mnSDv9vNW2vCx2CtIE/IGrRoJRBkaAq4NqNjmBXL87XjLmP3HhZxf6MXXxqfqpPIf04LGY+VQXb9H8ukLK8kG1jSFqCBFrR8ctXx0fHHt+k7s/Wzv2ZdPV2RbS2CJgQhBCwOS0ABOyJsJUNs4TWY8euiZXOYC1Bt1v8r6k/NevVIfEMTAQQZEzMz/Mke2NsGnLbE4ZRn+8AwfVM8GT8268om9La2T4iGDwXsOmgUFVZQtm5nT9zApwAJ9BcAlz0NJdcV6hHmx+Efx/PDY++32fZhtSpVCk4PO0IGGsSyGIagkrjJskre23CCGn5tCYMooilXmZeO2PLsGL6qUaqy0QvQUMBAJsAZFymc7ReIxNe8XELFlYW++02xWvmSq0Vr1yDwGbTXCyZ41qA/Ft8iAGYuMS1nWpRonUzAFpAoSmeZGeZlTUrNQMPHy4qxf2sZCouWw1Lhw+QK9vb2x42eNSlKTaRZbEjiL1B4LF+93uFsGebiR6H6uq/X/1YbG/feHucACfQpQjsCKblogftsMP/62YEHpwLgc9W1B+qBPuflEiSHFHEQOw4GKntGV2oey8crJ391B3H1zYVi38fSVEgs0RHiWWKYJjJZAp0NqEhyDqwlyEk5By9cOnWg+fPB6aC9m91zuNTrWggs0ii6SR2bdBkNmbaafDMegjrlAQlKMdGshohRPZvreuVeP61j/IdmjPGNGg0pCnrcoKw/PRbvt+uU1s+1ZwcIEyBGq6VdhzHBiZqgbKzkp/wYX3DimBEQVJNqsrsDX9wApwAJ9AiAuz00qL64F+RtdACr94KBNhg0W7yk7WF//63VwfKUp+TPRpkzxomdgOEA5YZVZ15rlH56v2/+PEWNmgdkKDIKMYmy6x6R1OcDaLkeIbpACUeEJdiJAhDBC165KWxB/NZ+/uNlbXNhsnK5U5D+boiTXJQOg06oVAQFKhk11cJVs3n//eHXzZZlLVCF2WNCcYPq8Hi/h5FB0ui4HlWapEmofUlaM83m7el4/6foggo1BJFx1EVApJAALHcG/MRmBoC/9YeAqCKFMts2377vS195ba7KAEeVqcj0JJzQctFT6fD1TUd9gf59oiMHWw4MumOQbV10gWekHusaQlBz3ZAw45LkttXkMS6x4rz0adNmdba3d83759uFYSt2XZ62/uKZDUAtQFTCuyBREHLxUruMSm7eMrT74C+e909vX/43ku2BaHmdbN23WqdJFIhMW3LXlVDpn7lhyS9be5lMyC9p3pdfduUknuilicd7gKMdO1kuSw4i7fWbOowAeh6aWoZCZcSixJqAnsGP9MjiiIIggAIkMCOAqmr9wuPjxPgBJpGACH/0qhpZXcvxUXP7kT4+30SOOK0VwOKdtCZSOt7Kii5hRRLoMgilZFdK3l17xw8lCyJlc5o9g/+TR1U0BDS4kuB1G1RJeICdUBAIsQTNvJodEgKCk7+/S1PDNmnkzt3VoM5frjygWKt/XeAlL3uxVfMpZnVL6ho8yvjh8NW1IIPzs4mOuOzqg8YkDTEyYCEECbO1saGLVXfO30K6YhYKKWoR698UZQIOxdZgDBzA7FuZxkfyl5bjo0s1xEN05ZnzQJWpt285A11EQL+MdZFQuFhtAIBfhJpBYjdxUQsRnG5DQPEYJ9jM16gb8JwsOd5IAuu58SrP5s0us+sv5w/Y0MJav40yd13Tzbd1KpPRK/hU9dpiIsim5NigAUhAgTlBkHpNc5FBeNipStktnmfDz/bdM0lJ35xxITAo5isvDUilt1VEKi488qfHP3Ou6WXtvv9K/t0tp12+n1oOKEcNZTfVxRFC1NzRTDkrnx45gSnnVz4VjOICc9RBw00A7rkiAIAwh740gYhBJ7rgqIooGoKVXXNnTEDCPCFEzhAAogdYwdYhRfvwgS46OnCndvaoa2D5T3jrnpmBpRxWjhHoQIGQXRAla3yoJiY3SfPXeMLjZa065+grr/w7HKV1H2sC8Zq6qZdjxJwXAVsEkEmRAdaKG/avHfKejWlHd+fWU98v/LH0y/+8o+3fu+jpe9ds+53MyfE/XaaUv87ZTr5hq2ZTwOGow9Ppp0iz3MaME2u+2nJGY0dGZYuSWDbNjiOBYRpHl/1YH9+C2OwLAts08MupfhGYDNdwBdOgBPgBJpPgIue5rPrVjVjz9SF53664WRJz/+RqKo5FiGg6TIEgmDZRtn7Y0aE3ng4NiHTGlBmzuyZ+dlPjpsnktp3JGw0iBhRWVbAdQQwbUlRw32PWrwmefiB/G5PLIbIRdMGmN1V7OzsF6T3K7I8fZIejEQE0VuF3cTyCX2KrJ37O+KZeAhhJCBJ0nZMZfq/00QIBf8uZlGQQJQwm+DsCM94m5wAJ9DVCHDR0zo92qWt3PFUZeCRx9+eYuPCcwU51C8YDCJVlcFz0sQ2q9dSr+qNN/85dfuBQtjXXPvIkF7bu8D5iDqNX6qyBP6PFTpsAkYQdWRYYi+k9TppxVp3ILPBj+Emgi8tLRUWLd/QR5QjI4jrmsjNLOnXN3/j1Km+zGiikTYoVlERB12Psj4WgM2WshZEEAQEvlesf4FPajEk/MEJcAKtQoAPGK2CsesamUOp+FDpf0YLgZ7nYTX3ECY6RE1UoaGmEiIBoV6Emvfzcox50Ix5c7SPOiUlyJ48Pm+ZKqTfFXEmZZlpENnRaqUsoDSAHSg64v1P1p5wyTXzo12XfutGtjIxOeI4ykGJlNlbkVGSWsllPz3x1Np99UPrerBna6uWr0WNDWlEiAAI+7dqYaCElUVM+Pg3+ABQQAJlW/iDE+AEWkzA/1y12MheDGT/ZjaMZL+T3MOOI/DSvSt7GrTHyZ4cmqaEIqFIMAfidY1QmBMyk/WbFite5exfnvCjNvm6c9HvDo736yG8Sc3qdZGgR4FYENR1cCyMXAj3kEODj39j4dZB/p9U6DhCnaNlljFBK5ZtKhZEdXw4oIeRZ9RamartK1eC29ERZAjBoqhjQdKZvBFYhgcDcZhXTPggSgAT8MD157vYNv7gBDiBFhKgLazfuatz0dO5+69Nvb/0oUXS23O/OiqUO/AkJIWL8nKLqKqq1Eg2UM9sKFfE+HvYrvhy5sy2+avcMYTIoGKyTobKD2XU2KhLDrimBZ4rAkVBMe2FRyN10OGPzno70qYguoDxuXNBWLutrrfl0hGJRA210zWLTz758A2xGGLSouMC9MWYKASQiwRsOx4Q3xuMWOIQQEAIEHMNYUIQ9sgNAN37bM1YdNYH97vjCfiftY73ouM94KKn4/sgKz3wBc8Xc9Yd6uDIWSkbhgRC+ViWBZSor0ea4qUdu/rjiJSZ+/s7f1PXlgHMumeKEVGqX8Re1TLiNpq6IgOiImQyFFmOUuShvBOXbM2MLKWUpQja0pPObXttDQRsEhjheG6f3KiWFkh8iabpNdkQVcZzBF/WEMCIMqGDv+lJyhI8mJ2p2VwXU0PsTTY4y33gBDopAYQQ7ZSu+1c+reg4Fz2tCLOrmGLjDKJ1gQEZXHAWqDlTQtE8rygvWmsmLTuZqKcIrPWKmHqzD8vC+H8zq7lxN/VYPmREeGWubn+ASLrKsy2CEQIsSSAqAcGi6kEmCk/505lP8Xt7YO/L/c8+mS/rOQcHIoEg67/tAV1Ydd+Vg+2912iPPQA33siSORhjQVUELApA2UHhn5mJRwEDZTs9f5OLcMdmpNqHBm+FE+i8BNhHt22cp61rloue1uXZJaxdcuP8nHlLVx1ti4FjlWA0EAqG62QJUmY6QTEQi3jpDyiuW3xEzxnJlgTc1GP5slNPSBjpbR9HQ+oKQMR0XQrEcVi2JwOeIBfIwfzJbianXyzG3GuJQ120rp8FI1TpidXQINPICKlE1dIR/YvXoyy48hs5EpDjeaLjuthxLQDX12EUfNdEyT89sddAXESo10W7h4fFCXQJArSTROGfVTqJq9zN3Qm0hbKeM4eKX63cdogUKTrdRVI/QQxWFBZGqupqE5Jp1ku2XbtdpPXvTh6kbI/F2ubqe/c4/R8YvPCHJ69ETu0nAmRqJZkSjDFgUYa05cgOCo2rTEqTVsT5N7l2Z+e/j1SBKumFY+IJc0AkGkxgyCyNO+lqf19HrysLAAESBSoQEQTmDVPXgsw2EcTktQcCBYqp5yDRdLNBpDEP+YMT4AQ6MQEuejpx57WFsr7r1deLUE7hCRmPjpFkvUqTo58kGyHdkKjJc2lDQoLqdwb0o8tm3VNitCe6o4cH6rG34XMRN66XJMsjngmAESBZAyIFe4nhvicu+KphYIxne77TLXfFng5YtnqwKKn5jmtUKgFrw5v3T2dple8UbfcNuV+CIItIxSIVQAYASdiR7MFM9ChEAZWKFNumo4iWx/byByfACXR7AqhFBHCLardrZd5YWxM45oK/5TWkpYsdqp+tyHoNBvQEEHdjvK5+iJNOC8jOvKkL8b8VH+u1e5Zg2jTs/vzi6cuJu/0ty6ysCQRklglwAQsqpA0QRCX/aJvkHFcJG/LbmlNns19WJQ51qXIIpVSsi9esEWVvVdNiQE0r1oJSQjFIkqAVEOKFgHgArguAARQRWOIHgYiABgKSdcUl5/vzXi1oiVflBDiBrkGAtigMdnppUX1euYsQiMVKZRToPyljSad4VEbEFOZEJGUdshPDnHR9nk6lLRFBeH3sccM3zSopYaNT+wc+oU+wvncf+dOw5i5CnslGR5YVMD2gngTElvRQoPeRb76zfFBsDmVDZvv7l60tUsADHZf0JIQYIU3eNuGgEU381lbLTi5N4RFPgSZIoT5sDYEgsSqsTfYgAoCLbaDI8ZLJ2oZQSGjXzCJzhD84gewkwL1qEQEuelqEr/NXQzMPAQAAEABJREFUZlf/6J6Xvogua4wckbH181WtoLdnoyUSoGWubQ1GjnUoy/BQkol/aWdqN87oPbnDrrj9e3tGDJfXIloxH3mpevBcQKIMkhIGIIqQSpORFso9YvPslTzb882hedsrNSHThNGAhIhpGhnHSzcqeoTJim8KdPDT518ty7E9sa8s6aro38wjMLVDHXBY1gcJhLrUMkNRrbrRrcm0pquUUtSa9rgtToAT6BwEuOjpHP3UZl7OmgX4rbfW9Gu0lbMFJe9II+muED1SKoOzQQf3IDtj9HRtc4smpt/VoGbTjBlA2syZJhg+44bxDUVR41Nk1azRReJR2wInbYBpsEEMRQqw2mPyq+9/1t//xlITzHX5IqVvvOilDTxQwHIAEK21Uo2bjpww2P+94w6P3f8l7c+XbovarlJEiSi5FhOxiOkxTMAlLMsjeYBlaLSt1DawylOt6TBCfkOtabHDbXEHOAFOoAkEuOhpAqSuXMQqhkKiFZ9KUc5xnosTyEs+H5TgPYk4oiIqAwEwBFRhiaSl55855Wcd/neaShDyCqLW2pCS+QQ5DQ2SRKkSCgISFMg4WDNseXS4cMBEeyEEunK/NTW2wm19PFnJiVIQqSSiKoqdjTMmQ1bcxAy9Qc6YQl9ZzetDiSSCzaYqqS962GlJ8MADlx1+Tr3jpSphy9QOyzA2lTUvxwlwAtlPgJ1dst9J7mHbEChdVB959D/vHG/jvJN1OZfajY3Pzzhp7Ms/PXtsRgRxhG1J/RzXbfRQ+rNTzzhicyyGOjTLs5PCe/88tdpKbXw7rFtLMMnYVqIBsCCCIKtIDAZ7Gkg77po/3tt/Z/nu/OzlCyLFSpCCQDzipo1UXYLxYMqC/d/Bj/XrkroYyB9BxUAxpZLgp3XA/do1LEvgscktRZHKTjlpanm2HHsdjIw3zwlwAi0kgFtYn1fvpARKV1D5n0+99z2q5J/teriwobrso8Ko8OIffhyuW7lxc4GiBkcnTDssalKj6TRsHSm/n86WUBGbmjjz+4et8DJb3ldEq04LqGCaFmQs208WaC4OHyRGR0x4aBGVssXn3f1Au29oo/dpKYApaKJDKBC2KIr2tapoo/YOxOxjTz4XtTypb8pwdIcldSRJBqZ02EpAkiTAyLMS9ZUbQqpUeSB2eVlOgBPgBPZGgIuevZHpwttjlOLHnnptYiMU/Nx28CHETCwR6fbnThs/ebV/n8XihYtH1qVTh8XNlGaR5DrTqN5W0kHf2NpbN5xz9NBGTar7XCHpTSJxPcSmQhDGYDoUkBzt6ZCik//vhhf77K1+R2+n7eSAmTQwAVFASAbP81irNls7/kEpFWwnt7/pqgNFRdcAWA+6BICBwaII4LkgINqoK7A+3piJA184AU6AE2gFAl1I9LTXtXMrUO9AE2ywQYt+9frBDUb4cizmTLHS8Qrq1Pz77NOP+nTmTOTowyFMIH+SK8j9JQ0lLLNq4dSJQzZ3oMt7bNr/Jtd5Z0xeGZTsBa6RzKji1/1PBAWShiBbds6kjJUz6corZyt7NNBNNmqSyj7jgkAIUEHInsTXSgDBpOFBkhruZTmuSBGAKGLwBQ/JpMBKN0JOSKhCXuPGJ27onx33IHWTY4aHyQm0FQH2MW8r0022i79VslO/YZeInch/X3ywVWBrux0HsRjFP7jy9WHJVOgKQvJOtDPuRo0knrmoZPLHl5cUppgv+LG/Lxlmo55HmoSoSMx8EcDG/P4w1b8PBLJtGdNzQC3YdR8VRJR1MvI8wjIZSA6C5cgsS5BTREnOSZXqiJxs87s9/bFFGVOMkEMJS4RJmHo0Kz7zP73gnSiWiw6yqZAPgJHAsjuOZYIoYYjkRSCgC46Vqtw4ZnjxVmDTme3JjLfFCXACbUOAto3ZA7KaFSfAA/K4CxRetIhKB027Z9DIo287fOThV/RlYgO1dVisDbykataQuqQ8UxQjp2JCt6uQ/uuQPqHnLj0hf8c9EyWXzIpWp7zTHFAOxpRWgpN8q2cIfRWLZccNzLszKilBXslpk5cquPFjgaTSMsv22KkMANYgYyBMSOTQOYtWDbv0oey9t2f3mFr7vedkEJszoq5N/B88ZqKHqYrWbqQZ9mrqYDjWCsaqSigK8M1pCCOwM0mIN1QCcpK1Gs58aTtrq5phnlfhBFpEgFfuugS+Odt03QCbExlqTqUm1IlRiu8u3ZZ79V0vTRGjw38Gcp8rJK340MWLQWxC9RYVuW1WRW+b5J+p6DnfB+o4brL8hcHF4utPxKZV+jcGz5lDxbgUHIMD+gmuYLLrbGNpyMvM+8kJM+ItariNK/fCZVUi3T6feA1bJZGAEggCeAgoCGARqQfBhUdtWbU4n1LaVt3axhG2zLysWwQw8qNHHgEZi7LELHYoi+N//XYg7UYPY/0zOGN4AngUCKWgagrIugi6hp2A6mwBWvvVpcfOSDF/+YMT4AQ4gVYhwEXPHjDSPWxrjU3zz3+x6MFH5p0ed3tf2+jkXSBF+062HSlvo7YStYb9vdm4LDan+MMP153jSeEfUgELiXjZc2Gp5tmnY4f/929ozfr883wTRU+pTqaGANjrZUjPlmjDKj+bsje72bD9qquGWD174y8iYVjuuinDMdgYyaZJBFEGOZijW55+3BdfVh10/5sgZ4O/7e2DYLgU2OQWxlgAQAEFy+FZ7AV04BKAPgM8EpqSNiHPY7NtSJaBui6YVgZczwQB2Yl0fPtS2a5ZmV3HXwdC401zAtCmw0S34ctFTzt1dem7NLK5Qp9u02EzaxLRaXFPz2t0IWF70raVI0e6beXGPS9tim6pt081QL/IAuhhmPUfhJXM40c/+qN1O9uMzZkjrt1aNdxTtCMVLewlGuvmBr3quSeM+knjzjLZ/CyryS0WqV+sakItsdMgBVQwMilIWpagBaPDbEs9/JF/vhTJ5hjayjdRDlDPdQjGGGEshUVRLhi4GDrsc393KdWWLm0cZ4FykKjoEhYUJngIC5+AKCMQJUodN14TDaIlV1930Va2gz84AU5gBwG643/+X8sIdNjJr2Vud67as2dT5dc3zDrOQr1+arrhMYYlKoGAlrTNxNwrr7h4ZQy1/j0z/nTO314sy3vpjaVnZVDwSgeRIs+Jz9aF1N+OfOy81bu2GdxQ1CvjaifX1CWHCCJaq0vWa1f88NwtsVjr+9UWPffm/dOtSMB6TyDppXlh1fL8TI+mAQERNSa9fCnc53tbK6yRbfW7PW0RU2vZdHDCc1zCJpAwUKyHHQgVVEc6RvT4U6h33l06riapnikHivqm0gZ4tg2SJIKsa+CybA/1LANoapmZ3L6kYCoYrcWB2+EEOAFOwCfARY9PoQ1XX3zMvOvfo5Nivx/ZcuFIF4myrhLXiW+d3zNkvXDkkOj2tmj+jlmbi557Z/E5SS3/skYCvT2zbnYf3XzgJ8ec8dWugqd03jbtzU82jE2ZypFYVCU7VTmvKJT6asYMcNrCr7ayedTBPTbSTNn7MrhbwHUIOB4grIAnRbGJC4aRyLCj/vKLxwraqv1stZt0VEI8sAmWwaJywJZyo5dc87DQ3v76n4MXFm3pE8c9Syy1+Mhqw5UgoIMoYMBM7NhpEyT/x6OB1lA78fkhhxRt9v/kCPCFE+AEOIFWJMBFTyvC/Lapr98dfsE7BabQ73Ih1OfoBpOGqCCCR8wtBRHh+V9ecsbCCRNQq4qLWIziex5bO/CNt7463xUKfu6A3NdzzQ/CcvyBMy+Zvnz3eyQEuXc05SgTRSkywDasRCZZ+dmZ4/t1+N/Y+ppe0/9/4IaRmYCS+tR1a5aFdJwBYgFxXKCgguVp+YALj7PloglNt9g1SgbMOFEUxfJcyljIskvVkGqA1N7RXf3XzZHnX11+DNJ7H0e1SBQQm8tiPiFEwfWY4JEFlpdzbTtZ/nlUzXxy3Q+Oibe3j7w9ToAT6PoEuOhpwz7271+oM/KPM9y86QkLRbEoAaVQJxDnnXBAeu+CE1AaWnGJPbRI/7Li+XGvffTVVYre82fYUnODDno74qbvu+TysxeVjEL2rs1RSlHps28XugSPdgw3HJDFL4f2jy6eOXOCs2u5zvAaIUQuOHfKek1MvA+oYTMlKY/NmgAWRbAtikNa5CDP1qYece7r3ep3e5hy8Kx0Y1oVBVAEUXIzXgRLOe16U/elDy2Snn3+i0NdachpDoQGuBkTYxBBwBIQAYGsSkCJCaLbsDFPq3/5+2OGr/R/fBL4wglwAp2fQJZFgLPMny7jzn33rVP+/sSrh1ZU0BkUR3KxoIAoSaadjn8hYPOjqvIvU60V7CmXPqQf/+N/jX9z7vpLy9PBGFHyfxiPZ4C48Ve8+NZ/u43rv9xd8Phtn1hyY05Vg3WkTcQRnuOywbH+y2RVedIXQ/7+zrYe3T+aUnDFUurWLFdEy8CIsGyPBwiJ0FCXCgfDvY9Yu6FhQiw2R+xssTXXX9E1o5oELnFskkmlZU3VekoeKWquvQOuhyh6+5nlBzvqwPNtXDjZppIiByJAkjaISAbPtsAFg8rQWEONzXMOG507/7Hbhyd3bQft+oa/znICvLeyvIO6vXtc9LTRIVAuyrplhMaIYnSsgFXsZCyaaqwpyw/LbyTt1W9vfG8muwhvWeNMnOA5K2gw7RSNIfrQH8nRkZcLkf5HNRpka9KuvD2g1tz0/WfPemP+rGvq99QSCfVR0448AotqniLgzTma+Oanz/+knGVN6J7KZ/s2PzvwywtPWxGA2rcEZJfbVpru+Ck+QkFRItggwRFS0cFHLcn0KMz2WFrLv+UvnV+DwdyKqWsokiqYaVe3qKi2lv192WHHJzr/V8sLXO2Qo5M0eIwjKXn+Ntv0QNMD4BgASjhMPZqqV8Tat/IDVf984+4Jm3a32SkPxt2D6Dbvm9xb3YYIDzS7CHDR0wb9EaMUz3rmw16WoU0UpHC+bdgoGNDMaEhf3lBX/XnJORe2eFrL/ybSub9+feh1N739o4Zk7vUZWz8vY9OcRDI+B0HyjpLTRr/wwT9Ktu960/KuofqDj+npY5nemSCwi2/kmatCKL5m1zKd8fXlJSg1sI+2BLnJFeGgRl0rCSJQSKZNIGI44KD8Uz+Yv2ryQ93kV5opG4OY6NlCXccgjoclJVAUUHN7tUff3vr3rdH3FlScYKDiGaDl93SoxJpVgKV2gBAALDDnvIwV1Z2lmlD+n1NOGbuKpeUoK8QfnAAnwAm0CYFuIXr8Ab5N6O3F6MT1IEmi1hPjcG/XBEkQJDCMlJFMNmwQZKWsZwV4e6m6z82xGMWxh8r1S/9vc4+H/u/NIzeV9bjSJgN+bTu5UzMZ0zbjFW+Q5Ka/XXXRya/Hzh1Wuy9jD78Omm33ODxjSYNd16tDJLloRskR+6yzL3vZtO/QATnbwzr+2LOTjWEFgUhtUAJhqGk0UcKRBum5A6b9Z+G7BU31GTW1YBaW25G1czPbVEVMOY4Hio2uJoMAABAASURBVBwuqm60Bs6YUdqm9/X4f2rlgy/qRpNw/zPTVD2EohCAxZrEKsi6DBb7YIhKysW0YbMV3/DWuadNWHD/VUMsyEKG3CVOgBPoOgS6hejZceJvxz6L1gAmhAYIdWWEKXieA6oekNnAO8CThNH3vTm350g26LCBR4jFYqwP6H/HVf83ffz1a3cp8vdfGJujnn/Dor5vrH552otvrbh83mcV9xDU957auHxePE36CaK3OhPf+IDgld1x8TlTP7loGjK/rr/3/199Y+5AKkSOdKmoUEo+B7tmzqUn99hvvb1bzJ4999wwJtEjBLMFklhA7ZRNPRsclwDWQyAqYS3jaJMWr6kd5f9uTFO8pk0plMVldJVWZdLxGklVvETGzcFq7ii3X69oW7lMKcW/uH/O0EXrMuckHW2K5Yia57LD3G+QAOsLF0BMUVFqrFHcsncL5Zp3Jv6sqM7fzVdOgBPgBNqSAG5L493VdmMBkLSzrVFWErVIyNhM+FDXkwIOBI5zxchNdjD/jqq6Xr+ZV190yeNzp50z5Hvzzx5y3Nxzhk3/sORXj3xScs0j7PVZ7/xoxA8++Mm/Vhx95dxlcMPczxvvS9N+95k49/dpTzq90bIGCapb7ZHqx4zU6t+ce9zgvy978ScrrinpY+yP+4zSUqEqmZ5oet4I13HqqJv+UAuk1jJxSPZXt4P2H1CzfhwDYNP6IGp4VRPdOs+1KSABCBtrU0kDYzk4CLS+x51/01Ptd0PvAUXQuoUz8apKLJKNpmWZhk0lMVB88Iefbhzcuq38z9qQkll5a8qhxKA5JxEaYZ8G5WtR759t2EUAYAM03bYEp+KTHLH6P1dfdc6aEoSalf38X6v8FSfACXQ1Al+fOPYV1f5L7F7bPw3tvo2/byGBkwaDfciI3FWWteYNTCo+lWiiQkFOCrmOqunaKEHSz/CkvGuI2idG9EF3OXqfv9ragPtMufcDGdzjblPsc6eJB/w1I/S9wxP6/FnU+l6lhnufkMp4fTzXiUuSOU8WGu5zMmuvGTqY3HTe5MK5savHNiKEaFNcF5ZIfUQ15zgTaAgjsgV78SVXnf7zRFPqdpYys2aVeGGh+lMzU7MyEgmaCAhgQQRR1oAQOWLS4HFpWxlbuoLKnSWm5vo5YsjAGqDJjYGgnA7l5KKUiQehYN+xV963Tmmuzb3VG33+24Haisgp9Wb0DCXUpydGGgKPsilGVoNYADQBIk7YyKpeJDrVz844a9gXV01HbAfbzx+cACfACexCgO7yes8v919i93qdW/TsHk2WvPfFx8THL6yeNEp/OShsvEtHWx9CyS3/CeHMXNFJLAvIwjZNVB1CkZqxU3rSTQZTdjKYsNLBhGEEkoalZWxXsm3PpBTVGfGGjdRMzAsr9r8VWnFXRCy/8aCB7v0XnHPYe2/eP60sFpvGchhNC/4+NtCtXNcw2QR9IgFsWkbdl5l0VfnuP1rYNGvZXerU7x2yTZOtDwXBrbfTjVRk04yYUEglLeRQbbAS6X30r375t/zsjqLl3t126xmGbddvShv18UwmQz1PCjpuaOjSrypyW279fxaOvXRRpLY691gaGHWJog8dYpmqaKZtCOsqIEpAlFxQ2NEeCibWaLS+dGAuXnDbxcNS/7PAX3ECnAAn0LYEuOhpI74xhMirj5xbdfWvz/vwmsunPZyrbb4zhFfdjq2vbpfsjfcEoPahIE48pQjxf0vQ+IKCEy+qQuJFEWpfUXHdC0Gp7umQXP93SK+7qyCUuEVHZf9nJ766K6LUPfubGaPmv/jXEytiFw0wD9T9eWUr88RA7ynxtFecNsxKCYxF3zt6fJe4gXl3FiceNjAdUBKfemb1qmhQNMG1wDUs0NQQG3zzgo2GfDTW+g6LxWiX/hwk14CtipmNkmRvl0XqYCSLSIgcvGZdw8DSUirszu1A31NK0RmXL8xbvipzbNIt/Gnc1Md4NKDaDgaVZdZc2wLHagQgjZ7g1VVZDWtnF6oNb32/dHo1Qk3LTh6oT7w8J9CdCPBYm06gS5/sm46h7UpexVL3vy1BleveO23Vv28+6eMXnzr9tSfumvZUrrniPnv7R7eFrY3/F7TX3qhlNtwQNNZeryeX/lm25v+fbH9xs5L68P7HHjvhyQfvmPbSY3884+M1b1+6Zv6sS+pLSkbZzfHYH+DWbzYHmFZobDpNpLCuryRG1crxOZBpjr1sr+P/bs+VF560QlPr56pCsiagIuJ/S9pIOpCx2IAc7j26wYgcuTi5uFUzHtnGZepU8Dy7toxatRtcO2VSQrAkhgankoExNz35bNgXLc312a97yJkvFcxdFj9ejA66xBHCR4lKWKXMoCgK4D+7ngnBoEujmtWgWo3vsgm2F56OnbXZvzBgxfiDE+AEOIF2I9Ak0XPgtwq1m/+dpiH/inbCBORM6YOMaaNQ6rP3f1y37Ysry1fPPWfz+g8u3LBh7vnr171/8cYtH129atNb165Z8+qV5V++8fuGaYUo5dfx6/o2WhKwGalSQes5CoRoP11WTTdT//7JJx6xbmYn/LMTTeVwSA+oy9UbP3S9uuWm2egIlEAwEAGENEikJUULDjp58fLqcbHYHLWpNjtbOf+4+b/YLyp12V4kg13nZDKgCIFCNdDz9O0NwqH3vwlyc2Lyv5Y+/LRXD64zin8CoUG/qEh4R5sWClIkIMd0mNJywaYOuDRDA7qdALt8Tr5mPPrSbect9Y/n5rTJ6xwIAV6WE+AEdifQJNHjX63tXpG/73wEbrzrhdykIY7NWE6OJrqbvcz2zyOJ6i51A/PuveJne6afNGZNXhTmaTqOKyz7YKcd8EwEWMyBlBEYmTTVE1e5ci8/awFddMlpgJSZqlkhgLVOFqiTiacVVS041KV9p//mD0/0PZDYWcZQPvu3q3ue9Iu3jiuLF/y62on+3BLC40EOa4IcQuAxiOzMQgUXQHVACntJ06h+30tve/pXM09c0tkFz4GwYiSa8OCXlU2A1MWL8GOgvTqYnZraqyneTkcSmEOpqEX6D3dFfYzt2bKZqppfEFG3xGJNvwm6I/1vSdtjg8X1xbnexwI0fkEdw5ZFDIKsgP9NdseTtUCk/9R5n24cdf+b65uV8WiJb+1V179RfdK43puoW/uJhJ1aQZYhkcJhJPc6UVEHndjjqFn5+xvMY3OoeOkNK/peeffzJ34wL/mLNB10nY17nk6lgj4ZQxSpJ4CHEHjUA0EkgFEaqFsVD+D6d/tEE/f/4qpj58w8BXX6qVSEWvs+JNpehwFvJ2sJ8GOgvbqGi572It3B7fzz91+GbAiOt4EMUHXS4JnVH/cHqO9gt9qleX/AH9RTW6mY5e9LYqbcISZ4tgGIZX08j2AQI/09ZciRs18t60Ep7bKXXIcdWVgNdNPHhlv1FRFkz0YB5KHAQCnQ73zD7X3GwO/P63vppYskAPpfBjNmlAozrt6mnR9bX/j0LW8e9dxbZVdmxJHX21r/S1wxb4Lj6EFNjAI4TC8qQQDZr2oDFdKeAHWVeWLtW1Fn/eN/un7qvFhJYQr4wglwApxABxLgoqcD4bdn02s3reyFRH0cAAnbZnxRQHCWzppVsssN0e3pTfu39cgNIxv6FqJ3NdVepGvIRAJmWQjCprhUqGtwwkqg79QVazOT31kOevt71z4txkpG2UdOGrlSwfH3E41ltbIIFKgo2Z46hki9rrZIv9hji+xfBiZ+dE7R1HknBw99+4ezt0Wuem/J5tibn6buqvUG3CpED/mpLfUem3aDOUgKS5oeQbblAdYUgFQCEMvyIMl0NWjcGETVTynO2rtvveHMD0pGoW5zrLVPb/JWOAFOoDkE2lz0+Nd9zXGM12k9AqWUCpKsjaDgjPQsIykK5GPDTpa1XgvZb8mfkhhfPGAVcmvftDK1ZRImDAeAYyIQpbCQMbyhhiN//5Kf/GNAV872vHTnlBod18/J0+Kf6UKDJUuIhatIWIoOT9n6BQU9x1wfzD/oVv8HMpWCg24XIkOvh/CQqzO08EcZmn+oScIRKoQFx0aIpcrAdjzwiA3EqqWq7niaU5/Kgcb5mrnlH/mo4h+XvH/BopIpyMj+I4R7mG0E2IGJss0n7k/nJ7Bf0dPSEGlLDfD6LSbw8mXPhlO2d5AgoPxISKs045Xrp08d47bYcCczcP/9QyzX2r5UlzKLRNfIqJKw41eaXU+AZJoEQc6fQAP9Jo8qmcWmeDpZcE10NxYDdNy0kdt1VP6al16/xDNq0pTYBCj2f6kaNyRJqDYl9Em6+rCEo/fNQE5O3FAlV8gDx5bAzFAQBZG15oEoujvu21FFw8sLkHgQ1a9w6798WUwsu3dQfv1rk6cUVPCvpTNU/NEsAqjV751qlhu8UhcjgLtYPDycPRAwQzkBPZjb17IMzUs3bpXsxtUP3DA1vYeiXX7TeT+dukamle8qOFMJjkWBeEDZIO5CCGO1Z29H6jXVintd9m9yxWKIPBYbV37OGQe/GlWqnlBx9cK8EK01UnWegBEQKoCsRgCpUYYHgYt1IDYG2xUAZB1ERQTiZiCgWiDROhqS4ynBqViHjIrXAs72+/qHyu+87adj3lj4wg/WPRGbZgJfuh6B7pl/6Xr92E0j4qKni3e8nyIu25oe4CJpdDioU8+Ib9AlXN9dr6LuOL8og5yti0NK+isZpy1CMuB6LlCsgenoOpFzJ9tCwZT77mv9v0uVTYfa//1iQHXJCYe8rODtDzVUL38rrBtlrl3jyrINltUIXroOlJwAc9kGISQBoAxI2AJVzAD2ahxdbqihzuavZGfzi6q38W6cWnnX2SWH/OfcD3705UXN+KVw4EvnIUA7j6vcU05gdwJc9OxOpIu9v+aeMhUFi0cYDgyqr69tVJC19PKrr6jrYmE2ORxf7N1y/cXrNVzziiYmNgaDlACxwAUBbCohAnq/hiQ+9eOqmvwmG+2EBXdw+MOQmhPPHfBy76LkHQLZ8E9MtnxE7W2bg2pjQyBsMDW4jYEpMxWhOq2JDfXE2bLdszYsU9C2l4zE0vt75Nb/Okes+F3JaPWpqoU/Wn7bzNx4t5vO6oR9z13mBLozAS56unjvJx0zD0mhsdTDWlCRyrCT2lz/GThdPOx9hnfBCSj9g+kTPhBp+SfEi5uAXRBFESybgGkJOBDpe8R7CzYdGXtoUZf9JtdOQA/PnOCseuPMr44an3v3Ib3M32qZZb+XU', '2026-04-30 09:43:09', 1);
INSERT INTO `tblcpm_checklist` (`checklist_id`, `asset_id`, `end_user_id`, `control_number`, `inspection_date`, `computer_property_number`, `printer_property_number`, `scanner_property_number`, `computer_hostname`, `physical_condition`, `login_system`, `startup_programs`, `hard_drive_condition`, `hard_drive_status`, `backup_data`, `system_update`, `pmis_accessible`, `office_productivity_tool`, `time_sync`, `lan_speed`, `wifi_speed`, `mac_address_lan`, `mac_address_wifi`, `ip_address_lan`, `ip_address_wifi`, `printer_connected`, `scanner_connected`, `findings_recommendations`, `inspected_by`, `technical_signed_file`, `technical_signature_data`, `technical_signed_date`, `email_sent_to_employee`) VALUES
(2, 7, 2, NULL, '2026-04-30', 'dasdasd', NULL, NULL, '14MJ3Y3M', 'dasdsa', 'dasdasdas', 'dasdsadsa', 'dasdasdasdas', 'asdasdasdasdasd', 'asdadasdasdasdasdasd', 'assdasdasdasdasdasd', 'asdassdasdasasdasdasd', 'asdasdasasdasd', 'asdasdasd', 200.00, 200.00, 'AA:BB:CC:DD:EE:FF', 'AA:BB:CC:DD:EE:FF', '192.168.1.1', '192.168.1.1', NULL, NULL, 'asdasdasdasdasd', 3, '1777513527_fc592b8195a6da719d07.pdf', 'data:image/png;base64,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', '2026-04-30 09:45:27', 1);
INSERT INTO `tblcpm_checklist` (`checklist_id`, `asset_id`, `end_user_id`, `control_number`, `inspection_date`, `computer_property_number`, `printer_property_number`, `scanner_property_number`, `computer_hostname`, `physical_condition`, `login_system`, `startup_programs`, `hard_drive_condition`, `hard_drive_status`, `backup_data`, `system_update`, `pmis_accessible`, `office_productivity_tool`, `time_sync`, `lan_speed`, `wifi_speed`, `mac_address_lan`, `mac_address_wifi`, `ip_address_lan`, `ip_address_wifi`, `printer_connected`, `scanner_connected`, `findings_recommendations`, `inspected_by`, `technical_signed_file`, `technical_signature_data`, `technical_signed_date`, `email_sent_to_employee`) VALUES
(3, 8, 2, NULL, '2026-04-30', NULL, NULL, NULL, 'dasda', 'dasdsad', 'asdasdsa', 'dasdasda', 'dasdas', 'dasdadsa', 'dasdas', 'dasdasd', 'asdasd', 'asdsadsa', 'dasdasdasa', 200.00, 200.00, 'AA:BB:CC:DD:EE:FF', 'AA:BB:CC:DD:EE:FF', '192.168.1.1', '192.168.1.1', NULL, NULL, 'asdasdas', 3, '1777514113_654415b1ab074d685e69.pdf', 'data:image/png;base64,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', '2026-04-30 09:55:13', 1);
INSERT INTO `tblcpm_checklist` (`checklist_id`, `asset_id`, `end_user_id`, `control_number`, `inspection_date`, `computer_property_number`, `printer_property_number`, `scanner_property_number`, `computer_hostname`, `physical_condition`, `login_system`, `startup_programs`, `hard_drive_condition`, `hard_drive_status`, `backup_data`, `system_update`, `pmis_accessible`, `office_productivity_tool`, `time_sync`, `lan_speed`, `wifi_speed`, `mac_address_lan`, `mac_address_wifi`, `ip_address_lan`, `ip_address_wifi`, `printer_connected`, `scanner_connected`, `findings_recommendations`, `inspected_by`, `technical_signed_file`, `technical_signature_data`, `technical_signed_date`, `email_sent_to_employee`) VALUES
(4, 9, 2, NULL, '2026-04-30', NULL, NULL, NULL, 'dasdsadsad', 'asdasdasdasdasd', 'asdasdasdasdasdasd', 'asdasasdasdasdasdasd', 'assdasdasdasdasdsad', 'asdsadadsaasdasdasd', 'adasdadadadad', 'adadad', 'asdasdad', 'asdada', 'dsadasdada', 200.00, 200.00, 'AA:BB:CC:DD:EE:FF', 'AA:BB:CC:DD:EE:FF', '192.168.1.1', '192.168.1.1', NULL, NULL, 'dasdsadasdadasdasdasdsasd', 3, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblcpm_submissions`
--

CREATE TABLE `tblcpm_submissions` (
  `submission_id` int(11) NOT NULL,
  `checklist_id` int(11) NOT NULL,
  `end_user_id` int(11) NOT NULL,
  `asset_id` int(11) DEFAULT NULL,
  `submitted_file` varchar(255) NOT NULL,
  `signature_file` varchar(255) DEFAULT NULL,
  `submitted_date` datetime NOT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbldatacenter`
--

CREATE TABLE `tbldatacenter` (
  `dc_id` int(11) NOT NULL,
  `monitoring_date` date NOT NULL DEFAULT curdate() COMMENT 'Date when monitoring was performed',
  `physical_1` varchar(255) NOT NULL,
  `physical_2` varchar(255) NOT NULL,
  `physical_3` varchar(255) NOT NULL,
  `physical_4` varchar(255) NOT NULL,
  `airflow` decimal(4,1) NOT NULL,
  `power_backup` tinyint(3) UNSIGNED NOT NULL,
  `accomplished_by` int(11) NOT NULL,
  `remarks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbldefault_field_config`
--

CREATE TABLE `tbldefault_field_config` (
  `config_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL COMMENT 'Foreign key to tblcategory',
  `hardware_type_id` int(11) DEFAULT NULL COMMENT 'Foreign key to tblhardware_type (NULL for non-hardware categories)',
  `field_name` varchar(50) NOT NULL COMMENT 'Field identifier: property_number, serial_number, status, end_user',
  `field_label` varchar(100) NOT NULL COMMENT 'Display label for the field',
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = visible in forms, 0 = hidden',
  `is_immutable` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = read-only after creation, 0 = editable'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Configuration for default ICT Asset fields per category/hardware type';

--
-- Dumping data for table `tbldefault_field_config`
--

INSERT INTO `tbldefault_field_config` (`config_id`, `category_id`, `hardware_type_id`, `field_name`, `field_label`, `is_enabled`, `is_immutable`) VALUES
(1, 1, 2, 'property_number', 'Property Number', 0, 0),
(2, 1, 2, 'serial_number', 'Serial Number', 0, 0),
(3, 1, 2, 'status', 'Status', 0, 0),
(4, 1, 2, 'end_user', 'End User', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbldivision`
--

CREATE TABLE `tbldivision` (
  `div_id` int(11) NOT NULL,
  `div_code` varchar(255) NOT NULL,
  `division` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbldivision`
--

INSERT INTO `tbldivision` (`div_id`, `div_code`, `division`) VALUES
(1, 'MISD', 'Management Information Systems Division'),
(2, 'ODG', 'Office of the Director General'),
(3, 'ODDG-FLASC', 'Office of the Deputy Director-General for Finance, Legal Administration, and Special Concern'),
(4, 'ADMIN', 'Administrative Division'),
(5, 'CPSD', 'Creative and Production Services Division'),
(6, 'FMD', 'Finance and Management Division'),
(7, 'HRDD', 'Human Resource Development Division'),
(8, 'PCRD', 'Planning and Communication Research Division'),
(9, 'PMD', 'Program Management Division'),
(10, 'PMD', 'Program Management Division'),
(11, 'ROD', 'Regional Operations Division'),
(12, 'RO1', 'Region I'),
(13, 'RO2', 'Region II'),
(14, 'RO3', 'Region III'),
(15, 'RO4A', 'Region IV-A'),
(16, 'MIMAROPA', 'MIMAROPA'),
(17, 'RO5', 'Region V'),
(18, 'RO6', 'Region VI'),
(19, 'RO7', 'Region VII'),
(20, 'RO8', 'Region VIII'),
(21, 'RO9', 'Region IX'),
(22, 'RO10', 'Region X'),
(23, 'RO11', 'Region XI'),
(24, 'RO12', 'Region XII'),
(25, 'RO13', 'Region XIII'),
(26, 'CAR', 'Cordillera Administrative Region'),
(27, 'NCR', ' National Capital Region');

-- --------------------------------------------------------

--
-- Table structure for table `tblfirewall_appliance`
--

CREATE TABLE `tblfirewall_appliance` (
  `fw_id` int(11) NOT NULL,
  `monitoring_date` date NOT NULL,
  `firewall` varchar(255) NOT NULL,
  `accessibility1` varchar(50) DEFAULT NULL,
  `accessibility2` varchar(50) DEFAULT NULL,
  `software_updates` varchar(50) DEFAULT NULL,
  `firewall_backup` varchar(50) DEFAULT NULL,
  `threats` text DEFAULT NULL,
  `accomplished_by` int(11) NOT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblhardware_type`
--

CREATE TABLE `tblhardware_type` (
  `hardware_id` int(11) NOT NULL,
  `hardware_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblhardware_type`
--

INSERT INTO `tblhardware_type` (`hardware_id`, `hardware_type`) VALUES
(1, 'Desktop'),
(2, 'Laptop'),
(3, 'Tablet / Ipad'),
(4, 'Printer'),
(5, 'Scanner'),
(6, 'Server'),
(7, 'Firewall'),
(8, 'Network Switch'),
(9, 'Wifi Access Point/Router'),
(10, 'UPS');

-- --------------------------------------------------------

--
-- Table structure for table `tblict_assets`
--

CREATE TABLE `tblict_assets` (
  `asset_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `hardware_id` int(11) DEFAULT NULL,
  `property_number` varchar(500) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `status` enum('Good Condition','Needing Repair','Unserviceable','Obsolete','Not used since purchase / delivery') NOT NULL,
  `end_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblict_assets`
--

INSERT INTO `tblict_assets` (`asset_id`, `category_id`, `hardware_id`, `property_number`, `serial_number`, `status`, `end_user`) VALUES
(7, 1, 1, 'dasdasd', 'asdasd', 'Good Condition', 2),
(8, 1, 2, '', '', 'Good Condition', 2),
(9, 1, 2, '', '', 'Good Condition', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tblknowledge_base`
--

CREATE TABLE `tblknowledge_base` (
  `knowledge_id` int(11) NOT NULL,
  `knowledge_title` varchar(255) NOT NULL,
  `status` enum('DRAFT','PENDING_APPROVAL','PARTIALLY_APPROVED','APPROVED','REJECTED','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblknowledge_subjects`
--

CREATE TABLE `tblknowledge_subjects` (
  `subject_id` int(11) NOT NULL,
  `knowledge_id` int(11) NOT NULL,
  `subject_title` varchar(255) NOT NULL,
  `subject_description` longtext NOT NULL,
  `subject_order` int(11) NOT NULL DEFAULT 1,
  `status` enum('DRAFT','PENDING_APPROVAL','APPROVED','REJECTED','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `approved_by` int(11) DEFAULT NULL,
  `approval_date` timestamp NULL DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblnetwork`
--

CREATE TABLE `tblnetwork` (
  `switch_id` int(11) NOT NULL,
  `monitoring_date` date NOT NULL,
  `network_switch` varchar(255) NOT NULL,
  `accessibility1` varchar(255) NOT NULL,
  `accessibility2` varchar(255) NOT NULL,
  `software_update` varchar(255) NOT NULL,
  `backup` varchar(255) NOT NULL,
  `accomplished_by` int(11) NOT NULL,
  `remarks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblnetwork_server`
--

CREATE TABLE `tblnetwork_server` (
  `network_id` int(11) NOT NULL,
  `monitoring_date` date NOT NULL,
  `network_server` varchar(255) NOT NULL,
  `monitoring1` varchar(255) NOT NULL,
  `monitoring2` varchar(255) NOT NULL,
  `accomplished_by` int(11) NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblnotifications`
--

CREATE TABLE `tblnotifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbloperating_system`
--

CREATE TABLE `tbloperating_system` (
  `os_id` int(11) NOT NULL,
  `os_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbloperating_system`
--

INSERT INTO `tbloperating_system` (`os_id`, `os_name`) VALUES
(1, 'Windows 11 Pro'),
(2, 'Windows 11 Home');

-- --------------------------------------------------------

--
-- Table structure for table `tblposition`
--

CREATE TABLE `tblposition` (
  `pos_id` int(11) NOT NULL,
  `pos_code` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblposition`
--

INSERT INTO `tblposition` (`pos_id`, `pos_code`, `position`) VALUES
(1, 'JO', 'Job Order'),
(2, 'CADOF', 'Chief Administrative Officer'),
(3, 'SADOF', 'Supervising Administrative Officer'),
(4, 'INFO5', 'Information Officer V'),
(5, 'INFO4', 'Information Officer IV'),
(6, 'INFO3', 'Information Officer III'),
(7, 'INFO2', 'Information Officer II'),
(8, 'INFO1', 'Information Officer I'),
(9, 'ITO1', 'Information Technology Officer 1'),
(10, 'ISA2', 'Information Systems Analyst II'),
(11, 'CP3', 'Computer Programmer III'),
(12, 'CP2', 'Computer Programmer II'),
(13, 'ADOF5', 'Administrative Officer V'),
(14, 'ADOF4', 'Administrative Officer IV'),
(15, 'ADOF2', 'Administrative Officer II'),
(16, 'ADAS6', 'Administrative Assistant VI'),
(17, 'ADAS5', 'Administrative Assistant V'),
(18, 'ADAS4', 'Administrative Assistant IV'),
(19, 'ADAS3', 'Administrative Assistant III'),
(20, 'ADAS2', 'Administrative Assistant II'),
(21, 'CMTI', 'Computer Maintenance Technologist I'),
(22, 'CMTII', 'Computer Maintenance Technologist II'),
(23, 'CMTIII', 'Computer Maintenance Technologist III');

-- --------------------------------------------------------

--
-- Table structure for table `tblsupportavailability`
--

CREATE TABLE `tblsupportavailability` (
  `availability_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_available` tinyint(1) DEFAULT 0,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tblticket_support`
--

CREATE TABLE `tblticket_support` (
  `support_id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `action_taken` text NOT NULL,
  `source_of_request` enum('Walk-in','Call','Email','Messaging','System') DEFAULT NULL,
  `accepted_by` varchar(150) DEFAULT NULL,
  `response_time` varchar(100) DEFAULT NULL,
  `datetime_resolved` datetime DEFAULT NULL,
  `status` enum('OPEN','ON-GOING','CLOSED','ESCALATED','COMPLETED') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `user_id` int(11) NOT NULL,
  `lastName` varchar(255) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `middleInitial` varchar(255) NOT NULL,
  `emailAddress` varchar(255) NOT NULL,
  `pos_id` int(11) DEFAULT NULL,
  `role` enum('E','DC','CMT2','NMT','NMTH','SDT','SDTH','DMT','DMTH','A') NOT NULL,
  `div_id` int(11) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`user_id`, `lastName`, `firstName`, `middleInitial`, `emailAddress`, `pos_id`, `role`, `div_id`, `password`) VALUES
(1, 'Data', 'Sample', 'Test', 'neilnapao97@gmail.com', 11, 'A', 1, NULL),
(2, 'Test', 'Sample', 'D', 'johnmichael.cinco.piagov@gmail.com', 1, 'E', 1, '$2y$10$de1vZlOEUmsHuePvHFchqOKA2jxRUibzL9p81GkzUcMWkejQDZmTu'),
(3, 'Cinco', 'John Michael', 'G.', 'johnmichael.g.cinco@gmail.com', 1, 'SDT', 1, NULL),
(4, 'Cinco', 'John Michael', 'G', 'sampledata@gmail.com', 1, 'NMTH', 1, '$2y$10$/Em9c0kye704j9q69AE/peJaaJsD2JL9uKRBPk6p1LuROXk5LfvhO'),
(5, 'Test', 'Sample', 'D', 'sampletestdata@gmail.com', 22, 'CMT2', 1, '$2y$10$UP0Dn4iJzrs1vgcYnDttNuBquO5WKcKQFC0ElipiXDM..YfYWD2C.');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_client_feedback`
--

CREATE TABLE `tbl_client_feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `client_type` enum('citizen','business','govt_pia','govt_non_pia') NOT NULL,
  `gender` enum('male','female','lgbtqia','prefer_not') NOT NULL,
  `age_range` enum('18-24','25-34','35-44','45-54','55-64','65+') NOT NULL,
  `pia_office` varchar(255) NOT NULL,
  `transaction_date` date NOT NULL,
  `service_availed` varchar(255) NOT NULL,
  `cc1` tinyint(3) UNSIGNED NOT NULL,
  `cc2` tinyint(3) UNSIGNED NOT NULL,
  `cc3` tinyint(3) UNSIGNED NOT NULL,
  `sqd0` tinyint(3) UNSIGNED NOT NULL,
  `sqd1` tinyint(3) UNSIGNED NOT NULL,
  `sqd2` tinyint(3) UNSIGNED NOT NULL,
  `sqd3` tinyint(3) UNSIGNED NOT NULL,
  `sqd4` tinyint(3) UNSIGNED NOT NULL,
  `sqd5` tinyint(3) UNSIGNED NOT NULL,
  `sqd6` tinyint(3) UNSIGNED NOT NULL,
  `sqd7` tinyint(3) UNSIGNED NOT NULL,
  `sqd8` tinyint(3) UNSIGNED NOT NULL,
  `pia1` enum('yes','no','maybe','na') NOT NULL,
  `pia2` enum('yes','no','maybe','na') NOT NULL,
  `pia3` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_ticket`
--

CREATE TABLE `tbl_ticket` (
  `ticket_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `requestor_name` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `division` varchar(255) DEFAULT NULL,
  `cat_id` int(11) NOT NULL,
  `asset_id` int(11) DEFAULT NULL,
  `property_number` varchar(255) DEFAULT NULL,
  `category_details` text NOT NULL,
  `problem_description` text NOT NULL,
  `status` enum('OPEN','ON-GOING','CLOSED','ESCALATED') NOT NULL DEFAULT 'OPEN',
  `accepted_by` int(11) DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL,
  `date_accepted` datetime DEFAULT NULL,
  `date_reported` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `escalated_to` enum('CMT2','SDTH','NMTH','DMTH') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblapplication`
--
ALTER TABLE `tblapplication`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `fk_application_accomplished_by` (`accomplished_by`);

--
-- Indexes for table `tblasset_custom_fields`
--
ALTER TABLE `tblasset_custom_fields`
  ADD PRIMARY KEY (`field_id`);

--
-- Indexes for table `tblasset_custom_values`
--
ALTER TABLE `tblasset_custom_values`
  ADD PRIMARY KEY (`value_id`),
  ADD UNIQUE KEY `uq_asset_field` (`asset_id`,`field_id`),
  ADD KEY `fk_asset_custom_values_field` (`field_id`);

--
-- Indexes for table `tblaudit_trail`
--
ALTER TABLE `tblaudit_trail`
  ADD PRIMARY KEY (`audit_id`),
  ADD KEY `idx_user_action_time` (`user_id`,`action_type`,`created_at`),
  ADD KEY `idx_time_action` (`created_at`,`action_type`),
  ADD KEY `idx_ticket_time` (`ticket_id`,`created_at`),
  ADD KEY `idx_knowledge_time` (`knowledge_id`,`created_at`),
  ADD KEY `idx_asset_time` (`asset_id`,`created_at`),
  ADD KEY `idx_ip_time` (`ip_address`,`created_at`),
  ADD KEY `idx_session_time` (`session_id`,`created_at`);

--
-- Indexes for table `tblbrand`
--
ALTER TABLE `tblbrand`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `tblbrand_hardware`
--
ALTER TABLE `tblbrand_hardware`
  ADD PRIMARY KEY (`brand_id`,`hardware_id`),
  ADD KEY `hardware_id` (`hardware_id`);

--
-- Indexes for table `tblcategory`
--
ALTER TABLE `tblcategory`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `tblchatmessages`
--
ALTER TABLE `tblchatmessages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `idx_message_session` (`session_id`),
  ADD KEY `idx_message_read` (`is_read`);

--
-- Indexes for table `tblchatsessions`
--
ALTER TABLE `tblchatsessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `idx_session_status` (`status`),
  ADD KEY `idx_session_user` (`user_id`),
  ADD KEY `idx_session_support` (`support_user_id`);

--
-- Indexes for table `tblcpm_checklist`
--
ALTER TABLE `tblcpm_checklist`
  ADD PRIMARY KEY (`checklist_id`),
  ADD KEY `cpm_inspected_by` (`inspected_by`),
  ADD KEY `fk_cpm_asset` (`asset_id`),
  ADD KEY `fk_cpm_end_user` (`end_user_id`),
  ADD KEY `idx_email_sent` (`email_sent_to_employee`),
  ADD KEY `idx_technical_signed` (`technical_signed_date`);

--
-- Indexes for table `tblcpm_submissions`
--
ALTER TABLE `tblcpm_submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `idx_checklist_id` (`checklist_id`),
  ADD KEY `idx_end_user_id` (`end_user_id`),
  ADD KEY `idx_asset_id` (`asset_id`);

--
-- Indexes for table `tbldatacenter`
--
ALTER TABLE `tbldatacenter`
  ADD PRIMARY KEY (`dc_id`),
  ADD KEY `fk_accomplished_by` (`accomplished_by`);

--
-- Indexes for table `tbldefault_field_config`
--
ALTER TABLE `tbldefault_field_config`
  ADD PRIMARY KEY (`config_id`),
  ADD UNIQUE KEY `unique_config` (`category_id`,`hardware_type_id`,`field_name`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_hardware_type` (`hardware_type_id`);

--
-- Indexes for table `tbldivision`
--
ALTER TABLE `tbldivision`
  ADD PRIMARY KEY (`div_id`);

--
-- Indexes for table `tblfirewall_appliance`
--
ALTER TABLE `tblfirewall_appliance`
  ADD PRIMARY KEY (`fw_id`),
  ADD KEY `fk_firewall_accomplished_by` (`accomplished_by`);

--
-- Indexes for table `tblhardware_type`
--
ALTER TABLE `tblhardware_type`
  ADD PRIMARY KEY (`hardware_id`);

--
-- Indexes for table `tblict_assets`
--
ALTER TABLE `tblict_assets`
  ADD PRIMARY KEY (`asset_id`),
  ADD KEY `fk_category_id` (`category_id`),
  ADD KEY `fk_hardware_id` (`hardware_id`),
  ADD KEY `fk_end_user` (`end_user`);

--
-- Indexes for table `tblknowledge_base`
--
ALTER TABLE `tblknowledge_base`
  ADD PRIMARY KEY (`knowledge_id`),
  ADD KEY `idx_kb_status` (`status`),
  ADD KEY `idx_kb_created_by` (`created_by`),
  ADD KEY `idx_kb_created_at` (`created_at`);

--
-- Indexes for table `tblknowledge_subjects`
--
ALTER TABLE `tblknowledge_subjects`
  ADD PRIMARY KEY (`subject_id`),
  ADD KEY `idx_subject_knowledge_id` (`knowledge_id`),
  ADD KEY `idx_subject_status` (`status`),
  ADD KEY `idx_subject_approved_by` (`approved_by`),
  ADD KEY `idx_subject_order` (`knowledge_id`,`subject_order`);

--
-- Indexes for table `tblnetwork`
--
ALTER TABLE `tblnetwork`
  ADD PRIMARY KEY (`switch_id`);

--
-- Indexes for table `tblnetwork_server`
--
ALTER TABLE `tblnetwork_server`
  ADD PRIMARY KEY (`network_id`),
  ADD KEY `fk_network_accomplished_by` (`accomplished_by`);

--
-- Indexes for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_notification_user` (`user_id`),
  ADD KEY `idx_notification_read` (`is_read`),
  ADD KEY `idx_notification_ticket` (`ticket_id`);

--
-- Indexes for table `tbloperating_system`
--
ALTER TABLE `tbloperating_system`
  ADD PRIMARY KEY (`os_id`);

--
-- Indexes for table `tblposition`
--
ALTER TABLE `tblposition`
  ADD PRIMARY KEY (`pos_id`);

--
-- Indexes for table `tblsupportavailability`
--
ALTER TABLE `tblsupportavailability`
  ADD PRIMARY KEY (`availability_id`),
  ADD UNIQUE KEY `unique_user` (`user_id`);

--
-- Indexes for table `tblticket_support`
--
ALTER TABLE `tblticket_support`
  ADD PRIMARY KEY (`support_id`),
  ADD KEY `ticket_id` (`ticket_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `fk_user_div_id` (`div_id`),
  ADD KEY `fk_user_position` (`pos_id`);

--
-- Indexes for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_ticket_id` (`ticket_id`);

--
-- Indexes for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  ADD PRIMARY KEY (`ticket_id`),
  ADD KEY `fk_cat_id` (`cat_id`),
  ADD KEY `fk_asset_id` (`asset_id`),
  ADD KEY `tbl_ticket_user` (`user_id`),
  ADD KEY `accepted_by` (`accepted_by`),
  ADD KEY `fk_ticket_resolved_by` (`resolved_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblapplication`
--
ALTER TABLE `tblapplication`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tblasset_custom_fields`
--
ALTER TABLE `tblasset_custom_fields`
  MODIFY `field_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblasset_custom_values`
--
ALTER TABLE `tblasset_custom_values`
  MODIFY `value_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblaudit_trail`
--
ALTER TABLE `tblaudit_trail`
  MODIFY `audit_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblbrand`
--
ALTER TABLE `tblbrand`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tblcategory`
--
ALTER TABLE `tblcategory`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tblchatmessages`
--
ALTER TABLE `tblchatmessages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblchatsessions`
--
ALTER TABLE `tblchatsessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblcpm_checklist`
--
ALTER TABLE `tblcpm_checklist`
  MODIFY `checklist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblcpm_submissions`
--
ALTER TABLE `tblcpm_submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbldatacenter`
--
ALTER TABLE `tbldatacenter`
  MODIFY `dc_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbldefault_field_config`
--
ALTER TABLE `tbldefault_field_config`
  MODIFY `config_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbldivision`
--
ALTER TABLE `tbldivision`
  MODIFY `div_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tblfirewall_appliance`
--
ALTER TABLE `tblfirewall_appliance`
  MODIFY `fw_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblhardware_type`
--
ALTER TABLE `tblhardware_type`
  MODIFY `hardware_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tblict_assets`
--
ALTER TABLE `tblict_assets`
  MODIFY `asset_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tblknowledge_base`
--
ALTER TABLE `tblknowledge_base`
  MODIFY `knowledge_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblknowledge_subjects`
--
ALTER TABLE `tblknowledge_subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblnetwork`
--
ALTER TABLE `tblnetwork`
  MODIFY `switch_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblnetwork_server`
--
ALTER TABLE `tblnetwork_server`
  MODIFY `network_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbloperating_system`
--
ALTER TABLE `tbloperating_system`
  MODIFY `os_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblposition`
--
ALTER TABLE `tblposition`
  MODIFY `pos_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tblsupportavailability`
--
ALTER TABLE `tblsupportavailability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tblticket_support`
--
ALTER TABLE `tblticket_support`
  MODIFY `support_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblapplication`
--
ALTER TABLE `tblapplication`
  ADD CONSTRAINT `fk_application_accomplished_by` FOREIGN KEY (`accomplished_by`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblasset_custom_values`
--
ALTER TABLE `tblasset_custom_values`
  ADD CONSTRAINT `fk_asset_custom_values_asset` FOREIGN KEY (`asset_id`) REFERENCES `tblict_assets` (`asset_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asset_custom_values_field` FOREIGN KEY (`field_id`) REFERENCES `tblasset_custom_fields` (`field_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tblbrand_hardware`
--
ALTER TABLE `tblbrand_hardware`
  ADD CONSTRAINT `tblbrand_hardware_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `tblbrand` (`brand_id`),
  ADD CONSTRAINT `tblbrand_hardware_ibfk_2` FOREIGN KEY (`hardware_id`) REFERENCES `tblhardware_type` (`hardware_id`);

--
-- Constraints for table `tblchatmessages`
--
ALTER TABLE `tblchatmessages`
  ADD CONSTRAINT `tblchatmessages_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `tblchatsessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblchatmessages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblchatsessions`
--
ALTER TABLE `tblchatsessions`
  ADD CONSTRAINT `tblchatsessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbluser` (`user_id`),
  ADD CONSTRAINT `tblchatsessions_ibfk_2` FOREIGN KEY (`support_user_id`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblcpm_checklist`
--
ALTER TABLE `tblcpm_checklist`
  ADD CONSTRAINT `cpm_inspected_by` FOREIGN KEY (`inspected_by`) REFERENCES `tbluser` (`user_id`),
  ADD CONSTRAINT `fk_cpm_asset` FOREIGN KEY (`asset_id`) REFERENCES `tblict_assets` (`asset_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cpm_end_user` FOREIGN KEY (`end_user_id`) REFERENCES `tbluser` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tblcpm_submissions`
--
ALTER TABLE `tblcpm_submissions`
  ADD CONSTRAINT `fk_submission_asset` FOREIGN KEY (`asset_id`) REFERENCES `tblict_assets` (`asset_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_submission_checklist` FOREIGN KEY (`checklist_id`) REFERENCES `tblcpm_checklist` (`checklist_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_submission_user` FOREIGN KEY (`end_user_id`) REFERENCES `tbluser` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbldatacenter`
--
ALTER TABLE `tbldatacenter`
  ADD CONSTRAINT `fk_accomplished_by` FOREIGN KEY (`accomplished_by`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblfirewall_appliance`
--
ALTER TABLE `tblfirewall_appliance`
  ADD CONSTRAINT `fk_firewall_accomplished_by` FOREIGN KEY (`accomplished_by`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblict_assets`
--
ALTER TABLE `tblict_assets`
  ADD CONSTRAINT `fk_category_id` FOREIGN KEY (`category_id`) REFERENCES `tblcategory` (`cat_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_end_user` FOREIGN KEY (`end_user`) REFERENCES `tbluser` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hardware_id` FOREIGN KEY (`hardware_id`) REFERENCES `tblhardware_type` (`hardware_id`) ON UPDATE CASCADE;

--
-- Constraints for table `tblknowledge_base`
--
ALTER TABLE `tblknowledge_base`
  ADD CONSTRAINT `fk_kb_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbluser` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tblknowledge_subjects`
--
ALTER TABLE `tblknowledge_subjects`
  ADD CONSTRAINT `tblknowledge_subjects_ibfk_1` FOREIGN KEY (`knowledge_id`) REFERENCES `tblknowledge_base` (`knowledge_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblknowledge_subjects_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `tbluser` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `tblnetwork_server`
--
ALTER TABLE `tblnetwork_server`
  ADD CONSTRAINT `fk_network_accomplished_by` FOREIGN KEY (`accomplished_by`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  ADD CONSTRAINT `tblnotifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbluser` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblnotifications_ibfk_2` FOREIGN KEY (`ticket_id`) REFERENCES `tbl_ticket` (`ticket_id`) ON DELETE CASCADE;

--
-- Constraints for table `tblsupportavailability`
--
ALTER TABLE `tblsupportavailability`
  ADD CONSTRAINT `tblsupportavailability_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tblticket_support`
--
ALTER TABLE `tblticket_support`
  ADD CONSTRAINT `tblticket_support_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tbl_ticket` (`ticket_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblticket_support_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `tbluser` (`user_id`);

--
-- Constraints for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD CONSTRAINT `fk_user_div_id` FOREIGN KEY (`div_id`) REFERENCES `tbldivision` (`div_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_position` FOREIGN KEY (`pos_id`) REFERENCES `tblposition` (`pos_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tbl_client_feedback`
--
ALTER TABLE `tbl_client_feedback`
  ADD CONSTRAINT `fk_ticket_id` FOREIGN KEY (`ticket_id`) REFERENCES `tbl_ticket` (`ticket_id`);

--
-- Constraints for table `tbl_ticket`
--
ALTER TABLE `tbl_ticket`
  ADD CONSTRAINT `fk_asset_id` FOREIGN KEY (`asset_id`) REFERENCES `tblict_assets` (`asset_id`),
  ADD CONSTRAINT `fk_cat_id` FOREIGN KEY (`cat_id`) REFERENCES `tblcategory` (`cat_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ticket_resolved_by` FOREIGN KEY (`resolved_by`) REFERENCES `tbluser` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_ticket_ibfk_1` FOREIGN KEY (`accepted_by`) REFERENCES `tbluser` (`user_id`),
  ADD CONSTRAINT `tbl_ticket_user` FOREIGN KEY (`user_id`) REFERENCES `tbluser` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
