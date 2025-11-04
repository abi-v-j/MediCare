-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 01:20 PM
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
-- Database: `db_medicare`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(60) NOT NULL,
  `admin_email` varchar(60) NOT NULL,
  `admin_password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'sai', 'saitheerthak@gmail.com', 'saik');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_date` varchar(500) NOT NULL,
  `booking_amount` int(11) NOT NULL,
  `booking_status` int(11) NOT NULL,
  `consultation_id` int(11) NOT NULL,
  `medicalshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_amount`, `booking_status`, `consultation_id`, `medicalshop_id`) VALUES
(27, '2025-11-04', 100, 6, 18, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `cart_quantity` int(11) NOT NULL DEFAULT 1,
  `medicine_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `cart_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cart_quantity`, `medicine_id`, `booking_id`, `cart_status`) VALUES
(13, 10, 10, 27, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_subject` varchar(500) NOT NULL,
  `complaint_details` varchar(500) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint_status` varchar(1000) DEFAULT '0',
  `complaint_reply` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_subject`, `complaint_details`, `user_id`, `complaint_status`, `complaint_reply`) VALUES
(1, 'sdfghjkl', 'sdfghjkl', 1, '1', 'ok i manage'),
(2, 'qwertyuioppoihgfxzxcb', 'qwertyuiutdsdfhjkjhgvbnmnb ', 2, '0', ''),
(3, 'doctors', '9876rtyjkjnb ', 3, '1', 'dfghjsbvghj');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_consultation`
--

CREATE TABLE `tbl_consultation` (
  `consultation_id` int(11) NOT NULL,
  `consultation_date` varchar(1000) NOT NULL,
  `consultation_todate` varchar(1000) NOT NULL,
  `consultation_reason` varchar(1000) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `consultation_status` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `patience_id` int(11) NOT NULL,
  `consultation_prescription` varchar(1000) NOT NULL,
  `consultation_link` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_consultation`
--

INSERT INTO `tbl_consultation` (`consultation_id`, `consultation_date`, `consultation_todate`, `consultation_reason`, `slot_id`, `consultation_status`, `doctor_id`, `patience_id`, `consultation_prescription`, `consultation_link`) VALUES
(7, '', '2025-10-07', 'pimples,under eye dark circles', 6, 2, 2, 5, 'kozicare day/night\r\nniacenimade day/night', 'https://meet.google.com/gic-dcxz-dtt'),
(8, '', '2025-10-07', 'Allergy', 10, 2, 2, 6, 'Foracoat', 'https://meet.google.com/gic-dcxz-dtt'),
(9, '', '2025-10-07', 'feverr,allergy', 11, 2, 1, 7, 'peracetamol', 'https://meet.google.com/bbj-zoxm-qcx'),
(10, '', '2025-10-07', 'dust allergy', 12, 1, 1, 8, '', 'https://meet.google.com/btw-vrri-bfa'),
(11, '', '2025-10-07', 'More Heart beating', 13, 2, 3, 9, 'Dolo', 'https://meet.google.com/tvg-dkph-kfc'),
(12, '', '2025-10-08', 'Leg pain', 14, 2, 2, 10, 'peracetamol 3', 'https://meet.google.com/mvj-wzio-nxi'),
(13, '', '2025-10-09', 'feverr', 15, 2, 2, 11, 'peracetamol', 'https://meet.google.com/vfu-bmsn-uob'),
(14, '', '2025-10-09', 'feverr', 14, 2, 2, 12, 'dolo', 'https://meet.google.com/cuz-naqb-yub'),
(15, '', '2025-11-03', 'feverr', 16, 0, 4, 13, '', ''),
(16, '', '2025-11-04', 'feverr', 17, 2, 4, 14, 'dolo,foracoat,glutathayone tablet', 'https://meet.google.com/cvq-hbgo-rzk'),
(17, '', '2025-11-04', 'feverrr', 5, 2, 1, 15, 'dolo', 'https://meet.google.com/vix-vpkb-amm'),
(18, '', '2025-11-04', 'feverr', 18, 2, 1, 16, 'peracetamol', 'https://meet.google.com/miu-eubg-mph');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_department`
--

CREATE TABLE `tbl_department` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_department`
--

