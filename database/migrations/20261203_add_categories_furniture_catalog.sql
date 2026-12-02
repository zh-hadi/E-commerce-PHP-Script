-- Run once on an existing RawShop database before using category features.
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parent_id INT UNSIGNED DEFAULT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_categories_parent_active (parent_id,is_active,sort_order),
  CONSTRAINT fk_categories_parent FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE products
  ADD COLUMN category_id INT UNSIGNED DEFAULT NULL AFTER image,
  ADD COLUMN subcategory_id INT UNSIGNED DEFAULT NULL AFTER category_id,
  ADD KEY idx_products_category (category_id,subcategory_id),
  ADD CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT fk_products_subcategory FOREIGN KEY (subcategory_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE;

INSERT INTO categories (parent_id,name,description,sort_order,is_active) VALUES
(NULL,'Living Room','Comfortable furniture for the heart of your home.',1,1),
(NULL,'Bedroom','Thoughtful pieces for restful, organised bedrooms.',2,1),
(NULL,'Dining Room','Tables and seating for everyday meals and gatherings.',3,1),
(NULL,'Office','Practical furniture for focused work.',4,1),
(NULL,'Home Decor','Finishing touches that make a room feel personal.',5,1);
SET @living=(SELECT id FROM categories WHERE name='Living Room' AND parent_id IS NULL LIMIT 1);
SET @bed=(SELECT id FROM categories WHERE name='Bedroom' AND parent_id IS NULL LIMIT 1);
SET @dining=(SELECT id FROM categories WHERE name='Dining Room' AND parent_id IS NULL LIMIT 1);
SET @office=(SELECT id FROM categories WHERE name='Office' AND parent_id IS NULL LIMIT 1);
SET @decor=(SELECT id FROM categories WHERE name='Home Decor' AND parent_id IS NULL LIMIT 1);
INSERT INTO categories(parent_id,name,description,sort_order,is_active) VALUES
(@living,'Sofas & Sectionals','Everyday seating.',1,1),(@living,'Coffee Tables','Useful surfaces for living spaces.',2,1),(@living,'TV Units','Media and storage furniture.',3,1),
(@bed,'Beds','Bed frames for restful bedrooms.',1,1),(@bed,'Wardrobes','Organised bedroom storage.',2,1),
(@dining,'Dining Tables','Tables for shared meals.',1,1),(@dining,'Dining Chairs','Comfortable dining chairs.',2,1),
(@office,'Desks','Work surfaces for home offices.',1,1),(@decor,'Lighting','Warm lighting for interiors.',1,1);
