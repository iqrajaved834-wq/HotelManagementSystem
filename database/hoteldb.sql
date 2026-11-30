-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 05:33 PM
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
-- Database: `hoteldb`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `AddBooking` (IN `p_cid` INT, IN `p_rid` INT, IN `p_pid` INT, IN `p_in` DATE, IN `p_out` DATE)   BEGIN
    DECLARE rstatus VARCHAR(20);

    SELECT rstatus INTO rstatus FROM room WHERE rid=p_rid;

    IF rstatus='available' THEN

        START TRANSACTION;

        INSERT INTO booking(cid,rid,pid,bcheckin,bcheckout,bstatus)
        VALUES(p_cid,p_rid,p_pid,p_in,p_out,'confirmed');

        UPDATE room SET rstatus='booked' WHERE rid=p_rid;

        COMMIT;

    ELSE
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT='Room not available';
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `AddCustomer` (IN `p_name` VARCHAR(200), IN `p_phone` VARCHAR(20), IN `p_cnic` VARCHAR(20), IN `p_email` VARCHAR(200), IN `p_address` VARCHAR(1000))   BEGIN
    INSERT INTO customer(cname,cphone,ccnic,cemail,caddress)
    VALUES(p_name,p_phone,p_cnic,p_email,p_address);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `AddPayment` (IN `p_inid` INT, IN `p_amount` DECIMAL(10,2), IN `p_method` VARCHAR(100), IN `p_date` DATE, IN `p_status` VARCHAR(20))   BEGIN
    INSERT INTO payment(inid,pamount,pmethod,pdate,pstatus)
    VALUES(p_inid,p_amount,p_method,p_date,p_status);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `AddUser` (IN `p_name` VARCHAR(100), IN `p_email` VARCHAR(150), IN `p_pass` VARCHAR(255), IN `p_permissions` TEXT)   BEGIN
    INSERT INTO users(uname,uemail,upass,permissions)
    VALUES(p_name,p_email,p_pass,p_permissions);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `DeleteCustomer` (IN `p_cid` INT)   BEGIN
    DELETE FROM customer WHERE cid=p_cid;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `DeleteUser` (IN `p_uid` INT)   BEGIN
    DELETE FROM users WHERE uid = p_uid;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetAllBookings` ()   BEGIN
    SELECT * FROM booking;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetAllCustomers` ()   BEGIN
    SELECT * FROM customer;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetAllUsers` ()   BEGIN
    SELECT * FROM users;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetAvailableRooms` ()   BEGIN
    SELECT * FROM room WHERE rstatus='available';
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `GetComplaints` ()   BEGIN
    SELECT * FROM complaint;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `UpdateRoomStatus` (IN `p_rid` INT, IN `p_status` VARCHAR(20))   BEGIN
    UPDATE room SET rstatus=p_status WHERE rid=p_rid;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `alogin`
--

