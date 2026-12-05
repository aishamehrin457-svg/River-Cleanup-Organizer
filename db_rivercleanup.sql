-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2024 at 09:33 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rivercleanup`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_addevent`
--

CREATE TABLE `tbl_addevent` (
  `event_id` int(10) NOT NULL,
  `event_name` varchar(30) NOT NULL,
  `event_date` date NOT NULL,
  `event_details` varchar(500) NOT NULL,
  `event_address` varchar(50) NOT NULL,
  `request_id` int(10) NOT NULL,
  `vh_id` int(10) NOT NULL,
  `event_status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_addevent`
--

INSERT INTO `tbl_addevent` (`event_id`, `event_name`, `event_date`, `event_details`, `event_address`, `request_id`, `vh_id`, `event_status`) VALUES
(9, 'Cleaning', '2024-11-29', 'Cleaning process ', 'Palakam,aluva,Ernakulam', 13, 5, '1'),
(10, 'Cleaning', '2024-12-07', 'There is a contaminated river that flows in palakkattuthazam that need to clean for our children.', 'palakkatuthazhm under the bridge Perumbavoor po er', 13, 6, '1'),
(11, 'CleaningRiver', '2024-12-20', 'A river in sulthan bathery is very contaminated with plastics and food waste.So we have to clean as possible.', 'Aisha mansil nera bathery road po sulthan bathery ', 14, 5, '1'),
(12, 'CleaningAnchuthengu', '2024-12-21', 'River is contaminated with plastic waste and factory waste', 'The river is between Veli lake and Anjengo beach i', 15, 7, '1'),
(13, 'CleaningRiver', '2024-12-30', 'River is covered with plastic wastes', 'Near Parappar in Thenmala, which lies along the Tr', 16, 6, '1'),
(14, 'CleaningRiver', '2024-12-29', 'There are so many waste including plastic waste.', 'Kallada River,Punnappra region,Kollam', 17, 7, '1'),
(15, 'Cleaning', '2024-12-28', 'near varkala beach there where waste', 'near varkala beach', 18, 7, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(40) NOT NULL,
  `admin_email` varchar(40) NOT NULL,
  `admin_password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(15, 'Anagha Suresh', 'aj@gmail.com', '6789'),
(16, 'Aisha mehrin', 'as@gmail.com', '0987'),
(17, 'Rubika v nair', 'rv@gmail.com', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(10) NOT NULL,
  `complaint_title` varchar(40) NOT NULL,
  `complaint_content` varchar(50) NOT NULL,
  `complaint_reply` varchar(30) NOT NULL,
  `complaint_status` int(10) NOT NULL DEFAULT 0,
  `complaint_date` date NOT NULL,
  `volunteer_id` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `vh_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_reply`, `complaint_status`, `complaint_date`, `volunteer_id`, `user_id`, `vh_id`) VALUES
(16, 'Malfunction ', 'not working properly ', '', 0, '0000-00-00', 27, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(35, 'Thiruvananthapuram '),
(36, 'Kollam'),
(52, 'Pathanamthitta '),
(53, 'Allapuzha'),
(54, 'Kottayam'),
(55, 'Idukki'),
(56, 'Ernakulam '),
(57, 'Thrissur'),
(58, 'Palakkad'),
(59, 'Malappuram '),
(60, 'Kozhikode '),
(61, 'Wayanad'),
(62, 'Kannur'),
(63, 'Kasaragod ');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_experience`
--

CREATE TABLE `tbl_experience` (
  `experience_id` int(10) NOT NULL,
  `experience_content` varchar(50) NOT NULL,
  `event_id` int(10) NOT NULL,
  `volunteer_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_experience`
--

INSERT INTO `tbl_experience` (`experience_id`, `experience_content`, `event_id`, `volunteer_id`) VALUES
(33, 'River clean in wayanad\r\n  its a good experience ', 0, 23),
(35, 'great experience ', 14, 27),
(37, 'ufgurgr', 14, 28);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(10) NOT NULL,
  `gallery_image` varchar(200) NOT NULL,
  `gallery_caption` varchar(40) NOT NULL,
  `event_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`gallery_id`, `gallery_image`, `gallery_caption`, `event_id`) VALUES
(4, 'river.jpg', 'Cleaning process', 5),
(5, 'back-waters-kerala-india-river_24859-660.avif', 'Collecting waste', 10),
(6, 's-4.jpg', 'Make healthy river', 10);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_location`
--

CREATE TABLE `tbl_location` (
  `location_id` int(10) NOT NULL,
  `location_name` varchar(30) NOT NULL,
  `place_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_location`
--

INSERT INTO `tbl_location` (`location_id`, `location_name`, `place_id`) VALUES
(14, 'Bathery', 28),
(15, 'Palakam', 26),
(16, 'Kuttamaseri', 27),
(17, 'Meenangadi', 28),
(18, 'Anchuthengu', 30),
(19, 'near varkala beach', 31),
(20, 'Ashtamudi Lake', 34),
(21, 'Punnappra region', 35),
(22, 'P.O Junction', 37);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_participant`
--

CREATE TABLE `tbl_participant` (
  `participant_id` int(10) NOT NULL,
  `event_id` int(10) NOT NULL,
  `volunteer_id` int(10) NOT NULL,
  `participant_status` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_participant`
--

INSERT INTO `tbl_participant` (`participant_id`, `event_id`, `volunteer_id`, `participant_status`) VALUES
(11, 12, 26, ''),
(12, 14, 27, ''),
(13, 14, 28, ''),
(14, 16, 27, ''),
(15, 12, 27, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(10) NOT NULL,
  `place_name` varchar(30) NOT NULL,
  `district_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(30, 'Thiruvananthapuram city', 35),
(31, 'Varkala', 35),
(32, 'Karamana', 35),
(34, 'Kollam city', 36),
(35, 'Punnappra', 36),
(36, 'Chavara', 36),
(37, 'Muvattupuzha', 56);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

CREATE TABLE `tbl_request` (
  `request_id` int(10) NOT NULL,
  `request_content` varchar(40) NOT NULL,
  `user_id` int(10) NOT NULL,
  `location_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_request`
--

INSERT INTO `tbl_request` (`request_id`, `request_content`, `user_id`, `location_id`) VALUES
(13, 'There is some waste material in our rive', 21, 15),
(14, 'Can you please clean the river because i', 21, 14),
(15, 'Can you please clean the river near Thri', 24, 18),
(16, 'I hope this message finds you well. I am', 22, 20),
(17, 'Can you please clean the river ', 24, 21),
(18, 'here there is river that is not clean ', 25, 19),
(19, 'fdasfs', 25, 18);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review`
--

CREATE TABLE `tbl_review` (
  `review_id` int(10) NOT NULL,
  `review_content` varchar(50) NOT NULL,
  `review_date` date NOT NULL,
  `volunteer_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(10) NOT NULL,
  `user_name` varchar(30) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_password` varchar(30) NOT NULL,
  `user_contact` varchar(60) NOT NULL,
  `user_address` varchar(5000) NOT NULL,
  `user_gender` varchar(50) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_password`, `user_contact`, `user_address`, `user_gender`, `place_id`) VALUES
(21, 'Max', 'max@gmail.com', 'Max123456', '9446789654', 'Parakkal house', 'Male', 28),
(22, 'Sam', 'sam@gmail.com', 'Sam123sam', '8129008765', 'Arakkal house', 'Male', 26),
(24, 'Mary Jane', 'mary@gmail.com', 'MARYjane123', '9446523448', 'Mary villa', 'Female', 30),
(25, 'John', 'john@gmail.com', 'John1234', '9876543786', 'john villa', 'Male', 31);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_volunteer`
--

CREATE TABLE `tbl_volunteer` (
  `volunteer_id` int(10) NOT NULL,
  `volunteer_name` varchar(30) NOT NULL,
  `volunteer_email` varchar(40) NOT NULL,
  `volunteer_contact` int(10) NOT NULL,
  `volunteer_address` varchar(30) NOT NULL,
  `volunteer_password` varchar(20) NOT NULL,
  `volunteer_photo` varchar(300) NOT NULL,
  `volunteer_proof` varchar(300) NOT NULL,
  `volunteer_gender` varchar(10) NOT NULL,
  `volunteer_dob` date NOT NULL,
  `volunteer_status` int(105) NOT NULL DEFAULT 0,
  `place_id` int(10) NOT NULL,
  `volunteer_cs` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_volunteer`
--

INSERT INTO `tbl_volunteer` (`volunteer_id`, `volunteer_name`, `volunteer_email`, `volunteer_contact`, `volunteer_address`, `volunteer_password`, `volunteer_photo`, `volunteer_proof`, `volunteer_gender`, `volunteer_dob`, `volunteer_status`, `place_id`, `volunteer_cs`) VALUES
(27, 'Jack', 'jack@gmail.com', 2147483647, 'Jack Villa', 'Jack1234', 'Screenshot 2024-07-31 150955.png', 'Screenshot 2024-07-28 153700.png', 'Male', '2000-10-09', 1, 31, '(Eg-Criteria: above age 18,Skills:swimming)'),
(28, 'Lola', 'lola@gmail.com', 2147483647, 'lola villa', 'Lola1234', 'Screenshot 2024-07-13 162535.png', 'Screenshot 2024-07-13 163241.png', 'Female', '1990-03-09', 2, 31, '(Eg-Criteria: above age 18,Skills:swimming)'),
(29, 'Alan shaji', 'alan@gmail.com', 2147483647, 'Alan villa', 'Alan3456', 'Screenshot 2024-07-31 150955.png', 'Screenshot 2024-07-31 151019.png', 'Male', '1998-09-20', 0, 31, 'I am above 18 and have excellent swimming skills');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_volunteerhead`
--

CREATE TABLE `tbl_volunteerhead` (
  `vh_id` int(10) NOT NULL,
  `vh_name` varchar(30) NOT NULL,
  `vh_email` varchar(30) NOT NULL,
  `vh_contact` varchar(10) NOT NULL,
  `vh_password` varchar(30) NOT NULL,
  `vh_address` varchar(50) NOT NULL,
  `district_id` int(10) NOT NULL,
  `vh_photo` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_volunteerhead`
--

INSERT INTO `tbl_volunteerhead` (`vh_id`, `vh_name`, `vh_email`, `vh_contact`, `vh_password`, `vh_address`, `district_id`, `vh_photo`) VALUES
(5, 'Diana', 'diana@gmail.com', '9445231445', '9445231445', 'Puthanpurakkal', 37, 'Screenshot 2024-07-31 151054.png'),
(6, 'Fidha Fathima', 'fidha@gmail.com', '8089223754', 'Fidha123', 'Pallathuparayil', 42, 'Screenshot 2024-07-31 151037.png'),
(7, 'Rohit Madav', 'rohit@gmail.com', '9445231445', 'Rohit@123', 'Rohit Villa', 35, 'Screenshot 2024-07-31 151019.png'),
(8, 'Veena Menon', 'veena@gmail.com', '9445231446', 'Veena345', '123 Ocean View Road,\r\nKollam, Kerala - 691001', 36, 'Veena Menon photo.webp'),
(9, 'Abel Mathew', 'abel@gmail.com', '9445231447', 'Abel1234', 'Abel Villa, Church Road\r\nThiruvalla\r\nPathanamthitt', 52, 'Screenshot 2024-07-31 151141.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_addevent`
--
ALTER TABLE `tbl_addevent`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  ADD PRIMARY KEY (`experience_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_location`
--
ALTER TABLE `tbl_location`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `tbl_participant`
--
ALTER TABLE `tbl_participant`
  ADD PRIMARY KEY (`participant_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_request`
--
ALTER TABLE `tbl_request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `tbl_review`
--
ALTER TABLE `tbl_review`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_volunteer`
--
ALTER TABLE `tbl_volunteer`
  ADD PRIMARY KEY (`volunteer_id`);

--
-- Indexes for table `tbl_volunteerhead`
--
ALTER TABLE `tbl_volunteerhead`
  ADD PRIMARY KEY (`vh_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_addevent`
--
ALTER TABLE `tbl_addevent`
  MODIFY `event_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_experience`
--
ALTER TABLE `tbl_experience`
  MODIFY `experience_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_location`
--
ALTER TABLE `tbl_location`
  MODIFY `location_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tbl_participant`
--
ALTER TABLE `tbl_participant`
  MODIFY `participant_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tbl_request`
--
ALTER TABLE `tbl_request`
  MODIFY `request_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_review`
--
ALTER TABLE `tbl_review`
  MODIFY `review_id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_volunteer`
--
ALTER TABLE `tbl_volunteer`
  MODIFY `volunteer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_volunteerhead`
--
ALTER TABLE `tbl_volunteerhead`
  MODIFY `vh_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
