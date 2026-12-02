-- Raw PHP E-Commerce Database Schema & Seed Data (Bangladesh / BDT)
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (XAMPP)

CREATE DATABASE IF NOT EXISTS `raw_php_ecommerce`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `raw_php_ecommerce`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` INT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_categories_parent_active` (`parent_id`,`is_active`,`sort_order`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(180) NOT NULL,
  `description` TEXT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `image` VARCHAR(500) DEFAULT NULL,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `subcategory_id` INT UNSIGNED DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_name` (`name`),
  KEY `idx_products_category` (`category_id`,`subcategory_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_products_subcategory` FOREIGN KEY (`subcategory_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  KEY `idx_products_active_created` (`is_active`, `created_at`),
  CONSTRAINT `chk_products_price` CHECK (`price` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` VARCHAR(32) NOT NULL,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `customer_email` VARCHAR(191) DEFAULT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `payment_method` ENUM('COD') NOT NULL DEFAULT 'COD',
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_orders_order_number` (`order_number`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_created_at` (`created_at`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_orders_total` CHECK (`total_amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `order_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED DEFAULT NULL,
  `product_name` VARCHAR(180) NOT NULL,
  `unit_price` DECIMAL(10, 2) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL,
  `subtotal` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order_id` (`order_id`),
  KEY `idx_order_items_product_id` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_order_items_qty` CHECK (`quantity` > 0),
  CONSTRAINT `chk_order_items_price` CHECK (`unit_price` >= 0),
  CONSTRAINT `chk_order_items_subtotal` CHECK (`subtotal` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default Accounts (Password for both: password)
-- Admin:    admin@example.com    / password
-- Customer: customer@example.com / password
INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `address`, `role`) VALUES
('Store Administrator', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01700000000', 'Head Office, Dhaka, Bangladesh', 'admin'),
('Demo Customer', 'customer@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '01800000000', 'House 12, Road 5, Dhanmondi, Dhaka', 'customer');

INSERT INTO categories (id,parent_id,name,description,sort_order,is_active) VALUES
(1,NULL,'Living Room','Comfortable furniture for the heart of your home.',1,1),
(2,NULL,'Bedroom','Thoughtful pieces for restful, organised bedrooms.',2,1),
(3,NULL,'Dining Room','Tables and seating for everyday meals and gatherings.',3,1),
(4,NULL,'Office','Practical furniture for focused work.',4,1),
(5,NULL,'Home Decor','Finishing touches that make a room feel personal.',5,1),
(6,1,'Sofas & Sectionals','Everyday seating in considered fabrics and finishes.',1,1),
(7,1,'Coffee Tables','Useful surfaces for living spaces.',2,1),
(8,1,'TV Units','Storage and media furniture.',3,1),
(9,2,'Beds','Bed frames made for comfort and durability.',1,1),
(10,2,'Wardrobes','Organised storage for clothing and essentials.',2,1),
(11,3,'Dining Tables','Dining tables for family and friends.',1,1),
(12,3,'Dining Chairs','Comfortable dining chairs and sets.',2,1),
(13,4,'Desks','Work surfaces for home offices.',1,1),
(14,5,'Lighting','Warm lighting for relaxed interiors.',1,1);

INSERT INTO `products` (`name`, `description`, `price`, `stock`, `image`, `category_id`, `subcategory_id`, `is_active`) VALUES
('Mira 3-Seater Fabric Sofa', 'A welcoming three-seater sofa designed for everyday living. The supportive hardwood frame is paired with resilient foam cushions and a softly textured upholstery that feels comfortable without looking casual. Its balanced proportions work well in apartments and family living rooms. Dimensions: 210 × 86 × 82 cm. Care: vacuum regularly and spot-clean with a suitable fabric cleaner.', 68500.00, 8, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1000&q=85', 1, 6, 1),
('Luna Compact Two-Seater Sofa', 'A compact sofa with clean lines, gently rounded arms and a supportive seat. Made for smaller living rooms, reading corners and studio apartments. A solid internal frame and durable woven upholstery make it a practical everyday choice. Dimensions: 165 × 82 × 80 cm. Available in neutral upholstery tones.', 48900.00, 6, 'https://images.unsplash.com/photo-1550254478-0b0812c5e7f5?auto=format&fit=crop&w=1000&q=85', 1, 6, 1),
('Oakline Round Coffee Table', 'A simple round coffee table with a warm oak-look finish and a sturdy, carefully proportioned base. The smooth tabletop offers room for books, trays and daily essentials while its rounded profile helps soften a seating area. Dimensions: 80 cm diameter × 42 cm height. Wipe clean with a soft dry cloth.', 14500.00, 14, 'https://images.unsplash.com/photo-1499933374294-4584851497cc?auto=format&fit=crop&w=1000&q=85', 1, 7, 1),
('Aster Wooden TV Console', 'A low-profile media console with generous closed storage and open shelves for devices. The understated wood finish pairs easily with contemporary and classic interiors. Cable access at the rear keeps wires organised and out of sight. Dimensions: 160 × 40 × 52 cm. Assembly required.', 27900.00, 5, 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1000&q=85', 1, 8, 1),
('Nora Solid Wood Bed — Queen', 'A sturdy queen-size bed frame with a calm, timeless silhouette. Crafted for dependable daily use, its supportive slatted base helps provide even mattress support and allows airflow. Mattress sold separately. Overall size: 165 × 210 cm. Recommended mattress: 152 × 198 cm. Professional assembly is recommended.', 62500.00, 4, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=85', 2, 9, 1),
('Haven Upholstered Bed — King', 'Bring a softer feel to the bedroom with a padded headboard and a durable upholstered frame. The generous headboard offers comfortable back support while reading, and the neutral fabric works with a wide range of bedding. King size. Mattress and bedding are not included.', 78500.00, 3, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=85', 2, 9, 1),
('Linea Two-Door Wardrobe', 'A practical wardrobe with a hanging section, adjustable shelf and lower storage space for folded clothing. Smooth door operation and a clean exterior make it suitable for modern bedrooms. Dimensions: 90 × 55 × 190 cm. Supplied flat-packed with assembly instructions.', 39500.00, 7, 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1000&q=85', 2, 10, 1),
('Gather Six-Seater Dining Table', 'A generously sized dining table designed for shared meals and everyday family life. The broad tabletop has a durable easy-care finish and a stable base with comfortable legroom. Seats up to six people. Dimensions: 180 × 90 × 75 cm. Chairs sold separately.', 54500.00, 5, 'https://images.unsplash.com/photo-1617806118233-18e1de247200?auto=format&fit=crop&w=1000&q=85', 3, 11, 1),
('Marlow Upholstered Dining Chair', 'A comfortable dining chair with a supportive backrest, padded seat and durable upholstery. Its simple shape complements wood and contemporary dining tables. Solid legs provide a stable base with protective floor glides. Sold individually. Dimensions: 48 × 55 × 82 cm.', 8500.00, 24, 'https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=1000&q=85', 3, 12, 1),
('Forma Home Office Desk', 'A clean, practical desk with a wide worktop for a laptop, monitor and everyday stationery. A discreet storage drawer keeps small items close at hand, while the sturdy frame provides a stable working surface. Dimensions: 120 × 60 × 75 cm. Chair sold separately.', 18900.00, 10, 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85', 4, 13, 1),
('Arc Minimal Pendant Light', 'A restrained pendant light that adds a warm focal point above a dining table or in a reading corner. Its simple form works well alone or arranged in a series. Bulb not included. Requires installation by a qualified electrician. Clean with a dry, soft cloth.', 6900.00, 16, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=1000&q=85', 5, 14, 1),
('Solace Accent Lounge Chair', 'A sculptural accent chair with a comfortable seat and supportive back. Designed to sit naturally beside a sofa, in a bedroom corner or beside a reading lamp. Durable upholstery and a stable frame make it suitable for regular home use. Dimensions: 78 × 78 × 82 cm.', 32500.00, 6, 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=1000&q=85', 1, 6, 1);


CREATE TABLE `site_settings` (
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cms_pages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(190) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `meta_title` VARCHAR(190) DEFAULT NULL,
  `meta_description` VARCHAR(320) DEFAULT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `show_in_header` TINYINT(1) NOT NULL DEFAULT 0,
  `show_in_footer` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), UNIQUE KEY `uq_cms_pages_slug` (`slug`), KEY `idx_cms_pages_published` (`is_published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `banners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(180) NOT NULL,
  `subtitle` VARCHAR(500) DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `button_text` VARCHAR(80) DEFAULT NULL,
  `button_url` VARCHAR(500) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `starts_at` DATETIME DEFAULT NULL,
  `ends_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), KEY `idx_banners_active_order` (`is_active`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `newsletter_subscribers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(191) NOT NULL,
  `status` ENUM('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  `subscribed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`), UNIQUE KEY `uq_newsletter_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cms_pages (title,slug,content,is_published,show_in_header,show_in_footer,sort_order) VALUES
('About Us','about-us','<h2>Furniture for the way you live</h2><p>At RawShop, we believe a well-made piece of furniture should feel right at home. Our collection brings together practical design, considered materials and enduring silhouettes for the rooms where everyday life happens.</p><h2>Our approach</h2><p>We focus on useful details: comfortable proportions, reliable construction, finishes that are easy to live with and designs that work across different homes. From a sofa that becomes the centre of family evenings to a dining table that hosts years of shared meals, we choose pieces with a purpose.</p><h2>Made for real homes</h2><p>We know that buying furniture is a considered decision. That is why we aim to provide clear product descriptions, dimensions, material information and straightforward support before and after your purchase.</p><h2>Our promise</h2><p>We are committed to honest product information, careful order handling and responsive customer service. Thank you for making space for us in your home.</p>',1,1,1,1),
('Privacy Policy','privacy-policy','<h2>Information we collect</h2><p>When you place an order or contact us, we may collect your name, email address, phone number, delivery address and order details. We use this information to process purchases, arrange delivery and respond to support requests.</p><h2>How we use information</h2><p>We use information to manage your account, confirm orders, provide customer service, improve our store and send newsletters when you choose to subscribe.</p><h2>Keeping information safe</h2><p>We take reasonable steps to protect information from unauthorised access. Payment information is not collected by this demo store; orders currently support cash on delivery.</p><h2>Your choices</h2><p>You may contact us to request updates to your account information or unsubscribe from marketing emails. We retain order records where needed for business and legal purposes.</p>',1,0,1,10),
('Terms & Conditions','terms-and-conditions','<h2>Using our store</h2><p>Please provide accurate contact and delivery information when placing an order. You must use this website lawfully and must not attempt to disrupt its operation or misuse another customer account.</p><h2>Product information</h2><p>We make reasonable efforts to describe products accurately, including dimensions, materials and finishes. Colours may appear slightly different depending on your display. Product availability and prices may change before an order is confirmed.</p><h2>Orders</h2><p>Submitting an order is a request to purchase. Our team may contact you to confirm product availability, delivery details and the order total. Cash on delivery is available in this demo store.</p><h2>Limitation</h2><p>To the extent permitted by applicable law, the store is provided for ordinary shopping use and we are not responsible for losses caused by inaccurate information supplied by a customer or events outside our reasonable control.</p>',1,0,1,11),
('Return Policy','return-policy','<h2>Before delivery</h2><p>Please review product dimensions, materials, colour notes and delivery access before placing an order. If you need help, contact our team before checkout.</p><h2>Damaged or incorrect items</h2><p>If an item arrives damaged, defective or different from what you ordered, contact us as soon as possible with your order number and clear photographs of the issue. We will review the details and explain the available resolution.</p><h2>Change of mind</h2><p>Furniture return eligibility can depend on product condition, packaging, customisation and applicable consumer laws. Please contact customer service before arranging a return. Do not send an item back without receiving instructions.</p><h2>Refunds and exchanges</h2><p>Once an approved return is inspected, we will confirm the next steps for an exchange or refund. Delivery and collection arrangements will be discussed with you directly.</p>',1,0,1,12);
