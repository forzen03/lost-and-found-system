-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jan 01, 2026 at 07:22 PM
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
-- Database: `lost_and_found_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `claims`
--

CREATE TABLE `claims` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `poster_decision` enum('pending','accepted','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `claims`
--

INSERT INTO `claims` (`id`, `item_id`, `user_id`, `message`, `status`, `created_at`, `poster_decision`) VALUES
(1, 6, 4, 'found it !', 'approved', '2025-12-26 21:32:45', 'rejected'),
(2, 8, 4, 'found ?', 'approved', '2025-12-27 09:23:26', 'accepted'),
(3, 9, 1, 'found it !!!!', 'rejected', '2025-12-27 09:29:57', 'pending');

-- --------------------------------------------------------

-- 5-) Data Reengineering (missing index for user_id and foreign key for users)
--
-- Table structure for table `items`
--
CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `type` enum('lost','found') NOT NULL,
  `location` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('open','claimed','closed') NOT NULL DEFAULT 'open',
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),

  -- 1st Modification:
  -- Add an index to user_id.
  -- This helps the database retrieve items belonging
  -- to a specific user more efficiently.
  INDEX `idx_items_user_id` (`user_id`),

  -- 2nd Modification:
  -- Add a foreign key connecting items.user_id
  -- to users.id.
  -- This ensures that every item belongs to an
  -- existing user.
  CONSTRAINT `fk_items_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

  -- Original primary key
  PRIMARY KEY (`id`)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- Original AUTO_INCREMENT configuration
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT=11;


--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `title`, `description`, `type`, `location`, `image`, `status`, `user_id`, `created_at`) VALUES
(6, '123', '123', 'lost', 'Gym', 'xr.jfif', 'open', 1, '2025-12-26 20:46:24'),
(8, 'fasfas', 'fasfasfasfsaf', 'lost', 'Gym', 'Screenshot 2025-10-15 133523.png', 'closed', 1, '2025-12-27 09:19:45'),
(9, '1111', '11111', 'lost', 'parking', 'Screenshot 2025-10-29 150707.png', 'open', 4, '2025-12-27 09:27:38'),
(10, 'i lost my phone', 'phone gklajkgla', 'lost', 'Gym', 'Screenshot 2025-12-08 230715.png', 'open', 1, '2025-12-27 11:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `username` varchar(50) NOT NULL,
  `profile_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `username`, `profile_image`) VALUES
(1, 'noorjaradat', 'noor@gmail.com', '123', 'user', '2025-12-26 19:55:11', 'noor', ''),
(2, 'admin', 'admin@gmail.com', '123', 'admin', '2025-12-26 19:55:08', 'admin', ''),
(4, 'anasjaraadat', 'anas@gmail.com', '123', 'user', '2025-12-26 21:31:00', 'anas', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `claims`
--
ALTER TABLE `claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
