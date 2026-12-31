# PG Life — Student Accommodation Website

A responsive, full-stack **Student Accommodation (PG) Finder** built with **HTML5, CSS3, Bootstrap 5, JavaScript (AJAX), React 18, PHP 8, and MySQL**.

## Key Features
- **Responsive Home & City Discovery (`index.php`)**: Hero search by city, gender, and budget; city hub cards; and featured top-rated PGs.
- **React 18 + AJAX Property Listing (`property_list.php`)**: Real-time filtering by **City**, **Monthly Budget**, **Gender Type** (Boys / Girls / Co-Living), **Keyword**, and **Sort Order** via `api/properties.php` with skeleton loading indicators and zero page reload.
- **Property Details (`property_detail.php`)**: Interactive photo gallery, grouped amenities (`Building`, `Common Area`, `Bedroom`, `Washroom`), multi-criteria rating breakdown, live AJAX shortlisting, and visit scheduling modal.
- **Student Authentication & Shortlist Dashboard (`dashboard.php`)**: Password-hashed signup/login modals (`api/signup.php`, `api/login.php`), session management, and a React `<ShortlistManager />` component synced via `api/shortlist.php` & `api/toggle_interest.php`.
- **Normalized MySQL Database (`database/pglife.sql`)**: Implements `users`, `properties`, `amenities`, `property_amenities`, `interested_users`, and `property_images` with foreign keys and seed data.

## Tech Stack
- **Frontend**: HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript (ES6+ Fetch/AJAX), React 18
- **Backend**: PHP 8.x (PDO)
- **Database**: MySQL 8.0 / MariaDB

## Local Setup (XAMPP / MAMP / LAMP)
1. Copy this folder into your web root (e.g., `htdocs/pg-life`).
2. Start **Apache** and **MySQL** in XAMPP/MAMP.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/pglife.sql` (this creates the `pglife` database and seeds 10 PGs, 12 amenities, and 2 demo student accounts).
4. Update `config/database.php` (or set env vars `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) if your MySQL credentials differ from `root` with an empty password.
5. Visit `http://localhost/pg-life/`.

### Demo Student Account
- **Email**: `aarav@student.edu`
- **Password**: `Student@123`

## Quick Docker Setup
```bash
docker compose up --build
```
Then open `http://localhost:8080`.

## Deploying to Free Web Hosting (InfinityFree / 000webhost / cPanel / Render)
### Option A: Shared PHP + MySQL Hosting (InfinityFree / cPanel)
1. Create a free account on **InfinityFree** (or any cPanel PHP+MySQL host) and create a MySQL database.
2. Open the host's **phpMyAdmin** and import `database/pglife.sql` (remove the `CREATE DATABASE` / `USE` lines if your host prefixes the DB name).
3. Upload all project files via File Manager or FTP into `htdocs/`.
4. Edit `config/database.php` with your host's MySQL Hostname, Database Name, Username, and Password.
5. Open your live domain URL and verify property listing, details, login, and AJAX shortlisting.

### Option B: Docker / Cloud Hosting (Render / Railway)
1. Push this repository to **GitHub**.
2. Connect the repository to **Railway** or **Render** (using the included `Dockerfile`) and provision a MySQL database (e.g., Railway MySQL or Aiven Free MySQL).
3. Import `database/pglife.sql` into the managed MySQL instance.
4. Set environment variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` on your web service.
