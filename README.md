# RawShop — Furniture Store (Raw PHP, PDO & MySQL)

A small, straightforward furniture e-commerce demo built with raw PHP, PDO, MySQL and Bootstrap. The storefront uses a warm, restrained furniture-store layout rather than a generic dashboard/card template.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.1+
- MySQL 8 / MariaDB 10.4+

## Fresh installation
1. Extract this folder into `C:\xampp\htdocs\ecom` (or another folder under `htdocs`).
2. Start Apache and MySQL from XAMPP.
3. Open phpMyAdmin and import `database.sql`.
4. Check `config/database.php` and set your local MySQL username/password.
5. Open `http://localhost/ecom/`.

> **Important:** `database.sql` is a fresh-install script. It drops and recreates the demo tables in `raw_php_ecommerce`. Do not import it over a database containing real customer or order data.

## Upgrade an existing RawShop installation
1. Back up your database first.
2. Select your existing RawShop database in phpMyAdmin.
3. Import `database/migrations/20261203_add_categories_furniture_catalog.sql` once.
4. Existing products remain available but will initially be uncategorized. Edit each product and assign its main category and optional subcategory.

The migration is intended to run once; do not run it repeatedly because it adds columns and constraints.

## Demo accounts
- Admin: `zhhadi50@gmail.com` / `password`
- Customer: `rohim@gmail.com` / `password`

Change demo passwords before exposing the project to a public network.

## Category management
- Open **Admin → Categories**.
- Create a main category by leaving Parent Category set to `None`.
- Create a subcategory by selecting a main category as its parent.
- Edit or delete either type from the same page.
- Product create/edit forms require a main category and allow an optional subcategory. The subcategory dropdown filters itself based on the selected main category.
- Deleting a category does not delete products. Linked category values are cleared; child categories are retained and promoted to main categories when their parent is deleted.

## Furniture demo catalog
The fresh SQL includes furniture categories and sample products: sofas, coffee tables, TV units, beds, wardrobes, dining tables, chairs, desks and lighting. Product descriptions include dimensions, material/use notes and care information where relevant. Demo product photography is loaded from Unsplash; an internet connection is needed to display those remote photos. Admin-uploaded product images are stored locally in `uploads/products/`.

## Features
- Customer registration/login, cart and cash-on-delivery checkout
- Admin product create/read/update/delete and order management
- Main categories and one-level subcategories
- Category and subcategory storefront filtering
- BDT currency (৳)
- Inline validation and AJAX form submission on supported forms
- Product image upload validation, CSRF protection and PDO prepared statements
- Editable About, Privacy, Terms and Return Policy CMS pages
- Dynamic site settings, banners and footer details

## Notes
This is a learning/demo e-commerce application. Before production use, add HTTPS, strong unique passwords, mail delivery, payment gateway integration, backups, audit logging, rate limiting, image optimization, and a full security review. Review delivery fees, tax rules, stock reservation and return terms for your business.


## Page-specific CSS

Global reusable styles live in `assets/css/app.css`. Storefront page-only styles live in `assets/css/pages/`. The homepage uses `home.css` and the product detail page uses `product.css`. Other pages can add their own stylesheet using the PHP route name, for example `customer-cart.css`, `admin-banners.css`, or `auth-login.css`; the layout automatically loads a matching file when it exists. Keep shared components in `app.css` and page-only design rules in the matching page stylesheet.

## Homepage banners

Manage banners from Admin Panel → Homepage Banners. Active banners within their optional display dates appear in the homepage hero automatically, ordered by Sort Order. Multiple active banners rotate in a carousel. Banner title, subtitle, image and button text/link come from the database. If no active banner is available, the banner area is not rendered. Use a wide landscape image (around 1800 × 700 pixels) for best results.
