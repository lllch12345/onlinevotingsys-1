-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2025-11-22 15:02:03
-- 伺服器版本： 10.4.32-MariaDB
-- PHP 版本： 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `voting`
--

-- --------------------------------------------------------

--
-- 資料表結構 `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `studentid` char(8) NOT NULL,
  `password` varchar(50) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `votes` int(11) NOT NULL,
  `voted_group` int(11) DEFAULT NULL,
  `info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `user`
--

INSERT INTO `user` (`id`, `name`, `studentid`, `password`, `photo`, `role`, `status`, `votes`, `voted_group`, `info`) VALUES
(14, 'smile 1', '1', '1', '1.png', 2, 0, 5, NULL, 'I am smile 1'),
(15, 'smile 2', '1', '1', '2.png', 2, 0, 4, NULL, 'hello'),
(19, 'demo 1', '12345678', '123', 'demo1.png', 1, 1, 0, NULL, NULL),
(20, 'demo 2', '11111111', '123', '', 1, 1, 0, NULL, NULL),
(21, 'v1', '1', 'v1', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 1, 0, 0, NULL, NULL),
(22, 'v1', '1', 'v1', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 1, 0, 0, NULL, NULL),
(23, 'Admin', 'admin001', 'admin123', 'admin.png', 0, 1, 0, NULL, NULL),
(24, 'Admin', '99999999', 'admin123', 'admin.png', 0, 1, 0, NULL, NULL),
(25, 'Admin', '99999999', 'admin123', 'admin.png', 0, 1, 0, NULL, NULL),
(26, 'v2', '2', 'v2', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 1, 1, 0, 27, NULL),
(27, 'smile 4', '', '', 'Face-smile.svg.png', 2, 0, 1, NULL, ':)'),
(28, 'smile 5', '', '', 'simple-outline-human-head-profile-side-silhouette-icon-minimalist-drawing-view-black-isolated-white-background-suitable-393117340.webp', 2, 0, 0, NULL, '55555'),
(30, '7', '', '', 'cranfield-traditional-etching-ink-mid-black-400x221.jpg', 2, 0, 0, NULL, '6'),
(31, 'vv1', '111', 'vv1', 'Face-smile.svg.png', 1, 0, 0, NULL, NULL);

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
