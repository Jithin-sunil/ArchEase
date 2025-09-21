-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 01:19 PM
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
-- Database: `db_architect`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `admin_email` varchar(50) NOT NULL,
  `admin_password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(4, 'Adithya Dev', 'adithya.bca23@dcschool.net', 'adithya@859'),
(5, 'Sooraj Sanal', 'sooraj.bca23@dcschool.net', 'sooraj007');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_architect`
--

CREATE TABLE `tbl_architect` (
  `architect_id` int(11) NOT NULL,
  `architect_name` varchar(50) NOT NULL,
  `architect_email` varchar(100) NOT NULL,
  `architect_contact` varchar(15) NOT NULL,
  `architect_photo` varchar(255) NOT NULL,
  `architect_certificate` varchar(255) NOT NULL,
  `architect_proof` varchar(255) NOT NULL,
  `architect_password` varchar(50) NOT NULL,
  `architect_experience` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL,
  `architect_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_architect`
--

INSERT INTO `tbl_architect` (`architect_id`, `architect_name`, `architect_email`, `architect_contact`, `architect_photo`, `architect_certificate`, `architect_proof`, `architect_password`, `architect_experience`, `place_id`, `architect_status`) VALUES
(1, 'Sooraj Sanal ', 'sooraj.bca23@dcschool.com', '9846535845', 'Gauthamm.jpg', 'luminance-logo.png', 'Handwritten 5.png', 'sooraj123', '4 Years', 3, 2),
(2, 'Arun R Das', 'arunarchitect543@gmail.com', '4585659244', 'arundas.jfif', 'qr1.jpeg', 'bloco-arquitetos-06.jpg', 'arun007', '5 years', 3, 1),
(3, 'Femin Muhd', 'femin321@femindesigns.com', '8954685525', 'femin.png', 'certificate.jfif', 'website-design-16-20241121-8236349.webp', 'feminmuhd', '4 Years', 29, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_date` varchar(20) NOT NULL,
  `booking_content` varchar(300) NOT NULL,
  `booking_status` int(11) NOT NULL DEFAULT 0,
  `booking_file` varchar(255) NOT NULL,
  `booking_amount` int(11) NOT NULL,
  `work_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_content`, `booking_status`, `booking_file`, `booking_amount`, `work_id`, `user_id`) VALUES
(5, '', 'Steep, long roofs are a defining feature, designed to effectively shed rainwater during the heavy monsoon season and protect the walls from rain and sun. ', 0, 'booking1.png', 0, 1, 4),
(6, '2025-09-21', 'Hey', 5, 'bouqet.jpg', 10000, 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(2, 'Technology'),
(4, 'Mathematics'),
(5, 'Arts'),
(7, 'Industrial'),
(8, 'Commercial'),
(9, 'Urban Designer'),
(10, 'Research Architect'),
(11, 'Residential Architect'),
(12, 'Extreme Architect');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_chat`
--

CREATE TABLE `tbl_chat` (
  `chat_id` int(11) NOT NULL,
  `chat_message` text NOT NULL,
  `chat_datetime` varchar(50) NOT NULL,
  `from_uid` int(11) NOT NULL,
  `to_uid` int(11) NOT NULL,
  `from_aid` int(11) NOT NULL,
  `to_aid` int(11) NOT NULL,
  `chat_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_chat`
--

INSERT INTO `tbl_chat` (`chat_id`, `chat_message`, `chat_datetime`, `from_uid`, `to_uid`, `from_aid`, `to_aid`, `chat_file`) VALUES
(1, 'HEy', '2025-09-21 09:12:06', 9, 0, 0, 1, ''),
(2, 'HEy', '2025-09-21 09:16:50', 0, 9, 1, 0, ''),
(3, 'HEy', '2025-09-21 16:25:23', 9, 0, 0, 1, ''),
(4, 'Hey', '2025-09-21 16:26:13', 0, 9, 3, 0, ''),
(5, 'HI', '2025-09-21 16:26:20', 9, 0, 0, 3, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(60) NOT NULL,
  `complaint_content` varchar(200) NOT NULL,
  `complaint_date` varchar(20) NOT NULL,
  `complaint_reply` varchar(200) NOT NULL,
  `complaint_status` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customwork`
--

CREATE TABLE `tbl_customwork` (
  `customwork_id` int(11) NOT NULL,
  `customwork_content` varchar(300) NOT NULL,
  `customwork_date` varchar(20) NOT NULL,
  `customwork_status` int(11) NOT NULL DEFAULT 0,
  `customwork_file` varchar(255) NOT NULL,
  `customwork_amount` int(11) NOT NULL,
  `worktype_id` int(11) NOT NULL,
  `architect_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customwork`
--

INSERT INTO `tbl_customwork` (`customwork_id`, `customwork_content`, `customwork_date`, `customwork_status`, `customwork_file`, `customwork_amount`, `worktype_id`, `architect_id`, `user_id`) VALUES
(1, 'A 2500 sqft residential home of 3BHK', '2025-09-12', 0, '', 0, 1, 1, 6),
(2, 'Hey', '2025-09-21', 5, 'bouqet.jpg', 100000, 1, 3, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(2, 'Kollam'),
(3, 'Idukki'),
(6, 'Pathanamthitta'),
(7, 'Ernakulam'),
(11, 'Kottayam'),
(14, 'Trivandrum'),
(15, 'Calicut'),
(16, 'Malappuram'),
(17, 'Kannur'),
(18, 'Thrissur'),
(19, 'Kasargod'),
(20, 'palakkad'),
(21, 'Wayanad'),
(22, 'Alappuzha');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(11) NOT NULL,
  `gallery_file` varchar(255) NOT NULL,
  `work_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`gallery_id`, `gallery_file`, `work_id`) VALUES
(6, 'Brochure.png', 1),
(7, 'website-design-16-20241121-8236349.webp', 1),
(9, 'olive-passive-house-demo-architects_2.jpg', 0),
(10, 'olive-passive-house-demo-architects_2.jpg', 0),
(11, 'olive house.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(25) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(2, 'Thiruvalla', 6),
(3, 'Chadayamangalam', 2),
(4, 'Vytila', 7),
(9, 'Muvattupuzha', 7),
(10, 'Thodupuzha', 3),
(12, 'Sulthan Bethery', 12),
(13, 'Karunagappally', 2),
(14, 'Anchal', 0),
(15, 'Nilamel', 0),
(16, 'Thodupuzha', 3),
(17, 'Vagamon', 0),
(18, 'Munnar', 3),
(20, 'agkag', 0),
(21, 'Kozhenchery', 6),
(22, 'Aluva', 7),
(23, 'Trippunitara', 7),
(24, 'Pala', 11),
(25, 'Kanjirappally', 11),
(26, 'Mundakkayam', 0),
(27, 'Karette', 14),
(28, 'Kovalam', 14),
(29, 'Kappad', 15),
(30, 'Vadakara', 15),
(31, 'Perinthalmanna', 16),
(32, 'Nilamboor', 16);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(300) NOT NULL,
  `rating_datetime` varchar(50) NOT NULL,
  `rating_data` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `architect_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_datetime`, `rating_data`, `user_id`, `architect_id`) VALUES
(1, 'hey', '2025-09-18 12:12:45', 4, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(25) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_contact` varchar(10) NOT NULL,
  `user_address` varchar(60) NOT NULL,
  `user_photo` varchar(200) NOT NULL,
  `user_password` varchar(20) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_photo`, `user_password`, `place_id`) VALUES
(1, 'Sooraj', 'sooraj7687', '56546365', 'ajhuieahiufhi', 'Ogive-2.png', 'gsas', 0),
(4, 'Aswin K J', 'aswinkj.bca23@dcschool.net', '9846565473', 'KJ Alappuza', 'Green and Yellow Illustration Zero Waste Presentation (2).jpg', 'aswinkj123', 9),
(5, 'Archana O P', 'archana.bca23@scschool.net', '7012471005', 'PonniKKuttan Sulthan Bethery', 'data collection of census and sampling.jpg', 'opkkuttan', 12),
(6, 'Gautham Krishna', 'Gauthamk0089@gmail.com', '5864157599', 'A. B. Corporation, 10/245, M.G. Road, Ernakulam, Kochi – 682', 'Gauthamm.jpg', 'gautham123', 4),
(7, 'Hari Krishnan', 'harikrishnan@gmail.com', '8795864425', 'Lilly Market Road East Side, Alappuzha North, Aryad South Pa', 'hari.avif', 'itsme', 0),
(8, 'Aswin K J', 'aswinkjayan2002@gmail.com', '7854125598', 'Railway station, Kottayam', 'Aswinkj.jpj.jfif', 'aswinkj789', 24),
(9, 'Binil Biju', 'binilbiju@gmail.com', '9578415584', 'Adoor full', 'binilbiju.png', 'dumbsterbinil', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_work`
--

CREATE TABLE `tbl_work` (
  `work_id` int(11) NOT NULL,
  `work_title` varchar(100) NOT NULL,
  `work_content` varchar(300) NOT NULL,
  `work_photo` varchar(255) NOT NULL,
  `worktype_id` int(11) NOT NULL,
  `architect_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_work`
--

INSERT INTO `tbl_work` (`work_id`, `work_title`, `work_content`, `work_photo`, `worktype_id`, `architect_id`) VALUES
(1, 'House', 'Architectural work involves planning, designing, and overseeing the construction of buildings, ensuring they are functional, aesthetically pleasing, and meet the needs of their users. ', 'bloco-arquitetos-06.jpg', 1, 3),
(5, 'Olive Passive House', 'Tucked into the Catskills woods, the Olive Passive House is a monolith with voids articulately chosen to optimize views, light, and privacy. The South-facing elevation is carved at an angle towards the East, framing the view of the pond while reducing the solar heat gain in the summer months.', 'olive-passive-house-demo-architects_2.jpg', 10, 1),
(6, 'Bridging the Gap: Blending Traditional Interior Design with Modern Elegance', 'A seamless fusion of traditional interior design with modern elements creates a home that is both unique and timeless. By integrating traditional home design into your contemporary spaces, you can create a harmonious aesthetic that’s rooted in history and aligned with modern living.\r\n\r\n \r\n\r\n \r\n\r\nUnd', 'traditional interior luxury.jpg', 1, 2),
(7, 'Warehouse Design', 'Data warehouse architecture consists of planning, designing, constructing, and managing daily operational processes for how data is used for organizational intelligence and decision support. A data warehouse architecture helps create a single source of truth for large volumes of data derived from va', 'warehouse.jpg', 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_worktype`
--

CREATE TABLE `tbl_worktype` (
  `worktype_id` int(11) NOT NULL,
  `worktype_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_worktype`
--

INSERT INTO `tbl_worktype` (`worktype_id`, `worktype_name`) VALUES
(1, 'Interior Designing'),
(3, 'Residential villa'),
(4, 'Commercial'),
(5, 'Industrial'),
(6, 'Landscape designing'),
(7, 'Historic restoration'),
(8, 'Educational'),
(9, 'Healthcare'),
(10, 'sustainable archhitecture'),
(11, 'Urban Design'),
(12, 'Domestic');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_architect`
--
ALTER TABLE `tbl_architect`
  ADD PRIMARY KEY (`architect_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  ADD PRIMARY KEY (`chat_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_customwork`
--
ALTER TABLE `tbl_customwork`
  ADD PRIMARY KEY (`customwork_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_work`
--
ALTER TABLE `tbl_work`
  ADD PRIMARY KEY (`work_id`);

--
-- Indexes for table `tbl_worktype`
--
ALTER TABLE `tbl_worktype`
  ADD PRIMARY KEY (`worktype_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_architect`
--
ALTER TABLE `tbl_architect`
  MODIFY `architect_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_chat`
--
ALTER TABLE `tbl_chat`
  MODIFY `chat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_customwork`
--
ALTER TABLE `tbl_customwork`
  MODIFY `customwork_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_work`
--
ALTER TABLE `tbl_work`
  MODIFY `work_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_worktype`
--
ALTER TABLE `tbl_worktype`
  MODIFY `worktype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
