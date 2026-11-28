
# Visitor Moments – Smart Photo Slideshow

## 1. Project Overview

Visitor Moments is a PHP and MySQL-based web application that allows visitors to register, upload their photos, and display shared memories through a live slideshow on a computer or smart TV.

Returning visitors can use their unique visitor code to access their account and upload more photos.

## 2. Main Features

- New visitor registration
- Unique visitor code generation
- Returning visitor login
- Multiple photo uploads
- JPG, PNG and WEBP validation
- Maximum 10 photos per upload
- Maximum 5 MB per photo
- Automatic slideshow
- Automatic slideshow refresh
- Admin login
- Admin dashboard
- Visitor management
- Photo approval, rejection and deletion
- Consent-based photo display

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8+ | Backend |
| MySQL | Database |
| HTML5 | Website structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive design |
| JavaScript | Slideshow and interactions |
| AJAX / Fetch API | Photo refresh |
| XAMPP | Local development |
| Git and GitHub | Version control |

## 4. Requirements

- Windows 10 or later
- XAMPP
- PHP 8+
- MySQL or MariaDB
- Web browser
- VS Code (recommended)

## 5. Installation

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the project into:

   C:\xampp\htdocs\visitor-slideshow

4. Open phpMyAdmin:

   http://localhost/phpmyadmin

5. Create a database named:

   visitor_slideshow

6. Import the SQL file:

   database/visitor_slideshow.sql

7. Check the database configuration in:

   config/database.php

8. Create an administrator account using:

   http://localhost/visitor-slideshow/admin/create-admin.php

9. Delete create-admin.php after creating the account.

## 6. Run the Project

Open the website:

http://localhost/visitor-slideshow/

Admin login:

http://localhost/visitor-slideshow/admin/login.php

Live slideshow:

http://localhost/visitor-slideshow/slideshow.php

## 7. Project Structure

visitor-slideshow/
- admin/
- api/
- assets/
- config/
- database/
- includes/
- tests/
- uploads/
- visitor/
- index.php
- register.php
- slideshow.php
- logout.php
- README.md
- ASSUMPTIONS.md
- ARCHITECTURE.md
- AI_LOG.md
- .env.example
- .gitignore

## 8. Photo Upload Rules

- Maximum 10 files per upload.
- Maximum 5 MB per photo.
- Only JPG, PNG and WEBP images are accepted.
- Validated photos from visitors with active consent are approved automatically.
- Administrators can reject or delete photos.

## 9. Privacy and Security

- Passwords are stored using password hashing.
- Database queries use PDO prepared statements.
- Visitor photo sharing requires consent.
- Uploads are validated using actual MIME types.
- Uploaded filenames are randomly generated.
- Admin pages require an authenticated session.
- CSRF tokens protect photo uploads and admin photo actions.

## 10. Project Status

Developed as an academic project.

The application is intended for local demonstration. Additional security and deployment configuration is required before public production use.
