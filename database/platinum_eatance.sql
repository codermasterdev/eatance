-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2022 at 10:42 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `platinum_eatance`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_ons_category`
--

CREATE TABLE `add_ons_category` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `mandatory` tinyint(4) DEFAULT 0,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `add_ons_category`
--

INSERT INTO `add_ons_category` (`entity_id`, `name`, `mandatory`, `content_id`, `language_slug`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`, `is_masterdata`) VALUES
(41, 'Family style', 0, 1228, 'en', 1, 1, '2021-06-17 11:48:22', 1, '2022-03-04 07:48:42', '0'),
(42, 'Size', 0, 1229, 'en', 1, 1, '2021-06-17 11:48:48', 1, '2021-07-20 12:41:10', '0'),
(43, 'Drinks', 0, 1230, 'en', 1, 1, '2021-06-17 11:53:36', 1, '2022-03-04 07:48:26', '0'),
(45, 'Appetisers', 0, 1232, 'en', 1, 1, '2021-06-17 11:58:12', NULL, NULL, '0'),
(46, 'apéritifs', 0, 1232, 'fr', 1, 1, '2021-06-17 11:58:51', NULL, NULL, '0'),
(47, 'المقبلات', 0, 1232, 'ar', 1, 1, '2021-06-17 11:59:25', NULL, NULL, '0'),
(50, 'boissons', 0, 1230, 'fr', 1, 1, '2021-06-17 12:01:12', NULL, NULL, '0'),
(51, 'مشروبات', 0, 1230, 'ar', 1, 1, '2021-06-17 12:01:33', NULL, NULL, '0'),
(52, 'Taille', 0, 1229, 'fr', 1, 1, '2021-06-17 12:02:00', NULL, NULL, '0'),
(53, 'بحجم', 0, 1229, 'ar', 1, 1, '2021-06-17 12:02:18', NULL, NULL, '0'),
(54, 'Style familial', 0, 1228, 'fr', 1, 1, '2021-06-17 12:02:51', NULL, NULL, '0'),
(55, 'نمط الأسرة', 0, 1228, 'ar', 1, 1, '2021-06-17 12:03:14', NULL, NULL, '0');

-- --------------------------------------------------------

--
-- Table structure for table `add_ons_master`
--