CREATE TABLE `alogin` (
  `alid` int(11) NOT NULL,
  `aemail` varchar(200) DEFAULT NULL,
  `apassword` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alogin`
--

INSERT INTO `alogin` (`alid`, `aemail`, `apassword`) VALUES
(1, 'roshni@gmail.com', '1905rrrr');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `bid` int(11) NOT NULL,
  `cid` int(11) DEFAULT NULL,
  `rid` int(11) DEFAULT NULL,
  `pid` int(11) DEFAULT NULL,
  `bcheckin` date DEFAULT NULL,
  `bcheckout` date DEFAULT NULL,
  `bstatus` enum('confirmed','completed','cancelled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`bid`, `cid`, `rid`, `pid`, `bcheckin`, `bcheckout`, `bstatus`) VALUES
(1, 1, 1, 1, '2026-05-01', '2026-05-03', 'confirmed'),
(2, 2, 2, 2, '2026-05-02', '2026-05-03', 'completed'),
(3, 3, 3, 3, '2026-05-03', '2026-05-06', 'cancelled'),
(4, 4, 4, 3, '2026-05-04', '2026-05-07', 'confirmed'),
(5, 5, 5, 2, '2026-05-05', '2026-05-08', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `complaint`
--

CREATE TABLE `complaint` (
  `cmid` int(11) NOT NULL,
  `cid` int(11) DEFAULT NULL,
  `bid` int(11) DEFAULT NULL,
  `cmdescription` text DEFAULT NULL,
  `cstatus` enum('Pending','Resolved','Rejected') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cid` int(11) NOT NULL,
  `cname` varchar(200) DEFAULT NULL,
  `cphone` varchar(20) DEFAULT NULL,
  `ccnic` varchar(20) DEFAULT NULL,
  `cemail` varchar(200) DEFAULT NULL,
  `caddress` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cid`, `cname`, `cphone`, `ccnic`, `cemail`, `caddress`) VALUES
(1, 'Ali Khan', '03111111111', '35201-1111111-1', 'ali@gmail.com', 'Lahore'),
(2, 'Sara Ahmed', '03222222222', '35201-2222222-2', 'sara@gmail.com', 'Karachi'),
(3, 'Usman Tariq', '03333333333', '35201-3333333-3', 'usman@gmail.com', 'Islamabad'),
(4, 'Ayesha Noor', '03444444444', '35201-4444444-4', 'ayesha@gmail.com', 'Faisalabad'),
(5, 'Bilal Raza', '03555555555', '35201-5555555-5', 'bilal@gmail.com', 'Multan');

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `hid` int(11) NOT NULL,
  `hname` varchar(200) DEFAULT NULL,
  `haddress` varchar(500) DEFAULT NULL,
  `hphone` varchar(20) DEFAULT NULL,
  `hemail` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`hid`, `hname`, `haddress`, `hphone`, `hemail`) VALUES
(1, 'Snow Breeze', 'Murree Pakistan', '0300-1126543', 'hotel@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `inid` int(11) NOT NULL,
  `bid` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `grandtotal` decimal(10,2) DEFAULT NULL,
  `issueat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `pid` int(11) NOT NULL,
  `pname` varchar(300) DEFAULT NULL,
  `pprice` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `packages`
--

INSERT INTO `packages` (`pid`, `pname`, `pprice`) VALUES
(1, 'Standard', 3000.00),
(2, 'Deluxe', 5000.00),
(3, 'Premium', 8000.00);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `pid` int(11) NOT NULL,
  `inid` int(11) DEFAULT NULL,
  `pamount` decimal(10,2) DEFAULT NULL,
  `pmethod` varchar(100) DEFAULT NULL,
  `pdate` date DEFAULT NULL,
  `pstatus` enum('pending','paid') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `rid` int(11) NOT NULL,
  `hid` int(11) DEFAULT NULL,
  `rno` varchar(20) DEFAULT NULL,
  `rtype` varchar(100) DEFAULT NULL,
  `rcapacity` int(11) DEFAULT NULL,
  `rfloor` int(11) DEFAULT NULL,
  `rstatus` enum('available','booked','maintenance') DEFAULT 'available',
  `rprice` decimal(10,2) DEFAULT NULL,
  `rcreatedat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`rid`, `hid`, `rno`, `rtype`, `rcapacity`, `rfloor`, `rstatus`, `rprice`, `rcreatedat`) VALUES
(1, 1, '101', 'Single', 1, 1, 'available', 3000.00, '2026-06-08 09:20:52'),
(2, 1, '102', 'Double', 2, 1, 'available', 5000.00, '2026-06-08 09:20:52'),
(3, 1, '201', 'Suite', 4, 2, 'booked', 10000.00, '2026-06-08 09:20:52'),
(4, 1, '301', 'Deluxe', 2, 3, 'maintenance', 7000.00, '2026-06-08 09:20:52'),
(5, 1, '401', 'Single', 1, 4, 'available', 3500.00, '2026-06-08 09:20:52');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `srid` int(11) NOT NULL,
  `hid` int(11) DEFAULT NULL,
  `srname` varchar(100) DEFAULT NULL,
  `srprice` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`srid`, `hid`, `srname`, `srprice`) VALUES
(1, 1, 'Room Cleaning', 500.00),
(2, 1, 'Laundry', 700.00),
(3, 1, 'Food Delivery', 1500.00),
(4, 1, 'Spa', 3000.00),
(5, 1, 'Transport', 2000.00);

-- --------------------------------------------------------

--
-- Table structure for table `serviceusage`
--

CREATE TABLE `serviceusage` (
  `uid` int(11) NOT NULL,
  `bid` int(11) DEFAULT NULL,
  `srid` int(11) DEFAULT NULL,
  `sid` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `sid` int(11) NOT NULL,
  `hid` int(11) DEFAULT NULL,
  `sname` varchar(200) DEFAULT NULL,
  `sphone` varchar(20) DEFAULT NULL,
  `scnic` varchar(20) DEFAULT NULL,
  `semail` varchar(200) DEFAULT NULL,
  `saddress` varchar(1000) DEFAULT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `shiredate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `uid` int(11) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `uemail` varchar(150) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `upass` varchar(255) NOT NULL,
  `permissions` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `uname`, `uemail`, `role`, `upass`, `permissions`, `created_at`) VALUES