INSERT INTO `tbl_department` (`department_id`, `department_name`) VALUES
(1, 'General Medicine'),
(2, 'Cardiologist'),
(3, 'Dermatolagist'),
(4, 'Neurologist');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'kannur'),
(2, 'kozhikode'),
(3, 'kottayam'),
(4, 'malappuram'),
(5, 'thrissur'),
(6, 'ernakulam'),
(7, 'alappuzha'),
(8, 'idukki');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_doctor`
--

CREATE TABLE `tbl_doctor` (
  `doctor_id` int(11) NOT NULL,
  `doctor_name` varchar(1000) NOT NULL,
  `doctor_email` varchar(1000) NOT NULL,
  `doctor_contact` varchar(1000) NOT NULL,
  `doctor_address` varchar(1000) NOT NULL,
  `doctor_photo` varchar(1000) NOT NULL,
  `doctor_proof` varchar(1000) NOT NULL,
  `department_id` int(11) NOT NULL,
  `doctor_password` varchar(1000) NOT NULL,
  `doctor_status` int(11) NOT NULL DEFAULT 0,
  `doctor_type` int(11) NOT NULL DEFAULT 0,
  `doctor_url` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_doctor`
--

INSERT INTO `tbl_doctor` (`doctor_id`, `doctor_name`, `doctor_email`, `doctor_contact`, `doctor_address`, `doctor_photo`, `doctor_proof`, `department_id`, `doctor_password`, `doctor_status`, `doctor_type`, `doctor_url`) VALUES
(1, 'Faaridha', 'fari@gamil.com', '9988774455', 'fari house manjapetty po perumbavoorr', 'Doctor Lady.jpeg', 'sslc.jpg', 1, 'Faaridha1234', 1, 1, ''),
(2, 'Samiyya', 'sami@gmail.com', '9955663321', 'tharayil parambil house perumbavoor po ernakulam', '🤍.jpeg', 'sslc.jpg', 3, 'Sami1234', 1, 0, ''),
(3, 'Anumol', 'anu@gmail.com', '9567847883', 'sree priya pallikunnu po kannur', 'anuuu.jpg', 'sslc.jpg', 2, 'Anumol1234', 1, 1, ''),
(4, 'Sneha', 'sneha@gmail.com', '9496518826', 'snehatheeram', 'Screenshot 2025-11-02 230443.png', 'Screenshot 2025-11-02 230708.png', 1, 'Sneha1234', 1, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_experience`
--

CREATE TABLE `tbl_experience` (
  `experience_id` int(11) NOT NULL,
  `experience_description` varchar(1000) NOT NULL,
  `doctor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_experience`
--

INSERT INTO `tbl_experience` (`experience_id`, `experience_description`, `doctor_id`) VALUES
(1, 'working on aster mims', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(1000) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medicalshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `user_id`, `doctor_id`, `medicalshop_id`) VALUES
(1, 'Easy to maintain', 1, 0, 0),
(2, 'friendly', 3, 4, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicalshop`
--

CREATE TABLE `tbl_medicalshop` (
  `medicalshop_id` int(11) NOT NULL,
  `medicalshop_name` varchar(1000) NOT NULL,
  `medicalshop_email` varchar(1000) NOT NULL,
  `medicalshop_contact` varchar(1000) NOT NULL,
  `medicalshop_address` varchar(1000) NOT NULL,
  `medicalshop_photo` varchar(1000) NOT NULL,
  `medicalshop_proof` varchar(1000) NOT NULL,
  `medicalshop_license` varchar(1000) NOT NULL,
  `medicalshop_password` varchar(1000) NOT NULL,
  `place_id` int(11) NOT NULL,
  `medicalshop_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_medicalshop`
--

INSERT INTO `tbl_medicalshop` (`medicalshop_id`, `medicalshop_name`, `medicalshop_email`, `medicalshop_contact`, `medicalshop_address`, `medicalshop_photo`, `medicalshop_proof`, `medicalshop_license`, `medicalshop_password`, `place_id`, `medicalshop_status`) VALUES
(1, 'CJ Medicals', 'cj@gmail.com', '9567040029', 'cj medicals thalap kannur', 'Screenshot 2025-09-21 225056.png', 'sslc.jpg', 'plustwo.jpg', 'Cjmedicals1234', 1, 1),
(2, 'Neethi Medicals', 'neethi@gamil.com', '9496518826', 'Neethi medicals caltex kannur', 'Screenshot 2025-09-21 225148.png', 'sslc.jpg', 'plustwo.jpg', 'Neethi1234', 2, 1),
(3, 'Apolo Pharmacy', 'apolo@gmail.com', '9994442226', 'apolopharmacy parapanangadi,kozhikode', 'Screenshot 2025-11-01 190938.png', 'Screenshot 2025-11-02 230708.png', 'Screenshot 2025-11-02 231448.png', 'Apolo1234', 14, 1),
(4, 'Abiss Pharmacy', 'abi@gmail.com', '9632587412', 'abiss pharmacy muvattupuzha ernakulam', 'Screenshot 2025-11-01 190914.png', 'Screenshot 2025-11-02 230708.png', 'Screenshot 2025-11-02 231448.png', 'Abiss1234', 7, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_medicine`
--

CREATE TABLE `tbl_medicine` (
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(500) NOT NULL,
  `medicine_photo` varchar(500) NOT NULL,
  `medicine_description` varchar(1000) NOT NULL,
  `medicine_price` varchar(500) NOT NULL,
  `medicalshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_medicine`
--

INSERT INTO `tbl_medicine` (`medicine_id`, `medicine_name`, `medicine_photo`, `medicine_description`, `medicine_price`, `medicalshop_id`) VALUES
(1, 'foracoat', 'Screenshot 2025-09-23 143139.png', 'allergy,asma', '650', 1),
(2, 'peracetamol', 'Screenshot 2025-09-21 224551.png', 'feverr', '10', 1),
(3, 'modelukast', 'Screenshot 2025-09-21 224749.png', 'Allergy', '20', 1),
(4, 'Dolo', 'Screenshot 2025-09-21 224749.png', 'Headache', '25', 2),
(5, 'Aerocort ', 'Screenshot 2025-09-23 143139.png', ' Bottle of 200 Metered Doses Inhaler', '300', 2),
(6, 'Levolin ', 'Screenshot 2025-10-07 171807.png', 'Bottle of 200 Metered Doses Inhaler', '350', 2),
(7, 'Peracetamol', 'Screenshot 2025-09-21 224551.png', 'pain relief and fever. ', '15', 2),
(8, 'PLIX Glutathione Tablets ', 'Screenshot 2025-10-07 172242.png', ' Vitamin C For Clear And Youthful Skin (Pack Of 1, Strawberry) | 15 Collagen Supplements', '600', 2),
(9, 'Boroline', 'Screenshot 2025-11-02 234300.png', 'Boroline - Tube of 20 gm Antiseptic Ayurvedic Cream', '41', 3),
(10, 'Peracetamol', 'Screenshot 2025-11-02 234001.png', 'Paracip 500 - Strip of 10 Tablets', '10', 3),
(11, 'Dolo', 'Screenshot 2025-11-02 233854.png', 'Dolo-650 - Strip of 15 Tablets', '30', 3),
(12, 'Foracoat', 'Screenshot 2025-09-23 143139.png', 'FORACORT 200MCG SYNCHROBREATHE - Bottle of 120 Metered Doses Inhaler', '500', 3),
(13, 'Chicnutrix Glow', 'Screenshot 2025-10-07 172242.png', 'Chicnutrix Glow- 20 Effervescent Tablets| Japanese Glutathione & Vit. C| Antioxidants for clear, glowing skin| Sugar-free, Strawberry-lemon flavour', '1200', 3),
(14, 'Volini Maxx Advanced Pain Relief Spray', 'Screenshot 2025-11-02 235343.png', 'Volini Maxx Advanced Pain Relief Spray 55g/78.8ml - Extra Strength Formula for Severe Pain with Diclofenac Diethylamine', '200', 3),
(15, 'modalukast', 'Screenshot 2025-09-21 224551.png', 'allergy', '25', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_patience`
--

CREATE TABLE `tbl_patience` (
  `patience_id` int(11) NOT NULL,
  `patience_name` varchar(1000) NOT NULL,
  `patience_age` varchar(1000) NOT NULL,
  `patience_gender` varchar(1000) NOT NULL,
  `patience_height` varchar(1000) NOT NULL,
  `patience_weight` varchar(1000) NOT NULL,
  `patience_allergy` varchar(1000) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_patience`
--

INSERT INTO `tbl_patience` (`patience_id`, `patience_name`, `patience_age`, `patience_gender`, `patience_height`, `patience_weight`, `patience_allergy`, `user_id`) VALUES
(15, 'Sulfiya', '25', 'Female', '150', '53', 'Noooo', 2),
(16, 'satheeshan', '55', 'Male', '160', '65', 'noooo', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(60) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(1, 'pallikunnu', 1),
(2, 'azhikode', 1),
(3, 'thaliparambu', 1),
(4, 'payambalam', 1),
(5, 'cherthala', 7),
(6, 'ambalapuzha', 7),
(7, 'muvattupuzha', 6),
(8, 'kothamangalam', 6),
(9, 'perumbavoor', 6),
(10, 'aluva', 6),
(11, 'ramakkalmedu', 8),
(12, 'kattapana', 8),
(13, 'kappad', 2),
(14, 'parappanangadi', 2),
(15, 'tirur', 4),
(16, 'tanur', 4),
(17, 'guruvayoor', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_value` int(11) NOT NULL,
  `rating_comment` varchar(1000) NOT NULL,
  `rating_date` varchar(250) NOT NULL,
  `user_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `medicalshop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_value`, `rating_comment`, `rating_date`, `user_id`, `doctor_id`, `medicalshop_id`) VALUES
(1, 5, 'good doctor', '2025-11-04 00:21:32', 3, 16, 0),
(2, 5, 'good performance', '2025-11-04 16:23:31', 1, 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_slote`
--

CREATE TABLE `tbl_slote` (
  `slot_id` int(11) NOT NULL,
  `slot_fromtime` varchar(500) NOT NULL,
  `slot_totime` varchar(500) NOT NULL,
  `doctor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_slote`
--

INSERT INTO `tbl_slote` (`slot_id`, `slot_fromtime`, `slot_totime`, `doctor_id`) VALUES
(1, '02:00', '03:00', 1),
(2, '05:30', '07:00', 1),
(3, '11:39', '11:45', 1),
(4, '23:41', '23:45', 1),
(5, '15:00', '16:00', 1),
(6, '16:52', '19:55', 2),
(7, '21:00', '01:00', 2),
(8, '15:00', '16:00', 2),
(9, '10:30', '11:00', 2),
(10, '17:32', '20:35', 2),
(11, '18:59', '20:00', 1),
(12, '20:03', '22:06', 1),
(13, '22:51', '23:00', 3),
(14, '12:28', '14:30', 2),
(15, '13:27', '14:27', 2),
(16, '15:25', '15:40', 4),
(17, '00:15', '00:25', 4),
(18, '16:01', '16:10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(11) NOT NULL,
  `stock_count` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `stock_date` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_count`, `medicine_id`, `stock_date`) VALUES
(1, 600, 1, '2025-10-07'),
(2, 1000, 2, '2025-10-07'),
(3, 500, 3, '2025-10-07'),
(4, 6000, 4, '2025-10-07'),
(5, 900, 5, '2025-10-07'),
(6, 15, 7, '2025-10-07'),
(7, 5000, 9, '2025-11-02'),
(8, 10000, 10, '2025-11-02'),
(9, 2000, 10, '2025-11-02'),
(10, 2000, 11, '2025-11-02'),
(11, 60, 12, '2025-11-02'),
(12, 11200, 13, '2025-11-02'),
(13, 35, 14, '2025-11-02'),
(14, 100, 15, '2025-11-04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(60) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(60) NOT NULL,
  `user_email` varchar(60) NOT NULL,
  `user_contact` varchar(60) NOT NULL,
  `user_address` varchar(60) NOT NULL,
  `user_gender` varchar(60) NOT NULL,
  `user_dob` varchar(60) NOT NULL,
  `user_photo` varchar(500) NOT NULL,
  `user_password` varchar(60) NOT NULL,
  `place_id` int(11) NOT NULL,
  `user_sqn` varchar(250) NOT NULL,
  `user_answer` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `user_gender`, `user_dob`, `user_photo`, `user_password`, `place_id`, `user_sqn`, `user_answer`) VALUES
(1, 'Jyothis s', 'jo@gmail.com', '9567347719', 'jovia house kannur po kannur 670015', 'Male', '2005-01-27', 'IMG-20210726-WA0117.jpg', 'Joiva2701', 2, 'favourite food', 'biriyani'),
(2, 'Sulu', 'su@gmail.com', '9633469705', 'vakattu house vennala po ernakulam ', 'Female', '2005-08-21', 'sulu.jpg', 'Sulu1234', 10, 'favourite flower', 'rose'),
(3, 'Nilu', 'nilu@gmail.com', '7356489808', 'nila house ', 'Female', '2006-01-27', 'me.jpg', 'Nila1234', 14, 'favourite flower', 'rose');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_consultation`
--
ALTER TABLE `tbl_consultation`
  ADD PRIMARY KEY (`consultation_id`);

--
-- Indexes for table `tbl_department`
--
ALTER TABLE `tbl_department`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_doctor`
--
ALTER TABLE `tbl_doctor`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  ADD PRIMARY KEY (`experience_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_medicalshop`
--
ALTER TABLE `tbl_medicalshop`
  ADD PRIMARY KEY (`medicalshop_id`);

--
-- Indexes for table `tbl_medicine`
--
ALTER TABLE `tbl_medicine`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `tbl_patience`
--
ALTER TABLE `tbl_patience`
  ADD PRIMARY KEY (`patience_id`);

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
-- Indexes for table `tbl_slote`
--
ALTER TABLE `tbl_slote`
  ADD PRIMARY KEY (`slot_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_consultation`
--
ALTER TABLE `tbl_consultation`
  MODIFY `consultation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_department`
--
ALTER TABLE `tbl_department`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_doctor`
--
ALTER TABLE `tbl_doctor`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  MODIFY `experience_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_medicalshop`
--
ALTER TABLE `tbl_medicalshop`
  MODIFY `medicalshop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_medicine`
--
ALTER TABLE `tbl_medicine`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_patience`
--
ALTER TABLE `tbl_patience`
  MODIFY `patience_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_slote`
--
ALTER TABLE `tbl_slote`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
