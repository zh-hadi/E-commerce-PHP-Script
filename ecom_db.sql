-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 04:41 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecom_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(80) DEFAULT NULL,
  `button_url` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image`, `button_text`, `button_url`, `is_active`, `sort_order`, `starts_at`, `ends_at`, `created_at`) VALUES
(2, 'Tips, Ideas & Inspiration', 'Simple ideas and expert tips to help you design and style your space', 'site_d5c1f4d5c4ffce6747490909ae566dd5.webp', 'Buy Now', '', 1, 0, NULL, NULL, '2026-12-03 06:24:12');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `description`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Living Room', 'Comfortable furniture for the heart of your home.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(2, NULL, 'Bedroom', 'Thoughtful pieces for restful, organised bedrooms.', 2, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(3, NULL, 'Dining Room', 'Tables and seating for everyday meals and gatherings.', 3, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(4, NULL, 'Office', 'Practical furniture for focused work.', 4, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(5, NULL, 'Home Decor', 'Finishing touches that make a room feel personal.', 5, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(6, 1, 'Sofas & Sectionals', 'Everyday seating in considered fabrics and finishes.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(7, 1, 'Coffee Tables', 'Useful surfaces for living spaces.', 2, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(8, 1, 'TV Units', 'Storage and media furniture.', 3, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(9, 2, 'Beds', 'Bed frames made for comfort and durability.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(10, 2, 'Wardrobes', 'Organised storage for clothing and essentials.', 2, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(11, 3, 'Dining Tables', 'Dining tables for family and friends.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(12, 3, 'Dining Chairs', 'Comfortable dining chairs and sets.', 2, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(13, 4, 'Desks', 'Work surfaces for home offices.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36'),
(14, 5, 'Lighting', 'Warm lighting for relaxed interiors.', 1, 1, '2026-12-02 18:16:36', '2026-12-02 18:16:36');

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `slug` varchar(190) NOT NULL,
  `content` longtext NOT NULL,
  `meta_title` varchar(190) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `show_in_header` tinyint(1) NOT NULL DEFAULT 0,
  `show_in_footer` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `is_published`, `show_in_header`, `show_in_footer`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'about-us', '<h2>About Us — Furniture Shop</h2>\r\n\r\n<p>Welcome to Furniture Shop, your trusted destination in Dhaka for thoughtfully crafted, modern furniture and home decor. We believe that great furniture does more than fill a room—it brings comfort, functionality, and lasting style to your everyday living and working spaces.</p>\r\n\r\n<h3>What We Offer</h3>\r\n<p>Quality Craftsmanship: Carefully selected materials and durable finishes built for everyday comfort and long-term use.</p>\r\n\r\n<br />\r\nModern & Timeless Designs: Versatile pieces tailored to complement contemporary homes, apartments, and offices.\r\n<br />\r\nCustomer-Focused Service: Personalized guidance to help you choose the right furniture that fits your space, taste, and budget.\r\n<br />\r\n<h2>Visit or Contact Us</h2>\r\nAddress: 53/2 Sukrabad, Dhanmondi, Dhaka 1209, Bangladesh<br/>\r\n\r\nPhone: 01994258275<br/>\r\n\r\nEmail: zhhadi50@gmail.com<br/>\r\n\r\nWe look forward to helping you create a space you love coming home to.', '', '', 1, 1, 1, 1, '2026-12-02 18:16:38', '2026-12-03 06:15:32'),
(2, 'Privacy Policy', 'privacy-policy', '<h2>Privacy Policy — Furniture Shop</h2>\r\n\r\n<p>At Furniture Shop, we value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard your data when you visit our website, place an order, or contact us.</p>\r\n\r\n<h3>Information We Collect</h3>\r\n<p>Personal Details: When you make a purchase or request a quote, we may collect your name, phone number, email address, and delivery address.<br />\r\nOrder &amp; Payment Information: Details related to the products you order and transaction records necessary to complete your purchase.<br />\r\nWebsite Usage Data: Basic technical information such as browser type, device information, and pages visited to improve your browsing experience.</p>\r\n\r\n<h3>How We Use Your Information</h3>\r\n<p>Order Processing &amp; Delivery: To confirm, prepare, and deliver your furniture orders accurately.<br />\r\nCustomer Support: To respond to your inquiries, provide after-sales service, and resolve any issues.<br />\r\nUpdates &amp; Offers: To share important order updates or promotional offers (only if you opt in).</p>\r\n\r\n<h3>Data Protection &amp; Sharing</h3>\r\n<p>We do not sell, rent, or trade your personal information to third parties. Your details are only shared with trusted delivery partners when necessary to fulfill your order.</p>\r\n\r\n<h3>Contact Us</h3>\r\n<p>If you have any questions regarding this Privacy Policy, please reach out to us:<br />\r\nAddress: 53/2 Sukrabad, Dhanmondi, Dhaka 1209, Bangladesh<br />\r\nPhone: 01994258275<br />\r\nEmail: zhhadi50@gmail.com</p>', '', '', 1, 0, 1, 10, '2026-12-02 18:16:38', '2026-12-03 06:17:16'),
(3, 'Terms & Conditions', 'terms-and-conditions', '<h2>Terms &amp; Conditions — Furniture Shop</h2>\r\n\r\n<p>Welcome to Furniture Shop. By accessing our website or purchasing our products, you agree to comply with and be bound by the following Terms &amp; Conditions.</p>\r\n\r\n<h3>Products &amp; Pricing</h3>\r\n<p>Product Descriptions: We strive to display accurate colors, dimensions, and descriptions of our furniture. Slight variations in wood grain, texture, or screen display may occur.<br />\r\nPricing: All prices are listed in Bangladeshi Taka (BDT) and are subject to change without prior notice. Confirmed orders will honor the price at the time of purchase.</p>\r\n\r\n<h3>Orders &amp; Payments</h3>\r\n<p>Order Confirmation: Orders are confirmed once payment or an agreed advance deposit is received.<br />\r\nCustom Orders: Custom-made or made-to-order furniture requires an advance deposit and cannot be canceled once production has started.</p>\r\n\r\n<h3>Delivery &amp; Installation</h3>\r\n<p>Delivery Timeline: Estimated delivery times are provided at checkout or order confirmation and may vary depending on location and stock availability.<br />\r\nInspection Upon Delivery: Customers are requested to inspect all items upon delivery and notify our delivery team immediately of any visible damage.</p>\r\n\r\n<h3>Contact Information</h3>\r\n<p>Address: 53/2 Sukrabad, Dhanmondi, Dhaka 1209, Bangladesh<br />\r\nPhone: 01994258275<br />\r\nEmail: zhhadi50@gmail.com</p>', '', '', 1, 0, 1, 11, '2026-12-02 18:16:38', '2026-12-03 06:17:44'),
(4, 'Return Policy', 'return-policy', '<h2>Return Policy — Furniture Shop</h2>\r\n\r\n<p>At Furniture Shop, customer satisfaction is our priority. If you are not completely satisfied with your purchase, please review our return and exchange guidelines below.</p>\r\n\r\n<h3>Eligibility for Returns &amp; Exchanges</h3>\r\n<p>Return Window: You may request a return or exchange within 7 days of receiving your item.<br />\r\nItem Condition: Returned items must be unused, unassembled (if delivered flat-packed), in their original packaging, and free from any damage caused after delivery.<br />\r\nProof of Purchase: A valid receipt or invoice is required for all returns and exchanges.</p>\r\n\r\n<h3>Non-Returnable Items</h3>\r\n<p>Custom-made or personalized furniture built to specific dimensions or fabric choices.<br />\r\nClearance or discounted sale items (unless received in damaged or defective condition).</p>\r\n\r\n<h3>Damaged or Defective Items</h3>\r\n<p>If your furniture arrives damaged or with a manufacturing defect, please contact us within 24 hours of delivery with photos of the issue. We will arrange a repair, replacement, or refund at no additional cost.</p>\r\n\r\n<h3>Refund Process</h3>\r\n<p>Once the returned item is inspected and approved, refunds will be processed within 5 to 7 business days via your original payment method or bank transfer. Delivery charges are non-refundable unless the return is due to our error.</p>\r\n\r\n<h3>Need Assistance?</h3>\r\n<p>Address: 53/2 Sukrabad, Dhanmondi, Dhaka 1209, Bangladesh<br />\r\nPhone: 01994258275<br />\r\nEmail: zhhadi50@gmail.com</p>', '', '', 1, 0, 1, 12, '2026-12-02 18:16:38', '2026-12-03 06:18:07');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(191) NOT NULL,
  `status` enum('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `status`, `subscribed_at`) VALUES
(1, 'zhhadi28@gmail.com', 'subscribed', '2026-12-03 14:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_number` varchar(32) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_email` varchar(191) DEFAULT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `shipping_address` text NOT NULL,
  `notes` text DEFAULT NULL,
  `payment_method` enum('COD') NOT NULL DEFAULT 'COD',
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `notes`, `payment_method`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261203-38D8CD', NULL, 'Fardin Ahamded', NULL, '01245781234', 'Dhanmondi 32 Dhaka 1209 flat#A4', 'send Friday morning', 'COD', 67800.00, 'Shipped', '2026-12-03 14:59:43', '2026-12-03 15:17:01'),
(2, 'ORD-20261203-0A5B7B', 3, 'Farukuzzaman Babor', 'babor@gmail.com', '01708963211', 'Khulna Sador', '32/10/2026 i want', 'COD', 14500.00, 'Pending', '2026-12-03 15:02:39', '2026-12-03 15:02:39');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `product_name` varchar(180) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `subtotal`, `created_at`) VALUES
(1, 1, 2, 'Luna Compact Two-Seater Sofa', 48900.00, 1, 48900.00, '2026-12-03 14:59:43'),
(2, 1, 10, 'Forma Home Office Desk', 18900.00, 1, 18900.00, '2026-12-03 14:59:43'),
(3, 2, 3, 'Oakline Round Coffee Table', 14500.00, 1, 14500.00, '2026-12-03 15:02:39');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(180) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `image` varchar(500) DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `subcategory_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `image`, `category_id`, `subcategory_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Mira 3-Seater Fabric Sofa', 'A welcoming three-seater sofa designed for everyday living. The supportive hardwood frame is paired with resilient foam cushions and a softly textured upholstery that feels comfortable without looking casual. Its balanced proportions work well in apartments and family living rooms. Dimensions: 210 × 86 × 82 cm. Care: vacuum regularly and spot-clean with a suitable fabric cleaner.', 68500.00, 8, 'prod_34469a02b727add73eed4ed4b528f0d4.webp', 1, 6, 1, '2026-12-02 18:16:36', '2026-12-03 14:31:07'),
(2, 'Luna Compact Two-Seater Sofa', 'A compact sofa with clean lines, gently rounded arms and a supportive seat. Made for smaller living rooms, reading corners and studio apartments. A solid internal frame and durable woven upholstery make it a practical everyday choice. Dimensions: 165 × 82 × 80 cm. Available in neutral upholstery tones.', 48900.00, 5, 'prod_eb8c69f0a0dc70beccfb02913b1d3e17.webp', 1, 6, 1, '2026-12-02 18:16:36', '2026-12-03 14:59:43'),
(3, 'Oakline Round Coffee Table', 'A simple round coffee table with a warm oak-look finish and a sturdy, carefully proportioned base. The smooth tabletop offers room for books, trays and daily essentials while its rounded profile helps soften a seating area. Dimensions: 80 cm diameter × 42 cm height. Wipe clean with a soft dry cloth.', 14500.00, 13, 'prod_e88fdac0c5de9d2de91fd6e26aaea419.webp', 1, 7, 1, '2026-12-02 18:16:36', '2026-12-03 15:02:39'),
(4, 'Aster Wooden TV Console', 'A low-profile media console with generous closed storage and open shelves for devices. The understated wood finish pairs easily with contemporary and classic interiors. Cable access at the rear keeps wires organised and out of sight. Dimensions: 160 × 40 × 52 cm. Assembly required.', 27900.00, 5, 'prod_650d421b7af2d8dd25e1132c308fff2d.webp', 1, 8, 1, '2026-12-02 18:16:36', '2026-12-03 14:34:29'),
(5, 'Nora Solid Wood Bed — Queen', 'A sturdy queen-size bed frame with a calm, timeless silhouette. Crafted for dependable daily use, its supportive slatted base helps provide even mattress support and allows airflow. Mattress sold separately. Overall size: 165 × 210 cm. Recommended mattress: 152 × 198 cm. Professional assembly is recommended.', 62500.00, 4, 'prod_aeee4d1da8acf5a7f7493132c86da846.webp', 2, 9, 1, '2026-12-02 18:16:36', '2026-12-03 14:35:02'),
(6, 'Haven Upholstered Bed — King', 'Bring a softer feel to the bedroom with a padded headboard and a durable upholstered frame. The generous headboard offers comfortable back support while reading, and the neutral fabric works with a wide range of bedding. King size. Mattress and bedding are not included.', 78500.00, 3, 'prod_ec0b6011b7ecd6a9489e3456dc2f69e4.webp', 2, 9, 1, '2026-12-02 18:16:36', '2026-12-03 14:35:38'),
(7, 'Linea Two-Door Wardrobe', 'A practical wardrobe with a hanging section, adjustable shelf and lower storage space for folded clothing. Smooth door operation and a clean exterior make it suitable for modern bedrooms. Dimensions: 90 × 55 × 190 cm. Supplied flat-packed with assembly instructions.', 39500.00, 7, 'prod_2adb48a4138ebae6cfbaf655ddc681c4.webp', 2, 10, 1, '2026-12-02 18:16:36', '2026-12-03 14:36:38'),
(8, 'Gather Six-Seater Dining Table', 'A generously sized dining table designed for shared meals and everyday family life. The broad tabletop has a durable easy-care finish and a stable base with comfortable legroom. Seats up to six people. Dimensions: 180 × 90 × 75 cm. Chairs sold separately.', 54500.00, 5, 'prod_378a23b3e817c6ee29ad581bb9242c7e.webp', 3, 11, 1, '2026-12-02 18:16:36', '2026-12-03 14:37:19'),
(9, 'Marlow Upholstered Dining Chair', 'A comfortable dining chair with a supportive backrest, padded seat and durable upholstery. Its simple shape complements wood and contemporary dining tables. Solid legs provide a stable base with protective floor glides. Sold individually. Dimensions: 48 × 55 × 82 cm.', 8500.00, 24, 'prod_6afdedf8c14348cb1f1e033a616fd062.webp', 3, 12, 1, '2026-12-02 18:16:36', '2026-12-03 14:37:57'),
(10, 'Forma Home Office Desk', 'A clean, practical desk with a wide worktop for a laptop, monitor and everyday stationery. A discreet storage drawer keeps small items close at hand, while the sturdy frame provides a stable working surface. Dimensions: 120 × 60 × 75 cm. Chair sold separately.', 18900.00, 9, 'prod_b83d43114801fe3f7e87efea70d66d39.webp', 4, 13, 1, '2026-12-02 18:16:36', '2026-12-03 14:59:43'),
(11, 'Arc Minimal Pendant Light', 'A restrained pendant light that adds a warm focal point above a dining table or in a reading corner. Its simple form works well alone or arranged in a series. Bulb not included. Requires installation by a qualified electrician. Clean with a dry, soft cloth.', 6900.00, 16, 'prod_16e5caed934146e02d9e4950ee066afa.webp', 5, 14, 1, '2026-12-02 18:16:36', '2026-12-03 14:38:52'),
(12, 'Solace Accent Lounge Chair', 'A sculptural accent chair with a comfortable seat and supportive back. Designed to sit naturally beside a sofa, in a bedroom corner or beside a reading lamp. Durable upholstery and a stable frame make it suitable for regular home use. Dimensions: 78 × 78 × 82 cm.', 32500.00, 6, 'prod_3d290fdf0b04aaa898bddd6d1fbc2572.webp', 1, 6, 1, '2026-12-02 18:16:36', '2026-12-03 14:39:09');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('company_address', 'Dhanmondi Sukrabad 53/2 1209 Dhaka', '2026-12-03 06:07:38'),
('company_description', 'Your destination for curated, modern furniture and home decor, combining comfort with style to create beautiful, livable spaces.', '2026-12-03 06:10:57'),
('company_email', 'zhhadi50@gmail.com', '2026-12-03 06:07:38'),
('company_name', 'Furniture Shop', '2026-12-03 05:29:54'),
('company_phone', '01994258275', '2026-12-03 06:10:57'),
('copyright_text', '© 2026 Furniture Shop. All rights reserved.', '2026-12-03 06:08:49'),
('footer_credit', 'Hadiuzzaman Hadi', '2026-12-03 06:07:38'),
('logo', 'site_9180bee7efa405cb08275150329e4ef8.png', '2026-12-03 06:00:16'),
('social_facebook', 'https://www.facebook.com/HadiuzzamanHadi/', '2026-12-03 06:10:57'),
('social_instagram', '', '2026-12-03 05:29:29'),
('social_youtube', 'https://www.youtube.com/@HadiuzzamanHadi-o9u', '2026-12-03 06:10:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Store Admin', 'zhhadi50@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01700000000', 'Head Office, Dhaka, Bangladesh', 'admin', '2026-12-02 18:16:36', '2026-12-03 14:51:34'),
(2, 'Mr Rohim', 'rohim@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01800000000', 'House 12, Road 5, Dhanmondi, Dhaka', 'customer', '2026-12-02 18:16:36', '2026-12-03 14:51:22'),
(3, 'Farukuzzaman Babor', 'babor@gmail.com', '$2y$12$VYVgyWoeZJqM1a5fnCqU.ux09UT5jpwNVOZva2tgl1uWlBh2MxED2', '01708963211', 'Khulna Sador', 'customer', '2026-12-03 15:02:06', '2026-12-03 15:02:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_banners_active_order` (`is_active`,`sort_order`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_categories_parent_active` (`parent_id`,`is_active`,`sort_order`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cms_pages_slug` (`slug`),
  ADD KEY `idx_cms_pages_published` (`is_published`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_newsletter_email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_orders_order_number` (`order_number`),
  ADD KEY `idx_orders_user_id` (`user_id`),
  ADD KEY `idx_orders_status` (`status`),
  ADD KEY `idx_orders_created_at` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order_id` (`order_id`),
  ADD KEY `idx_order_items_product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_name` (`name`),
  ADD KEY `idx_products_category` (`category_id`,`subcategory_id`),
  ADD KEY `fk_products_subcategory` (`subcategory_id`),
  ADD KEY `idx_products_active_created` (`is_active`,`created_at`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_subcategory` FOREIGN KEY (`subcategory_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