CREATE TABLE `add_ons_master` (
  `add_ons_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL COMMENT 'addons_category_id',
  `add_ons_name` text CHARACTER SET utf8 DEFAULT NULL,
  `add_ons_price` decimal(20,2) DEFAULT NULL,
  `is_multiple` tinyint(4) NOT NULL DEFAULT 0,
  `display_limit` int(11) DEFAULT NULL,
  `mandatory` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `add_ons_master`
--

INSERT INTO `add_ons_master` (`add_ons_id`, `menu_id`, `category_id`, `add_ons_name`, `add_ons_price`, `is_multiple`, `display_limit`, `mandatory`) VALUES
(1, 502, 43, 'small', '12.00', 0, NULL, 0),
(2, 502, 43, 'midum', '15.00', 0, NULL, 0),
(3, 502, 43, 'large', '20.00', 0, NULL, 0),
(4, 502, 42, 'small', '18.00', 0, NULL, 0),
(5, 502, 42, 'midum', '22.00', 0, NULL, 0),
(6, 502, 42, 'large', '25.00', 0, NULL, 0),
(7, 498, 41, 'normal', '25.00', 0, NULL, 0),
(8, 498, 41, 'extra large', '50.00', 0, NULL, 0),
(9, 440, 42, 'small', '25.00', 0, NULL, 0),
(10, 440, 42, 'small', '28.00', 0, NULL, 0),
(11, 440, 42, 'large', '32.00', 0, NULL, 0),
(12, 438, 42, 'large', '55.00', 0, NULL, 0),
(13, 438, 42, 'midum', '40.00', 0, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `admin_alerts`
--

CREATE TABLE `admin_alerts` (
  `alert_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `button_label` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `bookmark_restaurant`
--

CREATE TABLE `bookmark_restaurant` (
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cancel_reject_reasons`
--

CREATE TABLE `cancel_reject_reasons` (
  `entity_id` int(11) NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8 NOT NULL,
  `reason_type` enum('cancel','reject') NOT NULL,
  `user_type` enum('Admin','Driver','Customer') NOT NULL DEFAULT 'Admin',
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cancel_reject_reasons`
--

INSERT INTO `cancel_reject_reasons` (`entity_id`, `reason`, `reason_type`, `user_type`, `content_id`, `language_slug`, `status`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 'Items are not available.', 'reject', 'Admin', 1060, 'en', 1, 1, '2021-06-02 04:56:31', 1, '2021-07-12 11:06:17'),
(4, 'Order not deliverable at this moment.', 'cancel', 'Driver', 1063, 'en', 1, 1, '2021-06-02 04:58:16', 1, '2022-01-06 08:16:19'),
(5, 'Commande non livrable pour le moment.', 'cancel', 'Driver', 1063, 'fr', 1, 1, '2021-06-02 04:59:54', 1, '2022-01-06 08:16:19'),
(8, 'Les articles ne sont pas disponibles.', 'reject', 'Admin', 1060, 'fr', 1, 1, '2021-06-02 05:01:27', 1, '2021-07-12 11:06:17'),
(9, 'العناصر غير متوفرة.', 'reject', 'Admin', 1060, 'ar', 1, 1, '2021-06-04 09:23:39', NULL, '2021-07-12 11:06:17'),
(12, 'الطلب غير قابل للتسليم في هذه اللحظة', 'cancel', 'Driver', 1063, 'ar', 1, 1, '2021-06-04 09:25:01', 1, '2022-01-06 08:16:19'),
(20, 'Unable to reach out to the customer.', 'cancel', 'Driver', 1656, 'en', 1, 1, '2021-07-27 07:57:56', 1, '2022-01-06 08:16:16'),
(30, 'Raining Heavily unable to reach to the customer.', 'cancel', 'Driver', 1742, 'en', 1, 1, '2021-09-22 09:28:18', 1, '2022-01-06 08:16:11'),
(35, 'Il pleut Fortement incapable d\'atteindre', 'cancel', 'Driver', 1742, 'fr', 1, 1, '2021-12-01 09:52:13', NULL, '2022-01-06 08:16:11'),
(36, 'تمطر بغزارة غير قادر على الوصول إلى', 'cancel', 'Driver', 1742, 'ar', 1, 1, '2021-12-01 09:52:59', NULL, '2022-01-06 08:16:11'),
(37, 'تعذر الوصول إلى العميل', 'cancel', 'Driver', 1656, 'ar', 1, 1, '2021-12-01 09:53:26', NULL, '2022-01-06 08:16:16'),
(38, 'Impossible de joindre le client', 'cancel', 'Driver', 1656, 'fr', 1, 1, '2021-12-01 09:53:42', NULL, '2022-01-06 08:16:16');

-- --------------------------------------------------------

--
-- Table structure for table `cart_detail`
--

CREATE TABLE `cart_detail` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `items` longtext CHARACTER SET utf8 DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `sequence` int(11) DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`entity_id`, `name`, `sequence`, `image`, `content_id`, `language_slug`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`, `is_masterdata`) VALUES
(3, 'Brunch', 0, 'category/2780082f1043237d668d93e2fc04a8e3.jpg', 560, 'en', 1, 1, '2021-03-23 07:11:00', 1, '2022-03-04 07:58:08', '0'),
(15, 'Pizza', 0, 'category/44baf24e5f53a337d62d6326e4bcf7b9.png', 581, 'en', 1, 1, '2021-03-24 06:55:54', 1, '2022-03-04 07:57:49', '0'),
(16, 'Burger', 0, 'category/a7ec42c4800cd008ab39b31ba1e96673.png', 577, 'en', 1, 1, '2021-03-24 14:29:08', 1, '2022-03-04 07:57:58', '0'),
(30, 'Desert', 0, 'category/dd192e91824f4d132a8c07cf40b32cc7.png', 663, 'en', 1, 1, '2021-04-20 17:55:59', 1, '2022-03-04 07:57:54', '0'),
(52, 'Sweets', 0, 'category/20b2ca229bfad06d16be43a23bcac1d7.jpg', 793, 'en', 1, 1, '2021-04-29 10:30:12', 1, '2022-03-04 07:57:40', '0'),
(105, 'Apéritifs', 0, 'category/555df13df182db7749a2859c5ee3bb2c.jpg', 793, 'fr', 1, 1, '2021-06-17 09:47:21', 1, '2022-03-04 07:58:41', '0'),
(106, 'المقبلات', 0, 'category/3e146a9ee325f24120eb66fc0b9b82c8.jpg', 793, 'ar', 1, 1, '2021-06-17 09:48:03', 1, '2022-03-04 07:59:10', '0'),
(109, 'Déserte', 0, 'category/fa8d7cf2079000d2b6b34977d6b3b0e6.jpg', 663, 'fr', 1, 1, '2021-06-17 09:52:26', 1, '2022-03-04 07:58:58', '0'),
(110, 'صحراء', 0, 'category/095fb6cf402150f448ecdbcb91d3ad23.jpg', 663, 'ar', 1, 1, '2021-06-17 09:53:05', 1, '2022-03-04 07:59:26', '0'),
(115, 'hamburgers', 0, 'category/38e7d44d5c4accc7c1a519b0b64de2cb.jpg', 577, 'fr', 1, 1, '2021-06-17 10:02:28', 1, '2022-03-04 07:59:04', '0'),
(116, 'البرغر', 0, 'category/8e34be022b23d73722de86f40e1da6dd.jpg', 577, 'ar', 1, 1, '2021-06-17 10:03:16', 1, '2022-03-04 07:59:30', '0'),
(117, 'Pizza', 0, 'category/ed7278160a946aebeb4a1247bc444352.jpg', 581, 'fr', 1, 1, '2021-06-17 10:04:38', 1, '2022-03-04 07:58:52', '0'),
(118, 'بيتزا', 0, 'category/b92fbdb337cf058954377f11df7f9de6.png', 581, 'ar', 1, 1, '2021-06-17 10:05:23', 1, '2022-03-04 07:59:20', '0'),
(121, 'Brunch', 0, 'category/bf13d5d7b62e89b449f1df9b17624d1d.png', 560, 'fr', 1, 1, '2021-06-17 10:16:59', 1, '2022-03-04 07:58:47', '0'),
(122, 'غداء', 0, 'category/dd7555e86780eebce73051ee247e2668.png', 560, 'ar', 1, 1, '2021-06-17 10:17:21', 1, '2022-03-04 07:59:15', '0');

-- --------------------------------------------------------

--
-- Table structure for table `cms`
--

CREATE TABLE `cms` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `CMSSlug` varchar(255) CHARACTER SET utf8 NOT NULL,
  `description` text CHARACTER SET utf8 DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `cms_icon` varchar(255) CHARACTER SET utf8 NOT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `created_date` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cms`
--

INSERT INTO `cms` (`entity_id`, `name`, `CMSSlug`, `description`, `image`, `cms_icon`, `content_id`, `language_slug`, `status`, `created_by`, `updated_by`, `updated_date`, `created_date`) VALUES
(4, 'Privacy Policy', 'privacy-policy', '<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Eatance Restaurant</b>&nbsp;was built by&nbsp;<b>Evince Development Pvt. Ltd.</b>&nbsp;as an Open Source Application and it is available for the usage of the end user for no cost at all. By choosing to use our service, you agree to our Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">This page intends to provide our visitors with information regarding our policies on the collection, use, and disclosure of their personal information, in case they decide to use our service. All the information collected by us is used to provide and improve our service. Your personal information will not be used or shared with any third party, except as described in this Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">The terms used in this privacy policy have the same meanings as in our Terms and Conditions, which is accessible at Eatance unless otherwise defined in this Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Information Collection and Use</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To provide you with a great user experience, while using our service, we may ask you to provide us with your personal information. The information collected will be retained by us and will be used only as stated in this privacy policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Eatance also uses third-party services which may collect your personal information and use it for your identification.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Please find below the link to the privacy policy of our third-party service provider:<br />\r\nGoogle Play Services&nbsp;</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Log Data</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">While using our services if an unexpected error occurs, we collect data (through third-party products) from your phone which is known as &lsquo;Log Data.&rsquo; The collected data may include information like your IP address, the name of your device, operating system version, the time and date when the service is used, the configuration of the app when utilizing our Service, and the configuration of the application while utilizing our service and other such statistics.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Cookies</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Cookies are archives stored on your device with the small amount of information about the user and the website, it can be used as anonymous unique identifiers. These archives are sent to your browser from the websites visited by you and are stored on the internal memory of your device.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Eatance does not use these cookies explicitly. However, it does uses third-party codes and libraries, which may use cookies to gather information to improve their service and user experience. You can choose to accept or decline these cookies and be in control of when and how these cookies are being used. If you refuse to use cookies by Eatance, you might not be able to use some parts of the service.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Service Providers</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We may utilize third-party companies and individuals for the following:</span></p>\r\n\r\n<ul class=\"ul1\" style=\"color: rgb(0, 0, 0); font-size: medium; text-align: start;\">\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To aid our service</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To deliver the service on behalf of us</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To execute related services</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To support us in evaluating how our service is being used.</span></li>\r\n</ul>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We want our users to be well informed that these third-parties have access to your personal data. They collect and use your information to perform the various tasks assigned to them, on our behalf. However, they are obligated not to use this information for any other purpose, and not to disclose it with others.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Security</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We appreciate and value the level of trust you put in us by providing your personal information and therefore we are determined to use the best commercially acceptable means to protect it. But there is no mode of transmission on the internet or electronic storage that is 100% safe, secure and reliable, and we cannot guarantee its absolute security.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Links to Other Sites</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Our application contains links to other sites. By clicking on these link you will be navigated to their site. These external sites are not operated by us and therefore we strongly recommend you to review their privacy policies. We do not control those sites and accept no responsibility for the content, privacy policies, or practices of any such third-party sites.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Children&rsquo;s Privacy</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Our services do not address anyone below the age of thirteen. We do not collect any kind of personally identifiable data from children below the age of thirteen. If we find out that a child under the age of 13 has provided us with some personal data, we take immediate action to remove it from our servers.&nbsp;</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">If your child has accidentally provided us with personal information, kindly contact us so that we can take all the necessary steps to remove it.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Changes to This Privacy Policy</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We may update our privacy policy at times. We advise you to review this page at regular intervals to stay informed. In case of any changes in our privacy policy, we will notify you by updating it on this page. Such changes would effective immediately after being posted here.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Contact Us</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Please feel free to contact us in case of any query or suggestions regarding our privacy policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Phone:&nbsp;<a href=\"tel:919876543210\">(+91) 98765 43210</a></span></p>\r\n\r\n<p class=\"p3\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(16, 109, 180); margin: 0px 0px 14px; color: rgb(16, 109, 180);\"><span class=\"s2\" style=\"font-kerning: none; color: rgb(38, 38, 38); -webkit-text-stroke-color: rgb(38, 38, 38);\">Email:&nbsp;<a href=\"mailto:support@eatanceapp.com\"><span class=\"s3\" style=\"font-kerning: none; color: rgb(16, 109, 180); -webkit-text-stroke-color: rgb(16, 109, 180);\">support@eatanceapp.com</span></a>.&nbsp;</span></p>\r\n\r\n<p class=\"p3\" style=\"margin: 0px 0px 14px; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; color: rgb(16, 109, 180); -webkit-text-stroke-color: rgb(16, 109, 180);\">&nbsp;</p>', 'cms/9bbdf385bb232c7c38c4fb6790b306b9.png', 'cms/3b6f2dd6b274ae19d8d9b493fa6d699f.png', 162, 'en', 0, 1, 1, '2022-03-04 08:23:07', NULL),
(5, 'Terms and Conditions', 'terms-and-conditions', '<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Eatance Restaurant</b>&nbsp;was built by&nbsp;<b>Evince Development Pvt. Ltd.</b>&nbsp;as an Open Source Application and it is available for the usage of the end user for no cost at all. By choosing to use our service, you agree to our Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">This page intends to provide our visitors with information regarding our policies on the collection, use, and disclosure of their personal information, in case they decide to use our service. All the information collected by us is used to provide and improve our service. Your personal information will not be used or shared with any third party, except as described in this Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">The terms used in this privacy policy have the same meanings as in our Terms and Conditions, which is accessible at Eatance unless otherwise defined in this Privacy Policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Information Collection and Use</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To provide you with a great user experience, while using our service, we may ask you to provide us with your personal information. The information collected will be retained by us and will be used only as stated in this privacy policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Eatance also uses third-party services which may collect your personal information and use it for your identification.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Please find below the link to the privacy policy of our third-party service provider:<br />\r\nGoogle Play Services&nbsp;</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Log Data</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">While using our services if an unexpected error occurs, we collect data (through third-party products) from your phone which is known as &lsquo;Log Data.&rsquo; The collected data may include information like your IP address, the name of your device, operating system version, the time and date when the service is used, the configuration of the app when utilizing our Service, and the configuration of the application while utilizing our service and other such statistics.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Cookies</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Cookies are archives stored on your device with the small amount of information about the user and the website, it can be used as anonymous unique identifiers. These archives are sent to your browser from the websites visited by you and are stored on the internal memory of your device.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Eatance does not use these cookies explicitly. However, it does uses third-party codes and libraries, which may use cookies to gather information to improve their service and user experience. You can choose to accept or decline these cookies and be in control of when and how these cookies are being used. If you refuse to use cookies by Eatance, you might not be able to use some parts of the service.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Service Providers</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We may utilize third-party companies and individuals for the following:</span></p>\r\n\r\n<ul class=\"ul1\" style=\"color: rgb(0, 0, 0); font-size: medium; text-align: start;\">\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To aid our service</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To deliver the service on behalf of us</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To execute related services</span></li>\r\n	<li class=\"li2\" style=\"margin: 0px; text-align: justify; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 14px; line-height: normal; font-family: Helvetica; color: rgb(38, 38, 38); -webkit-text-stroke: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">To support us in evaluating how our service is being used.</span></li>\r\n</ul>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We want our users to be well informed that these third-parties have access to your personal data. They collect and use your information to perform the various tasks assigned to them, on our behalf. However, they are obligated not to use this information for any other purpose, and not to disclose it with others.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Security</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We appreciate and value the level of trust you put in us by providing your personal information and therefore we are determined to use the best commercially acceptable means to protect it. But there is no mode of transmission on the internet or electronic storage that is 100% safe, secure and reliable, and we cannot guarantee its absolute security.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Links to Other Sites</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Our application contains links to other sites. By clicking on these link you will be navigated to their site. These external sites are not operated by us and therefore we strongly recommend you to review their privacy policies. We do not control those sites and accept no responsibility for the content, privacy policies, or practices of any such third-party sites.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Children&rsquo;s Privacy</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Our services do not address anyone below the age of thirteen. We do not collect any kind of personally identifiable data from children below the age of thirteen. If we find out that a child under the age of 13 has provided us with some personal data, we take immediate action to remove it from our servers.&nbsp;</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">If your child has accidentally provided us with personal information, kindly contact us so that we can take all the necessary steps to remove it.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Changes to This Privacy Policy</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">We may update our privacy policy at times. We advise you to review this page at regular intervals to stay informed. In case of any changes in our privacy policy, we will notify you by updating it on this page. Such changes would effective immediately after being posted here.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\"><b>Contact Us</b></span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Please feel free to contact us in case of any query or suggestions regarding our privacy policy.</span></p>\r\n\r\n<p class=\"p1\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(38, 38, 38); margin: 0px 0px 14px; color: rgb(38, 38, 38);\"><span class=\"s1\" style=\"font-kerning: none;\">Phone:&nbsp;<a href=\"tel:919876543210\">(+91) 98765 43210</a></span></p>\r\n\r\n<p class=\"p3\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(16, 109, 180); margin: 0px 0px 14px; color: rgb(16, 109, 180);\"><span class=\"s2\" style=\"font-kerning: none; color: rgb(38, 38, 38); -webkit-text-stroke-color: rgb(38, 38, 38);\">Email:&nbsp;<a href=\"mailto:support@eatanceapp.com\"><span class=\"s3\" style=\"font-kerning: none; color: rgb(16, 109, 180); -webkit-text-stroke-color: rgb(16, 109, 180);\">support@eatanceapp.com</span></a>.&nbsp;</span></p>\r\n\r\n<p class=\"p3\" style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; -webkit-text-stroke-color: rgb(16, 109, 180); margin: 0px 0px 14px; color: rgb(16, 109, 180);\">&nbsp;</p>', NULL, 'cms/eb1e4b3f88e61fd980b780df193e958c.png', 163, 'en', 1, 1, 1, '2022-03-04 08:23:20', NULL),
(6, 'Contact Us', 'contact-us', '<p><strong>Contact Us</strong></p>\r\n\r\n<p>Please feel free to contact us in case of any query or suggestions regarding our privacy policy.</p>\r\n\r\n<p>Phone:<a href=\"tel:919876543210\">(+91) 98765 43210</a></p>\r\n\r\n<p>Email:<a href=\"mailto:support@eatanceapp.com\" style=\"background-color: var(--highlight-bg); white-space: pre-wrap;\">support@eatanceapp.com</a><span style=\"background-color: var(--highlight-bg); color: var(--highlight-color); white-space: pre-wrap;\">.&nbsp;</span></p>\r\n\r\n<p class=\"p3\" style=\"margin: 0px 0px 14px; font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; line-height: normal; font-family: Helvetica; color: rgb(16, 109, 180); -webkit-text-stroke-color: rgb(16, 109, 180);\">&nbsp;</p>', 'cms/897931224e0f3b38e237acffcd3f9edc.jpg', 'cms/59ad4174063f8927be05e0cf095f515d.png', 161, 'en', 1, 1, 1, '2022-03-04 08:23:29', NULL),
(7, 'About Us', 'about-us', '<p>&nbsp;</p>\r\n\r\n<p><strong>Eatance Restaurant&nbsp;</strong>was built by&nbsp;<strong>Evince Development Pvt. Ltd.</strong>&nbsp;as an Open Source Application and it is available for the usage of the end user for no cost at all. By choosing to use our service, you agree to our Privacy Policy.</p>\r\n\r\n<p>This page intends to provide our visitors with information regarding our policies on the collection, use, and disclosure of their personal information, in case they decide to use our service. All the information collected by us is used to provide and improve our service. Your personal information will not be used or shared with any third party, except as described in this Privacy Policy.</p>\r\n\r\n<p>The terms used in this privacy policy have the same meanings as in our Terms and Conditions, which is accessible at Eatance unless otherwise defined in this Privacy Policy.</p>\r\n\r\n<p><strong>Information Collection and Use</strong></p>\r\n\r\n<p>To provide you with a great user experience, while using our service, we may ask you to provide us with your personal information. The information collected will be retained by us and will be used only as stated in this privacy policy.</p>\r\n\r\n<p>Eatance also uses third-party services which may collect your personal information and use it for your identification.</p>\r\n\r\n<p>Please find below the link to the privacy policy of our third-party service provider:<br />\r\nGoogle Play Services&nbsp;</p>\r\n\r\n<p><strong>Log Data</strong></p>\r\n\r\n<p>While using our services if an unexpected error occurs, we collect data (through third-party products) from your phone which is known as &lsquo;Log Data.&rsquo; The collected data may include information like your IP address, the name of your device, operating system version, the time and date when the service is used, the configuration of the app when utilizing our Service, and the configuration of the application while utilizing our service and other such statistics.</p>\r\n\r\n<p><strong>Cookies</strong></p>\r\n\r\n<p>Cookies are archives stored on your device with the small amount of information about the user and the website, it can be used as anonymous unique identifiers. These archives are sent to your browser from the websites visited by you and are stored on the internal memory of your device.</p>\r\n\r\n<p>Eatance does not use these cookies explicitly. However, it does uses third-party codes and libraries, which may use cookies to gather information to improve their service and user experience. You can choose to accept or decline these cookies and be in control of when and how these cookies are being used. If you refuse to use cookies by Eatance, you might not be able to use some parts of the service.</p>\r\n\r\n<p><strong>Service Providers</strong></p>\r\n\r\n<p>We may utilize third-party companies and individuals for the following:</p>\r\n\r\n<ul>\r\n	<li>To aid our service</li>\r\n	<li>To deliver the service on behalf of us</li>\r\n	<li>To execute related services</li>\r\n	<li>To support us in evaluating how our service is being used.</li>\r\n</ul>\r\n\r\n<p>We want our users to be well informed that these third-parties have access to your personal data. They collect and use your information to perform the various tasks assigned to them, on our behalf. However, they are obligated not to use this information for any other purpose, and not to disclose it with others.</p>\r\n\r\n<p><strong>Security</strong></p>\r\n\r\n<p>We appreciate and value the level of trust you put in us by providing your personal information and therefore we are determined to use the best commercially acceptable means to protect it. But there is no mode of transmission on the internet or electronic storage that is 100% safe, secure and reliable, and we cannot guarantee its absolute security.</p>\r\n\r\n<p><strong>Links to Other Sites</strong></p>\r\n\r\n<p>Our application contains links to other sites. By clicking on these link you will be navigated to their site. These external sites are not operated by us and therefore we strongly recommend you to review their privacy policies. We do not control those sites and accept no responsibility for the content, privacy policies, or practices of any such third-party sites.</p>\r\n\r\n<p><strong>Children&rsquo;s Privacy</strong></p>\r\n\r\n<p>Our services do not address anyone below the age of thirteen. We do not collect any kind of personally identifiable data from children below the age of thirteen. If we find out that a child under the age of 13 has provided us with some personal data, we take immediate action to remove it from our servers.&nbsp;</p>\r\n\r\n<p>If your child has accidentally provided us with personal information, kindly contact us so that we can take all the necessary steps to remove it.</p>\r\n\r\n<p><strong>Changes to This Privacy Policy</strong></p>\r\n\r\n<p>We may update our privacy policy at times. We advise you to review this page at regular intervals to stay informed. In case of any changes in our privacy policy, we will notify you by updating it on this page. Such changes would effective immediately after being posted here.</p>\r\n\r\n<p><strong>Contact Us</strong></p>\r\n\r\n<p>Please feel free to contact us in case of any query or suggestions regarding our privacy policy.</p>\r\n\r\n<p>Phone&nbsp;<a href=\"tel:919876543210\">(+91) 98765 43210</a></p>\r\n\r\n<p>Email:&nbsp;<a href=\"mailto:support@eatanceapp.com\">support@eatanceapp.com</a></p>', 'cms/9293ce936480f213bcdbd771bfd7c9d8.png', 'cms/f506d2071203da6b147bbe693f9f8ecf.png', 160, 'en', 1, 1, 1, '2022-03-04 08:23:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `content_general`
--

CREATE TABLE `content_general` (
  `content_general_id` int(11) NOT NULL,
  `content_type` varchar(255) CHARACTER SET utf8 NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_date` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `content_general`
--

INSERT INTO `content_general` (`content_general_id`, `content_type`, `created_by`, `created_date`, `updated_by`, `updated_date`) VALUES
(1, 'email_template', 1, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00'),
(3, 'email_template', 1, '0000-00-00 00:00:00', 0, '0000-00-00 00:00:00'),
(26, 'email_template', 1, '2019-09-06 11:41:37', 0, '0000-00-00 00:00:00'),
(27, 'email_template', 1, '2019-09-06 12:40:08', 0, '0000-00-00 00:00:00'),
(28, 'email_template', 1, '2019-09-06 12:45:21', 0, '0000-00-00 00:00:00'),
(30, 'email_template', 1, '2019-09-06 14:57:24', 0, '0000-00-00 00:00:00'),
(31, 'email_template', 1, '2019-09-06 15:33:05', 0, '0000-00-00 00:00:00'),
(95, 'email_template', 1, '2019-10-23 18:18:08', 0, '0000-00-00 00:00:00'),
(160, 'cms', 1, '2019-12-27 12:42:45', 0, '0000-00-00 00:00:00'),
(161, 'cms', 1, '2019-12-27 12:44:15', 0, '0000-00-00 00:00:00'),
(162, 'cms', 1, '2019-12-30 06:56:33', 0, '0000-00-00 00:00:00'),
(163, 'cms', 1, '2021-03-19 06:52:27', NULL, NULL),
(205, 'email_template', 1, '2020-02-12 12:49:07', 0, '0000-00-00 00:00:00'),
(388, 'food_type', 1, '2020-12-07 12:52:18', 0, '0000-00-00 00:00:00'),
(453, 'food_type', 1, '2020-12-29 00:00:00', 1, '2020-12-29 00:00:00'),
(546, 'food_type', 1, '2021-03-08 14:38:25', 0, '0000-00-00 00:00:00'),
(558, 'menu', 1, '2021-03-23 12:28:56', NULL, NULL),
(560, 'category', 1, '2021-03-23 12:41:00', NULL, NULL),
(562, 'menu', 1, '2021-03-23 12:45:29', NULL, NULL),
(563, 'menu', 1, '2021-03-23 12:46:40', NULL, NULL),
(567, 'menu', 1, '2021-03-23 13:01:32', NULL, NULL),
(568, 'menu', 1, '2021-03-23 13:14:32', NULL, NULL),
(577, 'category', 1, '2021-03-24 02:15:20', NULL, NULL),
(581, 'category', 1, '2021-03-24 12:25:35', NULL, NULL),
(585, 'menu', 1, '2021-03-24 20:01:54', NULL, NULL),
(590, 'menu', 1, '2021-03-29 21:50:25', NULL, NULL),
(593, 'menu', 1, '2021-03-31 09:51:10', NULL, NULL),
(594, 'menu', 1, '2021-03-31 10:14:41', NULL, NULL),
(595, 'menu', 1, '2021-03-31 10:18:24', NULL, NULL),
(596, 'menu', 1, '2021-03-31 10:27:40', NULL, NULL),
(597, 'menu', 1, '2021-03-31 11:57:35', NULL, NULL),
(598, 'menu', 1, '2021-03-31 11:58:33', NULL, NULL),
(599, 'menu', 1, '2021-03-31 11:59:57', NULL, NULL),
(600, 'menu', 1, '2021-03-31 12:03:16', NULL, NULL),
(601, 'menu', 1, '2021-03-31 12:08:36', NULL, NULL),
(602, 'menu', 1, '2021-03-31 12:11:25', NULL, NULL),
(603, 'menu', 1, '2021-03-31 12:14:33', NULL, NULL),
(604, 'menu', 1, '2021-03-31 12:17:35', NULL, NULL),
(605, 'menu', 1, '2021-03-31 12:20:34', NULL, NULL),
(606, 'menu', 1, '2021-03-31 12:23:25', NULL, NULL),
(622, 'menu', 1, '2021-04-01 09:51:27', NULL, NULL),
(623, 'menu', 1, '2021-04-01 10:05:56', NULL, NULL),
(647, 'menu', 1, '2021-04-04 19:57:13', NULL, NULL),
(648, 'menu', 1, '2021-04-04 20:07:38', NULL, NULL),
(650, 'menu', 1, '2021-04-04 20:25:38', NULL, NULL),
(651, 'menu', 1, '2021-04-04 20:28:29', NULL, NULL),
(652, 'menu', 1, '2021-04-04 20:37:46', NULL, NULL),
(653, 'menu', 1, '2021-04-04 20:42:17', NULL, NULL),
(654, 'menu', 1, '2021-04-04 20:47:02', NULL, NULL),
(656, 'menu', 1, '2021-04-04 20:53:00', NULL, NULL),
(657, 'menu', 1, '2021-04-04 20:54:49', NULL, NULL),
(658, 'menu', 1, '2021-04-05 19:20:56', NULL, NULL),
(659, 'menu', 1, '2021-04-05 19:34:45', NULL, NULL),
(660, 'menu', 1, '2021-04-05 19:49:28', NULL, NULL),
(661, 'menu', 1, '2021-04-05 19:54:49', NULL, NULL),
(663, 'category', 1, '2021-04-05 20:09:16', NULL, NULL),
(664, 'menu', 1, '2021-04-05 20:18:56', NULL, NULL),
(665, 'menu', 1, '2021-04-05 20:26:30', NULL, NULL),
(668, 'menu', 1, '2021-04-05 20:40:14', NULL, NULL),
(670, 'menu', 1, '2021-04-05 20:47:53', NULL, NULL),
(671, 'menu', 1, '2021-04-05 20:49:19', NULL, NULL),
(672, 'menu', 1, '2021-04-05 20:50:22', NULL, NULL),
(673, 'menu', 1, '2021-04-05 20:51:31', NULL, NULL),
(674, 'menu', 1, '2021-04-05 20:52:36', NULL, NULL),
(675, 'menu', 1, '2021-04-05 20:53:35', NULL, NULL),
(682, 'menu', 1, '2021-04-06 23:59:49', NULL, NULL),
(688, 'menu', 1, '2021-04-07 14:27:59', NULL, NULL),
(694, 'menu', 1, '2021-04-10 20:24:24', NULL, NULL),
(695, 'menu', 1, '2021-04-10 20:41:28', NULL, NULL),
(698, 'menu', 1, '2021-04-14 13:53:27', NULL, NULL),
(700, 'menu', 1, '2021-04-14 14:01:52', NULL, NULL),
(701, 'menu', 1, '2021-04-14 14:07:48', NULL, NULL),
(702, 'menu', 1, '2021-04-14 20:41:19', NULL, NULL),
(704, 'menu', 1, '2021-04-14 20:48:22', NULL, NULL),
(705, 'menu', 1, '2021-04-14 20:52:01', NULL, NULL),
(706, 'menu', 1, '2021-04-14 20:56:33', NULL, NULL),
(707, 'menu', 1, '2021-04-14 20:59:49', NULL, NULL),
(708, 'menu', 1, '2021-04-14 21:07:36', NULL, NULL),
(709, 'menu', 1, '2021-04-14 21:15:21', NULL, NULL),
(710, 'menu', 1, '2021-04-14 21:22:56', NULL, NULL),
(711, 'menu', 1, '2021-04-14 21:31:26', NULL, NULL),
(712, 'menu', 1, '2021-04-14 21:38:08', NULL, NULL),
(713, 'menu', 1, '2021-04-14 21:47:33', NULL, NULL),
(714, 'menu', 1, '2021-04-14 21:54:13', NULL, NULL),
(715, 'menu', 1, '2021-04-14 21:58:01', NULL, NULL),
(716, 'menu', 1, '2021-04-14 22:03:56', NULL, NULL),
(718, 'menu', 1, '2021-04-14 22:10:07', NULL, NULL),
(720, 'menu', 1, '2021-04-14 22:27:22', NULL, NULL),
(721, 'menu', 1, '2021-04-14 22:30:34', NULL, NULL),
(722, 'menu', 1, '2021-04-14 22:34:11', NULL, NULL),
(723, 'menu', 1, '2021-04-14 22:35:12', NULL, NULL),
(725, 'menu', 1, '2021-04-14 22:37:02', NULL, NULL),
(753, 'menu', 82, '2021-04-22 13:48:45', NULL, NULL),
(773, 'menu', 38, '2021-04-23 10:43:39', NULL, NULL),
(774, 'menu', 38, '2021-04-23 10:53:54', NULL, NULL),
(777, 'menu', 38, '2021-04-23 12:22:45', NULL, NULL),
(779, 'menu', 1, '2021-04-23 13:07:25', NULL, NULL),
(781, 'menu', 38, '2021-04-23 13:53:54', NULL, NULL),
(782, 'menu', 38, '2021-04-23 13:54:36', NULL, NULL),
(790, 'menu', 1, '2021-04-29 13:22:56', NULL, NULL),
(791, 'menu', 1, '2021-04-29 13:24:59', NULL, NULL),
(792, 'menu', 1, '2021-04-29 13:28:19', NULL, NULL),
(793, 'category', 1, '2021-04-29 13:30:12', NULL, NULL),
(794, 'menu', 1, '2021-04-29 13:31:03', NULL, NULL),
(797, 'menu', 1, '2021-04-29 13:42:48', NULL, NULL),
(798, 'menu', 1, '2021-04-29 13:44:24', NULL, NULL),
(799, 'menu', 1, '2021-04-29 15:22:10', NULL, NULL),
(800, 'menu', 1, '2021-04-29 15:23:36', NULL, NULL),
(802, 'menu', 1, '2021-04-29 15:25:59', NULL, NULL),
(803, 'menu', 1, '2021-04-29 15:27:12', NULL, NULL),
(809, 'menu', 1, '2021-04-30 12:03:36', NULL, NULL),
(813, 'menu', 1, '2021-04-30 13:58:34', NULL, NULL),
(819, 'menu', 1, '2021-05-06 12:32:37', NULL, NULL),
(820, 'menu', 1, '2021-05-06 12:33:35', NULL, NULL),
(821, 'menu', 1, '2021-05-06 12:34:24', NULL, NULL),
(822, 'menu', 1, '2021-05-06 12:35:17', NULL, NULL),
(823, 'menu', 1, '2021-05-06 12:36:06', NULL, NULL),
(824, 'menu', 1, '2021-05-06 12:36:56', NULL, NULL),
(825, 'menu', 1, '2021-05-06 12:37:45', NULL, NULL),
(826, 'menu', 1, '2021-05-06 12:40:57', NULL, NULL),
(827, 'menu', 1, '2021-05-06 12:41:43', NULL, NULL),
(828, 'menu', 1, '2021-05-06 12:42:48', NULL, NULL),
(829, 'menu', 1, '2021-05-06 12:43:53', NULL, NULL),
(830, 'menu', 1, '2021-05-06 12:45:00', NULL, NULL),
(831, 'menu', 1, '2021-05-06 12:46:40', NULL, NULL),
(832, 'menu', 1, '2021-05-06 12:47:33', NULL, NULL),
(835, 'menu', 1, '2021-05-06 16:15:06', NULL, NULL),
(836, 'menu', 1, '2021-05-06 16:16:31', NULL, NULL),
(837, 'menu', 1, '2021-05-06 16:20:38', NULL, NULL),
(840, 'menu', 1, '2021-05-07 08:15:32', NULL, NULL),
(848, 'menu', 38, '2021-05-07 10:11:34', NULL, NULL),
(851, 'menu', 1, '2021-05-10 06:38:42', NULL, NULL),
(852, 'menu', 1, '2021-05-10 06:41:33', NULL, NULL),
(853, 'menu', 1, '2021-05-10 06:42:42', NULL, NULL),
(854, 'menu', 1, '2021-05-10 06:53:33', NULL, NULL),
(855, 'menu', 1, '2021-05-10 06:55:57', NULL, NULL),
(856, 'menu', 1, '2021-05-10 07:04:23', NULL, NULL),
(857, 'menu', 1, '2021-05-10 07:09:41', NULL, NULL),
(858, 'menu', 1, '2021-05-10 07:10:34', NULL, NULL),
(859, 'menu', 1, '2021-05-10 07:11:46', NULL, NULL),
(860, 'menu', 1, '2021-05-10 07:12:37', NULL, NULL),
(861, 'menu', 1, '2021-05-10 07:13:56', NULL, NULL),
(862, 'menu', 1, '2021-05-10 07:15:00', NULL, NULL),
(863, 'menu', 1, '2021-05-10 07:16:04', NULL, NULL),
(865, 'menu', 84, '2021-05-10 11:20:27', NULL, NULL),
(868, 'menu', 1, '2021-05-10 16:01:50', NULL, NULL),
(869, 'menu', 1, '2021-05-10 16:03:47', NULL, NULL),
(870, 'menu', 1, '2021-05-10 16:05:50', NULL, NULL),
(871, 'menu', 1, '2021-05-10 16:14:48', NULL, NULL),
(873, 'menu', 1, '2021-05-10 16:17:24', NULL, NULL),
(874, 'menu', 1, '2021-05-10 16:18:57', NULL, NULL),
(875, 'menu', 1, '2021-05-10 16:19:58', NULL, NULL),
(876, 'menu', 1, '2021-05-10 16:22:40', NULL, NULL),
(877, 'menu', 1, '2021-05-10 16:23:47', NULL, NULL),
(878, 'menu', 1, '2021-05-10 16:24:52', NULL, NULL),
(879, 'menu', 1, '2021-05-10 16:26:18', NULL, NULL),
(880, 'menu', 1, '2021-05-10 16:28:07', NULL, NULL),
(881, 'menu', 1, '2021-05-10 16:29:53', NULL, NULL),
(882, 'menu', 1, '2021-05-10 16:31:58', NULL, NULL),
(883, 'menu', 1, '2021-05-10 16:34:10', NULL, NULL),
(884, 'menu', 1, '2021-05-10 16:35:42', NULL, NULL),
(885, 'menu', 1, '2021-05-10 16:37:14', NULL, NULL),
(886, 'menu', 1, '2021-05-10 16:39:43', NULL, NULL),
(887, 'menu', 1, '2021-05-10 16:41:40', NULL, NULL),
(888, 'menu', 1, '2021-05-10 16:43:29', NULL, NULL),
(889, 'menu', 1, '2021-05-10 16:46:14', NULL, NULL),
(890, 'menu', 1, '2021-05-10 16:48:17', NULL, NULL),
(891, 'menu', 1, '2021-05-10 16:50:52', NULL, NULL),
(892, 'menu', 1, '2021-05-10 16:52:26', NULL, NULL),
(893, 'menu', 1, '2021-05-10 16:53:44', NULL, NULL),
(894, 'menu', 1, '2021-05-10 16:55:04', NULL, NULL),
(895, 'menu', 1, '2021-05-10 16:56:32', NULL, NULL),
(896, 'menu', 1, '2021-05-10 16:57:47', NULL, NULL),
(897, 'menu', 1, '2021-05-10 16:58:47', NULL, NULL),
(898, 'menu', 1, '2021-05-10 17:00:05', NULL, NULL),
(899, 'menu', 1, '2021-05-10 17:01:14', NULL, NULL),
(900, 'menu', 1, '2021-05-10 17:59:03', NULL, NULL),
(902, 'menu', 1, '2021-05-10 18:02:50', NULL, NULL),
(903, 'menu', 1, '2021-05-10 18:04:11', NULL, NULL),
(904, 'menu', 1, '2021-05-10 18:08:39', NULL, NULL),
(905, 'menu', 1, '2021-05-10 18:10:30', NULL, NULL),
(906, 'menu', 1, '2021-05-10 18:11:56', NULL, NULL),
(907, 'menu', 1, '2021-05-10 18:13:11', NULL, NULL),
(908, 'menu', 1, '2021-05-12 08:20:05', NULL, NULL),
(914, 'email_template', 1, '2021-05-12 15:02:17', NULL, NULL),
(926, 'menu', 1, '2021-05-13 15:32:51', NULL, NULL),
(927, 'menu', 1, '2021-05-13 15:38:07', NULL, NULL),
(928, 'menu', 1, '2021-05-13 16:00:24', NULL, NULL),
(929, 'menu', 1, '2021-05-13 16:29:01', NULL, NULL),
(930, 'menu', 1, '2021-05-13 16:34:30', NULL, NULL),
(931, 'menu', 1, '2021-05-13 16:36:46', NULL, NULL),
(932, 'menu', 1, '2021-05-13 16:38:04', NULL, NULL),
(933, 'menu', 1, '2021-05-13 16:39:42', NULL, NULL),
(934, 'menu', 1, '2021-05-13 16:45:50', NULL, NULL),
(935, 'menu', 1, '2021-05-13 16:50:06', NULL, NULL),
(936, 'menu', 1, '2021-05-13 16:54:09', NULL, NULL),
(937, 'menu', 1, '2021-05-13 16:58:57', NULL, NULL),
(938, 'menu', 1, '2021-05-13 17:01:03', NULL, NULL),
(939, 'menu', 1, '2021-05-13 17:07:09', NULL, NULL),
(940, 'menu', 1, '2021-05-13 17:09:26', NULL, NULL),
(941, 'menu', 1, '2021-05-13 17:11:24', NULL, NULL),
(942, 'menu', 1, '2021-05-13 17:17:02', NULL, NULL),
(943, 'menu', 1, '2021-05-13 17:19:32', NULL, NULL),
(944, 'menu', 1, '2021-05-13 17:21:53', NULL, NULL),
(945, 'menu', 1, '2021-05-13 17:23:26', NULL, NULL),
(946, 'menu', 1, '2021-05-13 17:27:32', NULL, NULL),
(947, 'menu', 1, '2021-05-13 17:28:50', NULL, NULL),
(948, 'menu', 1, '2021-05-13 17:29:33', NULL, NULL),
(949, 'menu', 1, '2021-05-13 17:34:48', NULL, NULL),
(950, 'menu', 1, '2021-05-13 17:37:25', NULL, NULL),
(951, 'menu', 1, '2021-05-13 17:42:29', NULL, NULL),
(952, 'menu', 1, '2021-05-13 17:45:49', NULL, NULL),
(953, 'menu', 1, '2021-05-13 17:49:02', NULL, NULL),
(954, 'menu', 1, '2021-05-13 17:51:30', NULL, NULL),
(955, 'menu', 1, '2021-05-13 18:01:39', NULL, NULL),
(956, 'menu', 1, '2021-05-13 18:02:22', NULL, NULL),
(957, 'menu', 1, '2021-05-13 18:04:27', NULL, NULL),
(958, 'menu', 1, '2021-05-13 18:45:39', NULL, NULL),
(959, 'menu', 1, '2021-05-13 18:47:21', NULL, NULL),
(960, 'menu', 1, '2021-05-13 18:48:50', NULL, NULL),
(961, 'menu', 1, '2021-05-13 18:50:53', NULL, NULL),
(962, 'menu', 1, '2021-05-13 18:53:05', NULL, NULL),
(963, 'menu', 1, '2021-05-13 18:55:14', NULL, NULL),
(964, 'menu', 1, '2021-05-13 18:58:10', NULL, NULL),
(965, 'menu', 1, '2021-05-13 19:00:10', NULL, NULL),
(966, 'menu', 1, '2021-05-13 19:05:48', NULL, NULL),
(967, 'menu', 1, '2021-05-13 19:07:13', NULL, NULL),
(968, 'menu', 1, '2021-05-13 19:09:07', NULL, NULL),
(969, 'menu', 1, '2021-05-13 19:11:17', NULL, NULL),
(970, 'menu', 1, '2021-05-13 19:12:36', NULL, NULL),
(971, 'menu', 1, '2021-05-13 19:14:42', NULL, NULL),
(972, 'menu', 1, '2021-05-13 19:16:08', NULL, NULL),
(973, 'menu', 1, '2021-05-13 19:19:34', NULL, NULL),
(975, 'menu', 1, '2021-05-13 19:24:46', NULL, NULL),
(976, 'menu', 1, '2021-05-13 19:26:33', NULL, NULL),
(977, 'menu', 1, '2021-05-13 19:28:39', NULL, NULL),
(978, 'menu', 1, '2021-05-13 19:30:11', NULL, NULL),
(979, 'menu', 1, '2021-05-13 19:31:35', NULL, NULL),
(981, 'menu', 1, '2021-05-14 15:57:21', NULL, NULL),
(982, 'menu', 1, '2021-05-14 16:06:04', NULL, NULL),
(984, 'menu', 1, '2021-05-14 16:10:16', NULL, NULL),
(985, 'menu', 1, '2021-05-14 16:15:23', NULL, NULL),
(986, 'menu', 1, '2021-05-14 16:18:43', NULL, NULL),
(987, 'menu', 1, '2021-05-14 16:23:29', NULL, NULL),
(988, 'menu', 1, '2021-05-14 16:25:24', NULL, NULL),
(989, 'menu', 1, '2021-05-14 16:26:05', NULL, NULL),
(990, 'menu', 1, '2021-05-14 16:26:50', NULL, NULL),
(991, 'menu', 1, '2021-05-14 16:29:28', NULL, NULL),
(992, 'menu', 1, '2021-05-14 16:31:09', NULL, NULL),
(996, 'menu', 1, '2021-05-15 11:23:28', NULL, NULL),
(997, 'menu', 1, '2021-05-15 11:36:37', NULL, NULL),
(998, 'menu', 1, '2021-05-15 11:38:00', NULL, NULL),
(999, 'menu', 1, '2021-05-15 11:39:09', NULL, NULL),
(1000, 'menu', 1, '2021-05-15 11:40:39', NULL, NULL),
(1001, 'menu', 1, '2021-05-15 11:42:25', NULL, NULL),
(1002, 'menu', 1, '2021-05-15 11:43:36', NULL, NULL),
(1003, 'menu', 1, '2021-05-15 11:44:50', NULL, NULL),
(1004, 'menu', 1, '2021-05-15 11:54:59', NULL, NULL),
(1005, 'menu', 1, '2021-05-15 11:57:23', NULL, NULL),
(1006, 'menu', 1, '2021-05-15 11:58:50', NULL, NULL),
(1007, 'menu', 1, '2021-05-15 11:59:54', NULL, NULL),
(1008, 'menu', 1, '2021-05-15 12:00:36', NULL, NULL),
(1009, 'menu', 1, '2021-05-15 12:01:39', NULL, NULL),
(1013, 'menu', 1, '2021-05-15 12:05:43', NULL, NULL),
(1014, 'menu', 1, '2021-05-15 12:06:34', NULL, NULL),
(1015, 'menu', 1, '2021-05-15 12:08:12', NULL, NULL),
(1016, 'menu', 1, '2021-05-15 12:11:08', NULL, NULL),
(1018, 'menu', 1, '2021-05-15 12:13:45', NULL, NULL),
(1051, 'menu', 1, '2021-05-18 16:05:41', NULL, NULL),
(1052, 'menu', 1, '2021-05-20 17:39:45', NULL, NULL),
(1053, 'menu', 1, '2021-05-24 09:24:13', NULL, NULL),
(1060, 'cancel_reject_reason', 1, '2021-06-02 10:26:31', NULL, NULL),
(1063, 'cancel_reject_reason', 1, '2021-06-02 10:28:16', NULL, NULL),
(1129, 'menu', 1, '2021-06-14 12:18:57', NULL, NULL),
(1134, 'menu', 1, '2021-06-14 12:27:06', NULL, NULL),
(1158, 'menu', 1, '2021-06-15 11:00:47', NULL, NULL),
(1177, 'menu', 1, '2021-06-15 17:37:19', NULL, NULL),
(1178, 'menu', 1, '2021-06-15 17:38:41', NULL, NULL),
(1179, 'menu', 1, '2021-06-15 17:41:10', NULL, NULL),
(1185, 'menu', 1, '2021-06-15 18:22:57', NULL, NULL),
(1186, 'menu', 1, '2021-06-15 20:14:45', NULL, NULL),
(1197, 'menu', 1, '2021-06-15 21:08:09', NULL, NULL),
(1198, 'menu', 1, '2021-06-16 12:50:54', NULL, NULL),
(1228, 'addons_category', 1, '2021-06-17 17:18:22', NULL, NULL),
(1229, 'addons_category', 1, '2021-06-17 17:18:48', NULL, NULL),
(1230, 'addons_category', 1, '2021-06-17 17:23:36', NULL, NULL),
(1232, 'addons_category', 1, '2021-06-17 17:28:12', NULL, NULL),
(1233, 'menu', 1, '2021-06-18 17:17:24', NULL, NULL),
(1250, 'food_type', 1, '2021-06-21 15:59:45', NULL, NULL),
(1312, 'menu', 1, '2021-06-23 14:59:22', NULL, NULL),
(1313, 'menu', 1, '2021-06-23 15:06:01', NULL, NULL),
(1314, 'menu', 1, '2021-06-23 15:10:44', NULL, NULL),
(1316, 'menu', 1, '2021-06-23 15:28:56', NULL, NULL),
(1382, 'menu', 1, '2021-06-26 09:12:42', NULL, NULL),
(1406, 'menu', 1, '2021-06-29 18:08:06', NULL, NULL),
(1407, 'menu', 1, '2021-06-29 18:09:59', NULL, NULL),
(1502, 'menu', 372, '2021-07-02 19:01:05', NULL, NULL),
(1503, 'menu', 372, '2021-07-02 19:01:06', NULL, NULL),
(1504, 'menu', 484, '2021-07-05 10:33:12', NULL, NULL),
(1508, 'menu', 482, '2021-07-06 17:41:13', NULL, NULL),
(1509, 'menu', 482, '2021-07-06 17:54:20', NULL, NULL),
(1514, 'menu', 372, '2021-07-06 22:49:12', NULL, NULL),
(1515, 'menu', 372, '2021-07-06 22:50:44', NULL, NULL),
(1516, 'menu', 372, '2021-07-06 22:52:29', NULL, NULL),
(1518, 'menu', 482, '2021-07-06 22:58:16', NULL, NULL),
(1519, 'menu', 482, '2021-07-06 23:00:44', NULL, NULL),
(1520, 'menu', 1, '2021-07-07 09:38:11', NULL, NULL),
(1534, 'restaurant', 27, '2021-07-07 16:47:14', 1, '2022-03-04 07:55:17'),
(1545, 'menu', 27, '2021-07-07 17:18:08', NULL, NULL),
(1546, 'menu', 27, '2021-07-07 17:20:07', NULL, NULL),
(1547, 'menu', 27, '2021-07-07 17:21:46', NULL, NULL),
(1548, 'menu', 27, '2021-07-07 17:22:58', NULL, NULL),
(1550, 'menu', 27, '2021-07-07 17:28:55', NULL, NULL),
(1551, 'menu', 27, '2021-07-07 17:32:15', NULL, NULL),
(1555, 'menu', 482, '2021-07-07 19:01:53', NULL, NULL),
(1556, 'menu', 482, '2021-07-07 19:27:06', NULL, NULL),
(1557, 'menu', 482, '2021-07-07 19:29:13', NULL, NULL),
(1558, 'menu', 482, '2021-07-07 19:31:02', NULL, NULL),
(1559, 'menu', 482, '2021-07-07 19:33:25', NULL, NULL),
(1570, 'menu', 372, '2021-07-07 20:11:32', NULL, NULL),
(1593, 'menu', 520, '2021-07-09 13:20:51', NULL, NULL),
(1594, 'menu', 1, '2021-07-09 14:25:16', NULL, NULL),
(1601, 'menu', 520, '2021-07-09 18:21:59', NULL, NULL),
(1602, 'menu', 520, '2021-07-09 18:23:10', NULL, NULL),
(1609, 'menu', 522, '2021-07-09 19:11:54', NULL, NULL),
(1611, 'menu', 522, '2021-07-09 19:14:42', NULL, NULL),
(1618, 'menu', 1, '2021-07-13 17:18:31', NULL, NULL),
(1638, 'menu', 1, '2021-07-15 14:40:18', NULL, NULL),
(1656, 'cancel_reject_reason', 1, '2021-07-27 07:57:56', NULL, NULL),
(1669, 'menu', 1, '2021-08-06 06:40:34', NULL, NULL),
(1673, 'menu', 1, '2021-08-06 08:31:11', NULL, NULL),
(1674, 'menu', 1, '2021-08-06 08:32:19', NULL, NULL),
(1675, 'menu', 1, '2021-08-06 09:44:19', NULL, NULL),
(1676, 'menu', 1, '2021-08-06 09:44:43', NULL, NULL),
(1677, 'menu', 1, '2021-08-06 09:46:06', NULL, NULL),
(1678, 'menu', 1, '2021-08-09 08:33:04', NULL, NULL),
(1679, 'menu', 1, '2021-08-10 11:42:14', NULL, NULL),
(1680, 'menu', 1, '2021-08-10 12:54:15', NULL, NULL),
(1685, 'menu', 1, '2021-08-16 11:39:45', NULL, NULL),
(1686, 'menu', 1, '2021-08-16 11:40:36', NULL, NULL),
(1690, 'menu', 1, '2021-08-17 03:49:32', NULL, NULL),
(1702, 'menu', 1, '2021-08-19 06:19:38', NULL, NULL),
(1712, 'menu', 1, '2021-08-24 09:07:27', NULL, NULL),
(1722, 'faq_category', 1, '2021-09-01 13:10:24', NULL, NULL),
(1723, 'faq_category', 1, '2021-09-01 13:11:29', NULL, NULL),
(1724, 'faq_category', 1, '2021-09-01 13:13:21', NULL, NULL),
(1725, 'faqs', 1, '2021-09-01 13:15:17', NULL, NULL),
(1726, 'faqs', 1, '2021-09-01 13:19:08', NULL, NULL),
(1727, 'faqs', 1, '2021-09-01 13:21:36', NULL, NULL),
(1728, 'faq_category', 1, '2021-09-01 13:23:18', NULL, NULL),
(1729, 'faqs', 1, '2021-09-01 13:23:56', NULL, NULL),
(1730, 'faqs', 1, '2021-09-01 13:30:59', NULL, NULL),
(1731, 'faqs', 1, '2021-09-01 13:34:09', NULL, NULL),
(1732, 'faqs', 1, '2021-09-01 13:35:03', NULL, NULL),
(1733, 'email_template', 1, '2021-09-03 12:58:30', NULL, NULL),
(1739, 'email_template', 1, '2021-09-14 11:44:18', NULL, NULL),
(1740, 'email_template', 1, '2021-09-20 09:20:02', NULL, NULL),
(1742, 'cancel_reject_reason', 1, '2021-09-22 09:28:18', NULL, NULL),
(1744, 'menu', 1, '2021-09-23 05:50:25', NULL, NULL),
(1745, 'menu', 1, '2021-09-23 06:04:42', NULL, NULL),
(1746, 'menu', 1, '2021-09-23 06:04:43', NULL, NULL),
(1748, 'menu', 1, '2021-09-23 06:15:16', NULL, NULL),
(1751, 'menu', 1, '2021-09-23 09:13:32', NULL, NULL),
(1753, 'menu', 1, '2021-09-23 09:23:22', NULL, NULL),
(1754, 'email_template', 1, '2021-09-29 05:16:25', NULL, NULL),
(1768, 'menu', 1, '2021-10-01 11:53:17', NULL, NULL),
(1778, 'menu', 1, '2021-10-04 08:50:04', NULL, NULL),
(1792, 'recipe', 1, '2021-10-05 12:09:04', 1, '2021-10-05 12:09:04'),
(1793, 'menu', 1, '2021-10-05 12:25:39', NULL, NULL),
(1794, 'menu', 1, '2021-10-06 07:42:29', NULL, NULL),
(1801, 'menu', 1, '2021-10-07 05:47:31', NULL, NULL),
(1802, 'menu', 1, '2021-10-07 05:54:43', NULL, NULL),
(1803, 'menu', 1, '2021-10-07 06:14:50', NULL, NULL),
(1804, 'menu', 1, '2021-10-07 06:19:10', NULL, NULL),
(1814, 'menu', 1, '2021-10-27 04:57:24', NULL, NULL),
(1825, 'menu', 1, '2021-11-19 11:05:51', NULL, NULL),
(1827, 'menu', 1, '2021-11-19 11:05:51', NULL, NULL),
(1830, 'restaurant', 1, '2021-12-01 09:40:16', 1, '2022-03-04 07:55:25'),
(1832, 'menu', 1, '2021-12-01 10:44:41', NULL, NULL),
(1839, 'recipe', 1, '2021-12-03 14:30:15', 1, '2021-12-03 14:30:15'),
(1843, 'menu', 1, '2021-12-06 06:42:00', NULL, NULL),
(1845, 'menu', 1, '2021-12-06 08:08:01', NULL, NULL),
(1846, 'menu', 1, '2021-12-06 08:09:28', NULL, NULL),
(1847, 'menu', 1, '2021-12-06 08:11:48', NULL, NULL),
(1851, 'menu', 1, '2021-12-06 08:39:13', NULL, NULL),
(1852, 'recipe', 1, '2021-12-06 09:47:09', 1, '2021-12-06 09:47:09'),
(1853, 'menu', 1, '2021-12-06 09:43:59', NULL, NULL),
(1854, 'menu', 1, '2021-12-06 09:45:27', NULL, NULL),
(1856, 'menu', 1, '2021-12-13 06:25:24', NULL, NULL),
(1857, 'menu', 1, '2021-12-13 06:25:24', NULL, NULL),
(1858, 'menu', 1, '2021-12-13 06:25:24', NULL, NULL),
(1859, 'menu', 1, '2021-12-13 06:25:24', NULL, NULL),
(1860, 'menu', 1, '2021-12-13 06:25:24', NULL, NULL),
(1876, 'menu', 1, '2021-12-23 12:51:26', NULL, NULL),
(1877, 'menu', 1, '2021-12-23 12:51:26', NULL, NULL),
(1878, 'menu', 1, '2021-12-23 12:51:26', NULL, NULL),
(1879, 'menu', 1, '2021-12-23 12:57:11', NULL, NULL),
(1880, 'menu', 1, '2021-12-23 12:57:31', NULL, NULL),
(1881, 'menu', 1, '2021-12-23 12:58:01', NULL, NULL),
(1882, 'menu', 1, '2021-12-23 13:24:00', NULL, NULL),
(1883, 'menu', 1, '2021-12-23 13:24:00', NULL, NULL),
(1884, 'menu', 1, '2021-12-23 13:24:01', NULL, NULL),
(1886, 'menu', 1, '2021-12-23 13:28:21', NULL, NULL),
(1887, 'menu', 1, '2021-12-23 13:28:21', NULL, NULL),
(1888, 'menu', 1, '2021-12-23 13:28:21', NULL, NULL),
(1889, 'menu', 1, '2021-12-23 13:28:21', NULL, NULL),
(1890, 'menu', 1, '2021-12-23 13:28:21', NULL, NULL),
(1891, 'menu', 1, '2021-12-23 13:28:46', NULL, NULL),
(1892, 'menu', 1, '2021-12-23 13:29:41', NULL, NULL),
(1893, 'menu', 1, '2021-12-23 13:30:04', NULL, NULL),
(1894, 'menu', 1, '2021-12-23 13:30:04', NULL, NULL),
(1895, 'menu', 1, '2021-12-23 13:38:25', NULL, NULL),
(1896, 'menu', 1, '2021-12-23 13:38:25', NULL, NULL),
(1897, 'menu', 1, '2021-12-23 13:38:25', NULL, NULL),
(1899, 'recipe', 1, '2021-12-27 06:55:12', 1, '2021-12-27 06:55:12'),
(1909, 'menu', 1, '2022-01-04 05:03:36', NULL, NULL),
(1910, 'menu', 1, '2022-01-04 05:46:31', NULL, NULL),
(1911, 'menu', 1, '2022-01-04 07:11:24', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `iso` char(2) NOT NULL,
  `name` varchar(80) NOT NULL,
  `nicename` varchar(80) NOT NULL,
  `iso3` char(3) DEFAULT NULL,
  `numcode` smallint(6) DEFAULT NULL,
  `phonecode` int(5) NOT NULL,
  `set_default` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`id`, `iso`, `name`, `nicename`, `iso3`, `numcode`, `phonecode`, `set_default`, `status`, `updated_at`) VALUES
(1, 'AF', 'AFGHANISTAN', 'Afghanistan', 'AFG', 4, 93, 0, 1, '2022-01-04 09:32:09'),
(2, 'AL', 'ALBANIA', 'Albania', 'ALB', 8, 355, 0, 1, '2021-08-05 13:24:17'),
(3, 'DZ', 'ALGERIA', 'Algeria', 'DZA', 12, 213, 0, 1, '2021-08-05 13:24:20'),
(4, 'AS', 'AMERICAN SAMOA', 'American Samoa', 'ASM', 16, 1684, 0, 1, '2021-12-23 10:28:38'),
(5, 'AD', 'ANDORRA', 'Andorra', 'AND', 20, 376, 0, 1, '2021-08-05 13:24:25'),
(6, 'AO', 'ANGOLA', 'Angola', 'AGO', 24, 244, 0, 1, '2021-08-05 13:24:27'),
(7, 'AI', 'ANGUILLA', 'Anguilla', 'AIA', 660, 1264, 0, 1, '2021-08-05 13:24:30'),
(8, 'AQ', 'ANTARCTICA', 'Antarctica', NULL, NULL, 0, 0, 1, '2021-08-05 13:24:34'),
(9, 'AG', 'ANTIGUA AND BARBUDA', 'Antigua and Barbuda', 'ATG', 28, 1268, 0, 1, '2021-11-12 13:44:54'),
(10, 'AR', 'ARGENTINA', 'Argentina', 'ARG', 32, 54, 0, 1, '2021-11-12 13:44:57'),
(11, 'AM', 'ARMENIA', 'Armenia', 'ARM', 51, 374, 0, 0, '2021-05-25 09:45:23'),
(12, 'AW', 'ARUBA', 'Aruba', 'ABW', 533, 297, 0, 0, '2021-05-25 09:45:23'),
(13, 'AU', 'AUSTRALIA', 'Australia', 'AUS', 36, 61, 0, 0, '2021-05-25 09:45:23'),
(14, 'AT', 'AUSTRIA', 'Austria', 'AUT', 40, 43, 0, 0, '2021-05-25 09:45:23'),
(15, 'AZ', 'AZERBAIJAN', 'Azerbaijan', 'AZE', 31, 994, 0, 0, '2021-05-25 09:45:23'),
(16, 'BS', 'BAHAMAS', 'Bahamas', 'BHS', 44, 1242, 0, 0, '2021-05-25 09:45:23'),
(17, 'BH', 'BAHRAIN', 'Bahrain', 'BHR', 48, 973, 0, 0, '2021-05-25 09:45:23'),
(18, 'BD', 'BANGLADESH', 'Bangladesh', 'BGD', 50, 880, 0, 0, '2021-05-25 09:45:23'),
(19, 'BB', 'BARBADOS', 'Barbados', 'BRB', 52, 1246, 0, 0, '2021-05-25 09:45:23'),
(20, 'BY', 'BELARUS', 'Belarus', 'BLR', 112, 375, 0, 0, '2021-05-25 09:45:23'),
(21, 'BE', 'BELGIUM', 'Belgium', 'BEL', 56, 32, 0, 0, '2021-05-25 09:45:23'),
(22, 'BZ', 'BELIZE', 'Belize', 'BLZ', 84, 501, 0, 0, '2021-05-25 09:45:23'),
(23, 'BJ', 'BENIN', 'Benin', 'BEN', 204, 229, 0, 0, '2021-05-25 09:45:23'),
(24, 'BM', 'BERMUDA', 'Bermuda', 'BMU', 60, 1441, 0, 0, '2021-05-25 09:45:23'),
(25, 'BT', 'BHUTAN', 'Bhutan', 'BTN', 64, 975, 0, 0, '2021-05-25 09:45:23'),
(26, 'BO', 'BOLIVIA', 'Bolivia', 'BOL', 68, 591, 0, 0, '2021-05-25 09:45:23'),
(27, 'BA', 'BOSNIA AND HERZEGOVINA', 'Bosnia and Herzegovina', 'BIH', 70, 387, 0, 0, '2021-05-25 09:45:23'),
(28, 'BW', 'BOTSWANA', 'Botswana', 'BWA', 72, 267, 0, 0, '2021-05-25 09:45:23'),
(29, 'BV', 'BOUVET ISLAND', 'Bouvet Island', NULL, NULL, 0, 0, 0, '2021-05-25 09:45:23'),
(30, 'BR', 'BRAZIL', 'Brazil', 'BRA', 76, 55, 0, 0, '2021-05-25 09:45:23'),
(31, 'IO', 'BRITISH INDIAN OCEAN TERRITORY', 'British Indian Ocean Territory', NULL, NULL, 246, 0, 0, '2021-05-25 09:45:23'),
(32, 'BN', 'BRUNEI DARUSSALAM', 'Brunei Darussalam', 'BRN', 96, 673, 0, 0, '2021-05-25 09:45:23'),
(33, 'BG', 'BULGARIA', 'Bulgaria', 'BGR', 100, 359, 0, 0, '2021-05-25 09:45:23'),
(34, 'BF', 'BURKINA FASO', 'Burkina Faso', 'BFA', 854, 226, 0, 0, '2021-05-25 09:45:23'),
(35, 'BI', 'BURUNDI', 'Burundi', 'BDI', 108, 257, 0, 0, '2021-05-25 09:45:23'),
(36, 'KH', 'CAMBODIA', 'Cambodia', 'KHM', 116, 855, 0, 0, '2021-05-25 09:45:23'),
(37, 'CM', 'CAMEROON', 'Cameroon', 'CMR', 120, 237, 0, 0, '2021-05-25 09:45:23'),
(38, 'CA', 'CANADA', 'Canada', 'CAN', 124, 1, 0, 1, '2021-08-05 13:23:42'),
(39, 'CV', 'CAPE VERDE', 'Cape Verde', 'CPV', 132, 238, 0, 0, '2021-05-25 09:45:23'),
(40, 'KY', 'CAYMAN ISLANDS', 'Cayman Islands', 'CYM', 136, 1345, 0, 0, '2021-05-25 09:45:23'),
(41, 'CF', 'CENTRAL AFRICAN REPUBLIC', 'Central African Republic', 'CAF', 140, 236, 0, 0, '2021-05-25 09:45:23'),
(42, 'TD', 'CHAD', 'Chad', 'TCD', 148, 235, 0, 0, '2021-05-25 09:45:23'),
(43, 'CL', 'CHILE', 'Chile', 'CHL', 152, 56, 0, 0, '2021-05-25 09:45:23'),
(44, 'CN', 'CHINA', 'China', 'CHN', 156, 86, 0, 0, '2021-05-25 09:45:23'),
(45, 'CX', 'CHRISTMAS ISLAND', 'Christmas Island', NULL, NULL, 61, 0, 0, '2021-05-25 09:45:23'),
(46, 'CC', 'COCOS (KEELING) ISLANDS', 'Cocos (Keeling) Islands', NULL, NULL, 672, 0, 0, '2021-05-25 09:45:23'),
(47, 'CO', 'COLOMBIA', 'Colombia', 'COL', 170, 57, 0, 0, '2021-05-25 09:45:23'),
(48, 'KM', 'COMOROS', 'Comoros', 'COM', 174, 269, 0, 0, '2021-05-25 09:45:23'),
(49, 'CG', 'CONGO', 'Congo', 'COG', 178, 242, 0, 0, '2021-05-25 09:45:23'),
(50, 'CD', 'CONGO, THE DEMOCRATIC REPUBLIC OF THE', 'Congo, the Democratic Republic of the', 'COD', 180, 242, 0, 0, '2021-05-25 09:45:23'),
(51, 'CK', 'COOK ISLANDS', 'Cook Islands', 'COK', 184, 682, 0, 0, '2021-05-25 09:45:23'),
(52, 'CR', 'COSTA RICA', 'Costa Rica', 'CRI', 188, 506, 0, 0, '2021-05-25 09:45:23'),
(53, 'CI', 'COTE D\'IVOIRE', 'Cote D\'Ivoire', 'CIV', 384, 225, 0, 0, '2021-05-25 09:45:23'),
(54, 'HR', 'CROATIA', 'Croatia', 'HRV', 191, 385, 0, 0, '2021-05-25 09:45:23'),
(55, 'CU', 'CUBA', 'Cuba', 'CUB', 192, 53, 0, 0, '2021-05-25 09:45:23'),
(56, 'CY', 'CYPRUS', 'Cyprus', 'CYP', 196, 357, 0, 0, '2021-05-25 09:45:23'),
(57, 'CZ', 'CZECH REPUBLIC', 'Czech Republic', 'CZE', 203, 420, 0, 0, '2021-05-25 09:45:23'),
(58, 'DK', 'DENMARK', 'Denmark', 'DNK', 208, 45, 0, 0, '2021-05-25 09:45:23'),
(59, 'DJ', 'DJIBOUTI', 'Djibouti', 'DJI', 262, 253, 0, 0, '2021-05-25 09:45:23'),
(60, 'DM', 'DOMINICA', 'Dominica', 'DMA', 212, 1767, 0, 1, '2021-08-05 13:23:55'),
(61, 'DO', 'DOMINICAN REPUBLIC', 'Dominican Republic', 'DOM', 214, 1809, 0, 0, '2021-05-25 09:45:23'),
(62, 'EC', 'ECUADOR', 'Ecuador', 'ECU', 218, 593, 0, 0, '2021-05-25 09:45:23'),
(63, 'EG', 'EGYPT', 'Egypt', 'EGY', 818, 20, 0, 0, '2021-05-25 09:45:23'),
(64, 'SV', 'EL SALVADOR', 'El Salvador', 'SLV', 222, 503, 0, 0, '2021-05-25 09:45:23'),
(65, 'GQ', 'EQUATORIAL GUINEA', 'Equatorial Guinea', 'GNQ', 226, 240, 0, 0, '2021-05-25 09:45:23'),
(66, 'ER', 'ERITREA', 'Eritrea', 'ERI', 232, 291, 0, 0, '2021-05-25 09:45:23'),
(67, 'EE', 'ESTONIA', 'Estonia', 'EST', 233, 372, 0, 0, '2021-05-25 09:45:23'),
(68, 'ET', 'ETHIOPIA', 'Ethiopia', 'ETH', 231, 251, 0, 0, '2021-05-25 09:45:23'),
(69, 'FK', 'FALKLAND ISLANDS (MALVINAS)', 'Falkland Islands (Malvinas)', 'FLK', 238, 500, 0, 0, '2021-05-25 09:45:23'),
(70, 'FO', 'FAROE ISLANDS', 'Faroe Islands', 'FRO', 234, 298, 0, 0, '2021-05-25 09:45:23'),
(71, 'FJ', 'FIJI', 'Fiji', 'FJI', 242, 679, 0, 0, '2021-05-25 09:45:23'),
(72, 'FI', 'FINLAND', 'Finland', 'FIN', 246, 358, 0, 0, '2021-05-25 09:45:23'),
(73, 'FR', 'FRANCE', 'France', 'FRA', 250, 33, 0, 0, '2021-05-25 09:45:23'),
(74, 'GF', 'FRENCH GUIANA', 'French Guiana', 'GUF', 254, 594, 0, 0, '2021-05-25 09:45:23'),
(75, 'PF', 'FRENCH POLYNESIA', 'French Polynesia', 'PYF', 258, 689, 0, 0, '2021-05-25 09:45:23'),
(76, 'TF', 'FRENCH SOUTHERN TERRITORIES', 'French Southern Territories', NULL, NULL, 0, 0, 0, '2021-05-25 09:45:23'),
(77, 'GA', 'GABON', 'Gabon', 'GAB', 266, 241, 0, 0, '2021-05-25 09:45:23'),
(78, 'GM', 'GAMBIA', 'Gambia', 'GMB', 270, 220, 0, 0, '2021-05-25 09:45:23'),
(79, 'GE', 'GEORGIA', 'Georgia', 'GEO', 268, 995, 0, 0, '2021-05-25 09:45:23'),
(80, 'DE', 'GERMANY', 'Germany', 'DEU', 276, 49, 0, 0, '2021-05-25 09:45:23'),
(81, 'GH', 'GHANA', 'Ghana', 'GHA', 288, 233, 0, 0, '2021-05-25 09:45:23'),
(82, 'GI', 'GIBRALTAR', 'Gibraltar', 'GIB', 292, 350, 0, 0, '2021-05-25 09:45:23'),
(83, 'GR', 'GREECE', 'Greece', 'GRC', 300, 30, 0, 0, '2021-05-25 09:45:23'),
(84, 'GL', 'GREENLAND', 'Greenland', 'GRL', 304, 299, 0, 0, '2021-05-25 09:45:23'),
(85, 'GD', 'GRENADA', 'Grenada', 'GRD', 308, 1473, 0, 0, '2021-05-25 09:45:23'),
(86, 'GP', 'GUADELOUPE', 'Guadeloupe', 'GLP', 312, 590, 0, 0, '2021-05-25 09:45:23'),
(87, 'GU', 'GUAM', 'Guam', 'GUM', 316, 1671, 0, 0, '2021-05-25 09:45:23'),
(88, 'GT', 'GUATEMALA', 'Guatemala', 'GTM', 320, 502, 0, 0, '2021-05-25 09:45:23'),
(89, 'GN', 'GUINEA', 'Guinea', 'GIN', 324, 224, 0, 0, '2021-05-25 09:45:23'),
(90, 'GW', 'GUINEA-BISSAU', 'Guinea-Bissau', 'GNB', 624, 245, 0, 0, '2021-05-25 09:45:23'),
(91, 'GY', 'GUYANA', 'Guyana', 'GUY', 328, 592, 0, 0, '2021-05-25 09:45:23'),
(92, 'HT', 'HAITI', 'Haiti', 'HTI', 332, 509, 0, 0, '2021-05-25 09:45:23'),
(93, 'HM', 'HEARD ISLAND AND MCDONALD ISLANDS', 'Heard Island and Mcdonald Islands', NULL, NULL, 0, 0, 0, '2021-05-25 09:45:23'),
(94, 'VA', 'HOLY SEE (VATICAN CITY STATE)', 'Holy See (Vatican City State)', 'VAT', 336, 39, 0, 0, '2021-05-25 09:45:23'),
(95, 'HN', 'HONDURAS', 'Honduras', 'HND', 340, 504, 0, 0, '2021-05-25 09:45:23'),
(96, 'HK', 'HONG KONG', 'Hong Kong', 'HKG', 344, 852, 0, 0, '2021-05-25 09:45:23'),
(97, 'HU', 'HUNGARY', 'Hungary', 'HUN', 348, 36, 0, 0, '2021-05-25 09:45:23'),
(98, 'IS', 'ICELAND', 'Iceland', 'ISL', 352, 354, 0, 0, '2021-05-25 09:45:23'),
(99, 'IN', 'INDIA', 'India', 'IND', 356, 91, 0, 1, '2021-12-23 10:18:48'),
(100, 'ID', 'INDONESIA', 'Indonesia', 'IDN', 360, 62, 0, 0, '2021-05-25 09:45:23'),
(101, 'IR', 'IRAN, ISLAMIC REPUBLIC OF', 'Iran, Islamic Republic of', 'IRN', 364, 98, 0, 0, '2021-05-25 09:45:23'),
(102, 'IQ', 'IRAQ', 'Iraq', 'IRQ', 368, 964, 0, 0, '2021-05-25 09:45:23'),
(103, 'IE', 'IRELAND', 'Ireland', 'IRL', 372, 353, 0, 0, '2021-05-25 09:45:23'),
(104, 'IL', 'ISRAEL', 'Israel', 'ISR', 376, 972, 0, 0, '2021-05-25 09:45:23'),
(105, 'IT', 'ITALY', 'Italy', 'ITA', 380, 39, 0, 0, '2021-05-25 09:45:23'),
(106, 'JM', 'JAMAICA', 'Jamaica', 'JAM', 388, 1876, 0, 0, '2021-05-25 09:45:23'),
(107, 'JP', 'JAPAN', 'Japan', 'JPN', 392, 81, 0, 0, '2021-05-25 09:45:23'),
(108, 'JO', 'JORDAN', 'Jordan', 'JOR', 400, 962, 0, 0, '2021-05-25 09:45:23'),
(109, 'KZ', 'KAZAKHSTAN', 'Kazakhstan', 'KAZ', 398, 7, 0, 0, '2021-05-25 09:45:23'),
(110, 'KE', 'KENYA', 'Kenya', 'KEN', 404, 254, 0, 0, '2021-05-25 09:45:23'),
(111, 'KI', 'KIRIBATI', 'Kiribati', 'KIR', 296, 686, 0, 0, '2021-05-25 09:45:23'),
(112, 'KP', 'KOREA, DEMOCRATIC PEOPLE\'S REPUBLIC OF', 'Korea, Democratic People\'s Republic of', 'PRK', 408, 850, 0, 0, '2021-05-25 09:45:23'),
(113, 'KR', 'KOREA, REPUBLIC OF', 'Korea, Republic of', 'KOR', 410, 82, 0, 0, '2021-05-25 09:45:23'),
(114, 'KW', 'KUWAIT', 'Kuwait', 'KWT', 414, 965, 0, 0, '2021-05-25 09:45:23'),
(115, 'KG', 'KYRGYZSTAN', 'Kyrgyzstan', 'KGZ', 417, 996, 0, 0, '2021-05-25 09:45:23'),
(116, 'LA', 'LAO PEOPLE\'S DEMOCRATIC REPUBLIC', 'Lao People\'s Democratic Republic', 'LAO', 418, 856, 0, 0, '2021-05-25 09:45:23'),
(117, 'LV', 'LATVIA', 'Latvia', 'LVA', 428, 371, 0, 0, '2021-05-25 09:45:23'),
(118, 'LB', 'LEBANON', 'Lebanon', 'LBN', 422, 961, 0, 0, '2021-05-25 09:45:23'),
(119, 'LS', 'LESOTHO', 'Lesotho', 'LSO', 426, 266, 0, 0, '2021-05-25 09:45:23'),
(120, 'LR', 'LIBERIA', 'Liberia', 'LBR', 430, 231, 0, 0, '2021-05-25 09:45:23'),
(121, 'LY', 'LIBYAN ARAB JAMAHIRIYA', 'Libyan Arab Jamahiriya', 'LBY', 434, 218, 0, 0, '2021-05-25 09:45:23'),
(122, 'LI', 'LIECHTENSTEIN', 'Liechtenstein', 'LIE', 438, 423, 0, 0, '2021-05-25 09:45:23'),
(123, 'LT', 'LITHUANIA', 'Lithuania', 'LTU', 440, 370, 0, 0, '2021-05-25 09:45:23'),
(124, 'LU', 'LUXEMBOURG', 'Luxembourg', 'LUX', 442, 352, 0, 0, '2021-05-25 09:45:23'),
(125, 'MO', 'MACAO', 'Macao', 'MAC', 446, 853, 0, 0, '2021-05-25 09:45:23'),
(126, 'MK', 'MACEDONIA, THE FORMER YUGOSLAV REPUBLIC OF', 'Macedonia, the Former Yugoslav Republic of', 'MKD', 807, 389, 0, 0, '2021-05-25 09:45:23'),
(127, 'MG', 'MADAGASCAR', 'Madagascar', 'MDG', 450, 261, 0, 0, '2021-05-25 09:45:23'),
(128, 'MW', 'MALAWI', 'Malawi', 'MWI', 454, 265, 0, 0, '2021-05-25 09:45:23'),
(129, 'MY', 'MALAYSIA', 'Malaysia', 'MYS', 458, 60, 0, 0, '2021-05-25 09:45:23'),
(130, 'MV', 'MALDIVES', 'Maldives', 'MDV', 462, 960, 0, 0, '2021-05-25 09:45:23'),
(131, 'ML', 'MALI', 'Mali', 'MLI', 466, 223, 0, 0, '2021-05-25 09:45:23'),
(132, 'MT', 'MALTA', 'Malta', 'MLT', 470, 356, 0, 0, '2021-05-25 09:45:23'),
(133, 'MH', 'MARSHALL ISLANDS', 'Marshall Islands', 'MHL', 584, 692, 0, 0, '2021-05-25 09:45:23'),
(134, 'MQ', 'MARTINIQUE', 'Martinique', 'MTQ', 474, 596, 0, 0, '2021-05-25 09:45:23'),
(135, 'MR', 'MAURITANIA', 'Mauritania', 'MRT', 478, 222, 0, 0, '2021-05-25 09:45:23'),
(136, 'MU', 'MAURITIUS', 'Mauritius', 'MUS', 480, 230, 0, 0, '2021-05-25 09:45:23'),
(137, 'YT', 'MAYOTTE', 'Mayotte', NULL, NULL, 269, 0, 0, '2021-05-25 09:45:23'),
(138, 'MX', 'MEXICO', 'Mexico', 'MEX', 484, 52, 0, 0, '2021-05-25 09:45:23'),
(139, 'FM', 'MICRONESIA, FEDERATED STATES OF', 'Micronesia, Federated States of', 'FSM', 583, 691, 0, 0, '2021-05-25 09:45:23'),
(140, 'MD', 'MOLDOVA, REPUBLIC OF', 'Moldova, Republic of', 'MDA', 498, 373, 0, 0, '2021-05-25 09:45:23'),
(141, 'MC', 'MONACO', 'Monaco', 'MCO', 492, 377, 0, 0, '2021-05-25 09:45:23'),
(142, 'MN', 'MONGOLIA', 'Mongolia', 'MNG', 496, 976, 0, 0, '2021-05-25 09:45:23'),
(143, 'MS', 'MONTSERRAT', 'Montserrat', 'MSR', 500, 1664, 0, 0, '2021-05-25 09:45:23'),
(144, 'MA', 'MOROCCO', 'Morocco', 'MAR', 504, 212, 0, 0, '2021-05-25 09:45:23'),
(145, 'MZ', 'MOZAMBIQUE', 'Mozambique', 'MOZ', 508, 258, 0, 0, '2021-05-25 09:45:23'),
(146, 'MM', 'MYANMAR', 'Myanmar', 'MMR', 104, 95, 0, 0, '2021-05-25 09:45:23'),
(147, 'NA', 'NAMIBIA', 'Namibia', 'NAM', 516, 264, 0, 0, '2021-05-25 09:45:23'),
(148, 'NR', 'NAURU', 'Nauru', 'NRU', 520, 674, 0, 0, '2021-05-25 09:45:23'),
(149, 'NP', 'NEPAL', 'Nepal', 'NPL', 524, 977, 0, 0, '2021-05-25 09:45:23'),
(150, 'NL', 'NETHERLANDS', 'Netherlands', 'NLD', 528, 31, 0, 0, '2021-05-25 09:45:23'),
(151, 'AN', 'NETHERLANDS ANTILLES', 'Netherlands Antilles', 'ANT', 530, 599, 0, 0, '2021-05-25 09:45:23'),
(152, 'NC', 'NEW CALEDONIA', 'New Caledonia', 'NCL', 540, 687, 0, 0, '2021-05-25 09:45:23'),
(153, 'NZ', 'NEW ZEALAND', 'New Zealand', 'NZL', 554, 64, 0, 0, '2021-05-25 09:45:23'),
(154, 'NI', 'NICARAGUA', 'Nicaragua', 'NIC', 558, 505, 0, 0, '2021-05-25 09:45:23'),
(155, 'NE', 'NIGER', 'Niger', 'NER', 562, 227, 0, 0, '2021-05-25 09:45:23'),
(156, 'NG', 'NIGERIA', 'Nigeria', 'NGA', 566, 234, 0, 0, '2021-05-25 09:45:23'),
(157, 'NU', 'NIUE', 'Niue', 'NIU', 570, 683, 0, 0, '2021-05-25 09:45:23'),
(158, 'NF', 'NORFOLK ISLAND', 'Norfolk Island', 'NFK', 574, 672, 0, 0, '2021-05-25 09:45:23'),
(159, 'MP', 'NORTHERN MARIANA ISLANDS', 'Northern Mariana Islands', 'MNP', 580, 1670, 0, 0, '2021-05-25 09:45:23'),
(160, 'NO', 'NORWAY', 'Norway', 'NOR', 578, 47, 0, 0, '2021-05-25 09:45:23'),
(161, 'OM', 'OMAN', 'Oman', 'OMN', 512, 968, 0, 0, '2021-05-25 09:45:23'),
(162, 'PK', 'PAKISTAN', 'Pakistan', 'PAK', 586, 92, 0, 0, '2021-05-25 09:45:23'),
(163, 'PW', 'PALAU', 'Palau', 'PLW', 585, 680, 0, 0, '2021-05-25 09:45:23'),
(164, 'PS', 'PALESTINIAN TERRITORY, OCCUPIED', 'Palestinian Territory, Occupied', NULL, NULL, 970, 0, 0, '2021-05-25 09:45:23'),
(165, 'PA', 'PANAMA', 'Panama', 'PAN', 591, 507, 0, 0, '2021-05-25 09:45:23'),
(166, 'PG', 'PAPUA NEW GUINEA', 'Papua New Guinea', 'PNG', 598, 675, 0, 0, '2021-05-25 09:45:23'),
(167, 'PY', 'PARAGUAY', 'Paraguay', 'PRY', 600, 595, 0, 0, '2021-05-25 09:45:23'),
(168, 'PE', 'PERU', 'Peru', 'PER', 604, 51, 0, 0, '2021-05-25 09:45:23'),
(169, 'PH', 'PHILIPPINES', 'Philippines', 'PHL', 608, 63, 0, 0, '2021-05-25 09:45:23'),
(170, 'PN', 'PITCAIRN', 'Pitcairn', 'PCN', 612, 0, 0, 0, '2021-05-25 09:45:23'),
(171, 'PL', 'POLAND', 'Poland', 'POL', 616, 48, 0, 0, '2021-05-25 09:45:23'),
(172, 'PT', 'PORTUGAL', 'Portugal', 'PRT', 620, 351, 0, 0, '2021-05-25 09:45:23'),
(173, 'PR', 'PUERTO RICO', 'Puerto Rico', 'PRI', 630, 1787, 0, 0, '2021-05-25 09:45:23'),
(174, 'QA', 'QATAR', 'Qatar', 'QAT', 634, 974, 0, 0, '2021-05-25 09:45:23'),
(175, 'RE', 'REUNION', 'Reunion', 'REU', 638, 262, 0, 0, '2021-05-25 09:45:23'),
(176, 'RO', 'ROMANIA', 'Romania', 'ROM', 642, 40, 0, 0, '2021-05-25 09:45:23'),
(177, 'RU', 'RUSSIAN FEDERATION', 'Russian Federation', 'RUS', 643, 70, 0, 0, '2021-05-25 09:45:23'),
(178, 'RW', 'RWANDA', 'Rwanda', 'RWA', 646, 250, 0, 0, '2021-05-25 09:45:23'),
(179, 'SH', 'SAINT HELENA', 'Saint Helena', 'SHN', 654, 290, 0, 0, '2021-05-25 09:45:23'),
(180, 'KN', 'SAINT KITTS AND NEVIS', 'Saint Kitts and Nevis', 'KNA', 659, 1869, 0, 0, '2021-05-25 09:45:23'),
(181, 'LC', 'SAINT LUCIA', 'Saint Lucia', 'LCA', 662, 1758, 0, 0, '2021-05-25 09:45:23'),
(182, 'PM', 'SAINT PIERRE AND MIQUELON', 'Saint Pierre and Miquelon', 'SPM', 666, 508, 0, 0, '2021-05-25 09:45:23'),
(183, 'VC', 'SAINT VINCENT AND THE GRENADINES', 'Saint Vincent and the Grenadines', 'VCT', 670, 1784, 0, 0, '2021-05-25 09:45:23'),
(184, 'WS', 'SAMOA', 'Samoa', 'WSM', 882, 684, 0, 0, '2021-05-25 09:45:23'),
(185, 'SM', 'SAN MARINO', 'San Marino', 'SMR', 674, 378, 0, 0, '2021-05-25 09:45:23'),
(186, 'ST', 'SAO TOME AND PRINCIPE', 'Sao Tome and Principe', 'STP', 678, 239, 0, 0, '2021-05-25 09:45:23'),
(187, 'SA', 'SAUDI ARABIA', 'Saudi Arabia', 'SAU', 682, 966, 0, 0, '2021-05-25 09:45:23'),
(188, 'SN', 'SENEGAL', 'Senegal', 'SEN', 686, 221, 0, 0, '2021-05-25 09:45:23'),
(189, 'CS', 'SERBIA AND MONTENEGRO', 'Serbia and Montenegro', NULL, NULL, 381, 0, 0, '2021-05-25 09:45:23'),
(190, 'SC', 'SEYCHELLES', 'Seychelles', 'SYC', 690, 248, 0, 0, '2021-05-25 09:45:23'),
(191, 'SL', 'SIERRA LEONE', 'Sierra Leone', 'SLE', 694, 232, 0, 0, '2021-05-25 09:45:23'),
(192, 'SG', 'SINGAPORE', 'Singapore', 'SGP', 702, 65, 0, 0, '2021-05-25 09:45:23'),
(193, 'SK', 'SLOVAKIA', 'Slovakia', 'SVK', 703, 421, 0, 0, '2021-05-25 09:45:23'),
(194, 'SI', 'SLOVENIA', 'Slovenia', 'SVN', 705, 386, 0, 0, '2021-05-25 09:45:23'),
(195, 'SB', 'SOLOMON ISLANDS', 'Solomon Islands', 'SLB', 90, 677, 0, 0, '2021-05-25 09:45:23'),
(196, 'SO', 'SOMALIA', 'Somalia', 'SOM', 706, 252, 0, 0, '2021-05-25 09:45:23'),
(197, 'ZA', 'SOUTH AFRICA', 'South Africa', 'ZAF', 710, 27, 0, 0, '2021-05-25 09:45:23'),
(198, 'GS', 'SOUTH GEORGIA AND THE SOUTH SANDWICH ISLANDS', 'South Georgia and the South Sandwich Islands', NULL, NULL, 0, 0, 0, '2021-05-25 09:45:23'),
(199, 'ES', 'SPAIN', 'Spain', 'ESP', 724, 34, 0, 0, '2021-05-25 09:45:23'),
(200, 'LK', 'SRI LANKA', 'Sri Lanka', 'LKA', 144, 94, 0, 0, '2021-05-25 09:45:23'),
(201, 'SD', 'SUDAN', 'Sudan', 'SDN', 736, 249, 0, 0, '2021-05-25 09:45:23'),
(202, 'SR', 'SURINAME', 'Suriname', 'SUR', 740, 597, 0, 0, '2021-05-25 09:45:23'),
(203, 'SJ', 'SVALBARD AND JAN MAYEN', 'Svalbard and Jan Mayen', 'SJM', 744, 47, 0, 0, '2021-05-25 09:45:23'),
(204, 'SZ', 'SWAZILAND', 'Swaziland', 'SWZ', 748, 268, 0, 0, '2021-05-25 09:45:23'),
(205, 'SE', 'SWEDEN', 'Sweden', 'SWE', 752, 46, 0, 0, '2021-05-25 09:45:23'),
(206, 'CH', 'SWITZERLAND', 'Switzerland', 'CHE', 756, 41, 0, 0, '2021-05-25 09:45:23'),
(207, 'SY', 'SYRIAN ARAB REPUBLIC', 'Syrian Arab Republic', 'SYR', 760, 963, 0, 0, '2021-05-25 09:45:23'),
(208, 'TW', 'TAIWAN, PROVINCE OF CHINA', 'Taiwan, Province of China', 'TWN', 158, 886, 0, 0, '2021-05-25 09:45:23'),
(209, 'TJ', 'TAJIKISTAN', 'Tajikistan', 'TJK', 762, 992, 0, 0, '2021-05-25 09:45:23'),
(210, 'TZ', 'TANZANIA, UNITED REPUBLIC OF', 'Tanzania, United Republic of', 'TZA', 834, 255, 0, 0, '2021-05-25 09:45:23'),
(211, 'TH', 'THAILAND', 'Thailand', 'THA', 764, 66, 0, 0, '2021-05-25 09:45:23'),
(212, 'TL', 'TIMOR-LESTE', 'Timor-Leste', NULL, NULL, 670, 0, 0, '2021-05-25 09:45:23'),
(213, 'TG', 'TOGO', 'Togo', 'TGO', 768, 228, 0, 0, '2021-05-25 09:45:23'),
(214, 'TK', 'TOKELAU', 'Tokelau', 'TKL', 772, 690, 0, 0, '2021-05-25 09:45:23'),
(215, 'TO', 'TONGA', 'Tonga', 'TON', 776, 676, 0, 0, '2021-05-25 09:45:23'),
(216, 'TT', 'TRINIDAD AND TOBAGO', 'Trinidad and Tobago', 'TTO', 780, 1868, 0, 0, '2021-05-25 09:45:23'),
(217, 'TN', 'TUNISIA', 'Tunisia', 'TUN', 788, 216, 0, 0, '2021-05-25 09:45:23'),
(218, 'TR', 'TURKEY', 'Turkey', 'TUR', 792, 90, 0, 0, '2021-05-25 09:45:23'),
(219, 'TM', 'TURKMENISTAN', 'Turkmenistan', 'TKM', 795, 7370, 0, 0, '2021-05-25 09:45:23'),
(220, 'TC', 'TURKS AND CAICOS ISLANDS', 'Turks and Caicos Islands', 'TCA', 796, 1649, 0, 0, '2021-05-25 09:45:23'),
(221, 'TV', 'TUVALU', 'Tuvalu', 'TUV', 798, 688, 0, 0, '2021-05-25 09:45:23'),
(222, 'UG', 'UGANDA', 'Uganda', 'UGA', 800, 256, 0, 0, '2021-05-25 09:45:23'),
(223, 'UA', 'UKRAINE', 'Ukraine', 'UKR', 804, 380, 0, 0, '2021-05-25 09:45:23'),
(224, 'AE', 'UNITED ARAB EMIRATES', 'United Arab Emirates', 'ARE', 784, 971, 0, 0, '2021-05-25 09:45:23'),
(225, 'GB', 'UNITED KINGDOM', 'United Kingdom', 'GBR', 826, 44, 0, 0, '2021-05-25 09:45:23'),
(226, 'US', 'UNITED STATES', 'United States', 'USA', 840, 1, 1, 1, '2021-12-23 10:28:38'),
(227, 'UM', 'UNITED STATES MINOR OUTLYING ISLANDS', 'United States Minor Outlying Islands', NULL, NULL, 1, 0, 0, '2021-05-25 09:45:23'),
(228, 'UY', 'URUGUAY', 'Uruguay', 'URY', 858, 598, 0, 0, '2021-05-25 09:45:23'),
(229, 'UZ', 'UZBEKISTAN', 'Uzbekistan', 'UZB', 860, 998, 0, 0, '2021-05-25 09:45:23'),
(230, 'VU', 'VANUATU', 'Vanuatu', 'VUT', 548, 678, 0, 0, '2021-05-25 09:45:23'),
(231, 'VE', 'VENEZUELA', 'Venezuela', 'VEN', 862, 58, 0, 0, '2021-05-25 09:45:23'),
(232, 'VN', 'VIET NAM', 'Viet Nam', 'VNM', 704, 84, 0, 0, '2021-05-25 09:45:23'),
(233, 'VG', 'VIRGIN ISLANDS, BRITISH', 'Virgin Islands, British', 'VGB', 92, 1284, 0, 0, '2021-05-25 09:45:23'),
(234, 'VI', 'VIRGIN ISLANDS, U.S.', 'Virgin Islands, U.s.', 'VIR', 850, 1340, 0, 0, '2021-05-25 09:45:23'),
(235, 'WF', 'WALLIS AND FUTUNA', 'Wallis and Futuna', 'WLF', 876, 681, 0, 0, '2021-05-25 09:45:23'),
(236, 'EH', 'WESTERN SAHARA', 'Western Sahara', 'ESH', 732, 212, 0, 0, '2021-05-25 09:45:23'),
(237, 'YE', 'YEMEN', 'Yemen', 'YEM', 887, 967, 0, 0, '2021-05-25 09:45:23'),
(238, 'ZM', 'ZAMBIA', 'Zambia', 'ZMB', 894, 260, 0, 0, '2021-05-25 09:45:23'),
(239, 'ZW', 'ZIMBABWE', 'Zimbabwe', 'ZWE', 716, 263, 0, 0, '2021-05-25 09:45:23'),
(240, 'RS', 'SERBIA', 'Serbia', 'SRB', 688, 381, 0, 0, '2021-05-25 09:45:23'),
(241, 'AP', 'ASIA PACIFIC REGION', 'Asia / Pacific Region', '0', 0, 0, 0, 0, '2021-05-25 09:45:23'),
(242, 'ME', 'MONTENEGRO', 'Montenegro', 'MNE', 499, 382, 0, 1, '2021-08-05 13:24:09'),
(243, 'AX', 'ALAND ISLANDS', 'Aland Islands', 'ALA', 248, 358, 0, 0, '2021-05-25 09:45:23'),
(244, 'BQ', 'BONAIRE, SINT EUSTATIUS AND SABA', 'Bonaire, Sint Eustatius and Saba', 'BES', 535, 599, 0, 0, '2021-05-25 09:45:23'),
(245, 'CW', 'CURACAO', 'Curacao', 'CUW', 531, 599, 0, 0, '2021-05-25 09:45:23'),
(246, 'GG', 'GUERNSEY', 'Guernsey', 'GGY', 831, 44, 0, 0, '2021-05-25 09:45:23'),
(247, 'IM', 'ISLE OF MAN', 'Isle of Man', 'IMN', 833, 44, 0, 0, '2021-05-25 09:45:23'),
(248, 'JE', 'JERSEY', 'Jersey', 'JEY', 832, 44, 0, 0, '2021-05-25 09:45:23'),
(249, 'XK', 'KOSOVO', 'Kosovo', '---', 0, 381, 0, 0, '2021-05-25 09:45:23'),
(250, 'BL', 'SAINT BARTHELEMY', 'Saint Barthelemy', 'BLM', 652, 590, 0, 0, '2021-05-25 09:45:23'),
(251, 'MF', 'SAINT MARTIN', 'Saint Martin', 'MAF', 663, 590, 0, 0, '2021-05-25 09:45:23'),
(252, 'SX', 'SINT MAARTEN', 'Sint Maarten', 'SXM', 534, 1, 0, 0, '2021-05-25 09:45:23'),
(253, 'SS', 'SOUTH SUDAN', 'South Sudan', 'SSD', 728, 211, 0, 0, '2021-05-25 09:45:23');

-- --------------------------------------------------------

--
-- Table structure for table `coupon`
--

CREATE TABLE `coupon` (
  `entity_id` int(11) NOT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `description` text CHARACTER SET utf8 DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `amount_type` enum('Percentage','Amount') DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `max_amount` decimal(20,2) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `coupon_type` enum('free_delivery','discount_on_items','discount_on_cart','discount_on_combo','user_registration','dine_in','discount_on_categories') DEFAULT NULL,
  `show_in_home` tinyint(4) NOT NULL DEFAULT 0,
  `updated_date` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `status` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_category_map`
--

CREATE TABLE `coupon_category_map` (
  `entity_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `category_content_id` int(11) NOT NULL,
  `discount_type` enum('Amount','Percentage') NOT NULL,
  `discount_value` decimal(20,2) NOT NULL,
  `minimum_amount` decimal(20,2) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_item_map`
--

CREATE TABLE `coupon_item_map` (
  `entity_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `package_id` int(11) DEFAULT NULL,
  `coupon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_restaurant_map`
--

CREATE TABLE `coupon_restaurant_map` (
  `entity_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `currency_id` int(11) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `country_name` varchar(255) NOT NULL,
  `dial_code` varchar(255) DEFAULT NULL,
  `currency_name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `currency_symbol` varchar(255) CHARACTER SET utf8 NOT NULL,
  `currency_code` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`currency_id`, `code`, `country_name`, `dial_code`, `currency_name`, `currency_symbol`, `currency_code`) VALUES
(1, 'AF', 'Afghanistan', '93', 'Afghan afghani', '؋', 'AFN'),
(2, 'AL', 'Albania', '355', 'Albanian lek', 'L', 'ALL'),
(3, 'DZ', 'Algeria', '213', 'Algerian dinar', 'د.ج', 'DZD'),
(4, 'AS', 'American Samoa', '1684', '', '', ''),
(5, 'AD', 'Andorra', '376', 'Euro', '€', 'EUR'),
(6, 'AO', 'Angola', '244', 'Angolan kwanza', 'Kz', 'AOA'),
(7, 'AI', 'Anguilla', '1264', 'East Caribbean dolla', '$', 'XCD'),
(8, 'AQ', 'Antarctica', '0', '', '', ''),
(9, 'AG', 'Antigua And Barbuda', '1268', 'East Caribbean dolla', '$', 'XCD'),
(10, 'AR', 'Argentina', '54', 'Argentine peso', '$', 'ARS'),
(11, 'AM', 'Armenia', '374', 'Armenian dram', '', 'AMD'),
(12, 'AW', 'Aruba', '297', 'Aruban florin', 'ƒ', 'AWG'),
(13, 'AU', 'Australia', '61', 'Australian dollar', '$', 'AUD'),
(14, 'AT', 'Austria', '43', 'Euro', '€', 'EUR'),
(15, 'AZ', 'Azerbaijan', '994', 'Azerbaijani manat', '', 'AZN'),
(16, 'BS', 'Bahamas The', '1242', '', '', ''),
(17, 'BH', 'Bahrain', '973', 'Bahraini dinar', '.د.ب', 'BHD'),
(18, 'BD', 'Bangladesh', '880', 'Bangladeshi taka', '৳', 'BDT'),
(19, 'BB', 'Barbados', '1246', 'Barbadian dollar', '$', 'BBD'),
(20, 'BY', 'Belarus', '375', 'Belarusian ruble', 'Br', 'BYR'),
(21, 'BE', 'Belgium', '32', 'Euro', '€', 'EUR'),
(22, 'BZ', 'Belize', '501', 'Belize dollar', '$', 'BZD'),
(23, 'BJ', 'Benin', '229', 'West African CFA fra', 'Fr', 'XOF'),
(24, 'BM', 'Bermuda', '1441', 'Bermudian dollar', '$', 'BMD'),
(25, 'BT', 'Bhutan', '975', 'Bhutanese ngultrum', 'Nu.', 'BTN'),
(26, 'BO', 'Bolivia', '591', 'Bolivian boliviano', 'Bs.', 'BOB'),
(27, 'BA', 'Bosnia and Herzegovina', '387', 'Bosnia and Herzegovi', 'KM or КМ', 'BAM'),
(28, 'BW', 'Botswana', '267', 'Botswana pula', 'P', 'BWP'),
(29, 'BV', 'Bouvet Island', '0', '', '', ''),
(30, 'BR', 'Brazil', '55', 'Brazilian real', 'R$', 'BRL'),
(31, 'IO', 'British Indian Ocean Territory', '246', 'United States dollar', '$', 'USD'),
(32, 'BN', 'Brunei', '673', 'Brunei dollar', '$', 'BND'),
(33, 'BG', 'Bulgaria', '359', 'Bulgarian lev', 'лв', 'BGN'),
(34, 'BF', 'Burkina Faso', '226', 'West African CFA fra', 'Fr', 'XOF'),
(35, 'BI', 'Burundi', '257', 'Burundian franc', 'Fr', 'BIF'),
(36, 'KH', 'Cambodia', '855', 'Cambodian riel', '៛', 'KHR'),
(37, 'CM', 'Cameroon', '237', 'Central African CFA ', 'Fr', 'XAF'),
(38, 'CA', 'Canada', '1', 'Canadian dollar', '$', 'CAD'),
(39, 'CV', 'Cape Verde', '238', 'Cape Verdean escudo', 'Esc or $', 'CVE'),
(40, 'KY', 'Cayman Islands', '1345', 'Cayman Islands dolla', '$', 'KYD'),
(41, 'CF', 'Central African Republic', '236', 'Central African CFA ', 'Fr', 'XAF'),
(42, 'TD', 'Chad', '235', 'Central African CFA ', 'Fr', 'XAF'),
(43, 'CL', 'Chile', '56', 'Chilean peso', '$', 'CLP'),
(44, 'CN', 'China', '86', 'Chinese yuan', '¥ or 元', 'CNY'),
(45, 'CX', 'Christmas Island', '61', '', '', ''),
(46, 'CC', 'Cocos (Keeling) Islands', '672', 'Australian dollar', '$', 'AUD'),
(47, 'CO', 'Colombia', '57', 'Colombian peso', '$', 'COP'),
(48, 'KM', 'Comoros', '269', 'Comorian franc', 'Fr', 'KMF'),
(49, 'CG', 'Congo', '242', '', '', ''),
(50, 'CD', 'Congo The Democratic Republic Of The', '242', '', '', ''),
(51, 'CK', 'Cook Islands', '682', 'New Zealand dollar', '$', 'NZD'),
(52, 'CR', 'Costa Rica', '506', 'Costa Rican colón', '₡', 'CRC'),
(53, 'CI', 'Cote D\'Ivoire (Ivory Coast)', '225', '', '', ''),
(54, 'HR', 'Croatia (Hrvatska)', '385', '', '', ''),
(55, 'CU', 'Cuba', '53', 'Cuban convertible pe', '$', 'CUC'),
(56, 'CY', 'Cyprus', '357', 'Euro', '€', 'EUR'),
(57, 'CZ', 'Czech Republic', '420', 'Czech koruna', 'Kč', 'CZK'),
(58, 'DK', 'Denmark', '45', 'Danish krone', 'kr', 'DKK'),
(59, 'DJ', 'Djibouti', '253', 'Djiboutian franc', 'Fr', 'DJF'),
(60, 'DM', 'Dominica', '1767', 'East Caribbean dolla', '$', 'XCD'),
(61, 'DO', 'Dominican Republic', '1809', 'Dominican peso', '$', 'DOP'),
(62, 'TP', 'East Timor', '670', 'United States dollar', '$', 'USD'),
(63, 'EC', 'Ecuador', '593', 'United States dollar', '$', 'USD'),
(64, 'EG', 'Egypt', '20', 'Egyptian pound', '£ or ج.م', 'EGP'),
(65, 'SV', 'El Salvador', '503', 'United States dollar', '$', 'USD'),
(66, 'GQ', 'Equatorial Guinea', '240', 'Central African CFA ', 'Fr', 'XAF'),
(67, 'ER', 'Eritrea', '291', 'Eritrean nakfa', 'Nfk', 'ERN'),
(68, 'EE', 'Estonia', '372', 'Euro', '€', 'EUR'),
(69, 'ET', 'Ethiopia', '251', 'Ethiopian birr', 'Br', 'ETB'),
(70, 'XA', 'External Territories of Australia', '61', '', '', ''),
(71, 'FK', 'Falkland Islands', '500', 'Falkland Islands pou', '£', 'FKP'),
(72, 'FO', 'Faroe Islands', '298', 'Danish krone', 'kr', 'DKK'),
(73, 'FJ', 'Fiji Islands', '679', '', '', ''),
(74, 'FI', 'Finland', '358', 'Euro', '€', 'EUR'),
(75, 'FR', 'France', '33', 'Euro', '€', 'EUR'),
(76, 'GF', 'French Guiana', '594', '', '', ''),
(77, 'PF', 'French Polynesia', '689', 'CFP franc', 'Fr', 'XPF'),
(78, 'TF', 'French Southern Territories', '0', '', '', ''),
(79, 'GA', 'Gabon', '241', 'Central African CFA ', 'Fr', 'XAF'),
(80, 'GM', 'Gambia The', '220', '', '', ''),
(81, 'GE', 'Georgia', '995', 'Georgian lari', 'ლ', 'GEL'),
(82, 'DE', 'Germany', '49', 'Euro', '€', 'EUR'),
(83, 'GH', 'Ghana', '233', 'Ghana cedi', '₵', 'GHS'),
(84, 'GI', 'Gibraltar', '350', 'Gibraltar pound', '£', 'GIP'),
(85, 'GR', 'Greece', '30', 'Euro', '€', 'EUR'),
(86, 'GL', 'Greenland', '299', '', '', ''),
(87, 'GD', 'Grenada', '1473', 'East Caribbean dolla', '$', 'XCD'),
(88, 'GP', 'Guadeloupe', '590', '', '', ''),
(89, 'GU', 'Guam', '1671', '', '', ''),
(90, 'GT', 'Guatemala', '502', 'Guatemalan quetzal', 'Q', 'GTQ'),
(91, 'XU', 'Guernsey and Alderney', '44', '', '', ''),
(92, 'GN', 'Guinea', '224', 'Guinean franc', 'Fr', 'GNF'),
(93, 'GW', 'Guinea-Bissau', '245', 'West African CFA fra', 'Fr', 'XOF'),
(94, 'GY', 'Guyana', '592', 'Guyanese dollar', '$', 'GYD'),
(95, 'HT', 'Haiti', '509', 'Haitian gourde', 'G', 'HTG'),
(96, 'HM', 'Heard and McDonald Islands', '0', '', '', ''),
(97, 'HN', 'Honduras', '504', 'Honduran lempira', 'L', 'HNL'),
(98, 'HK', 'Hong Kong S.A.R.', '852', '', '', ''),
(99, 'HU', 'Hungary', '36', 'Hungarian forint', 'Ft', 'HUF'),
(100, 'IS', 'Iceland', '354', 'Icelandic króna', 'kr', 'ISK'),
(101, 'IN', 'India', '91', 'Indian rupee', '&#2352;', 'INR'),
(102, 'ID', 'Indonesia', '62', 'Indonesian rupiah', 'Rp', 'IDR'),
(103, 'IR', 'Iran', '98', 'Iranian rial', '﷼', 'IRR'),
(104, 'IQ', 'Iraq', '964', 'Iraqi dinar', 'ع.د', 'IQD'),
(105, 'IE', 'Ireland', '353', 'Euro', '€', 'EUR'),
(106, 'IL', 'Israel', '972', 'Israeli new shekel', '₪', 'ILS'),
(107, 'IT', 'Italy', '39', 'Euro', '€', 'EUR'),
(108, 'JM', 'Jamaica', '1876', 'Jamaican dollar', '$', 'JMD'),
(109, 'JP', 'Japan', '81', 'Japanese yen', '¥', 'JPY'),
(110, 'XJ', 'Jersey', '44', 'British pound', '£', 'GBP'),
(111, 'JO', 'Jordan', '962', 'Jordanian dinar', 'د.ا', 'JOD'),
(112, 'KZ', 'Kazakhstan', '7', 'Kazakhstani tenge', '', 'KZT'),
(113, 'KE', 'Kenya', '254', 'Kenyan shilling', 'Sh', 'KES'),
(114, 'KI', 'Kiribati', '686', 'Australian dollar', '$', 'AUD'),
(115, 'KP', 'Korea North', '850', '', '', ''),
(116, 'KR', 'Korea South', '82', '', '', ''),
(117, 'KW', 'Kuwait', '965', 'Kuwaiti dinar', 'د.ك', 'KWD'),
(118, 'KG', 'Kyrgyzstan', '996', 'Kyrgyzstani som', 'лв', 'KGS'),
(119, 'LA', 'Laos', '856', 'Lao kip', '₭', 'LAK'),
(120, 'LV', 'Latvia', '371', 'Euro', '€', 'EUR'),
(121, 'LB', 'Lebanon', '961', 'Lebanese pound', 'ل.ل', 'LBP'),
(122, 'LS', 'Lesotho', '266', 'Lesotho loti', 'L', 'LSL'),
(123, 'LR', 'Liberia', '231', 'Liberian dollar', '$', 'LRD'),
(124, 'LY', 'Libya', '218', 'Libyan dinar', 'ل.د', 'LYD'),
(125, 'LI', 'Liechtenstein', '423', 'Swiss franc', 'Fr', 'CHF'),
(126, 'LT', 'Lithuania', '370', 'Euro', '€', 'EUR'),
(127, 'LU', 'Luxembourg', '352', 'Euro', '€', 'EUR'),
(128, 'MO', 'Macau S.A.R.', '853', '', '', ''),
(129, 'MK', 'Macedonia', '389', '', '', ''),
(130, 'MG', 'Madagascar', '261', 'Malagasy ariary', 'Ar', 'MGA'),
(131, 'MW', 'Malawi', '265', 'Malawian kwacha', 'MK', 'MWK'),
(132, 'MY', 'Malaysia', '60', 'Malaysian ringgit', 'RM', 'MYR'),
(133, 'MV', 'Maldives', '960', 'Maldivian rufiyaa', '.ރ', 'MVR'),
(134, 'ML', 'Mali', '223', 'West African CFA fra', 'Fr', 'XOF'),
(135, 'MT', 'Malta', '356', 'Euro', '€', 'EUR'),
(136, 'XM', 'Man (Isle of)', '44', '', '', ''),
(137, 'MH', 'Marshall Islands', '692', 'United States dollar', '$', 'USD'),
(138, 'MQ', 'Martinique', '596', '', '', ''),
(139, 'MR', 'Mauritania', '222', 'Mauritanian ouguiya', 'UM', 'MRO'),
(140, 'MU', 'Mauritius', '230', 'Mauritian rupee', '₨', 'MUR'),
(141, 'YT', 'Mayotte', '269', '', '', ''),
(142, 'MX', 'Mexico', '52', 'Mexican peso', '$', 'MXN'),
(143, 'FM', 'Micronesia', '691', 'Micronesian dollar', '$', ''),
(144, 'MD', 'Moldova', '373', 'Moldovan leu', 'L', 'MDL'),
(145, 'MC', 'Monaco', '377', 'Euro', '€', 'EUR'),
(146, 'MN', 'Mongolia', '976', 'Mongolian tögrög', '₮', 'MNT'),
(147, 'MS', 'Montserrat', '1664', 'East Caribbean dolla', '$', 'XCD'),
(148, 'MA', 'Morocco', '212', 'Moroccan dirham', 'د.م.', 'MAD'),
(149, 'MZ', 'Mozambique', '258', 'Mozambican metical', 'MT', 'MZN'),
(150, 'MM', 'Myanmar', '95', 'Burmese kyat', 'Ks', 'MMK'),
(151, 'NA', 'Namibia', '264', 'Namibian dollar', '$', 'NAD'),
(152, 'NR', 'Nauru', '674', 'Australian dollar', '$', 'AUD'),
(153, 'NP', 'Nepal', '977', 'Nepalese rupee', '₨', 'NPR'),
(154, 'AN', 'Netherlands Antilles', '599', '', '', ''),
(155, 'NL', 'Netherlands The', '31', '', '', ''),
(156, 'NC', 'New Caledonia', '687', 'CFP franc', 'Fr', 'XPF'),
(157, 'NZ', 'New Zealand', '64', 'New Zealand dollar', '$', 'NZD'),
(158, 'NI', 'Nicaragua', '505', 'Nicaraguan córdoba', 'C$', 'NIO'),
(159, 'NE', 'Niger', '227', 'West African CFA fra', 'Fr', 'XOF'),
(160, 'NG', 'Nigeria', '234', 'Nigerian naira', '₦', 'NGN'),
(161, 'NU', 'Niue', '683', 'New Zealand dollar', '$', 'NZD'),
(162, 'NF', 'Norfolk Island', '672', '', '', ''),
(163, 'MP', 'Northern Mariana Islands', '1670', '', '', ''),
(164, 'NO', 'Norway', '47', 'Norwegian krone', 'kr', 'NOK'),
(165, 'OM', 'Oman', '968', 'Omani rial', 'ر.ع.', 'OMR'),
(166, 'PK', 'Pakistan', '92', 'Pakistani rupee', '₨', 'PKR'),
(167, 'PW', 'Palau', '680', 'Palauan dollar', '$', ''),
(168, 'PS', 'Palestinian Territory Occupied', '970', '', '', ''),
(169, 'PA', 'Panama', '507', 'Panamanian balboa', 'B/.', 'PAB'),
(170, 'PG', 'Papua new Guinea', '675', 'Papua New Guinean ki', 'K', 'PGK'),
(171, 'PY', 'Paraguay', '595', 'Paraguayan guaraní', '₲', 'PYG'),
(172, 'PE', 'Peru', '51', 'Peruvian nuevo sol', 'S/.', 'PEN'),
(173, 'PH', 'Philippines', '63', 'Philippine peso', '₱', 'PHP'),
(174, 'PN', 'Pitcairn Island', '0', '', '', ''),
(175, 'PL', 'Poland', '48', 'Polish złoty', 'zł', 'PLN'),
(176, 'PT', 'Portugal', '351', 'Euro', '€', 'EUR'),
(177, 'PR', 'Puerto Rico', '1787', '', '', ''),
(178, 'QA', 'Qatar', '974', 'Qatari riyal', 'ر.ق', 'QAR'),
(179, 'RE', 'Reunion', '262', '', '', ''),
(180, 'RO', 'Romania', '40', 'Romanian leu', 'lei', 'RON'),
(181, 'RU', 'Russia', '70', 'Russian ruble', '', 'RUB'),
(182, 'RW', 'Rwanda', '250', 'Rwandan franc', 'Fr', 'RWF'),
(183, 'SH', 'Saint Helena', '290', 'Saint Helena pound', '£', 'SHP'),
(184, 'KN', 'Saint Kitts And Nevis', '1869', 'East Caribbean dolla', '$', 'XCD'),
(185, 'LC', 'Saint Lucia', '1758', 'East Caribbean dolla', '$', 'XCD'),
(186, 'PM', 'Saint Pierre and Miquelon', '508', '', '', ''),
(187, 'VC', 'Saint Vincent And The Grenadines', '1784', 'East Caribbean dolla', '$', 'XCD'),
(188, 'WS', 'Samoa', '684', 'Samoan tālā', 'T', 'WST'),
(189, 'SM', 'San Marino', '378', 'Euro', '€', 'EUR'),
(190, 'ST', 'Sao Tome and Principe', '239', 'São Tomé and Príncip', 'Db', 'STD'),
(191, 'SA', 'Saudi Arabia', '966', 'Saudi riyal', 'ر.س', 'SAR'),
(192, 'SN', 'Senegal', '221', 'West African CFA fra', 'Fr', 'XOF'),
(193, 'RS', 'Serbia', '381', 'Serbian dinar', 'дин. or din.', 'RSD'),
(194, 'SC', 'Seychelles', '248', 'Seychellois rupee', '₨', 'SCR'),
(195, 'SL', 'Sierra Leone', '232', 'Sierra Leonean leone', 'Le', 'SLL'),
(196, 'SG', 'Singapore', '65', 'Brunei dollar', '$', 'BND'),
(197, 'SK', 'Slovakia', '421', 'Euro', '€', 'EUR'),
(198, 'SI', 'Slovenia', '386', 'Euro', '€', 'EUR'),
(199, 'XG', 'Smaller Territories of the UK', '44', '', '', ''),
(200, 'SB', 'Solomon Islands', '677', 'Solomon Islands doll', '$', 'SBD'),
(201, 'SO', 'Somalia', '252', 'Somali shilling', 'Sh', 'SOS'),
(202, 'ZA', 'South Africa', '27', 'South African rand', 'R', 'ZAR'),
(203, 'GS', 'South Georgia', '0', '', '', ''),
(204, 'SS', 'South Sudan', '211', 'South Sudanese pound', '£', 'SSP'),
(205, 'ES', 'Spain', '34', 'Euro', '€', 'EUR'),
(206, 'LK', 'Sri Lanka', '94', 'Sri Lankan rupee', 'Rs or රු', 'LKR'),
(207, 'SD', 'Sudan', '249', 'Sudanese pound', 'ج.س.', 'SDG'),
(208, 'SR', 'Suriname', '597', 'Surinamese dollar', '$', 'SRD'),
(209, 'SJ', 'Svalbard And Jan Mayen Islands', '47', '', '', ''),
(210, 'SZ', 'Swaziland', '268', 'Swazi lilangeni', 'L', 'SZL'),
(211, 'SE', 'Sweden', '46', 'Swedish krona', 'kr', 'SEK'),
(212, 'CH', 'Switzerland', '41', 'Swiss franc', 'Fr', 'CHF'),
(213, 'SY', 'Syria', '963', 'Syrian pound', '£ or ل.س', 'SYP'),
(214, 'TW', 'Taiwan', '886', 'New Taiwan dollar', '$', 'TWD'),
(215, 'TJ', 'Tajikistan', '992', 'Tajikistani somoni', 'ЅМ', 'TJS'),
(216, 'TZ', 'Tanzania', '255', 'Tanzanian shilling', 'Sh', 'TZS'),
(217, 'TH', 'Thailand', '66', 'Thai baht', '฿', 'THB'),
(218, 'TG', 'Togo', '228', 'West African CFA fra', 'Fr', 'XOF'),
(219, 'TK', 'Tokelau', '690', '', '', ''),
(220, 'TO', 'Tonga', '676', 'Tongan paʻanga', 'T$', 'TOP'),
(221, 'TT', 'Trinidad And Tobago', '1868', 'Trinidad and Tobago ', '$', 'TTD'),
(222, 'TN', 'Tunisia', '216', 'Tunisian dinar', 'د.ت', 'TND'),
(223, 'TR', 'Turkey', '90', 'Turkish lira', '', 'TRY'),
(224, 'TM', 'Turkmenistan', '7370', 'Turkmenistan manat', 'm', 'TMT'),
(225, 'TC', 'Turks And Caicos Islands', '1649', 'United States dollar', '$', 'USD'),
(226, 'TV', 'Tuvalu', '688', 'Australian dollar', '$', 'AUD'),
(227, 'UG', 'Uganda', '256', 'Ugandan shilling', 'Sh', 'UGX'),
(228, 'UA', 'Ukraine', '380', 'Ukrainian hryvnia', '₴', 'UAH'),
(229, 'AE', 'United Arab Emirates', '971', 'United Arab Emirates', 'د.إ', 'AED'),
(230, 'GB', 'United Kingdom', '44', 'British pound', '£', 'GBP'),
(231, 'US', 'United States', '1', 'United States dollar', '$', 'USD'),
(232, 'UM', 'United States Minor Outlying Islands', '1', '', '', ''),
(233, 'UY', 'Uruguay', '598', 'Uruguayan peso', '$', 'UYU'),
(234, 'UZ', 'Uzbekistan', '998', 'Uzbekistani som', '', 'UZS'),
(235, 'VU', 'Vanuatu', '678', 'Vanuatu vatu', 'Vt', 'VUV'),
(236, 'VA', 'Vatican City State (Holy See)', '39', '', '', ''),
(237, 'VE', 'Venezuela', '58', 'Venezuelan bolívar', 'Bs F', 'VEF'),
(238, 'VN', 'Vietnam', '84', 'Vietnamese đồng', '₫', 'VND'),
(239, 'VG', 'Virgin Islands (British)', '1284', '', '', ''),
(240, 'VI', 'Virgin Islands (US)', '1340', '', '', ''),
(241, 'WF', 'Wallis And Futuna Islands', '681', '', '', ''),
(242, 'EH', 'Western Sahara', '212', '', '', ''),
(243, 'YE', 'Yemen', '967', 'Yemeni rial', '﷼', 'YER'),
(244, 'YU', 'Yugoslavia', '38', '', '', ''),
(245, 'ZM', 'Zambia', '260', 'Zambian kwacha', 'ZK', 'ZMW'),
(246, 'ZW', 'Zimbabwe', '263', 'Botswana pula', 'P', 'BWP');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_charge`
--

CREATE TABLE `delivery_charge` (
  `charge_id` int(11) NOT NULL,
  `area_name` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `lat_long` text CHARACTER SET utf8 DEFAULT NULL,
  `price_charge` decimal(20,2) DEFAULT NULL,
  `additional_delivery_charge` decimal(20,2) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `delivery_charge`
--

INSERT INTO `delivery_charge` (`charge_id`, `area_name`, `restaurant_id`, `lat_long`, `price_charge`, `additional_delivery_charge`, `created_by`, `created_date`, `updated_by`, `updated_date`, `is_masterdata`) VALUES
(66, 'India', 1534, '[20.76383,88.42826]~[19.27656,91.06219]~[24.81236,89.13062]~[27.80537,87.19768]~[32.06967,84.56158]~[35.57414,70.49982]~[20.43488,63.82087]~[3.91644,73.22468]~[5.75545,83.3316]', '10.00', '10.00', 27, '2021-07-07 12:43:13', 1, '2021-09-15 06:53:46', '0'),
(83, 'Bhopal', 1534, '[23.22624,77.48725]~[23.22563,77.48614]~[23.22354,77.48751]~[23.2243,77.48877]~[23.22498,77.48872]~[23.22533,77.4888]~[23.2257,77.48827]', '10.00', '10.00', 1, '2021-07-20 07:36:08', NULL, NULL, '0'),
(102, 'Areao', 1830, '[15.17689,69.81005]~[21.68438,91.07121]~[43.86299,95.72523]~[53.41435,91.65715]~[49.70129,60.13371]', '5.00', '5.00', 1, '2021-12-22 17:22:19', NULL, NULL, '0'),
(108, 'World', 1830, '[59.90417,120.17343]~[-2.07855,-12.7172]~[-31.92639,139.50937]', '30.00', '5.00', 1, '2022-01-06 07:09:05', NULL, NULL, '0');

-- --------------------------------------------------------

--
-- Table structure for table `driver_traking_map`
--

CREATE TABLE `driver_traking_map` (
  `traking_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `latitude` varchar(30) DEFAULT NULL,
  `longitude` varchar(30) DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `email_template`
--

CREATE TABLE `email_template` (
  `entity_id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 NOT NULL,
  `email_slug` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `subject` longtext CHARACTER SET utf8 NOT NULL,
  `message` text CHARACTER SET utf8 NOT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `email_template`
--

INSERT INTO `email_template` (`entity_id`, `title`, `email_slug`, `subject`, `message`, `content_id`, `language_slug`, `status`) VALUES
(11, 'Forgot Password', 'forgot-password', 'Password Assistance', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hi #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">We received a request to reset the password associated with this email address. Click #forgotlink# to reset your password using our secure server.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1, 'en', 1),
(14, 'Promotional Email', 'promotional-email', 'Promotional Email', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { background-color: #f7f0ee; padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; background: #f7f0ee; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } p { padding: 0 !important; margin: 0 !important } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><img alt=\"logo\" class=\"logo-default\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"font-size: 0pt; background-color: rgb(247, 240, 238); font-family: Arial, sans-serif, Roboto; text-align: justify;\" /></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td><!-- SECTION 1 -->\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"spacer\" style=\"font-size:0pt; line-height:0pt; text-align:center; width:100%; min-width:100%\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td class=\"spacer\" height=\"10\" style=\"font-size:0pt; line-height:0pt; text-align:center; width:100%; min-width:100%\">&nbsp;</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"padding: 20px; text-align: center;\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td><b style=\"font-size: 30px\">Happy Easter 25% off</b></td>\r\n											</tr>\r\n											<tr style=\"height: 10px\">\r\n											</tr>\r\n											<tr>\r\n												<td>\r\n												<p style=\"font-size: 16px;\">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sit amet, consectetur adipisicing sed do eiusmod, Lorem ipsum dolor elit, sed do eiusmod</p>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table align=\"center\" bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"padding: 20px; text-align: center;\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td>\r\n												<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\" text-align: center; width: 305px;\">\r\n													<tbody>\r\n														<tr>\r\n															<td><img alt=\"item-image\" src=\"https://rapi.ro/uploads/menu/promo_email.jpg\" style=\"width: 100%;\" /></td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n												<td>\r\n												<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\" text-align: center; width: 305px; padding: 0 10px 0 10px;\">\r\n													<tbody>\r\n														<tr>\r\n															<td><b style=\"font-size: 20px;\">Italian Pizza</b>\r\n															<p>Ut enim ad minim veniam,quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodoconsequat. Duis aute irure dolor in reprehenderit in voluptate</p>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n											<tr style=\"height: 10px\">\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"text-align: center;\" width=\"100%\">\r\n										<tbody>\r\n											<tr style=\"height: 50px\">\r\n											</tr>\r\n											<tr>\r\n												<td style=\"font-size: 24px; color: #000; font-weight: 500\">TASTY OFFERS IN THIS MONTHS</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"padding: 20px; text-align: center;\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td>\r\n												<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"width: 180px;\">\r\n													<tbody>\r\n														<tr>\r\n															<td><img src=\"https://rapi.ro/uploads/menu/promo_email.jpg\" style=\"width: 100%;\" /></td>\r\n														</tr>\r\n														<tr style=\"height: 10px\">\r\n														</tr>\r\n														<tr>\r\n															<td style=\"font-size: 18px; font-weight: 500;\">FRENCH PIZZA</td>\r\n														</tr>\r\n														<tr style=\"height: 5px\">\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n												<td>\r\n												<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"width: 180px;\">\r\n													<tbody>\r\n														<tr>\r\n															<td><img src=\"https://rapi.ro/uploads/menu/promo_email.jpg\" style=\"width: 100%;\" /></td>\r\n														</tr>\r\n														<tr style=\"height: 10px\">\r\n														</tr>\r\n														<tr>\r\n															<td style=\"font-size: 18px; font-weight: 500;\">ITALIAN PIZZA</td>\r\n														</tr>\r\n														<tr style=\"height: 5px\">\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n												<td>\r\n												<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"width: 180px;\">\r\n													<tbody>\r\n														<tr>\r\n															<td><img src=\"https://rapi.ro/uploads/menu/promo_email.jpg\" style=\"width: 100%;\" /></td>\r\n														</tr>\r\n														<tr style=\"height: 10px\">\r\n														</tr>\r\n														<tr>\r\n															<td style=\"font-size: 18px; font-weight: 500;\">BRAZILIAN PIZZA</td>\r\n														</tr>\r\n														<tr style=\"height: 5px\">\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"text-align: center;\" width=\"100%\">\r\n										<tbody>\r\n											<tr style=\"height: 50px\">\r\n											</tr>\r\n											<tr>\r\n												<td style=\"font-size: 24px; color: #000; font-weight: 500\">GET IN TOUCH</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table align=\"center\" bgcolor=\"#fff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"text-align: center;padding: 20px 50px 20px 50px\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td>\r\n												<table align=\"center\" bgcolor=\"#e5e5e5\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" style=\"padding: 20px;\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td><a href=\"#\"><img src=\"https://rapi.ro/assets/admin/img/fb-icon.png\" /></a></td>\r\n															<td><a href=\"#\"><img src=\"https://rapi.ro/assets/admin/img/google-plus-icon.png\" /></a></td>\r\n															<td><a href=\"#\"><img src=\"https://rapi.ro/assets/admin/img/instagram-icon.png\" /></a></td>\r\n															<td><a href=\"#\"><img src=\"https://rapi.ro/assets/admin/img/twitter-icon.png\" style=\"width: 32px; height: 32px;\" /></a></td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									<!-- SECTION 1 END--></td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">&nbsp;\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td class=\"section\" style=\"padding:40px 25px 40px 25px\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<th class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\" width=\"260\">\r\n															<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n																<tbody>\r\n																	<tr>\r\n																		<td class=\"img\" style=\"font-size:0pt; line-height:0pt; text-align:left\">\r\n																		<div class=\"img-m-center\" style=\"font-size:0pt; line-height:0pt; text-align: center;\"><img alt=\"logo\" class=\"logo-default\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"font-size: 0pt; text-align: left; background-color: rgb(247, 240, 238); font-family: Arial, sans-serif, Roboto;\" /></div>\r\n																		</td>\r\n																	</tr>\r\n																</tbody>\r\n															</table>\r\n															</th>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#00000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 3, 'en', 1),
(17, 'User Added', 'user-added', 'Restaurant App: New User Added', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">You have been added to our Eatance App</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Your Credentials are as follows :</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">UserName: #email#</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Password: #password#</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 26, 'en', 1),
(18, 'New Restaurant Alert', 'new-restaurant-alert', 'New Restaurant Alert', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">New Restaurant #restaurant#, has been added. Please review.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 27, 'en', 1),
(19, 'Restaurant Details Update Alert', 'restaurant-details-update-alert', 'Restaurant Details Update Alert', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname# ,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">#restaurant# restaurant&#39;s details has been updated. Please review.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 28, 'en', 1),
(20, 'Email Update Alert', 'email-update-alert', 'Email Update Alert', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname# ,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Your email has been updated from #s_email# to #email#. Please review.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 30, 'en', 1),
(21, 'Change status Alert', 'change-status-alert', 'Change status Alert', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname# ,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Your account has been #status# by Eatance admin.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 31, 'en', 1),
(22, 'Verify Account', 'verify-account', 'Verify Account Assistance', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hi #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">We received a request to activate account associated with this email address. If you made this request, please follow the instructions below. Click #forgotlink# to activate your account:</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 95, 'en', 1);
INSERT INTO `email_template` (`entity_id`, `title`, `email_slug`, `subject`, `message`, `content_id`, `language_slug`, `status`) VALUES
(25, 'Contact Us', 'contact-us', 'Contact Us', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hi #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Thank you for contacting us!&nbsp; One of our team member will contact you soon!</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 205, 'en', 1),
(36, 'Contact Us for Admin', 'contact-us-for-admin', 'Contact Us', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hi Admin,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Name :&nbsp;<span style=\"color: rgb(52, 52, 52); font-family: Arial, sans-serif, Roboto; text-align: start;\">#firstname#<br />\r\n									Email :&nbsp;#email#<br />\r\n									Message : </span>#message#</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 914, 'en', 1),
(39, 'Forgot Password', 'forgot-password', 'Password Assistance', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Salut #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Nous avons re&ccedil;u une demande de r&eacute;initialisation du mot de passe associ&eacute; &agrave; cette adresse e-mail. Cliquez sur #forgotlink# pour r&eacute;initialiser votre mot de passe &agrave; l&#39;aide de notre serveur s&eacute;curis&eacute;.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Meilleures salutations,<br />\r\n									&Eacute;quipe Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">droits d&#39;auteur &copy; <span style=\"color: rgb(255, 255, 255); font-size: 11px; text-align: center; background-color: rgb(0, 0, 0);\">#copy_years#&nbsp;</span> TOUS LES DROITS SONT R&Eacute;SERV&Eacute;S EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1, 'fr', 1),
(40, 'Forgot Password', 'forgot-password', 'Password Assistance', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">مهلا #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">لقد تلقينا طلبًا لإعادة تعيين كلمة المرور المرتبطة بعنوان البريد الإلكتروني هذا. انقر فوق&nbsp; #forgotlink# لإعادة تعيين كلمة المرور الخاصة بك باستخدام خادمنا الآمن.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">مع أطيب التحيات،<br />\r\n									أكل الفريق</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1, 'ar', 1),
(43, 'Account Verified', 'account-verified', 'Account Verified', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Dear #firstname# ,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Your account has been verified by Eatance admin.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1733, 'en', 1),
(44, 'Event Booking Reminder', 'event-booking-reminder', 'Event Booking Reminder', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hello #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">You have an event booking today at #time# in #Restaurant_name# Restaurant which is located at #Address# for #no_of_peoples# peoples.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Thank You,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1739, 'en', 1),
(45, 'Guest Order Confirmation', 'guest-order-confirmation', 'Order Confirmation', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hi #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Thanks for Ordering with us.&nbsp;<br />\r\n									Your order has been placed successfully from &quot;#restaurant#&quot; with order id #order_id# and a Order Amount of #order_total# .<br />\r\n									Please find attached order invoice below.&nbsp;<span style=\"color: rgb(52, 52, 52); font-family: Arial, sans-serif, Roboto; text-align: start;\">#track_order#</span></p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Best Regards,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1740, 'en', 1),
(46, 'Table Booking Reminder', 'table-booking-reminder', 'Table Booking Reminder', '<style media=\"screen\" type=\"text/css\">[style*=\"Roboto\"] { font-family: \'Roboto\', Arial, sans-serif !important } [style*=\"Oswald\"] { font-family: \'Oswald\', Arial, sans-serif !important } /* Linked Styles */ .body { padding: 0 !important; margin: 0 !important; display: block !important; min-width: 100% !important; width: 100% !important; -webkit-text-size-adjust: none; font-family: Arial, sans-serif, \'Roboto\'; } a { color: #ef5751; text-decoration: none } img { -ms-interpolation-mode: bicubic; /* Allow smoother rendering of resized image in Internet Explorer */ } .text a { color: #ef5751 !important; text-decoration: underline !important; }\r\n</style>\r\n<div class=\"body\">\r\n<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n	<tbody>\r\n		<tr>\r\n			<td align=\"center\" valign=\"top\">\r\n			<table bgcolor=\"#ffffff\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td class=\"header\" style=\"width:650px; min-width:650px; font-size:0pt; line-height:0pt; padding:30px 10px 30px 10px; margin:0; font-weight:normal; Margin:0\">\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<td align=\"center\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding-bottom: 0px;\">\r\n															<div class=\"img-center\" style=\"font-size:0pt; line-height:0pt; text-align:center\"><a href=\"#\" target=\"_blank\"><img alt=\"logo\" src=\"https://eatanceweb.evdpl.com/assets/admin/img/logo.png\" style=\"border-width: 0px; border-style: solid; width: 169px; height: 58px;\" /> </a></div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</td>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td style=\"border: 1px solid #000000; padding:40px 30px; box-shadow:0 2px 3px #cccccc; border-radius: 4px; background-color:#fff;\">\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Hello #firstname#,</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">You have an table booking today at #time# in #Restaurant_name# Restaurant which is located at #Address# for #no_of_peoples# peoples.</p>\r\n\r\n									<p style=\"font-size:14px; color:#343434; margin-bottom:10px;\">Thank You,<br />\r\n									Team Eatance</p>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n\r\n			<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n				<tbody>\r\n					<tr>\r\n						<td align=\"center\">\r\n						<table bgcolor=\"#000\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" class=\"mobile-shell\" width=\"650\">\r\n							<tbody>\r\n								<tr>\r\n									<td>\r\n									<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n										<tbody>\r\n											<tr>\r\n												<th bgcolor=\"#000000\" class=\"column\" style=\"font-size:0pt; line-height:0pt; padding:0; margin:0; font-weight:normal; Margin:0\">\r\n												<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">\r\n													<tbody>\r\n														<tr>\r\n															<td style=\"padding: 15px 25px 15px 25px;\">\r\n															<div class=\"text-footer-l\" style=\"color:#FFFFFF; font-family:Arial,sans-serif, \'Roboto\'; font-size:11px; line-height:16px; text-align:center;\">COPYRIGHT &copy; #copy_years# ALL RIGHTS RESERVED. EATANCE</div>\r\n															</td>\r\n														</tr>\r\n													</tbody>\r\n												</table>\r\n												</th>\r\n											</tr>\r\n										</tbody>\r\n									</table>\r\n									</td>\r\n								</tr>\r\n							</tbody>\r\n						</table>\r\n						</td>\r\n					</tr>\r\n				</tbody>\r\n			</table>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>\r\n</div>', 1754, 'en', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL COMMENT 'restaurant content id',
  `package_id` int(11) DEFAULT NULL COMMENT 'package content id',
  `name` varchar(255) DEFAULT NULL,
  `no_of_people` varchar(50) DEFAULT NULL,
  `booking_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax_rate` decimal(10,2) DEFAULT NULL,
  `tax_type` enum('Percentage','Amount') DEFAULT NULL,
  `coupon_amount` decimal(10,2) DEFAULT NULL,
  `coupon_type` enum('Percentage','Amount') DEFAULT NULL,
  `event_status` enum('pending','onGoing','completed','cancel','paid') DEFAULT NULL,
  `cancel_reason` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `additional_request` varchar(255) DEFAULT NULL COMMENT 'comment box',
  `status` tinyint(4) NOT NULL,
  `invoice` varchar(255) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `event_detail`
--

CREATE TABLE `event_detail` (
  `entity_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `restaurant_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `user_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `package_detail` longtext CHARACTER SET utf8 DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `event_notification`
--

CREATE TABLE `event_notification` (
  `notification_id` int(11) NOT NULL,
  `last_event_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `event_count` int(11) NOT NULL,
  `view_status` tinyint(4) NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `entity_id` int(11) NOT NULL,
  `faq_category_id` int(11) DEFAULT NULL,
  `question` text CHARACTER SET utf8 NOT NULL,
  `answer` text CHARACTER SET utf8 NOT NULL,
  `content_id` int(11) NOT NULL,
  `language_slug` varchar(5) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`entity_id`, `faq_category_id`, `question`, `answer`, `content_id`, `language_slug`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`) VALUES
(1, 1, 'How to reach customer care ?', 'You can reach our customer care number +91 9999999999 for any of your queries (Available 10 AM to 9 PM except Saturdays and Sundays)\r\nYou can also email us your issue on support@eatanceapp.com\r\n\r\nNote: We value your privacy and your information is safe with us. Please do not reveal any personal information, bank account number, OTP etc. to another person. A Eatanace representative will never ask you for these details. Please do not reveal these details to fraudsters and imposters claiming to be calling on our behalf. Be vigilant and do not entertain phishing calls or emails.', 1725, 'en', 1, 1, '2021-09-01 13:15:17', 1, '2021-09-02 10:20:42'),
(2, 2, 'Qu\'est-ce que le Lorem Ipsum ?', 'Lorem Ipsum est simplement un texte factice de l\'industrie de l\'impression et de la composition. Lorem Ipsum est le texte factice standard de l\'industrie depuis les années 1500, lorsqu\'un imprimeur inconnu a pris une galère de caractères et l\'a brouillé pour en faire un livre spécimen de caractères. Il a survécu non seulement à cinq siècles, mais aussi au saut dans la composition électronique, restant essentiellement inchangé. Il a été popularisé dans les années 1960 avec la sortie de feuilles Letraset contenant des passages de Lorem Ipsum, et plus récemment avec des logiciels de PAO comme Aldus PageMaker incluant des versions de Lorem Ipsum.', 1725, 'fr', 1, 1, '2021-09-01 13:16:07', NULL, NULL),
(3, 3, 'ما هو لوريم إيبسوم؟', 'لوريم إيبسوم هو ببساطة نص شكلي يستخدم في صناعة الطباعة والتنضيد. كان Lorem Ipsum هو النص الوهمي القياسي في الصناعة منذ القرن الخامس عشر الميلادي ، عندما أخذت طابعة غير معروفة لوحًا من النوع وتدافعت عليه لعمل كتاب عينة. لقد صمد ليس فقط لخمسة قرون ، ولكن أيضًا القفزة في التنضيد الإلكتروني ، وظل دون تغيير جوهري. تم نشره في الستينيات من القرن الماضي مع إصدار أوراق Letraset التي تحتوي على مقاطع Lorem Ipsum ، ومؤخرًا مع برامج النشر المكتبي مثل Aldus PageMaker بما في ذلك إصدارات Lorem Ipsum.', 1725, 'ar', 1, 1, '2021-09-01 13:16:55', NULL, NULL),
(4, 7, 'Why do we use it?', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).', 1726, 'en', 1, 1, '2021-09-01 13:19:08', NULL, '2021-09-06 10:33:41'),
(5, 8, 'Pourquoi l\'utilisons-nous?', 'C\'est un fait établi de longue date qu\'un lecteur sera distrait par le contenu lisible d\'une page en regardant sa mise en page. L\'intérêt d\'utiliser Lorem Ipsum est qu\'il a une distribution de lettres plus ou moins normale, par opposition à l\'utilisation de \'Content here, content here\', ce qui le fait ressembler à un anglais lisible. De nombreux logiciels de publication assistée par ordinateur et éditeurs de pages Web utilisent désormais Lorem Ipsum comme texte de modèle par défaut, et une recherche de « lorem ipsum » permettra de découvrir de nombreux sites Web encore à leurs balbutiements. Différentes versions ont évolué au fil des années, parfois par accident, parfois volontairement (humour injecté, etc.).', 1726, 'fr', 1, 1, '2021-09-01 13:19:53', 1, '2021-09-06 10:33:41'),
(6, 9, 'حيث أنها لا تأتي من؟', 'خلافًا للاعتقاد الشائع ، فإن Lorem Ipsum ليس مجرد نص عشوائي. لها جذور في قطعة من الأدب اللاتيني الكلاسيكي من 45 قبل الميلاد ، مما يجعلها أكثر من 2000 عام. قام ريتشارد مكلينتوك ، أستاذ اللغة اللاتينية في كلية هامبدن سيدني في فيرجينيا ، بالبحث عن واحدة من أكثر الكلمات اللاتينية غموضًا ، consectetur ، من مقطع لوريم إيبسوم ، وتصفح اقتباسات الكلمة في الأدب الكلاسيكي ، اكتشف المصدر الذي لا شك فيه. يأتي Lorem Ipsum من الأقسام 1.10.32 و 1.10.33 من \"de Finibus Bonorum et Malorum\" (أقصى الخير والشر) بقلم شيشرون ، الذي كتبه عام 45 قبل الميلاد. هذا الكتاب عبارة عن أطروحة حول نظرية الأخلاق ، وقد حظيت بشعبية كبيرة خلال عصر النهضة. السطر الأول من Lorem Ipsum ، \"Lorem ipsum dolor sit amet ..\" ، يأتي من سطر في القسم 1.10.32.', 1727, 'ar', 1, 1, '2021-09-01 13:21:36', NULL, NULL),
(7, 8, 'D\'où est ce que ça vient?', 'Contrairement à la croyance populaire, Lorem Ipsum n\'est pas simplement un texte aléatoire. Il a ses racines dans un morceau de littérature latine classique de 45 avant JC, ce qui en fait plus de 2000 ans. Richard McClintock, professeur de latin au Hampden-Sydney College en Virginie, a recherché l\'un des mots latins les plus obscurs, consectetur, dans un passage de Lorem Ipsum, et en parcourant les citations du mot dans la littérature classique, a découvert la source incontestable. Lorem Ipsum provient des sections 1.10.32 et 1.10.33 de \"de Finibus Bonorum et Malorum\" (Les Extrêmes du Bien et du Mal) de Cicéron, écrit en 45 av. Ce livre est un traité sur la théorie de l\'éthique, très populaire à la Renaissance. La première ligne de Lorem Ipsum, « Lorem ipsum dolor sit amet.. », provient d\'une ligne de la section 1.10.32.', 1727, 'fr', 1, 1, '2021-09-01 13:22:39', NULL, NULL),
(8, 10, 'Where can I get some?', 'There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.', 1729, 'en', 1, 1, '2021-09-01 13:23:56', NULL, '2021-09-14 14:30:01'),
(9, 10, 'Where does it come from?', 'The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.', 1730, 'en', 1, 1, '2021-09-01 13:30:59', NULL, NULL),
(10, 2, 'Where can I get some?', 'Il existe de nombreuses variantes de passages de Lorem Ipsum disponibles, mais la majorité ont subi une altération sous une forme ou une autre, par l\'humour injecté ou des mots aléatoires qui ne semblent même pas légèrement crédibles. Si vous allez utiliser un passage de Lorem Ipsum, vous devez vous assurer qu\'il n\'y a rien d\'embarrassant caché au milieu du texte. Tous les générateurs Lorem Ipsum sur Internet ont tendance à répéter des morceaux prédéfinis si nécessaire, ce qui en fait le premier véritable générateur sur Internet. Il utilise un dictionnaire de plus de 200 mots latins, combiné à une poignée de structures de phrases modèles, pour générer Lorem Ipsum qui semble raisonnable. Le Lorem Ipsum généré est donc toujours exempt de répétition, d\'humour injecté, de mots non caractéristiques, etc.', 1731, 'fr', 1, 1, '2021-09-01 13:34:09', NULL, '2021-09-02 10:30:49'),
(11, 3, '، لكن الغالبية تعرضت للتغيير بشكل ما ، عن', 'هناك العديد من الأشكال المتاحة لنصوص لوريم إيبسوم ، لكن الغالبية تعرضت للتغيير بشكل ما ، عن طريق إدخال بعض الفكاهة أو الكلمات العشوائية التي لا تبدو قابلة للتصديق إلى حد ما. إذا كنت ستستخدم مقطعًا من لوريم إيبسوم ، فعليك التأكد من عدم وجود أي شيء محرج مخفي في منتصف النص. تميل جميع مولدات Lorem Ipsum على الإنترنت إلى تكرار الأجزاء المحددة مسبقًا حسب الضرورة ، مما يجعلها أول مولد حقيقي على الإنترنت. يستخدم قاموسًا يضم أكثر من 200 كلمة لاتينية ، جنبًا إلى جنب مع حفنة من تراكيب الجملة النموذجية ، لتوليد Lorem Ipsum الذي يبدو معقولًا. لذلك فإن لوريم إيبسوم الذي تم إنشاؤه يكون دائمًا خاليًا من التكرار أو الدعابة المحقونة أو الكلمات غير المميزة وما إلى ذلك.', 1732, 'ar', 1, 1, '2021-09-01 13:35:03', NULL, NULL),
(12, 1, 'How can I cancel my Order ?', 'If not accepted by restaurant, you can cancel your order within 90 secs of placing it in My Orders section.\r\n\r\nBeyond that we will do our best to accommodate your request if the order is not placed to the restaurant (Customer service number:  9999999999). Please note that we will have a right to charge a cancellation fee up to full order value to compensate our restaurant and delivery partners if your order has been confirmed.', 1731, 'en', 1, 1, '2021-09-02 10:30:39', 1, '2021-09-02 10:30:49');

-- --------------------------------------------------------

--
-- Table structure for table `faq_category`
--

CREATE TABLE `faq_category` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `sequence` int(11) DEFAULT NULL,
  `content_id` int(11) NOT NULL,
  `language_slug` varchar(5) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `faq_category`
--

INSERT INTO `faq_category` (`entity_id`, `name`, `sequence`, `content_id`, `language_slug`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`) VALUES
(1, 'Most Asked', 1, 1722, 'en', 1, 1, '2021-09-01 13:10:24', 1, '2021-09-02 10:11:31'),
(2, 'Catégorie 1', 2, 1722, 'fr', 1, 1, '2021-09-01 13:10:47', NULL, NULL),
(3, 'الفئة الأولى - test1', 3, 1722, 'ar', 1, 1, '2021-09-01 13:11:04', 1, '2021-09-02 12:41:23'),
(4, 'Food Ordering', 4, 1723, 'en', 1, 1, '2021-09-01 13:11:29', 1, '2021-09-02 10:12:06'),
(5, 'الفئة الثانية', 6, 1723, 'ar', 1, 1, '2021-09-01 13:11:44', NULL, NULL),
(6, 'Catégorie deux', 5, 1723, 'fr', 1, 1, '2021-09-01 13:12:04', NULL, NULL),
(7, 'Refund Policy', 7, 1724, 'en', 1, 1, '2021-09-01 13:13:21', 1, '2021-09-02 10:12:40'),
(8, 'Catégorie trois', 8, 1724, 'fr', 1, 1, '2021-09-01 13:13:42', NULL, NULL),
(9, 'الفئة الثالثة', 9, 1724, 'ar', 1, 1, '2021-09-01 13:13:58', NULL, NULL),
(10, 'Category Four', 10, 1728, 'en', 1, 1, '2021-09-01 13:23:18', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `food_type`
--

CREATE TABLE `food_type` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `is_veg` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1-veg,0-non-veg',
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT ' 	Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `food_type`
--

INSERT INTO `food_type` (`entity_id`, `name`, `is_veg`, `content_id`, `language_slug`, `status`, `created_by`, `created_date`, `updated_by`, `updated_date`, `is_masterdata`) VALUES
(1, 'Non-Veg', 0, 388, 'en', 1, 1, '2020-12-07 07:22:18', 1, '2021-06-17 14:40:48', '0'),
(10, 'Sea Food', 0, 453, 'en', 1, 1, '2020-12-28 06:30:36', 1, '2021-02-12 18:44:53', '0'),
(39, 'Egg', 1, 546, 'en', 1, 1, '2021-03-23 13:09:06', 1, '2021-11-23 06:34:09', '0'),
(118, 'بيضة', 0, 546, 'ar', 1, 1, '2021-06-15 05:23:48', 1, '2021-06-17 14:43:38', '0'),
(119, 'مأكولات بحرية', 0, 453, 'ar', 1, 1, '2021-06-15 05:24:16', NULL, NULL, '0'),
(129, 'Fruit de mer', 0, 453, 'fr', 1, 1, '2021-06-15 15:09:43', 1, '2021-06-17 14:44:12', '0'),
(130, 'Œuf', 1, 546, 'fr', 1, 1, '2021-06-15 15:10:23', 1, '2021-06-17 14:43:17', '0'),
(140, 'الحبوب', 1, 388, 'ar', 1, 1, '2021-06-15 15:16:49', NULL, NULL, '0'),
(141, 'Non-végétarien', 0, 388, 'fr', 1, 1, '2021-06-17 09:11:22', NULL, NULL, '0'),
(152, 'Veg', 1, 1250, 'en', 1, 1, '2021-06-21 10:29:45', NULL, NULL, '0');

-- --------------------------------------------------------

--
-- Table structure for table `languages`
--

CREATE TABLE `languages` (
  `id` int(11) NOT NULL,
  `language_name` varchar(100) NOT NULL,
  `language_slug` varchar(10) NOT NULL,
  `language_directory` varchar(100) NOT NULL,
  `language_code` varchar(20) DEFAULT NULL,
  `language_default` tinyint(1) DEFAULT 0,
  `active` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `languages`
--

INSERT INTO `languages` (`id`, `language_name`, `language_slug`, `language_directory`, `language_code`, `language_default`, `active`) VALUES
(8, 'English', 'en', 'english', 'en_US', 1, 1),
(13, 'French', 'fr', 'french', 'fr_FR', 0, 1),
(14, 'Arabic', 'ar', 'arabic', 'ar_AR', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `menu_addons_sequencemap`
--

CREATE TABLE `menu_addons_sequencemap` (
  `entity_id` int(11) NOT NULL,
  `restaurant_owner_id` int(11) NOT NULL,
  `add_ons_content_id` int(11) NOT NULL,
  `sequence_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `menu_category_sequencemap`
--

CREATE TABLE `menu_category_sequencemap` (
  `entity_id` int(11) NOT NULL,
  `restaurant_owner_id` int(11) NOT NULL,
  `category_content_id` int(11) NOT NULL,
  `sequence_no` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `mobilpay_details`
--

CREATE TABLE `mobilpay_details` (
  `entity_id` int(11) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `error_message` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='transaction_id is random order id';

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `entity_id` int(11) NOT NULL,
  `notification_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notification_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `notifications_users`
--

CREATE TABLE `notifications_users` (
  `map_id` int(11) NOT NULL,
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `entity_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `user_mobile_number` varchar(20) DEFAULT NULL,
  `user_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `restaurant_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `item_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `is_updateorder` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `order_driver_map`
--

CREATE TABLE `order_driver_map` (
  `driver_map_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `is_accept` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1- accept, 2- reject ',
  `commission` decimal(10,2) DEFAULT NULL,
  `driver_commission` decimal(10,2) DEFAULT NULL,
  `cancel_reason` text CHARACTER SET utf8 DEFAULT NULL,
  `commission_status` enum('Unpaid','Paid') NOT NULL,
  `distance` decimal(10,2) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp(),
  `status_created_by` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `order_master`
--

CREATE TABLE `order_master` (
  `entity_id` int(11) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `address_id` int(11) DEFAULT NULL,
  `coupon_id` int(11) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `total_rate` decimal(20,2) DEFAULT NULL,
  `subtotal` decimal(20,2) DEFAULT NULL,
  `tax_rate` decimal(20,2) DEFAULT NULL,
  `tax_type` enum('Percentage','Amount') DEFAULT NULL,
  `service_fee_type` enum('Percentage','Amount') DEFAULT NULL,
  `service_fee` decimal(20,2) DEFAULT NULL,
  `coupon_discount` decimal(20,2) DEFAULT NULL,
  `coupon_name` varchar(30) CHARACTER SET utf8 DEFAULT NULL,
  `coupon_amount` decimal(20,2) DEFAULT NULL,
  `coupon_type` enum('Percentage','Amount') DEFAULT NULL,
  `used_earning` decimal(20,2) DEFAULT NULL,
  `order_delivery` enum('Delivery','PickUp','DineIn') NOT NULL,
  `payment_option` varchar(255) DEFAULT NULL,
  `admin_payment_option` varchar(255) DEFAULT NULL,
  `is_parcel_order` tinyint(4) NOT NULL DEFAULT 0,
  `payment_status` enum('paid','unpaid','pending','processing') DEFAULT NULL,
  `order_status` enum('placed','accepted','delivered','onGoing','cancel','preparing','pending','complete','ready','rejected') DEFAULT NULL,
  `accept_order_time` datetime DEFAULT NULL,
  `order_date` datetime DEFAULT NULL,
  `order_timestamp` varchar(255) DEFAULT NULL COMMENT 'for app',
  `status` int(11) DEFAULT NULL,
  `paid_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `order_no` int(11) DEFAULT NULL,
  `delivery_charge` decimal(20,2) DEFAULT NULL,
  `extra_comment` text CHARACTER SET utf8 DEFAULT NULL,
  `delivery_instructions` text CHARACTER SET utf8 DEFAULT NULL COMMENT 'Delivery instructions for driver',
  `cancel_reason` text CHARACTER SET utf8 DEFAULT NULL,
  `reject_reason` text CHARACTER SET utf8 DEFAULT NULL,
  `invoice` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `order_notification`
--

CREATE TABLE `order_notification` (
  `notification_id` int(11) NOT NULL,
  `last_order_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `order_count` int(11) NOT NULL,
  `dinein_count` int(11) DEFAULT NULL,
  `view_status` tinyint(4) NOT NULL,
  `dinein_view_status` tinyint(4) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `order_status`
--

CREATE TABLE `order_status` (
  `status_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `order_status` enum('placed','preparing','delivered','onGoing','cancel','complete','accepted_by_restaurant','ready','rejected') DEFAULT NULL,
  `time` datetime DEFAULT NULL,
  `status_created_by` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `payment_id` int(11) NOT NULL,
  `payment_gateway_slug` varchar(50) DEFAULT NULL,
  `display_name_en` varchar(150) CHARACTER SET utf8 DEFAULT NULL,
  `display_name_fr` varchar(150) CHARACTER SET utf8 DEFAULT NULL,
  `display_name_ar` varchar(150) CHARACTER SET utf8 DEFAULT NULL,
  `enable_live_mode` tinyint(4) DEFAULT 0,
  `sandbox_client_id` varchar(255) DEFAULT NULL,
  `sandbox_client_secret` varchar(255) DEFAULT NULL,
  `live_client_id` varchar(255) DEFAULT NULL,
  `live_client_secret` varchar(255) DEFAULT NULL,
  `test_publishable_key` varchar(255) DEFAULT NULL,
  `test_secret_key` varchar(255) DEFAULT NULL,
  `live_publishable_key` varchar(255) DEFAULT NULL,
  `live_secret_key` varchar(255) DEFAULT NULL,
  `payment_url` varchar(255) DEFAULT NULL,
  `success_url` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `failure_url` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `return_url` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `sorting` tinyint(4) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `payment_method` text DEFAULT NULL,
  `valid_currency` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`payment_id`, `payment_gateway_slug`, `display_name_en`, `display_name_fr`, `display_name_ar`, `enable_live_mode`, `sandbox_client_id`, `sandbox_client_secret`, `live_client_id`, `live_client_secret`, `test_publishable_key`, `test_secret_key`, `live_publishable_key`, `live_secret_key`, `payment_url`, `success_url`, `failure_url`, `return_url`, `sorting`, `status`, `payment_method`, `valid_currency`) VALUES
(1, 'paypal', 'PayPal', 'PayPal', 'باي بال', 0, 'ENTER_SANDBOX_CLIENT_ID', 'ENTER_SANDBOX_CLIENT_SECRET', 'ENTER_LIVE_CLIENT_ID', 'ENTER_LIVE_CLIENT_SECRET', NULL, NULL, NULL, NULL, NULL, 'https://eatanceweb.evdpl.com/payment_success', 'https://eatanceweb.evdpl.com/payment_confirm', 'https://eatanceweb.evdpl.com/payment_confirm', 2, 1, NULL, 'usd,inr'),
(2, 'stripe', 'Stripe', 'Stripe', 'شريط', 0, NULL, NULL, NULL, NULL, 'ENTER_TEST_PUBLISH_KEY', 'ENTER_TEST_SECRET_KEY', 'ENTER_LIVE_PUBLISH_KEY', 'ENTER_LIVE_SECRET_KEY', NULL, 'https://eatanceweb.evdpl.com/payment_success', 'https://eatanceweb.evdpl.com/payment_confirm', 'https://eatanceweb.evdpl.com/payment_confirm', 3, 1, NULL, 'usd,inr'),
(3, 'cod', 'Cash On Delivery', 'Paiement à la livraison', 'الدفع عند الاستلام', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `recipe`
--

CREATE TABLE `recipe` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 NOT NULL,
  `detail` text CHARACTER SET utf8mb4 NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `ingredients` longtext CHARACTER SET utf8mb4 DEFAULT NULL,
  `recipe_detail` longtext CHARACTER SET utf8mb4 NOT NULL,
  `food_type` varchar(255) NOT NULL,
  `youtube_video` varchar(320) DEFAULT NULL,
  `recipe_time` int(11) NOT NULL,
  `language_slug` varchar(5) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1-Active',
  `content_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_date` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `recipe`
--

INSERT INTO `recipe` (`entity_id`, `name`, `detail`, `slug`, `image`, `ingredients`, `recipe_detail`, `food_type`, `youtube_video`, `recipe_time`, `language_slug`, `status`, `content_id`, `created_by`, `updated_by`, `created_date`, `updated_date`, `is_masterdata`) VALUES
(57, 'Moroccan Tuna Pizza With Vegetables and Olives', 'Moroccan Tuna Pizza With Vegetables and Olives', 'moroccan-tuna-pizza-with-vegetables-and-olives', NULL, '<p>&nbsp;</p>\r\n\r\n<ul 0px=\"\" class=\"\\&quot;structured-ingredients__list\" color:=\"\" font-family:=\"\" font-size:=\"\" line-height:=\"\" list-style:=\"\" margin:=\"\" padding-left:=\"\" padding-right:=\"\" style=\"\\&quot;box-sizing:\" text-align:=\"\" work=\"\">\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">ounces</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\" tomato=\"\">\\r\\n\\t</span>\r\n\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\" tomato=\"\">3</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">tomato paste</span></p>\r\n	</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" dried=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" dried=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">1</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">dried basil</span></p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n\\t</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" garlic=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" garlic=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">1/4</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">onion powder</span></p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n\\t</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" black=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" ground=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-unit=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" black=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" ground=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">Dash</span>&nbsp;&lt;span data-ingredient-name=&quot;\\&amp;quot;true\\&amp;quot;&quot; style=&quot;\\&amp;quot;box-sizing:&quot; border-box;\\&quot;=&quot;&quot;&gt;kosher salt, or to taste</p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n</li>\r\n</ul>', '<p>&nbsp;</p>\r\n\r\n<ul 0px=\"\" class=\"\\&quot;structured-ingredients__list\" color:=\"\" font-family:=\"\" font-size:=\"\" line-height:=\"\" list-style:=\"\" margin:=\"\" padding-left:=\"\" padding-right:=\"\" style=\"\\&quot;box-sizing:\" text-align:=\"\" work=\"\">\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">ounces</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\" tomato=\"\">\\r\\n\\t</span>\r\n\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\" tomato=\"\">3</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">tomato paste</span></p>\r\n	</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" dried=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" dried=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">1</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">dried basil</span></p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n\\t</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" garlic=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-quantity=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" garlic=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">1/4</span>&nbsp;<span data-ingredient-name=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">onion powder</span></p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n\\t</li>\r\n	<li 0px=\"\" 1rem=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" display:=\"\" letter-spacing:=\"\" line-height:=\"\" margin:=\"\" p=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\"><span data-ingredient-quantity=\"\\&quot;true\\&quot;\" data-ingredient-unit=\"\\&quot;true\\&quot;\" span=\"\" style=\"\\&quot;box-sizing:\">teaspoon</span>&nbsp;<span 0px=\"\" 1rem=\"\" black=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" ground=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">\\r\\n\\t</span>\r\n	<p data-ingredient-unit=\"\\&quot;true\\&quot;\" display:=\"\" letter-spacing:=\"\" margin:=\"\" padding:=\"\" span=\"\" style=\"\\&quot;box-sizing:\"><span 0px=\"\" 1rem=\"\" black=\"\" class=\"\\&quot;structured-ingredients__list-item\\&quot;\" data-ingredient-name=\"\\&quot;true\\&quot;\" display:=\"\" ground=\"\" li=\"\" line-height:=\"\" margin:=\"\" padding:=\"\" position:=\"\" style=\"\\&quot;box-sizing:\">Dash</span>&nbsp;&lt;span data-ingredient-name=&quot;\\&amp;quot;true\\&amp;quot;&quot; style=&quot;\\&amp;quot;box-sizing:&quot; border-box;\\&quot;=&quot;&quot;&gt;kosher salt, or to taste</p>\r\n	\\r\\n\\t</li>\r\n	<li>\\r\\n</li>\r\n</ul>', '190', '', 30, 'en', 1, 1792, 1, 1, '2021-10-05 12:09:04', '2021-10-07 12:21:12', '0'),
(62, 'Air Fryer Sufganiyot', 'A traditional dessert eaten during Hanukkah, sufganiyot are light and fluffy doughnuts filled with jam. They\'re usually deep fried to honor the oil that miraculously burned in the ancient temple of Jerusalem. If you\'re looking to make them with less', 'air-fryer-sufganiyot', NULL, '<p><span style=\"color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: 17px; letter-spacing: -0.1px; text-align: left;\">A traditional dessert eaten during Hanukkah, sufganiyot are light and fluffy doughnuts filled with jam. They&#39;re usually deep fried to honor the oil that miraculously burned in the ancient temple of Jerusalem. If you&#39;re looking to make them with less oil and less mess, this recipe will help you do so. Thanks to the air fryer, they have all of the flavor and texture of the traditional Hanukkah treat with fewer calories and grams of fat. While these aren&rsquo;t fried in oil, they are brushed with some before being cooked in the air fryer, so you can continue to honor the tradition.</span></p>', '<p><span style=\"color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: 17px; letter-spacing: -0.1px; text-align: left;\">A traditional dessert eaten during Hanukkah, sufganiyot are light and fluffy doughnuts filled with jam. They&#39;re usually deep fried to honor the oil that miraculously burned in the ancient temple of Jerusalem. If you&#39;re looking to make them with less oil and less mess, this recipe will help you do so. Thanks to the air fryer, they have all of the flavor and texture of the traditional Hanukkah treat with fewer calories and grams of fat. While these aren&rsquo;t fried in oil, they are brushed with some before being cooked in the air fryer, so you can continue to honor the tradition.</span></p>', '190', '', 20, 'en', 1, 1839, 1, NULL, '2021-12-03 14:30:15', '2021-12-03 14:30:15', '0'),
(64, 'Raspberry and Carrot Fruit Snacks', 'Raspberry and Carrot Fruit Snacks', 'raspberry-and-carrot-fruit-snacks-1', NULL, '<p>Pizza</p>', '<p>Pizza</p>', '190', '', 23, 'en', 1, 1852, 1, 1, '2021-12-06 08:40:12', '2021-12-06 08:40:32', '0'),
(66, 'Bulgarian Stuffed Cabbage', 'Make a sauce in a small bowl by combining yogurt, paprika, and a little olive oil, mixing until smooth. Transfer stuffed cabbages to a serving plate and cover with sauce.', 'bulgarian-stuffed-cabbage', 'recipe/7864bcde8051b4fd74902599d9d37056.jpg', '<p><span style=\"color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: 17px; letter-spacing: -0.1px; text-align: left;\">Make a sauce in a small bowl by combining yogurt, paprika, and a little olive oil, mixing until smooth. Transfer stuffed cabbages to a serving plate and cover with sauce.</span></p>', '<p><span style=\"color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: 17px; letter-spacing: -0.1px; text-align: left;\">Make a sauce in a small bowl by combining yogurt, paprika, and a little olive oil, mixing until smooth. Transfer stuffed cabbages to a serving plate and cover with sauce.</span></p>', '189', '', 66, 'en', 1, 1899, 1, 1, '2021-12-27 06:55:12', '2022-01-04 06:38:49', '0');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `entity_id` int(11) NOT NULL,
  `branch_entity_id` int(11) DEFAULT 0 COMMENT 'parent restaurant content id',
  `restaurant_owner_id` int(11) DEFAULT NULL,
  `branch_admin_id` int(11) DEFAULT NULL,
  `currency_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `restaurant_slug` varchar(255) NOT NULL,
  `phone_code` varchar(20) DEFAULT NULL,
  `phone_number` varchar(20) CHARACTER SET utf8 DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `capacity` varchar(100) CHARACTER SET utf8 DEFAULT NULL COMMENT 'event booking capacity',
  `no_of_table` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `no_of_hall` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `hall_capacity` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `amount_type` enum('Percentage','Amount') DEFAULT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `service_fee_type` enum('Percentage','Amount') NOT NULL DEFAULT 'Amount',
  `service_fee` decimal(20,2) NOT NULL,
  `is_service_fee_enable` tinyint(4) NOT NULL,
  `allow_event_booking` tinyint(4) NOT NULL DEFAULT 0,
  `event_online_availability` decimal(10,2) DEFAULT NULL COMMENT 'in %',
  `event_minimum_capacity` int(11) DEFAULT NULL COMMENT 'event booking minimum capacity',
  `contractual_commission` decimal(10,2) NOT NULL,
  `enable_hours` tinyint(4) NOT NULL,
  `timings` text CHARACTER SET utf8 NOT NULL,
  `image` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `is_veg` tinyint(4) DEFAULT NULL,
  `food_type` varchar(150) DEFAULT NULL COMMENT 'After done update field name',
  `driver_commission` decimal(20,2) DEFAULT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1- active',
  `order_mode` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `is_printer_available` tinyint(4) NOT NULL DEFAULT 0,
  `printer_paper_width` int(11) DEFAULT NULL,
  `printer_paper_height` int(11) DEFAULT NULL,
  `enable_table_booking` tinyint(4) NOT NULL DEFAULT 0,
  `table_booking_capacity` varchar(100) DEFAULT NULL,
  `table_online_availability` decimal(10,2) DEFAULT NULL COMMENT 'in %',
  `table_minimum_capacity` int(11) DEFAULT NULL COMMENT 'table booking minimum capacity',
  `allowed_days_table` int(11) DEFAULT NULL COMMENT 'allowed days for table booking',
  `about_restaurant` text CHARACTER SET utf8 DEFAULT NULL COMMENT 'description of restaurant',
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `timezone_update` int(2) NOT NULL DEFAULT 0,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`entity_id`, `branch_entity_id`, `restaurant_owner_id`, `branch_admin_id`, `currency_id`, `name`, `restaurant_slug`, `phone_code`, `phone_number`, `email`, `capacity`, `no_of_table`, `no_of_hall`, `hall_capacity`, `amount_type`, `amount`, `service_fee_type`, `service_fee`, `is_service_fee_enable`, `allow_event_booking`, `event_online_availability`, `event_minimum_capacity`, `contractual_commission`, `enable_hours`, `timings`, `image`, `is_veg`, `food_type`, `driver_commission`, `content_id`, `language_slug`, `status`, `order_mode`, `is_printer_available`, `printer_paper_width`, `printer_paper_height`, `enable_table_booking`, `table_booking_capacity`, `table_online_availability`, `table_minimum_capacity`, `allowed_days_table`, `about_restaurant`, `created_by`, `created_date`, `updated_by`, `updated_date`, `timezone_update`, `is_masterdata`) VALUES
(69, 0, 669, 22, 231, 'Parallax restaurant', 'parallax-restaurant', '91', '7412741274', 'parrr12@yopmail.com', '20', NULL, NULL, NULL, 'Percentage', '12.55', 'Percentage', '13.66', 1, 1, '100.00', 15, '15.00', 1, 'a:7:{s:6:\"monday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:7:\"tuesday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:9:\"wednesday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:8:\"thursday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:6:\"friday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:8:\"saturday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}s:6:\"sunday\";a:3:{s:4:\"open\";s:4:\"4:05\";s:5:\"close\";s:5:\"13:55\";s:3:\"off\";s:1:\"1\";}}', 'restaurant/75bc1c62ee2bbf8749942afbc2d7d73e.jpg', NULL, '39,1,10,152', NULL, 1534, 'en', 1, 'PickUp,Delivery', 0, NULL, NULL, 0, NULL, NULL, NULL, NULL, 'Parallax restaurant', 27, '2021-07-07 11:17:14', 1, '2022-03-04 07:55:17', 1, '0'),
(107, 0, 458, 315, 31, 'Coffee House', 'coffee-house-1', '1', '2063826306', 'Admin7@yopmail.com', '20', NULL, NULL, NULL, 'Amount', '10.00', 'Amount', '10.00', 0, 1, '100.00', 10, '10.00', 1, 'a:7:{s:6:\"monday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:7:\"tuesday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:9:\"wednesday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:8:\"thursday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:6:\"friday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:8:\"saturday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}s:6:\"sunday\";a:3:{s:4:\"open\";s:5:\"18:30\";s:5:\"close\";s:5:\"18:25\";s:3:\"off\";s:1:\"1\";}}', 'restaurant/c842bc705decadf4a068a24fdd6685ee.jpg', NULL, '152', NULL, 1830, 'en', 1, 'PickUp,Delivery', 1, 72, 250, 0, NULL, NULL, NULL, NULL, 'The most famous Coffee House branch in Kolkata is the one at the College Street, also known as the \"Coffee House at College Street\". Though popularly known as College Street Coffee house, this branch is actually on Bankim Chatterjee Street.', 1, '2021-12-01 09:40:16', 1, '2022-03-04 07:55:25', 0, '0');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_address`
--

CREATE TABLE `restaurant_address` (
  `entity_id` int(11) NOT NULL,
  `resto_entity_id` int(11) NOT NULL,
  `address` text CHARACTER SET utf8 DEFAULT NULL,
  `landmark` text CHARACTER SET utf8 DEFAULT NULL,
  `latitude` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `longitude` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `zipcode` varchar(10) CHARACTER SET utf8 DEFAULT NULL,
  `country` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `state` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `city` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant_address`
--

INSERT INTO `restaurant_address` (`entity_id`, `resto_entity_id`, `address`, `landmark`, `latitude`, `longitude`, `zipcode`, `country`, `state`, `city`, `content_id`, `language_slug`) VALUES
(69, 69, 'PLANTA Queen, 15 W 27th St, New York, NY 10001, USA', NULL, '23.7727471', '86.73220719999999', NULL, 'United States', 'New York', 'New York County', 1534, 'en'),
(107, 107, 'Ahmedabad - Palanpur Highway Road, Ahmedabad - Palanpur Highway Rd, Madhav Nagar, Siddhpur, Gujarat, India', NULL, '23.9135993', '72.3609298', NULL, 'India', 'Gujarat', 'Siddhpur', 1830, 'en');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_branch_map`
--

CREATE TABLE `restaurant_branch_map` (
  `map_id` int(11) NOT NULL,
  `branch_admin_id` int(11) NOT NULL COMMENT 'admin of branch',
  `restaurant_content_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant_branch_map`
--

INSERT INTO `restaurant_branch_map` (`map_id`, `branch_admin_id`, `restaurant_content_id`) VALUES
(1, 22, 1534),
(2, 315, 1830);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_driver_map`
--

CREATE TABLE `restaurant_driver_map` (
  `map_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `restaurant_content_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_error_reports`
--

CREATE TABLE `restaurant_error_reports` (
  `entity_id` int(11) NOT NULL,
  `report_topic` text DEFAULT NULL,
  `reporter_email` varchar(255) DEFAULT NULL,
  `reporter_message` text CHARACTER SET utf8 DEFAULT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menu_item`
--

CREATE TABLE `restaurant_menu_item` (
  `entity_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `item_slug` varchar(255) CHARACTER SET utf8 NOT NULL,
  `price` decimal(20,2) DEFAULT NULL,
  `sku` varchar(20) DEFAULT NULL,
  `menu_detail` text CHARACTER SET utf8 DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `ingredients` longtext CHARACTER SET utf8 NOT NULL,
  `recipe_detail` longtext CHARACTER SET utf8 DEFAULT NULL,
  `recipe_time` int(11) DEFAULT NULL,
  `availability` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `is_veg` tinyint(4) DEFAULT NULL,
  `is_combo_item` tinyint(4) DEFAULT 0,
  `food_type` varchar(150) DEFAULT NULL COMMENT 'After done update field name',
  `status` tinyint(4) DEFAULT NULL COMMENT '1 -active',
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `check_add_ons` tinyint(4) NOT NULL DEFAULT 0,
  `is_deal` tinyint(4) NOT NULL DEFAULT 0,
  `popular_item` tinyint(4) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `stock` tinyint(3) NOT NULL DEFAULT 1 COMMENT '1-in stock 0 out of stock',
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant_menu_item`
--

INSERT INTO `restaurant_menu_item` (`entity_id`, `restaurant_id`, `category_id`, `name`, `item_slug`, `price`, `sku`, `menu_detail`, `image`, `ingredients`, `recipe_detail`, `recipe_time`, `availability`, `is_veg`, `is_combo_item`, `food_type`, `status`, `content_id`, `language_slug`, `check_add_ons`, `is_deal`, `popular_item`, `created_by`, `created_date`, `updated_by`, `updated_date`, `stock`, `is_masterdata`) VALUES
(418, 107, 3, 'Spaghetti Pasta', 'spaghetti-pasta', '75.00', '95478', 'Spaghetti Recipe In Creamy Tomato Sauce', NULL, '<p><span itemprop=\"description\"><strong>Spaghetti Recipe In Creamy Tomato Sauce</strong> is a delicious recipe for the kids where the pasta is made saucy with Del Monte Spaghetti Pasta.&nbsp;The pasta is packed with flavors from the tomato basil sauce, garlic and basil, making it refreshing. The addition of roasted carrots and capsicum makes this pasta great tasting and healthy as well.</span></p>\r\n', NULL, 25, 'Breakfast,Lunch', NULL, 0, '152', 1, 1382, 'en', 0, 0, 0, 1, '2021-06-26 03:42:42', 1, '2022-03-04 08:20:44', 1, '0'),
(438, 69, 15, 'Hawaiian Treat Pizza', 'hawaiian-treat-pizza', '56.00', 'HTP12', 'Pineapple, jalapeno, capsicum, sweet corn with chipotle sauce.', 'menu/e6477b33476118665261c5fd3d05fbbf.jpg', '<div style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 16px; color: rgb(0, 0, 0); font-family: Okra, Helvetica, sans-serif; text-align: start;\">\r\n<div class=\"sc-iDsUSg sjXEI\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; margin-bottom: 3.5rem;\">\r\n<div class=\"sc-1s0saks-17 bGrnCu\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; display: flex; flex-direction: row;\">\r\n<div class=\"sc-1s0saks-10 cYSFTJ\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; width: 669px; min-width: 1%;\">\r\n<ul>\r\n	<li class=\"sc-1s0saks-12 hcROsL\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.4rem; margin: 0.5rem 0px; color: rgb(79, 79, 79); max-width: 75%; overflow-wrap: break-word;\">Pineapple,</li>\r\n	<li class=\"sc-1s0saks-12 hcROsL\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.4rem; margin: 0.5rem 0px; color: rgb(79, 79, 79); max-width: 75%; overflow-wrap: break-word;\">Jalapeno,</li>\r\n	<li class=\"sc-1s0saks-12 hcROsL\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.4rem; margin: 0.5rem 0px; color: rgb(79, 79, 79); max-width: 75%; overflow-wrap: break-word;\">Capsicum,</li>\r\n	<li class=\"sc-1s0saks-12 hcROsL\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.4rem; margin: 0.5rem 0px; color: rgb(79, 79, 79); max-width: 75%; overflow-wrap: break-word;\">Sweet corn with chipotle sauce.</li>\r\n</ul>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n\r\n<div style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 16px; color: rgb(0, 0, 0); font-family: Okra, Helvetica, sans-serif; text-align: start;\">\r\n<div class=\"sc-iDsUSg sjXEI\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; margin-bottom: 3.5rem;\">\r\n<div class=\"sc-1s0saks-17 bGrnCu\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; display: flex; flex-direction: row;\">\r\n<div class=\"sc-1tx3445-1 bXZAXS sc-1s0saks-6 eEOGnT\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; width: 1.3rem; height: 1.3rem; border: 1px solid rgb(80, 181, 71); border-radius: 2px; display: flex; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; flex-shrink: 0; margin: 0.6rem 1rem 0px 0px;\" type=\"veg\">&nbsp;</div>\r\n</div>\r\n</div>\r\n</div>\r\n', NULL, 50, 'Breakfast', NULL, 0, '152', 0, 1550, 'en', 1, 0, 0, 27, '2021-07-07 11:58:55', 1, '2022-03-04 08:20:32', 1, '0'),
(439, 69, 30, 'Seven Cheese Pizza', 'seven-cheese-pizza', '45.00', 'SCP15', 'An Exotic combination of White mozzarella, cream white cheese, cheddar, monetery jack, cream orange cheese, colby, orange cheddar with jalapeno dip.', 'menu/0727df8afd7abf7625a30c020ce2bbd4.png', '<div style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 16px; color: rgb(0, 0, 0); font-family: Okra, Helvetica, sans-serif; text-align: start;\">\r\n<div class=\"sc-iDsUSg sjXEI\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; margin-bottom: 3.5rem;\">\r\n<div class=\"sc-1s0saks-17 bGrnCu\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; display: flex; flex-direction: row;\">\r\n<div class=\"sc-1s0saks-10 cYSFTJ\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; width: 796px; min-width: 1%;\">\r\n<p class=\"sc-1s0saks-12 hcROsL\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.4rem; margin: 0.5rem 0px; color: rgb(79, 79, 79); max-width: 75%; overflow-wrap: break-word;\">(An Exotic combination of White mozzarella, cream white cheese, cheddar, monetery jack, cream orange cheese, colby, orange cheddar with jalapeno dip</p>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n\r\n<div style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 16px; color: rgb(0, 0, 0); font-family: Okra, Helvetica, sans-serif; text-align: start;\">\r\n<div class=\"sc-iDsUSg sjXEI\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; margin-bottom: 3.5rem;\">\r\n<div class=\"sc-1s0saks-17 bGrnCu\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; display: flex; flex-direction: row;\">\r\n<div class=\"sc-1tx3445-1 bXZAXS sc-1s0saks-6 eEOGnT\" style=\"box-sizing: inherit; -webkit-tap-highlight-color: transparent; font-size: 1.6rem; width: 1.3rem; height: 1.3rem; border: 1px solid rgb(80, 181, 71); border-radius: 2px; display: flex; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial; flex-shrink: 0; margin: 0.6rem 1rem 0px 0px;\" type=\"veg\">&nbsp;</div>\r\n</div>\r\n</div>\r\n</div>\r\n', NULL, 40, 'Breakfast,Lunch', NULL, 0, '152', 1, 1551, 'en', 0, 0, 0, 27, '2021-07-07 12:02:15', 1, '2022-03-04 08:20:00', 1, '0'),
(440, 69, 30, 'Special Tea', 'special-tea', '15.00', '009', 'Delicious flavoured tea', NULL, '<p>Tea leaves , sugar</p>\r\n', NULL, 10, 'Breakfast,Lunch,Dinner', NULL, 0, '152', 1, 1555, 'en', 1, 0, 0, 482, '2021-07-07 13:31:53', 1, '2022-03-04 08:19:33', 1, '0'),
(469, 69, 30, 'Raspberry and Carrot Fruit Snacks', 'raspberry-and-carrot-fruit-snacks-2', '2.00', NULL, 'Broccoli Cheddar Soup \r\n', 'menu/b071713ecf15b3cf490fbf572934b0f2.png', '<p>Raspberry and</p>\r\n\r\n<p>Carrot Fruit Snacks</p>\r\n', NULL, 10, 'Breakfast', NULL, 1, '39', 1, 1686, 'en', 0, 0, 0, 1, '2021-08-16 11:40:36', 1, '2022-03-04 08:18:54', 1, '0'),
(471, 90, 103, 'Bacon and Cheese Egg Envelope', 'raspberry-and-carrot-fruit-snacks-2', '2.00', NULL, 'Bacon and Cheese Egg Envelope\r\nRaspberry and Carrot Fruit Snacks\r\n', 'menu/cc03733ce240a9e38099becd389ba1ef.jpg', '<div class=\"comp heading\" id=\"heading_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: medium; text-align: start;\">\r\n<h1 class=\"heading__title\" style=\"box-sizing: border-box; margin: 0px 0px 0.875rem; padding: 0px; letter-spacing: -0.5px; -webkit-box-flex: 0; flex: 0 0 100%; color: rgb(51, 51, 51); font-size: 2.75rem; line-height: 1.07; text-align: center;\">Bacon and Cheese Egg Envelope</h1>\r\n\r\n<div>&nbsp;</div>\r\n</div>\r\n\r\n<div class=\"comp article-meta mntl-block\" data-tracking-container=\"true\" id=\"article-meta_1-0\" style=\"box-sizing: border-box; margin: 0px 0px 1rem; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; position: relative; width: 1260px; text-align: center; font-size: medium; line-height: 1.45; color: rgb(136, 136, 136); font-family: &quot;Work Sans&quot;, Arial, sans-serif;\">&nbsp;</div>\r\n', NULL, 20, 'Breakfast', NULL, 1, '141', 1, 1686, 'fr', 0, 0, 1, 1, '2021-08-17 03:58:56', NULL, NULL, 1, '0'),
(475, 91, 128, 'قهوة سوداء', 'raspberry-and-carrot-fruit-snacks-2', '2.00', NULL, 'قهوة سوداء\r\nدجاج\r\n', 'menu/4e00c6122e2e01a691741254b0c568c3.jpg', '<p>قهوة سوداء</p>\r\n', NULL, 20, 'Breakfast', NULL, 1, '140', 1, 1686, 'ar', 0, 0, 0, 1, '2021-08-17 04:13:45', NULL, NULL, 1, '0'),
(495, 69, 30, 'Antipasto Salad', 'antipasto-salad', '25.00', 'YES', 'Antipasto Salad', 'menu/a94ad1ddf10767c9747a84a83864befc.jpg', '<div class=\"comp heading\" id=\"heading_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: medium; text-align: start;\">\r\n<h1 class=\"heading__title\" style=\"box-sizing: border-box; margin: 0px 0px 0.875rem; padding: 0px; letter-spacing: -0.5px; -webkit-box-flex: 0; flex: 0 0 100%; color: rgb(51, 51, 51); font-size: 2.75rem; line-height: 1.07; text-align: center;\">Antipasto Salad</h1>\r\n\r\n<div>&nbsp;</div>\r\n</div>\r\n\r\n<div class=\"comp article-meta mntl-block\" data-tracking-container=\"true\" id=\"article-meta_1-0\" style=\"box-sizing: border-box; margin: 0px auto 1rem; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; position: relative; width: 1008px; text-align: center; font-size: medium; line-height: 1.45; color: rgb(136, 136, 136); font-family: &quot;Work Sans&quot;, Arial, sans-serif;\">\r\n<div class=\"comp lifestyle-food-bylines mntl-bylines\" id=\"lifestyle-food-bylines_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-pack: center; justify-content: center; -webkit-box-align: center; align-items: center;\">&nbsp;</div>\r\n</div>\r\n', NULL, 30, 'Lunch', NULL, 0, '152', 1, 1802, 'en', 0, 0, 0, 1, '2021-10-07 05:54:43', 1, '2022-03-04 08:18:39', 1, '0'),
(496, 98, 121, 'Antipasto Salad', 'antipasto-salad', '25.00', 'yes ', 'Antipasto Salad', 'menu/d9d1429636ffe302e48acacf5dae6f97.jpg', '<div class=\"comp heading\" id=\"heading_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: medium; text-align: start;\">\r\n<h1 class=\"heading__title\" style=\"box-sizing: border-box; margin: 0px 0px 0.875rem; padding: 0px; letter-spacing: -0.5px; -webkit-box-flex: 0; flex: 0 0 100%; color: rgb(51, 51, 51); font-size: 2.75rem; line-height: 1.07; text-align: center;\">Antipasto Salad</h1>\r\n\r\n<div>&nbsp;</div>\r\n</div>\r\n\r\n<div class=\"comp article-meta mntl-block\" data-tracking-container=\"true\" id=\"article-meta_1-0\" style=\"box-sizing: border-box; margin: 0px auto 1rem; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; position: relative; width: 1008px; text-align: center; font-size: medium; line-height: 1.45; color: rgb(136, 136, 136); font-family: &quot;Work Sans&quot;, Arial, sans-serif;\">\r\n<div class=\"comp lifestyle-food-bylines mntl-bylines\" id=\"lifestyle-food-bylines_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-pack: center; justify-content: center; -webkit-box-align: center; align-items: center;\">&nbsp;</div>\r\n</div>\r\n', NULL, 36, 'Dinner', NULL, 0, '129', 1, 1802, 'fr', 0, 0, 1, 1, '2021-10-07 05:55:59', NULL, NULL, 1, '0'),
(497, 91, 99, 'سلطة', 'antipasto-salad', '25.00', 'YES', 'سلطة', 'menu/972072778f04b6802b4e13229b2f6feb.jpg', '<p>سلطة</p>\r\n', NULL, 26, 'Breakfast,Dinner', NULL, 0, '140', 1, 1802, 'ar', 0, 0, 1, 1, '2021-10-07 06:01:28', NULL, NULL, 1, '0'),
(498, 69, 16, 'Classic Fondant Potato Recipe', 'classic-fondant-potato-recipe', '36.00', 'YES ', 'Classic Fondant Potato Recipe', 'menu/8937cef11481b97452a35c440135e500.jpg', '<div class=\"comp heading\" id=\"heading_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: medium; text-align: start;\">\r\n<h1 class=\"heading__title\" style=\"box-sizing: border-box; margin: 0px 0px 0.875rem; padding: 0px; letter-spacing: -0.5px; -webkit-box-flex: 0; flex: 0 0 100%; color: rgb(51, 51, 51); font-size: 2.75rem; line-height: 1.07; text-align: center;\">Classic Fondant Potato Recipe</h1>\r\n\r\n<div>&nbsp;</div>\r\n</div>\r\n\r\n<div class=\"comp article-meta mntl-block\" data-tracking-container=\"true\" id=\"article-meta_1-0\" style=\"box-sizing: border-box; margin: 0px auto 1rem; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; position: relative; width: 1008px; text-align: center; font-size: medium; line-height: 1.45; color: rgb(136, 136, 136); font-family: &quot;Work Sans&quot;, Arial, sans-serif;\">\r\n<div class=\"comp lifestyle-food-bylines mntl-bylines\" id=\"lifestyle-food-bylines_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-pack: center; justify-content: center; -webkit-box-align: center; align-items: center;\">&nbsp;</div>\r\n</div>\r\n', NULL, 30, 'Breakfast,Lunch,Dinner', NULL, 0, '152', 1, 1803, 'en', 1, 0, 0, 1, '2021-10-07 06:14:50', 1, '2022-03-04 08:18:20', 1, '0'),
(499, 98, 109, 'Classic Fondant Potato Recipe\'', 'classic-fondant-potato-recipe', '36.00', 'yes', 'Classic Fondant Potato Recipe', 'menu/b9e0022cc086a87ab414f23eb89c61e2.jpg', '<div class=\"comp heading\" id=\"heading_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Work Sans&quot;, Arial, sans-serif; font-size: medium; text-align: start;\">\r\n<h1 class=\"heading__title\" style=\"box-sizing: border-box; margin: 0px 0px 0.875rem; padding: 0px; letter-spacing: -0.5px; -webkit-box-flex: 0; flex: 0 0 100%; color: rgb(51, 51, 51); font-size: 2.75rem; line-height: 1.07; text-align: center;\">Classic Fondant Potato Recipe</h1>\r\n\r\n<div>&nbsp;</div>\r\n</div>\r\n\r\n<div class=\"comp article-meta mntl-block\" data-tracking-container=\"true\" id=\"article-meta_1-0\" style=\"box-sizing: border-box; margin: 0px auto 1rem; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-align: center; align-items: center; -webkit-box-pack: center; justify-content: center; position: relative; width: 1008px; text-align: center; font-size: medium; line-height: 1.45; color: rgb(136, 136, 136); font-family: &quot;Work Sans&quot;, Arial, sans-serif;\">\r\n<div class=\"comp lifestyle-food-bylines mntl-bylines\" id=\"lifestyle-food-bylines_1-0\" style=\"box-sizing: border-box; margin: 0px; padding: 0px; display: flex; -webkit-box-orient: horizontal; -webkit-box-direction: normal; flex-flow: row wrap; -webkit-box-pack: center; justify-content: center; -webkit-box-align: center; align-items: center;\">&nbsp;</div>\r\n</div>\r\n', NULL, 36, 'Breakfast,Lunch,Dinner', NULL, 0, '129', 1, 1803, 'fr', 0, 0, 0, 1, '2021-10-07 06:15:54', 1, '2022-01-04 10:38:40', 1, '0'),
(500, 91, 99, 'بطاطا فندان', 'classic-fondant-potato-recipe', '36.00', 'yes', 'بطاطا فندان', 'menu/f75638281746ae5cc5bde5664df91f27.jpg', '<p>بطاطا فندان</p>\r\n', NULL, 60, 'Breakfast,Lunch', NULL, 0, '140', 1, 1803, 'ar', 0, 0, 0, 1, '2021-10-07 06:17:30', NULL, NULL, 1, '0'),
(502, 107, 3, 'Coffee', 'coffee-1', '40.00', 'YES', 'Coffee House', 'menu/c1b953959043eaa7b0a7dba8cc155584.png', '<p>Coffee House</p>\r\n', NULL, 20, 'Lunch', NULL, 0, '152', 1, 1814, 'en', 1, 0, 1, 1, '2021-10-27 04:57:24', 1, '2022-03-04 08:17:39', 1, '0'),
(506, 107, 3, 'Combo Pizza', 'combo-pizza', '25.00', NULL, 'Combo Pizza1\r\nCombo Pizza2\r\nCombo Pizza3\r\n', 'menu/2ce10c20dde75e524f7e485abd9f1c06.jpg', '<p>Combo Pizza</p>\r\n', NULL, 15, 'Breakfast,Lunch,Dinner', 1, 1, '152', 1, 1825, 'en', 0, 0, 0, 1, '2021-11-19 11:05:51', 1, '2022-03-04 08:16:25', 1, '0'),
(541, 107, 15, 'Pizza', 'pizza', '89.00', 'Pizza', 'Pizza', 'menu/8a653a334ac657086d0c09d70773fc4f.png', '<p>Pizza</p>\r\n', NULL, 5, 'Lunch', NULL, 0, '152', 1, 1911, 'en', 0, 0, 0, 1, '2022-01-04 07:11:24', 1, '2022-03-04 08:16:41', 1, '0');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menu_recipe_map`
--

CREATE TABLE `restaurant_menu_recipe_map` (
  `map_id` int(11) NOT NULL,
  `menu_content_id` int(11) NOT NULL,
  `recipe_content_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `restaurant_menu_recipe_map`
--

INSERT INTO `restaurant_menu_recipe_map` (`map_id`, `menu_content_id`, `recipe_content_id`) VALUES
(2, 1911, 1839),
(3, 1814, 1899),
(4, 1803, 1591),
(5, 1802, 1752),
(6, 1555, 1647),
(7, 1550, 1647),
(8, 1382, 1591);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menu_suggestion`
--

CREATE TABLE `restaurant_menu_suggestion` (
  `entity_id` int(11) NOT NULL,
  `restaurant_content_id` int(11) NOT NULL,
  `menu_content_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant_menu_suggestion`
--

INSERT INTO `restaurant_menu_suggestion` (`entity_id`, `restaurant_content_id`, `menu_content_id`) VALUES
(1, 1830, 1825),
(2, 1830, 1911),
(3, 1830, 1382),
(4, 1534, 1802),
(5, 1534, 1803),
(6, 1534, 1686);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_package`
--

CREATE TABLE `restaurant_package` (
  `entity_id` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8 NOT NULL,
  `restaurant_id` int(11) NOT NULL COMMENT 'restaurant content id',
  `price` decimal(20,2) DEFAULT NULL,
  `detail` text CHARACTER SET utf8 DEFAULT NULL,
  `availability` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `content_id` int(11) DEFAULT NULL,
  `language_slug` varchar(5) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_payment_method_suggestion`
--

CREATE TABLE `restaurant_payment_method_suggestion` (
  `entity_id` int(11) NOT NULL,
  `restaurant_content_id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restaurant_payment_method_suggestion`
--

INSERT INTO `restaurant_payment_method_suggestion` (`entity_id`, `restaurant_content_id`, `payment_id`) VALUES
(1, 1534, 1),
(2, 1534, 2),
(3, 1534, 3),
(4, 1830, 1),
(5, 1830, 2),
(6, 1830, 3);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `entity_id` int(11) NOT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `review` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `order_user_id` int(11) DEFAULT NULL COMMENT 'driver id',
  `status` tinyint(4) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `restaurant_content_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `slider_image`
--

CREATE TABLE `slider_image` (
  `entity_id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `slider_image`
--

INSERT INTO `slider_image` (`entity_id`, `image`, `status`) VALUES
(53, 'slider-images/b76af61e39968da2c0ed2d5fa91642c5.jpg', 1),
(54, 'slider-images/c0094eb7dd7f5b1246203241deb8cdaa.jpg', 1),
(67, 'slider-images/3ba17003523dfeb7f5762c90de04f697.jpg', 1),
(70, 'slider-images/81a97a90a87756e53bad504cb1f03158.jpg', 1),
(73, 'slider-images/02e7451b77e200b6e2ce7572ccdf3f55.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `system_option`
--

CREATE TABLE `system_option` (
  `SystemOptionID` int(11) NOT NULL,
  `OptionName` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `OptionSlug` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `OptionValue` varchar(255) CHARACTER SET utf8 DEFAULT NULL,
  `FieldType` enum('text','radio','dropdown','checkbox','toggle','textarea','file') NOT NULL,
  `GroupID` int(11) NOT NULL,
  `Description` varchar(150) NOT NULL,
  `IsHidden` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL,
  `CreatedBy` int(11) DEFAULT NULL,
  `CreadedDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdatedBy` int(11) DEFAULT NULL,
  `UpdatedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `system_option`
--

INSERT INTO `system_option` (`SystemOptionID`, `OptionName`, `OptionSlug`, `OptionValue`, `FieldType`, `GroupID`, `Description`, `IsHidden`, `sort_order`, `CreatedBy`, `CreadedDate`, `UpdatedBy`, `UpdatedDate`) VALUES
(1, 'so_admin_email_address', 'Admin_Email_Address', 'Support_Email', 'text', 1, 'sod_admin_email_address', 0, 1, 1, '2018-06-20 12:22:20', NULL, '2022-02-18 06:25:43'),
(7, 'so_email_from_name', 'Email_From_Name', 'Noreply', 'text', 1, 'sod_email_from_name', 0, 2, 1, '2016-07-18 20:54:16', NULL, '2022-02-18 06:25:43'),
(8, 'so_from_email_address', 'From_Email_Address', 'FROM_EMAIL_ADDRESS', 'text', 1, 'sod_from_email_address', 0, 3, 1, '2016-07-18 20:54:44', NULL, '2022-02-18 06:25:43'),
(9, 'so_driver_commission_less', 'driver_commission_less', '25', 'text', 3, 'sod_driver_commission_less', 0, 12, 1, '2019-08-12 12:29:20', NULL, '2022-02-18 06:25:43'),
(10, 'so_driver_commission_more', 'driver_commission_more', '50', 'text', 3, 'sod_driver_commission_more', 0, 13, 1, '2019-08-12 12:29:47', NULL, '2022-02-18 06:25:43'),
(11, 'so_enable_commission_of_driver', 'enable_commission_of_driver', '1', 'toggle', 3, 'sod_enable_commission_of_driver', 0, 11, 1, '2021-07-13 09:41:15', NULL, '2022-02-18 06:25:43'),
(14, 'so_facebook_url', 'facebook', 'https://www.facebook.com', 'text', 2, 'sod_facebook_url', 0, 10, 1, '2020-05-20 10:45:14', NULL, '2022-02-18 06:25:43'),
(15, 'so_twitter_url', 'twitter', 'https://twitter.com', 'text', 2, 'sod_twitter_url', 0, 11, 1, '2020-05-20 10:45:14', NULL, '2022-02-18 06:25:43'),
(16, 'so_linkedin_url', 'linkedin', 'https://www.linkedin.com/', 'text', 2, 'sod_linkedin_url', 0, 12, 1, '2020-05-20 10:45:56', NULL, '2022-02-18 06:25:43'),
(17, 'so_minimum_range', 'minimum_range', '0', 'text', 3, 'sod_minimum_range', 1, 9, 1, '2020-10-21 20:12:37', NULL, '2021-07-27 12:11:19'),
(18, 'so_maximum_range', 'maximum_range', '50000', 'text', 3, 'sod_maximum_range', 0, 10, 1, '2020-10-21 20:12:37', NULL, '2022-02-18 06:25:43'),
(19, 'so_gradient_dark_color', 'gradient_dark_color', '#101011', 'text', 6, 'sod_gradient_dark_color', 0, 25, 1, '2020-10-22 13:12:27', NULL, '2022-02-18 06:25:43'),
(20, 'so_gradient_light_color', 'gradient_light_color', '#999999', 'text', 6, 'sod_gradient_light_color', 0, 26, 1, '2020-10-22 13:12:57', NULL, '2022-02-18 06:25:43'),
(21, 'so_app_store_url', 'app_store_url', 'APPLE_STORE_URL', 'text', 2, 'sod_app_store_url', 0, 4, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(22, 'so_playstore_url', 'playstore_url', 'PLAY_STORE_URL', 'text', 2, 'sod_playstore_url', 0, 5, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(23, 'so_google_key', 'google_key', 'ENTER_YOUR_GOOGLE_KEY', 'text', 5, 'sod_google_key', 0, 27, 1, '2020-06-02 07:35:54', NULL, '2021-07-27 12:11:19'),
(24, 'so_minimum_subtotal', 'minimum_subtotal', '2', 'text', 4, 'sod_minimum_subtotal', 0, 16, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(25, 'so_min_redeem_point', 'min_redeem_point', '5', 'text', 4, 'sod_min_redeem_point', 0, 17, 1, '2021-03-03 08:44:46', NULL, '2022-02-18 06:25:43'),
(27, 'so_earning_1_point', 'earning_1_point', '100', 'text', 4, 'sod_earning_1_point', 0, 18, 1, '2021-03-03 08:46:41', NULL, '2022-02-18 06:25:43'),
(28, 'so_referral_amount', 'referral_amount', '3', 'text', 4, 'sod_referral_amount', 0, 19, 1, '2021-04-29 05:45:49', NULL, '2022-02-18 06:25:43'),
(29, 'so_default_currency', 'currency', '231', 'dropdown', 5, 'sod_default_currency', 0, 21, 1, '2021-03-09 10:05:27', NULL, '2022-02-18 06:25:43'),
(30, 'so_default_country', 'country', 'UNITED STATES', 'dropdown', 5, 'sod_default_country', 0, 22, NULL, '2021-04-26 07:56:51', NULL, '2022-02-18 06:25:43'),
(31, 'so_phone_code', 'phone_code', '+1', 'text', 5, 'sod_phone_code', 0, 23, NULL, '2021-04-26 07:57:24', NULL, '2022-02-18 06:25:43'),
(32, 'so_enable_review', 'enable_review', '1', 'radio', 5, 'sod_enable_review', 0, 24, 1, '2021-05-12 08:40:20', NULL, '2022-02-18 06:25:43'),
(33, 'so_min_order_amount', 'min_order_amount', '50', 'text', 3, 'sod_min_order_amount', 0, 14, 1, '2021-05-17 11:27:46', NULL, '2022-02-18 06:25:43'),
(42, 'so_user_near_km', 'USER_NEAR_KM', '100000', 'text', 3, 'sod_user_near_km', 0, 15, NULL, '2021-06-04 12:44:28', NULL, '2022-02-18 06:25:43'),
(47, 'so_website_header_script', 'website_header_script', '', 'textarea', 7, 'sod_website_header_script', 0, 30, NULL, '2021-06-04 12:44:28', NULL, '2022-02-18 06:25:43'),
(48, 'so_website_body_script', 'website_body_script', '', 'textarea', 7, 'sod_website_body_script', 0, 31, NULL, '2021-06-04 12:44:28', NULL, '2022-02-18 06:25:43'),
(49, 'so_website_footer_script', 'website_footer_script', '', 'textarea', 7, 'sod_website_footer_script', 0, 32, NULL, '2021-06-04 12:44:28', NULL, '2022-02-18 06:25:43'),
(50, 'so_customer_app_android_live_version', 'customer_app_android_live_version', '6.4', 'text', 8, 'sod_customer_app_android_live_version', 0, 33, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(51, 'so_customer_app_android_force_version', 'customer_app_android_force_version', '6.3', 'text', 8, 'sod_customer_app_android_force_version', 0, 34, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(52, 'so_customer_app_ios_live_version', 'customer_app_ios_live_version', '3', 'text', 8, 'sod_customer_app_ios_live_version', 0, 35, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(53, 'so_customer_app_ios_force_version', 'customer_app_ios_force_version', '1', 'text', 8, 'sod_customer_app_ios_force_version', 0, 36, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(55, 'so_driver_app_android_live_version', 'driver_app_android_live_version', '1', 'text', 8, 'sod_driver_app_android_live_version', 0, 37, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(56, 'so_driver_app_android_force_version', 'driver_app_android_force_version', '1', 'text', 8, 'sod_driver_app_android_force_version', 0, 38, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(57, 'so_driver_app_ios_live_version', 'driver_app_ios_live_version', '3', 'text', 8, 'sod_driver_app_ios_live_version', 0, 39, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(58, 'so_driver_app_ios_force_version', 'driver_app_ios_force_version', '3', 'text', 8, 'sod_driver_app_ios_force_version', 0, 40, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(59, 'so_admin_app_android_live_version', 'admin_app_android_live_version', '1.3', 'text', 8, 'sod_admin_app_android_live_version', 0, 41, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(60, 'so_admin_app_android_force_version', 'admin_app_android_force_version', '1.1', 'text', 8, 'sod_admin_app_android_force_version', 0, 42, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(61, 'so_admin_app_ios_live_version', 'admin_app_ios_live_version', '1', 'text', 8, 'sod_admin_app_ios_live_version', 0, 43, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(62, 'so_admin_app_ios_force_version', 'admin_app_ios_force_version', '1', 'text', 8, 'sod_admin_app_ios_force_version', 0, 44, 1, '2021-03-03 08:41:37', NULL, '2022-02-18 06:25:43'),
(63, 'so_driver_app_store_url', 'driver_app_store_url', 'DRIVER_APP_STORE_URL', 'text', 2, 'sod_driver_app_store_url', 0, 6, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(64, 'so_driver_playstore_url', 'driver_playstore_url', 'DRIVER_PLAY_STORE_URL', 'text', 2, 'sod_driver_playstore_url', 0, 7, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(65, 'so_admin_app_store_url', 'admin_app_store_url', 'ADMIN_APP_STORE_URL', 'text', 2, 'sod_admin_app_store_url', 0, 8, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(66, 'so_admin_playstore_url', 'admin_playstore_url', 'ADMIN_PLAY_STORE_URL', 'text', 2, 'sod_admin_playstore_url', 0, 9, 1, '2020-10-28 12:33:23', NULL, '2022-02-18 06:25:43'),
(67, 'so_driver_tip_amount', 'driver_tip_amount', '5\r\n50\r\n100\r\n', 'text', 9, 'sod_driver_tip_amount', 0, 45, 1, '2021-08-31 11:03:59', NULL, '2022-02-18 06:25:43'),
(68, 'so_language_file_mobile_app', 'language_file_mobile_app', 'uploads/language_import/754683bf3cf93024f5caf55db6e8cf5a.xlsx', 'file', 10, 'sod_language_file_mobile_app', 0, 46, 1, '2021-09-07 06:40:17', NULL, '2021-12-23 06:53:14'),
(69, 'so_language_file_website', 'language_file_website', NULL, 'file', 10, 'sod_language_file_website', 0, 46, 1, '2021-09-13 07:27:18', NULL, '2021-09-13 08:19:45'),
(70, 'so_cancel_order_timer', 'cancel_order_timer', '90', 'text', 5, 'sod_cancel_order_timer', 0, 25, 1, '2021-10-08 12:13:03', NULL, '2022-02-18 06:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `system_option_group`
--

CREATE TABLE `system_option_group` (
  `GroupID` int(11) NOT NULL,
  `GroupName` varchar(150) NOT NULL COMMENT 'store language variable',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `system_option_group`
--

INSERT INTO `system_option_group` (`GroupID`, `GroupName`, `status`, `sort_order`) VALUES
(1, 'sg_email_configurations', 1, 1),
(2, 'sg_social_media_configurations', 1, 2),
(3, 'sg_delivery_location_onfigurations', 1, 3),
(4, 'sg_wallet_configurations', 1, 4),
(5, 'sg_social_admin_configurations', 1, 5),
(6, 'sg_color_configurations', 1, 6),
(7, 'sg_website_configurations', 1, 7),
(8, 'sg_live_app_version_configurations', 1, 8),
(9, 'sg_driver_tip_configurations', 1, 9),
(10, 'sg_language_file_configurations', 1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `table_booking`
--

CREATE TABLE `table_booking` (
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `restaurant_content_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `no_of_people` int(11) NOT NULL,
  `booking_date` date DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `amount` decimal(20,2) DEFAULT NULL,
  `booking_status` enum('awaiting','confirmed','cancelled') NOT NULL,
  `payment_status` enum('pending','paid','cancel') DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `additional_request` varchar(255) DEFAULT NULL COMMENT 'comment box',
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `table_booking_notification`
--

CREATE TABLE `table_booking_notification` (
  `notification_id` int(11) NOT NULL,
  `last_tablebooking_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `tablebooking_count` int(11) NOT NULL,
  `view_status` tinyint(4) NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `table_master`
--

CREATE TABLE `table_master` (
  `entity_id` int(11) NOT NULL,
  `table_number` varchar(100) NOT NULL,
  `resto_entity_id` int(11) NOT NULL,
  `capacity` varchar(100) NOT NULL,
  `content_id` int(11) NOT NULL,
  `language_slug` varchar(5) NOT NULL,
  `qr_code` varchar(255) CHARACTER SET utf8 NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1- active',
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `table_status`
--

CREATE TABLE `table_status` (
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `table_master_id` int(11) NOT NULL,
  `resto_entity_id` int(11) NOT NULL,
  `status` enum('reject','approve') NOT NULL DEFAULT 'approve',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tips`
--

CREATE TABLE `tips` (
  `entity_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `tips_transaction_id` varchar(100) DEFAULT NULL,
  `amount` float(10,2) NOT NULL,
  `date` datetime NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `entity_id` int(11) NOT NULL,
  `parent_user_id` int(11) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `last_name` varchar(100) CHARACTER SET utf8 DEFAULT NULL,
  `phone_code` varchar(20) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `email` varchar(320) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_type` enum('MasterAdmin','Admin','User','Driver','BranchAdmin') NOT NULL,
  `login_type` enum('normal','facebook','google') DEFAULT NULL,
  `social_media_id` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1- active',
  `availability_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1: online, 0: offline ',
  `active` tinyint(4) DEFAULT NULL COMMENT '1- active',
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0-not deleted  1-deleted',
  `image` varchar(255) DEFAULT NULL,
  `earning_points` decimal(20,2) DEFAULT NULL,
  `email_verification_code` varchar(255) DEFAULT NULL,
  `user_otp` varchar(64) CHARACTER SET utf8 DEFAULT NULL,
  `notification` tinyint(4) DEFAULT 1,
  `notification_sound` tinyint(4) DEFAULT 1,
  `device_id` text DEFAULT NULL,
  `language_slug` varchar(10) DEFAULT NULL,
  `driver_temperature` varchar(255) DEFAULT NULL,
  `active_code` varchar(255) DEFAULT NULL,
  `referral_code` varchar(255) DEFAULT NULL,
  `referral_code_used` varchar(255) DEFAULT NULL,
  `wallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `restaurant_content_id` int(11) DEFAULT NULL COMMENT 'restaurant table content id field',
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `is_masterdata` enum('0','1') NOT NULL DEFAULT '0' COMMENT 'Use to allow add/edit/delete permission'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`entity_id`, `parent_user_id`, `company_name`, `first_name`, `last_name`, `phone_code`, `mobile_number`, `email`, `password`, `user_type`, `login_type`, `social_media_id`, `status`, `availability_status`, `active`, `is_deleted`, `image`, `earning_points`, `email_verification_code`, `user_otp`, `notification`, `notification_sound`, `device_id`, `language_slug`, `driver_temperature`, `active_code`, `referral_code`, `referral_code_used`, `wallet`, `restaurant_content_id`, `created_by`, `created_date`, `updated_by`, `updated_date`, `is_masterdata`) VALUES
(1, NULL, NULL, 'Master', 'Admin', '', '', 'support@eatanceapp.com', '2adbb4ebc97c8765ec5d735bb967fb49', 'MasterAdmin', NULL, NULL, 1, 0, 0, 0, NULL, NULL, 'kcO3pUxnQWsJESd6iGb8LnhGv', NULL, NULL, 1, NULL, NULL, NULL, '86b7a0fc', NULL, NULL, '0.00', NULL, NULL, '2018-09-12 06:46:02', 1, '2022-01-04 09:43:52', '0'),
(22, 669, NULL, 'Butler', 'Rest', '91', '9123123129', 'admin@yopmail.com', '6ad9da02789d44c092b96a5c5b327ce2', 'BranchAdmin', NULL, NULL, 1, 0, 1, 0, 'profile/a49ce78112951f04e0f9c96d1f0f79dc.jpg', NULL, NULL, NULL, 1, 1, '', 'en', NULL, NULL, NULL, NULL, '0.00', NULL, 1, '2021-03-22 06:55:39', 1, '2022-03-04 07:52:34', '0'),
(23, NULL, NULL, 'Erik', 'KK', '91', '7537537537', 'erik123@yopmail.com', '6ad9da02789d44c092b96a5c5b327ce2', 'User', NULL, NULL, 1, 0, 1, 0, 'profile/aec377c7241a85b215a9d32764851ada.jpeg', NULL, '9K6EjTUHVr7tiX1Pl5yJ23YDQMA', '123456', 1, 1, 'e8jnbSzyS6uTKUoHFklT90:APA91bHm44da2HC2leA6HHBjIDk3OImmV7GABGStXtT0P9fW1nVKGgjSG74aY2F8HiBcDeXQQdG6t1g-wQcexwXxhOidqjQodOKdkPDUx3aNgXGZRnowkBuxy13mZsOhvRzF6lj9nHHe', 'en', NULL, NULL, 'UaqIhT2D', NULL, '3540.00', NULL, NULL, '2021-03-22 12:26:37', 1, '2022-03-04 07:54:26', '0'),
(70, NULL, NULL, 'Erik', 'Jakes', '91', '8965412358', 'erik199@yopmail.com', '6ad9da02789d44c092b96a5c5b327ce2', 'User', NULL, NULL, 1, 0, 1, 0, 'profile/97b68ef1875b9f63529ef43b5d72d589.jpg', NULL, '', NULL, 1, 1, '', 'ro', NULL, NULL, NULL, NULL, '1305.00', NULL, NULL, '2021-04-01 09:31:57', 1, '2022-03-04 07:54:19', '0'),
(170, NULL, NULL, 'Torres', 'Torres', '91', '8969696861', 'riya1@yopmail.com', 'f1af567dfc9b7ada429ef3df1c7798b7', 'User', NULL, NULL, 1, 0, 1, 0, 'profile/f1d9c78c4e1cabc24c2409e447599e6c.jpeg', NULL, NULL, '123456', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '0.00', NULL, NULL, '2021-04-28 10:51:45', 1, '2022-03-04 07:53:26', '0'),
(315, 458, NULL, 'James', 'Stuart', '91', '3213213213', 'james@yopmail.com', '6ad9da02789d44c092b96a5c5b327ce2', 'BranchAdmin', NULL, NULL, 1, 0, 1, 0, 'profile/2ad46d9ee177e14d401d6d2bf058a141.jpg', NULL, 'IDga5qV2h9XHbPFEmNf4315zCftJ', NULL, 1, 1, '', 'en', NULL, NULL, NULL, NULL, '0.00', NULL, 1, '2021-05-31 11:25:36', 1, '2022-03-04 07:52:24', '0'),
(458, 1, NULL, 'Restaurant Brancha', 'Admin', '91', '9999977779', 'admin123@yopmail.com', '1815ab9b682322c67efdafc6b7e88324', 'Admin', NULL, NULL, 1, 0, 1, 0, 'profile/8ee1c54df8fa5a2fd507c89944b2d7b0.jpeg', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '0.00', NULL, 1, '2021-06-30 09:19:04', 1, '2022-03-04 07:51:52', '0'),
(576, 771, NULL, 'Mark', 'Branch Admin', '91', '8866886688', 'josh1@yopmail.com', 'a63e6984577aac82a94454b67c2cbed1', 'BranchAdmin', NULL, NULL, 1, 0, 1, 0, 'profile/47ac4a0889304c9a0c61fdc3239a5ecc.jpeg', NULL, NULL, NULL, 1, 1, '', 'en', NULL, NULL, NULL, NULL, '0.00', NULL, 569, '2021-08-03 06:43:46', 1, '2022-03-04 07:52:02', '0'),
(624, NULL, NULL, 'Eric', 'Garcia', '91', '8569123606', 'eric.garcia@barcelona.com', '0ea1b7617621ad198681ffa123f4053d', 'Driver', NULL, NULL, 1, 0, 1, 0, 'profile/73de107e88e4bbb2b07def01b61b7f3e.jpeg', NULL, NULL, NULL, 1, 1, NULL, NULL, '98.2F - Checked at 5.34 PM - 24-08-2021', NULL, NULL, NULL, '0.00', NULL, 1, '2021-08-24 10:04:45', 1, '2022-03-04 07:54:55', '0'),
(669, 1, NULL, 'John Blake', 'J', '91', '9885636215', 'email@subdomain.domain.com', '1a759d6fa61063f57d0dd0a150924172', 'Admin', NULL, NULL, 1, 0, 1, 0, 'profile/94724e77046df76e3616437766d802b9.jpeg', NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '0.00', NULL, 1, '2021-09-30 06:26:31', 1, '2022-03-04 07:51:25', '0'),
(762, NULL, NULL, 'Ema', 'smith', '91', '7663178378', 'ema.21@yopmail.com', '2adbb4ebc97c8765ec5d735bb967fb49', 'Driver', NULL, NULL, 1, 0, 1, 0, 'profile/210290d69e2d44acd741b8c4bc720c47.jpeg', NULL, NULL, NULL, 1, 1, '', 'fr', '', NULL, NULL, NULL, '0.00', NULL, 1, '2021-11-18 12:08:08', 1, '2022-03-04 07:54:49', '0'),
(771, 1, NULL, 'New', 'Admin', '91', '9999955555', 'admin1@yopmail.com', '2adbb4ebc97c8765ec5d735bb967fb49', 'Admin', NULL, NULL, 1, 0, 1, 0, 'profile/b9e057e4fcac58dfe51e6f446aab36ab.jpeg', NULL, NULL, NULL, 1, 1, 'dX-XG2PC4UOyni5J36k-cU:APA91bGMR9wynBnyGSB6LVnT1Q_PorFqTSoTYYnwUqLjw6T1f5ONGyEmRxJMSTpOq6b-EpuNVaHgEth2gXbojcbd2kAzKL3coBow3OO8QBDbmYbSq73qwT14FInbn9rXtFJ4_DuFLwGW', 'en', NULL, NULL, NULL, NULL, '0.00', NULL, 1, '2021-11-25 05:22:39', 1, '2022-03-04 07:51:18', '0');

-- --------------------------------------------------------

--
-- Table structure for table `user_address`
--

CREATE TABLE `user_address` (
  `entity_id` int(11) NOT NULL,
  `user_entity_id` int(11) NOT NULL,
  `address` text CHARACTER SET utf8 NOT NULL,
  `search_area` text CHARACTER SET utf8 DEFAULT NULL,
  `landmark` text CHARACTER SET utf8 DEFAULT NULL,
  `latitude` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `longitude` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `zipcode` varchar(10) CHARACTER SET utf8 DEFAULT NULL,
  `country` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `state` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `city` varchar(50) CHARACTER SET utf8 DEFAULT NULL,
  `saved_status` tinyint(4) DEFAULT NULL COMMENT '1 -saved',
  `is_main` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_address`
--

INSERT INTO `user_address` (`entity_id`, `user_entity_id`, `address`, `search_area`, `landmark`, `latitude`, `longitude`, `zipcode`, `country`, `state`, `city`, `saved_status`, `is_main`) VALUES
(52, 70, '114, Vishwas City 1, Chanakyapuri, Ahmedabad, Gujarat 380061, India', NULL, 'XYZ', '23.076787903348414', '72.53313332957545', '380061', 'India', 'Gujarat', 'Ahmedabad', NULL, 1),
(53, 70, 'Unnamed Road, Gopalpura Colony, Gopalpur, Jharkhand 828204, India', NULL, 'Home', '23.7715805', '86.7579243', '828204', 'India', 'Jharkhand', 'Dhanbad', NULL, 0),
(54, 70, 'Sola, Ahmedabad, Gujarat, India', NULL, 'New', '23.0757184', '72.5090366', '1234566', 'India', 'Gujarat', 'Ahmedabad', 1, 0),
(55, 70, 'Chanakyapuri Rd, Vishwas City 1, Chanakyapuri, Ahmedabad, Gujarat 380061, India', NULL, 'es', '23.07528740432302', '72.52774863652348', '34566', 'gdh', 'f', 'db', NULL, 0),
(398, 23, 'INDRA MEMORIAL JUNIOR HIGH SCHOOL,AGRA, Nagla Kachhpura, Agra, Uttar Pradesh 282006, India', NULL, 'dargah', '27.1898558', '78.0466484', NULL, 'India', 'Uttar Pradesh', 'Agra', NULL, 0),
(414, 23, 'Vandematram City, GF-18, B/H Vandematram Arcade, New SG Rd, nr. Shayona Tilak, Vandematram Arcade, Gota, Ahmedabad, Gujarat 382481, India', NULL, 'Vandematram Arcade', '23.0951483', '72.54626309999999', NULL, 'India', 'Gujarat', 'Ahmedabad', NULL, 0),
(416, 23, 'Nagla Rambal Main Road, Nagla Rambal, Kalindi Vihar, Kuberpur, Uttar Pradesh, India', NULL, 'dargah', '27.2146248', '78.06157929999999', NULL, NULL, NULL, '', NULL, 1),
(518, 23, 'Ahmedabad - Palanpur Highway Road, Madhav Nagar, Siddhpur, Gujarat, India', NULL, 'Palanpur', '23.9135993', '72.3609298', NULL, NULL, NULL, '', NULL, 0),
(528, 23, '33FG+69 Mandsaur, Madhya Pradesh, India', NULL, 'xyz', '24.073041877710363', '75.07597400000002', NULL, NULL, NULL, '', NULL, 0),
(533, 23, 'CGR9+4C Palani, Tamil Nadu, India', NULL, 'palami', '10.4403015', '77.5185353', NULL, NULL, NULL, '', NULL, 0),
(550, 23, 'National Expressway 1, NE1, Laxmi Narayan Society, Hatkeshwar, Ahmedabad, Gujarat, India', NULL, 'Ahmedabad', '22.9874639', '72.6298936', NULL, '', '', 'North Delhi', 1, 0),
(551, 23, '662, Mahatma Gandhi Rd, Risi Nagar, Maharaja Tukoji Rao Holker Cloth Market, Indore, Madhya Pradesh 452004, India', NULL, 'Maharaja Tukoji Rao Holker Cloth Market,', '22.719668', '75.857401', NULL, NULL, NULL, '', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_event_notifications`
--

CREATE TABLE `user_event_notifications` (
  `event_notification_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notification_slug` enum('event_pending','event_paid','event_cancelled') NOT NULL,
  `view_status` tinyint(4) NOT NULL,
  `datetime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user_feedback`
--

CREATE TABLE `user_feedback` (
  `entity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `feedback_title` varchar(255) CHARACTER SET utf8 NOT NULL,
  `feedback_message` varchar(255) CHARACTER SET utf8 NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `user_order_notification`
--

CREATE TABLE `user_order_notification` (
  `user_notification_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notification_slug` enum('order_accepted','order_preparing','order_ongoing','order_delivered','order_canceled','order_rejected','order_ready','order_served','order_completed','order_updated','admin_order_created') NOT NULL,
  `view_status` tinyint(4) NOT NULL,
  `datetime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `user_table_notifications`
--

CREATE TABLE `user_table_notifications` (
  `table_notification_id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `notification_slug` enum('table_awaiting','table_confirmed','table_cancelled') NOT NULL,
  `view_status` tinyint(4) NOT NULL,
  `datetime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `wallet_history`
--

CREATE TABLE `wallet_history` (
  `wallet_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `referee_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `credit` tinyint(4) NOT NULL DEFAULT 0,
  `debit` tinyint(4) NOT NULL DEFAULT 0,
  `reason` varchar(255) CHARACTER SET utf8 NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_ons_category`
--
ALTER TABLE `add_ons_category`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`),
  ADD KEY `language_slug` (`language_slug`) USING BTREE;

--
-- Indexes for table `add_ons_master`
--
ALTER TABLE `add_ons_master`
  ADD PRIMARY KEY (`add_ons_id`),
  ADD KEY `menu_add_ons_fk` (`menu_id`),
  ADD KEY `category_menu_fk` (`category_id`);

--
-- Indexes for table `admin_alerts`
--
ALTER TABLE `admin_alerts`
  ADD PRIMARY KEY (`alert_id`);

--
-- Indexes for table `bookmark_restaurant`
--
ALTER TABLE `bookmark_restaurant`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `cancel_reject_reasons`
--
ALTER TABLE `cancel_reject_reasons`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `cart_detail`
--
ALTER TABLE `cart_detail`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`),
  ADD KEY `language_slug` (`language_slug`);

--
-- Indexes for table `cms`
--
ALTER TABLE `cms`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `content_general`
--
ALTER TABLE `content_general`
  ADD PRIMARY KEY (`content_general_id`),
  ADD KEY `content_type` (`content_type`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupon`
--
ALTER TABLE `coupon`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`),
  ADD KEY `coupon_type` (`coupon_type`);

--
-- Indexes for table `coupon_category_map`
--
ALTER TABLE `coupon_category_map`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `fk_coupon_category_map_coupon_id` (`coupon_id`);

--
-- Indexes for table `coupon_item_map`
--
ALTER TABLE `coupon_item_map`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `coupon_item_fk` (`coupon_id`),
  ADD KEY `item_fk` (`item_id`),
  ADD KEY `package_fk` (`package_id`);

--
-- Indexes for table `coupon_restaurant_map`
--
ALTER TABLE `coupon_restaurant_map`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `coupon_res_fk` (`coupon_id`),
  ADD KEY `restaurnat_fk` (`restaurant_id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`currency_id`);

--
-- Indexes for table `delivery_charge`
--
ALTER TABLE `delivery_charge`
  ADD PRIMARY KEY (`charge_id`);

--
-- Indexes for table `driver_traking_map`
--
ALTER TABLE `driver_traking_map`
  ADD PRIMARY KEY (`traking_id`),
  ADD KEY `latitude` (`latitude`),
  ADD KEY `longitude` (`longitude`),
  ADD KEY `driver_id` (`driver_id`);

--
-- Indexes for table `email_template`
--
ALTER TABLE `email_template`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `title` (`title`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `event_detail`
--
ALTER TABLE `event_detail`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `event_detail_fk` (`event_id`);

--
-- Indexes for table `event_notification`
--
ALTER TABLE `event_notification`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `faq_category_entity_id_faqs_faq_category_id` (`faq_category_id`);

--
-- Indexes for table `faq_category`
--
ALTER TABLE `faq_category`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `food_type`
--
ALTER TABLE `food_type`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`),
  ADD KEY `language_slug` (`language_slug`);

--
-- Indexes for table `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `language_slug` (`language_slug`);

--
-- Indexes for table `menu_addons_sequencemap`
--
ALTER TABLE `menu_addons_sequencemap`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `menu_category_sequencemap`
--
ALTER TABLE `menu_category_sequencemap`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `mobilpay_details`
--
ALTER TABLE `mobilpay_details`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `notifications_users`
--
ALTER TABLE `notifications_users`
  ADD PRIMARY KEY (`map_id`),
  ADD KEY `user_notification_fk` (`notification_id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `order_detail_fk` (`order_id`);

--
-- Indexes for table `order_driver_map`
--
ALTER TABLE `order_driver_map`
  ADD PRIMARY KEY (`driver_map_id`),
  ADD KEY `order_driver_fk` (`order_id`);

--
-- Indexes for table `order_master`
--
ALTER TABLE `order_master`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `custom_index` (`user_id`,`restaurant_id`,`order_status`) USING BTREE;

--
-- Indexes for table `order_notification`
--
ALTER TABLE `order_notification`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `order_status`
--
ALTER TABLE `order_status`
  ADD PRIMARY KEY (`status_id`),
  ADD KEY `order_status_fk` (`order_id`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `name` (`name`),
  ADD KEY `food_type` (`food_type`),
  ADD KEY `language_slug` (`language_slug`);

--
-- Indexes for table `restaurant_address`
--
ALTER TABLE `restaurant_address`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `restaurant_address_fk` (`resto_entity_id`);

--
-- Indexes for table `restaurant_branch_map`
--
ALTER TABLE `restaurant_branch_map`
  ADD PRIMARY KEY (`map_id`);

--
-- Indexes for table `restaurant_driver_map`
--
ALTER TABLE `restaurant_driver_map`
  ADD PRIMARY KEY (`map_id`),
  ADD KEY `driver_id` (`driver_id`);

--
-- Indexes for table `restaurant_error_reports`
--
ALTER TABLE `restaurant_error_reports`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `restaurant_menu_item`
--
ALTER TABLE `restaurant_menu_item`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `restaurant_menu_fk` (`restaurant_id`),
  ADD KEY `category_menu_fk` (`category_id`),
  ADD KEY `name` (`name`),
  ADD KEY `language_slug` (`language_slug`);

--
-- Indexes for table `restaurant_menu_recipe_map`
--
ALTER TABLE `restaurant_menu_recipe_map`
  ADD PRIMARY KEY (`map_id`);

--
-- Indexes for table `restaurant_menu_suggestion`
--
ALTER TABLE `restaurant_menu_suggestion`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `restaurant_package`
--
ALTER TABLE `restaurant_package`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `package_restaurant_fk` (`restaurant_id`);

--
-- Indexes for table `restaurant_payment_method_suggestion`
--
ALTER TABLE `restaurant_payment_method_suggestion`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `review_restaurant_fk` (`restaurant_id`);

--
-- Indexes for table `slider_image`
--
ALTER TABLE `slider_image`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `system_option`
--
ALTER TABLE `system_option`
  ADD PRIMARY KEY (`SystemOptionID`),
  ADD KEY `OptionSlug` (`OptionSlug`);

--
-- Indexes for table `system_option_group`
--
ALTER TABLE `system_option_group`
  ADD PRIMARY KEY (`GroupID`);

--
-- Indexes for table `table_booking`
--
ALTER TABLE `table_booking`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `table_booking_notification`
--
ALTER TABLE `table_booking_notification`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `table_master`
--
ALTER TABLE `table_master`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `table_status`
--
ALTER TABLE `table_status`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `tips`
--
ALTER TABLE `tips`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `first_name` (`first_name`);

--
-- Indexes for table `user_address`
--
ALTER TABLE `user_address`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `address_user_fk` (`user_entity_id`);

--
-- Indexes for table `user_event_notifications`
--
ALTER TABLE `user_event_notifications`
  ADD PRIMARY KEY (`event_notification_id`);

--
-- Indexes for table `user_feedback`
--
ALTER TABLE `user_feedback`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `user_order_notification`
--
ALTER TABLE `user_order_notification`
  ADD PRIMARY KEY (`user_notification_id`);

--
-- Indexes for table `user_table_notifications`
--
ALTER TABLE `user_table_notifications`
  ADD PRIMARY KEY (`table_notification_id`);

--
-- Indexes for table `wallet_history`
--
ALTER TABLE `wallet_history`
  ADD PRIMARY KEY (`wallet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_ons_category`
--
ALTER TABLE `add_ons_category`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `add_ons_master`
--
ALTER TABLE `add_ons_master`
  MODIFY `add_ons_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `admin_alerts`
--
ALTER TABLE `admin_alerts`
  MODIFY `alert_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookmark_restaurant`
--
ALTER TABLE `bookmark_restaurant`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cancel_reject_reasons`
--
ALTER TABLE `cancel_reject_reasons`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `cart_detail`
--
ALTER TABLE `cart_detail`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT for table `cms`
--
ALTER TABLE `cms`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `content_general`
--
ALTER TABLE `content_general`
  MODIFY `content_general_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1922;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT for table `coupon`
--
ALTER TABLE `coupon`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupon_category_map`
--
ALTER TABLE `coupon_category_map`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupon_item_map`
--
ALTER TABLE `coupon_item_map`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupon_restaurant_map`
--
ALTER TABLE `coupon_restaurant_map`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `currency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=247;

--
-- AUTO_INCREMENT for table `delivery_charge`
--
ALTER TABLE `delivery_charge`
  MODIFY `charge_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `driver_traking_map`
--
ALTER TABLE `driver_traking_map`
  MODIFY `traking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_template`
--
ALTER TABLE `email_template`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=515;

--
-- AUTO_INCREMENT for table `event_detail`
--
ALTER TABLE `event_detail`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=515;

--
-- AUTO_INCREMENT for table `event_notification`
--
ALTER TABLE `event_notification`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `faq_category`
--
ALTER TABLE `faq_category`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `food_type`
--
ALTER TABLE `food_type`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `languages`
--
ALTER TABLE `languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `menu_addons_sequencemap`
--
ALTER TABLE `menu_addons_sequencemap`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_category_sequencemap`
--
ALTER TABLE `menu_category_sequencemap`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mobilpay_details`
--
ALTER TABLE `mobilpay_details`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications_users`
--
ALTER TABLE `notifications_users`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=449;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_driver_map`
--
ALTER TABLE `order_driver_map`
  MODIFY `driver_map_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_master`
--
ALTER TABLE `order_master`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_notification`
--
ALTER TABLE `order_notification`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_status`
--
ALTER TABLE `order_status`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `recipe`
--
ALTER TABLE `recipe`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `restaurant_address`
--
ALTER TABLE `restaurant_address`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `restaurant_branch_map`
--
ALTER TABLE `restaurant_branch_map`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `restaurant_driver_map`
--
ALTER TABLE `restaurant_driver_map`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1545;

--
-- AUTO_INCREMENT for table `restaurant_error_reports`
--
ALTER TABLE `restaurant_error_reports`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurant_menu_item`
--
ALTER TABLE `restaurant_menu_item`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=543;

--
-- AUTO_INCREMENT for table `restaurant_menu_recipe_map`
--
ALTER TABLE `restaurant_menu_recipe_map`
  MODIFY `map_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `restaurant_menu_suggestion`
--
ALTER TABLE `restaurant_menu_suggestion`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `restaurant_package`
--
ALTER TABLE `restaurant_package`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurant_payment_method_suggestion`
--
ALTER TABLE `restaurant_payment_method_suggestion`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `slider_image`
--
ALTER TABLE `slider_image`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `system_option`
--
ALTER TABLE `system_option`
  MODIFY `SystemOptionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `system_option_group`
--
ALTER TABLE `system_option_group`
  MODIFY `GroupID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `table_booking`
--
ALTER TABLE `table_booking`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_booking_notification`
--
ALTER TABLE `table_booking_notification`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_master`
--
ALTER TABLE `table_master`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_status`
--
ALTER TABLE `table_status`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tips`
--
ALTER TABLE `tips`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=854;

--
-- AUTO_INCREMENT for table `user_address`
--
ALTER TABLE `user_address`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=563;

--
-- AUTO_INCREMENT for table `user_event_notifications`
--
ALTER TABLE `user_event_notifications`
  MODIFY `event_notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_feedback`
--
ALTER TABLE `user_feedback`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_order_notification`
--
ALTER TABLE `user_order_notification`
  MODIFY `user_notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_table_notifications`
--
ALTER TABLE `user_table_notifications`
  MODIFY `table_notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wallet_history`
--
ALTER TABLE `wallet_history`
  MODIFY `wallet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `add_ons_master`
--
ALTER TABLE `add_ons_master`
  ADD CONSTRAINT `menu_add_ons_fk` FOREIGN KEY (`menu_id`) REFERENCES `restaurant_menu_item` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `coupon_category_map`
--
ALTER TABLE `coupon_category_map`
  ADD CONSTRAINT `fk_coupon_category_map_coupon_id` FOREIGN KEY (`coupon_id`) REFERENCES `coupon` (`entity_id`) ON DELETE CASCADE;

--
-- Constraints for table `coupon_item_map`
--
ALTER TABLE `coupon_item_map`
  ADD CONSTRAINT `coupon_item_fk` FOREIGN KEY (`coupon_id`) REFERENCES `coupon` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `coupon_restaurant_map`
--
ALTER TABLE `coupon_restaurant_map`
  ADD CONSTRAINT `coupon_res_fk` FOREIGN KEY (`coupon_id`) REFERENCES `coupon` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event_detail`
--
ALTER TABLE `event_detail`
  ADD CONSTRAINT `event_detail_fk` FOREIGN KEY (`event_id`) REFERENCES `event` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `faq_category_entity_id_faqs_faq_category_id` FOREIGN KEY (`faq_category_id`) REFERENCES `faq_category` (`entity_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications_users`
--
ALTER TABLE `notifications_users`
  ADD CONSTRAINT `user_notification_fk` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_fk` FOREIGN KEY (`order_id`) REFERENCES `order_master` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_driver_map`
--
ALTER TABLE `order_driver_map`
  ADD CONSTRAINT `order_driver_fk` FOREIGN KEY (`order_id`) REFERENCES `order_master` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_status`
--
ALTER TABLE `order_status`
  ADD CONSTRAINT `order_status_fk` FOREIGN KEY (`order_id`) REFERENCES `order_master` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_address`
--
ALTER TABLE `restaurant_address`
  ADD CONSTRAINT `restaurant_address_ibfk_1` FOREIGN KEY (`resto_entity_id`) REFERENCES `restaurant` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restaurant_driver_map`
--
ALTER TABLE `restaurant_driver_map`
  ADD CONSTRAINT `restaurant_driver_map_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`entity_id`);

--
-- Constraints for table `tips`
--
ALTER TABLE `tips`
  ADD CONSTRAINT `tips_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_master` (`entity_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