(2, 'asma', 'asma@gmail.com', 'Manager', 'asma1234', 'rooms,booking,customer,services,packages,invoice,payments', '2026-06-09 05:14:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alogin`
--
ALTER TABLE `alogin`
  ADD PRIMARY KEY (`alid`),
  ADD UNIQUE KEY `aemail` (`aemail`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`bid`),
  ADD KEY `idxcid` (`cid`),
  ADD KEY `idxrid` (`rid`),
  ADD KEY `idxpid` (`pid`),
  ADD KEY `idxbstatus` (`bstatus`);

--
-- Indexes for table `complaint`
--
ALTER TABLE `complaint`
  ADD PRIMARY KEY (`cmid`),
  ADD KEY `idxcomplaint_cid` (`cid`),
  ADD KEY `idxcomplaint_bid` (`bid`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cid`),
  ADD UNIQUE KEY `cphone` (`cphone`),
  ADD UNIQUE KEY `ccnic` (`ccnic`),
  ADD UNIQUE KEY `cemail` (`cemail`),
  ADD KEY `idxcname` (`cname`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`hid`),
  ADD UNIQUE KEY `hphone` (`hphone`),
  ADD UNIQUE KEY `hemail` (`hemail`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`inid`),
  ADD KEY `idxinvoice_bid` (`bid`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`pid`),
  ADD KEY `idxpayment_inid` (`inid`),
  ADD KEY `idxpstatus` (`pstatus`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`rid`),
  ADD UNIQUE KEY `rno` (`rno`),
  ADD KEY `idxhid` (`hid`),
  ADD KEY `idxrstatus` (`rstatus`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`srid`),
  ADD KEY `idxservice_hid` (`hid`);

--
-- Indexes for table `serviceusage`
--
ALTER TABLE `serviceusage`
  ADD PRIMARY KEY (`uid`),
  ADD KEY `srid` (`srid`),
  ADD KEY `bid` (`bid`),
  ADD KEY `sid` (`sid`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`sid`),
  ADD UNIQUE KEY `sphone` (`sphone`),
  ADD UNIQUE KEY `scnic` (`scnic`),
  ADD UNIQUE KEY `semail` (`semail`),
  ADD KEY `idxstaff_hid` (`hid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`uid`),
  ADD UNIQUE KEY `uemail` (`uemail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alogin`
--
ALTER TABLE `alogin`
  MODIFY `alid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `bid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `complaint`
--
ALTER TABLE `complaint`
  MODIFY `cmid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `hid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `inid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `srid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `serviceusage`
--
ALTER TABLE `serviceusage`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `sid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `customer` (`cid`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`rid`) REFERENCES `room` (`rid`),
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`pid`) REFERENCES `packages` (`pid`);

--
-- Constraints for table `complaint`
--
ALTER TABLE `complaint`
  ADD CONSTRAINT `complaint_ibfk_1` FOREIGN KEY (`cid`) REFERENCES `customer` (`cid`),
  ADD CONSTRAINT `complaint_ibfk_2` FOREIGN KEY (`bid`) REFERENCES `booking` (`bid`);

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`bid`) REFERENCES `booking` (`bid`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`inid`) REFERENCES `invoice` (`inid`);

--
-- Constraints for table `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`hid`) REFERENCES `hotel` (`hid`);

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`hid`) REFERENCES `hotel` (`hid`);

--
-- Constraints for table `serviceusage`
--
ALTER TABLE `serviceusage`
  ADD CONSTRAINT `serviceusage_ibfk_1` FOREIGN KEY (`srid`) REFERENCES `service` (`srid`),
  ADD CONSTRAINT `serviceusage_ibfk_2` FOREIGN KEY (`bid`) REFERENCES `booking` (`bid`),
  ADD CONSTRAINT `serviceusage_ibfk_3` FOREIGN KEY (`sid`) REFERENCES `staff` (`sid`);

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`hid`) REFERENCES `hotel` (`hid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
