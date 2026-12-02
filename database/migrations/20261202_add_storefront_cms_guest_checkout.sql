-- BACK UP YOUR DATABASE BEFORE RUNNING THIS MIGRATION.
-- Run once against an existing installation of raw_php_ecommerce.
ALTER TABLE orders DROP FOREIGN KEY fk_orders_user;
ALTER TABLE orders MODIFY user_id INT UNSIGNED NULL;
ALTER TABLE orders MODIFY customer_email VARCHAR(191) NULL;
ALTER TABLE orders ADD CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE;

CREATE TABLE IF NOT EXISTS site_settings (
 setting_key VARCHAR(100) NOT NULL PRIMARY KEY, setting_value TEXT NULL,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS cms_pages (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL,
 slug VARCHAR(190) NOT NULL UNIQUE, content LONGTEXT NOT NULL, meta_title VARCHAR(190) NULL,
 meta_description VARCHAR(320) NULL, is_published TINYINT(1) NOT NULL DEFAULT 1,
 show_in_header TINYINT(1) NOT NULL DEFAULT 0, show_in_footer TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 KEY idx_cms_pages_published(is_published)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS banners (
 id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL,
 subtitle VARCHAR(500) NULL, image VARCHAR(255) NULL, button_text VARCHAR(80) NULL,
 button_url VARCHAR(500) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0, starts_at DATETIME NULL, ends_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, KEY idx_banners_active_order(is_active,sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, email VARCHAR(191) NOT NULL UNIQUE,
 status ENUM('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
 subscribed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO cms_pages(title,slug,content,is_published,show_in_header,show_in_footer,sort_order) VALUES
('About Us','about-us','<h2>Who We Are</h2><p>Welcome to our store. We are committed to quality products and dependable customer service.</p>',1,1,1,1),
('Privacy Policy','privacy-policy','<h2>Your Privacy</h2><p>We use information you provide to process orders and provide support. We do not sell personal information.</p>',1,0,1,10),
('Terms & Conditions','terms-and-conditions','<h2>Terms of Use</h2><p>Please provide accurate order information and use this website lawfully.</p>',1,0,1,11),
('Return Policy','return-policy','<h2>Returns</h2><p>Contact support with your order number if an item arrives damaged, defective or incorrect.</p>',1,0,1,12);
