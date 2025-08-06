###### backend

# Getting Stated
[getting-started]
```sh
composer create-project laravel/laravel backend
cd backend

composer require laravel/sanctum
composer require symfony/mailer
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

php artisan make:middleware CheckRoleAndStatus
php artisan make:middleware TokenExpirationMiddleware
php artisan make:controller UserAuthController

php artisan make:controller AdminController
php artisan make:controller StaffController
php artisan make:controller CustomerController

php artisan make:controller Api/UserController
php artisan make:controller Api/ProductController
php artisan make:controller Api/PersonController
php artisan make:controller Api/GalleryController
php artisan make:controller Api/QueueController

php artisan make:controller Api/CheckDataController
php artisan make:controller Api/SearchDataController
php artisan make:controller Api/CreateDataController
php artisan make:controller Api/ReadDataController
php artisan make:controller Api/UpdateDataController
php artisan make:controller Api/DeleteDataController

php artisan make:controller Api/UploadController
php artisan make:controller Api/DownloadController

php artisan make:controller Api/AddressThailandController
php artisan make:controller Api/MailController

php artisan make:controller Webhook/WebhookProductController

php artisan make:mail TestMail
mkdir resources/views/emails

# meta
php artisan make:controller Api/MetaController
# analytics
composer require google/analytics-data
php artisan make:controller Api/AnalyticsController
```

# database
[migration]
```sh
php artisan migrate
```

# review
[storage-permission]
```php
// Ensure the directory exists and is writable
$path = storage_path('app/' . $directory);
if (!File::exists($path)) {
    File::makeDirectory($path, 0777, true, true);
} elseif (!File::isWritable($path)) {
    File::chmod($path, 0777);
}
```

<!-- ############################## DEV.START ############################## -->
# run
```sh
composer install
php artisan key:generate
php artisan storage:link
php artisan config:cache
# php artisan config:clear
# php artisan cache:clear
# php artisan route:clear
# php artisan view:clear

# .env updated
composer dump-autoload

php artisan serve
```
<!-- ############################## DEV.END ############################## -->

<!-- ############################## PRD.START ############################## -->
# Step to deploy (plesk)
[link]
```txt
https://kb.hostatom.com/content/9259/

```
[step]
```txt
compress project to onepage.zip
upload to plesk
extract onepage.zip
create .htaccess
create .env
```

[.htaccess]
```
RewriteEngine on
RewriteCond %{REQUEST_URI} !^public
RewriteRule ^(.*)$ public/$1 [L]
```

[.env]
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<Database name>
DB_USERNAME=<Database user>
DB_PASSWORD=<Database password>

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=<gmail>@gmail.com
MAIL_PASSWORD=<google-app-password>
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="<gmail>@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

# Plesk Start
```
goto Websites & Domains
set PHP version 8.1.19
install PHP Composer
goto Scheduled Tasks
Add Task
select Run a PHP script
Script Path : html-onepage/artisan
with arguments : key:generate, config:cache, storage:link
Use PHP version 8.1.19
hit Run Now
```

# In case of image storage gallery not show
```
remove public\storage
php artisan storage:link
```
<!-- OR (SSH) -->

# Plesk Deployment via SSH - First Run Artisan Commands

## Connect to server via SSH

```bash
ssh your-user@your-server-ip
```

## Navigate to Laravel project directory

```bash
cd /path/to/your/laravel/project
# Example:
cd /newdata/vhosts/protoys.online/html-gallery-backend
```

## Run composer install (if needed)

```bash
composer install
```

## Copy .env file if not exists

```bash
cp .env.example .env
```

## Generate application key

```bash
/opt/plesk/php/8.1/bin/php artisan key:generate
```

## Run database migrations

```bash
/opt/plesk/php/8.1/bin/php artisan migrate --force
```

## Clear and cache config

```bash
/opt/plesk/php/8.1/bin/php artisan config:clear
/opt/plesk/php/8.1/bin/php artisan config:cache
```

## Create symbolic link for storage

```bash
rm -rf public/storage
/opt/plesk/php/8.1/bin/php artisan storage:link
```

## Optional: Clear cache, route, and view cache

```bash
/opt/plesk/php/8.1/bin/php artisan cache:clear
/opt/plesk/php/8.1/bin/php artisan route:clear
/opt/plesk/php/8.1/bin/php artisan view:clear
```

**Note:** Replace `/opt/plesk/php/8.1/bin/php` with your actual PHP CLI path if different.

<!-- ############################## PRD.END ############################## -->

