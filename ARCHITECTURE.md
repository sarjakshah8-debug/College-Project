
# Architecture – Visitor Moments

## 1. Architecture Overview

The application follows a simple PHP-based three-layer structure.

### Presentation Layer
- HTML
- CSS
- Bootstrap
- JavaScript

Responsible for displaying pages and collecting user input.

### Application Layer
- PHP
- PDO
- Fetch API

Responsible for registration, authentication, uploads, photo validation, admin operations and slideshow data.

### Data Layer
- MySQL

Responsible for storing visitor records, photo metadata, consent records and admin accounts.

## 2. Technology Stack

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, Bootstrap 5 |
| Client-side logic | JavaScript |
| Backend | Core PHP 8+ |
| Database | MySQL |
| Database access | PDO |
| Local server | Apache through XAMPP |
| Version control | Git and GitHub |

## 3. Main Application Flow

1. Visitor opens the homepage.
2. Visitor registers or enters an existing visitor code.
3. PHP validates the visitor and creates a session.
4. Visitor uploads one or more photos.
5. PHP validates and saves each photo.
6. Photo metadata is stored in MySQL.
7. The slideshow requests approved photos from the PHP API.
8. JavaScript displays the photos and refreshes the list.
9. Administrator manages visitors and photos.

## 4. Database Tables

### visitors
- id (Primary Key)
- name
- visitor_code
- created_at

### photos
- id (Primary Key)
- visitor_id (Foreign Key)
- photo_name
- photo_path
- mime_type
- file_size
- status
- uploaded_at

### consents
- id (Primary Key)
- visitor_id (Foreign Key)
- consent_given
- consent_text_version
- consent_date
- revoked_at

### admins
- id (Primary Key)
- username
- password_hash
- created_at

## 5. Database Relationship Diagram

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    VISITORS ||--o| CONSENTS : gives
    VISITORS {
        int id PK
        string name
        string visitor_code UK
        timestamp created_at
    }
    PHOTOS {
        int id PK
        int visitor_id FK
        string photo_name
        string photo_path
        string mime_type
        int file_size
        string status
        timestamp uploaded_at
    }
    CONSENTS {
        int id PK
        int visitor_id FK
        boolean consent_given
        string consent_text_version
        timestamp consent_date
        timestamp revoked_at
    }
    ADMINS {
        int id PK
        string username UK
        string password_hash
        timestamp created_at
    }
```

## 6. Folder Responsibilities

- admin/: administrator pages
- api/: PHP endpoints used by JavaScript
- assets/: CSS, JavaScript and images
- config/: database connection
- database/: SQL schema
- includes/: reusable PHP functions and authentication
- tests/: manual test plan
- uploads/photos/: uploaded photo files
- visitor/: visitor dashboard and upload page

## 7. Slideshow Communication

The JavaScript file assets/js/slideshow.js sends a Fetch request to:

api/get-photos.php

The API queries MySQL for approved photos belonging to visitors with active consent.

It returns JSON data.

JavaScript uses the returned photo paths to update the slideshow.

The slideshow refreshes its photo list every 10 seconds and changes images every 5 seconds.
