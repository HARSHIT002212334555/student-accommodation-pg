# PG Life — Student Accommodation Website

> **Live Demo:** [https://pg-life-student-accommodation.onrender.com](https://pg-life-student-accommodation.onrender.com)  
> **Demo Student Login:** `aarav@student.edu` / `Student@123` *(Render free tier may take ~30–50s to wake up on first load after inactivity)*

A responsive, full-stack **Student Accommodation (PG) Finder** built with **HTML5, CSS3, Bootstrap 5, JavaScript (AJAX), React 18, PHP 8, and MySQL**.

## Screenshots

| Property Listing (React 18 + AJAX Filters) | AJAX Shortlist Interaction | Property Detail & Gallery |
| :---: | :---: | :---: |
| ![Property Listing](docs/screenshots/1_property_listing_page.png) | ![AJAX Interaction](docs/screenshots/3_ajax_interaction_shortlist.png) | ![Property Detail](docs/screenshots/2_property_detail_page.png) |

## Key Features
- **Responsive Home & City Discovery (`index.php`)**: Hero search by city, gender, and budget; city hub cards; and featured top-rated PGs.
- **React 18 + AJAX Property Listing (`property_list.php`)**: Real-time filtering by **City**, **Monthly Budget**, **Gender Type** (Boys / Girls / Co-Living), **Keyword**, and **Sort Order** via `api/properties.php` with skeleton loading indicators and zero page reload.
- **Property Details (`property_detail.php`)**: Interactive photo gallery, grouped amenities (`Building`, `Common Area`, `Bedroom`, `Washroom`), multi-criteria rating breakdown, live AJAX shortlisting, and visit scheduling modal.
- **Student Authentication & Shortlist Dashboard (`dashboard.php`)**: Password-hashed signup/login modals (`api/signup.php`, `api/login.php`), session management, and a React `<ShortlistManager />` component synced via `api/shortlist.php` & `api/toggle_interest.php`.
- **Normalized MySQL Database (`database/pglife.sql`)**: Implements `users`, `properties`, `amenities`, `property_amenities`, `interested_users`, and `property_images` with foreign keys and seed data.

## Tech Stack
- **Frontend**: HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript (ES6+ Fetch/AJAX), React 18
- **Backend**: PHP 8.x (PDO)
- **Database**: MySQL 8.0 / MariaDB (with automatic local SQLite demo fallback when external MySQL is not configured)

## Local Setup (XAMPP / MAMP / LAMP)
1. Copy this folder into your web root (e.g., `htdocs/pg-life`).
2. Start **Apache** and **MySQL** in XAMPP/MAMP.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/pglife.sql` (this creates the `pglife` database and seeds 10 PGs, 12 amenities, and 2 demo student accounts).
4. Update `config/database.php` (or set env vars `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) if your MySQL credentials differ from `root` with an empty password.
5. Visit `http://localhost/pg-life/`.

### Zero-Config Local Preview (PHP CLI)
```bash
php database/init_sqlite_demo.php
php -S 127.0.0.1:8080
```

## Quick Docker Setup
```bash
docker compose up --build
```
Then open `http://localhost:8080`.

## Deploying to Hosting (Render / InfinityFree / cPanel)
- **Render (Docker)**: Includes `Dockerfile` and `render.yaml` for one-click Web Service deployment directly from GitHub.
- **Shared PHP + MySQL Hosting (InfinityFree / cPanel)**: Upload files into `htdocs/`, import `database/pglife.sql` in phpMyAdmin, and update `config/database.php` with your host credentials.