<!-- ############################## DATABASE.START ############################## -->
# note
[thai-address]
```sh
https://medium.com/ckartisan/%E0%B8%A3%E0%B8%B0%E0%B8%9A%E0%B8%9A%E0%B8%81%E0%B8%A3%E0%B8%AD%E0%B8%81%E0%B8%88%E0%B8%B1%E0%B8%87%E0%B8%AB%E0%B8%A7%E0%B8%B1%E0%B8%94-%E0%B8%AD%E0%B8%B3%E0%B9%80%E0%B8%A0%E0%B8%AD-%E0%B8%95%E0%B8%B3%E0%B8%9A%E0%B8%A5-%E0%B8%A3%E0%B8%AB%E0%B8%B1%E0%B8%AA%E0%B9%84%E0%B8%9B%E0%B8%A3%E0%B8%A9%E0%B8%93%E0%B8%B5%E0%B8%A2%E0%B9%8C-%E0%B8%94%E0%B9%89%E0%B8%A7%E0%B8%A2-laravel-using-fetch-no-jquery-bb2643a8fe7a
```
# sql
[users]
```sql
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT '0',  -- 0:admin, 1:staff, 2:customer
  `status` VARCHAR(255) NOT NULL DEFAULT 'active',  -- active, inactive
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

# utils
```sh
# data : address-thai
# ref\backup\utils\address-thailand\tambons.sql
```
[tambons]
```sql
CREATE TABLE `tambons` (
  `id` int(11) NOT NULL,
  `tambon` varchar(100) NOT NULL,
  `amphoe` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `zipcode` varchar(100) NOT NULL,
  `tambon_code` varchar(100) NOT NULL,
  `amphoe_code` varchar(100) NOT NULL,
  `province_code` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

[products]
```sql
CREATE TABLE IF NOT EXISTS `products` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary key',
  `name` VARCHAR(255) NOT NULL COMMENT 'Name of the product',
  `description` TEXT NULL COMMENT 'Detailed description of the product',
  `price` DECIMAL(10, 2) NOT NULL COMMENT 'Price per unit (e.g., in USD or THB)',
  `quantity` INT(11) NOT NULL DEFAULT 0 COMMENT 'Available stock quantity',
  `created_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Timestamp when the product was created',
  `updated_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Timestamp when the product was last updated',
  `status` VARCHAR(255) NOT NULL DEFAULT 'active' COMMENT 'Product status: active or inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

[persons]
```sql
CREATE TABLE IF NOT EXISTS `persons` (
    `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary key',
    `prefix` VARCHAR(255) NULL COMMENT 'Name prefix (e.g., Mr., Ms.)',
    `name` VARCHAR(255) NULL COMMENT 'Full name of the person',
    `phone` VARCHAR(255) NULL COMMENT 'Phone number',
    `email` VARCHAR(255) NULL COMMENT 'Email address',
    `address` VARCHAR(255) NULL COMMENT 'Address of the person',
    `affiliation` VARCHAR(255) NULL COMMENT 'Organization, company, school, etc.',
    `person_type` VARCHAR(255) NULL COMMENT 'Type of person: customer, employee, guest',
    `person_code` VARCHAR(255) NULL COMMENT 'ID or code based on person_type (e.g., CUST001, EMP045)',
    `participated_status` VARCHAR(255) NOT NULL DEFAULT '0' COMMENT '0 = Not Participated, 1 = Participated',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when the record was created',
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp when the record was last updated',
    `status` VARCHAR(255) NOT NULL DEFAULT 'active' COMMENT 'Record status: active or inactive',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

[gallery]
```sql
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary key',
  `qrcode` VARCHAR(255) NOT NULL COMMENT 'Associated QR code linked to a person or session',
  `file_name` VARCHAR(255) NOT NULL COMMENT 'Stored file name including extension',
  `event_type` VARCHAR(255) NOT NULL COMMENT 'Type of event: temporary or permanent',
  `event_code` VARCHAR(255) NOT NULL COMMENT 'Unique event identifier (e.g., EVT001)',
  `station_code` VARCHAR(255) NOT NULL COMMENT 'Identifier for the capture station (e.g., booth, camera)',
  `camera_mode` VARCHAR(255) NOT NULL COMMENT 'Type or mode of camera used (e.g., photo, 360, bullet-time)',
  `file_size` DECIMAL(11, 4) NOT NULL COMMENT 'File size in kilobytes',
  `username` VARCHAR(255) NOT NULL COMMENT 'Uploader or system user who created the file entry',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when the file was uploaded',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp when the record was last updated',
  `status` VARCHAR(255) NOT NULL COMMENT 'File status: current = downloadable, expired = archived or deleted',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

[queues]
```sql
CREATE TABLE IF NOT EXISTS `queues` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Primary key',
  `qrcode` VARCHAR(255) NOT NULL COMMENT 'Associated QR code linked to the person or session',
  `event_code` VARCHAR(255) NOT NULL COMMENT 'Unique event identifier (e.g., EVT001)',
  `queue_status` VARCHAR(255) NOT NULL COMMENT 'Queue processing status: pending | success | error',
  `PARAM_1` VARCHAR(255) NULL COMMENT 'Optional parameter 1',
  `PARAM_2` VARCHAR(255) NULL COMMENT 'Optional parameter 2',
  `PARAM_3` VARCHAR(255) NULL COMMENT 'Optional parameter 3',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when the queue was created',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp when the record was last updated',
  `status` VARCHAR(255) NOT NULL COMMENT 'Queue entry status: current = active, expired = archived',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

[insert.products]
```sql
INSERT INTO products (name, description, price, quantity, status, created_at, updated_at) VALUES
('Laptop Lenovo ThinkPad', 'A high-performance business laptop.', 29999.99, 10, 'active', NOW(), NOW()),
('Apple iPhone 14 Pro', 'Latest Apple smartphone with advanced features.', 41999.00, 15, 'active', NOW(), NOW()),
('Samsung Galaxy S23 Ultra', 'Flagship Samsung smartphone with S Pen.', 37999.00, 20, 'active', NOW(), NOW()),
('Sony WH-1000XM5', 'Noise-canceling wireless headphones.', 12999.50, 30, 'active', NOW(), NOW()),
('ASUS ROG Strix Gaming Laptop', 'Powerful gaming laptop with RTX 4070.', 56999.00, 5, 'active', NOW(), NOW()),
('Dell XPS 15', 'Premium laptop for creators and professionals.', 45999.00, 8, 'active', NOW(), NOW()),
('GoPro Hero 11', 'Action camera for adventure lovers.', 15999.00, 12, 'active', NOW(), NOW()),
('Canon EOS R6 Camera', 'Mirrorless camera suitable for professional photography.', 75999.00, 7, 'active', NOW(), NOW()),
('Logitech MX Master 3', 'Advanced wireless mouse.', 2999.00, 25, 'active', NOW(), NOW()),
('Apple Watch Series 9', 'Latest Apple smartwatch with health tracking.', 15900.00, 14, 'active', NOW(), NOW()),
('Bose QuietComfort Earbuds II', 'Noise-canceling earbuds.', 11900.00, 20, 'active', NOW(), NOW()),
('Google Pixel 8 Pro', 'Google’s advanced smartphone.', 35999.00, 18, 'active', NOW(), NOW()),
('HP Spectre x360', 'Convertible laptop with touch screen.', 48999.00, 6, 'active', NOW(), NOW()),
('Microsoft Surface Pro 9', 'Versatile 2-in-1 tablet.', 33900.00, 9, 'active', NOW(), NOW()),
('Amazon Kindle Paperwhite', 'E-reader with adjustable warm light.', 4900.00, 30, 'active', NOW(), NOW()),
('Logitech MX Master 3S Mouse', 'Ergonomic wireless mouse.', 3690.00, 35, 'active', NOW(), NOW()),
('Canon EOS R7 Mirrorless Camera', 'High-quality camera for photography enthusiasts.', 49999.00, 4, 'active', NOW(), NOW()),
('Nintendo Switch OLED', 'Portable gaming console with vivid OLED display.', 12490.00, 16, 'active', NOW(), NOW()),
('Sony PlayStation 5', 'Next-gen gaming console with ultra-high-speed SSD.', 17990.00, 7, 'active', NOW(), NOW()),
('Apple MacBook Pro M3', 'High-performance laptop with M3 chip.', 72900.00, 4, 'active', NOW(), NOW());
```

[insert.persons]
```sql
INSERT INTO persons (prefix, name, phone, status, created_at, updated_at) VALUES
('Mr.', 'John Smith', '2025550168', 'active', NOW(), NOW()),
('Ms.', 'Emily Johnson', '2025550168', 'active', NOW(), NOW()),
('Mr.', 'Michael Williams', '2025550182', 'active', NOW(), NOW()),
('Mrs.', 'Sarah Brown', '2025550178', 'active', NOW(), NOW()),
('Ms.', 'Jessica Davis', '2025550135', 'active', NOW(), NOW()),
('Mr.', 'Robert Miller', '2025550152', 'active', NOW(), NOW()),
('Mrs.', 'Linda Wilson', '2025550185', 'active', NOW(), NOW()),
('Mr.', 'David Moore', '2025550124', 'active', NOW(), NOW()),
('Ms.', 'Susan Taylor', '2025550141', 'active', NOW(), NOW()),
('Mr.', 'Christopher Anderson', '2025550119', 'active', NOW(), NOW()),
('Ms.', 'Mary Thomas', '2025550148', 'active', NOW(), NOW()),
('Mr.', 'Michael Jackson', '2025550167', 'active', NOW(), NOW()),
('Mrs.', 'Emily White', '2025550154', 'active', NOW(), NOW()),
('Mr.', 'Joshua Harris', '2025550123', 'active', NOW(), NOW()),
('Ms.', 'Amanda Martin', '2025550196', 'active', NOW(), NOW()),
('Mr.', 'William Lewis', '2025550190', 'active', NOW(), NOW()),
('Ms.', 'Olivia King', '2025550199', 'active', NOW(), NOW()),
('Mr.', 'Christopher Scott', '2025550188', 'active', NOW(), NOW()),
('Mrs.', 'Ashley Green', '2025550133', 'active', NOW(), NOW()),
('Mr.', 'Daniel Adams', '2025550145', 'active', NOW(), NOW());
```
<!-- ############################## DATABASE.END ############################## -->