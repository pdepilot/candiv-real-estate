# CANDIV Real Estate PHP Backend

## Requirements
- PHP 8.1+ with PDO MySQL and fileinfo
- MySQL 8+ / MariaDB
- Apache/Nginx web server

## Installation
1. Create/import the database by running `database.sql` in phpMyAdmin or MySQL.
2. Edit `config/database.php` with your database host, name, username and password.
3. Ensure `uploads/properties/images` and `uploads/properties/videos` are writable by PHP.
4. Visit `/admin/setup-admin.php` once and create the first admin account.
5. Delete or rename `admin/setup-admin.php` after setup.
6. Sign in through `/admin/admin-login.php`.

## What is connected
- `contact.html` -> `api/contact-submit.php` -> `contacts` table.
- `book-inspection.html` -> `api/inspection-submit.php` -> `inspections` table.
- Admin can view and update contact/inspection status.
- Admin can upload properties with multiple images and one video using `admin/upload-property.php`.
- Uploads use MIME checks, random filenames, size limits, SQL transactions and PDO prepared statements.
- `properties.html` loads new active database properties through `api/properties.php`.
- Database property details open at `property-details.php?id=...`.

## Security notes
- PDO native prepared statements are used for user-supplied database values.
- Admin authentication uses `password_hash()` and `password_verify()`.
- Admin mutations use CSRF tokens.
- Uploaded scripts are blocked by `uploads/.htaccess`; production web-server rules should also disable script execution in uploads.
- Change PHP upload limits (`upload_max_filesize`, `post_max_size`) if you want videos near the 100MB application limit.
- Use HTTPS in production.
- Move database credentials to environment variables or a non-public config file for production hosting.


## New in v2
- `admin/admin-register.php`: first admin can self-register; later admins can only be created by a signed-in admin.
- The Admin Dashboard now has a **Register Admin** button.
- `index.html` and `properties.html` fetch all active database properties from `api/properties.php`.
- Every dynamic property links to `property-details.php?id=...`.
- `property-details.php` loads the selected property, gallery, video and related properties with PDO prepared statements.


## Property upload and automatic website display

The admin property workflow is fully connected.

1. Sign in as admin.
2. Open `admin/upload-property.php`.
3. Enter the title, property type, price, location, bedrooms/bathrooms or land size in plots.
4. Upload one or more JPG/PNG/WEBP images and optionally an MP4/WEBM video.
5. Set **Status = Active**.
6. Click **Publish Property**.

After a successful upload:

- the property record is stored in MySQL using a PDO prepared statement;
- the upload folders are automatically created if they do not exist;
- the first uploaded image is used as the cover image;
- all active properties are returned by `api/properties.php`;
- `index.html` loads all active database properties into the homepage property section;
- `properties.html` loads all active database properties into the Properties page;
- every generated **View Details** link points to `property-details.php?id=<property id>`;
- the detail page loads the exact selected property, its gallery, video and related properties.

The Admin Dashboard also includes **Property System Check**, which shows how many database properties are active and whether the upload folders are ready.

IMPORTANT: The project must be run through a PHP-enabled web server such as XAMPP, WAMP, Laragon, MAMP, Apache/Nginx, or normal PHP hosting. Opening `index.html` directly with `file://` cannot connect to PHP/MySQL.
