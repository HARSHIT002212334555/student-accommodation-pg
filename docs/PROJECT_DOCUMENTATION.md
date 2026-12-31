# Project Documentation: Student Accommodation Website (PG Life)

## 1. Project Overview
**PG Life** is a responsive full-stack web application designed to help college students and interns discover, compare, and shortlist Paying Guest (PG) accommodations across major Indian student hubs (Delhi, Mumbai, Bengaluru, Pune, and Hyderabad). The platform solves the common student pain point of fragmented property information by combining verified listings, structured amenity breakdowns, transparent monthly rent filtering, and instant shortlisting without page reloads.

## 2. Objectives & Architecture
The application follows a clean three-tier client-server architecture:
1. **Presentation Layer (HTML5, CSS3, Bootstrap 5, JavaScript, React 18)**:
   - Responsive mobile-first grid and modern card UI (`assets/css/style.css`).
   - React 18 components (`PropertyListingApp.js` and `ShortlistManager.js`) drive dynamic property filtering, skeleton loading states, and shortlist management.
2. **Application Layer (PHP 8 + PDO)**:
   - Server-rendered pages (`index.php`, `property_list.php`, `property_detail.php`, `dashboard.php`) paired with REST-style JSON AJAX endpoints (`api/properties.php`, `api/toggle_interest.php`, `api/shortlist.php`, `api/login.php`, `api/signup.php`).
   - Uses PHP `PDO` prepared statements to prevent SQL injection and `password_hash()` / `password_verify()` (bcrypt) for secure student authentication.
3. **Data Layer (MySQL)**:
   - Normalized relational schema (`database/pglife.sql`) adhering to Third Normal Form (3NF).

## 3. Database Design
The schema consists of the following normalized tables with `ON DELETE CASCADE` foreign keys and search indexes:
- `users (id, name, email, password, phone, college_name, gender, created_at)` — stores registered student accounts with unique email constraint.
- `properties (id, name, city, address, description, price, gender, rating, rating_clean, rating_food, rating_safety, image, sharing_types, is_verified, created_at)` — stores PG property listings indexed by `city`, `price`, and `gender`.
- `amenities (id, name, type, icon)` — catalog of amenities categorized by Building, Common Area, Bedroom, and Washroom.
- `property_amenities (property_id, amenity_id)` — many-to-many junction table linking properties to amenities.
- `interested_users (user_id, property_id, created_at)` — many-to-many junction table tracking shortlisted properties per student.
- `property_images (id, property_id, image_path, caption)` — one-to-many table storing multiple gallery photos per PG property.

## 4. Key Implemented Flows & Approach
- **AJAX Filtering Without Page Reload**: When a student adjusts City, Budget, Gender, Search Keyword, or Sort Order in the React `<FilterBar />`, the component sends an asynchronous `fetch()` request to `api/properties.php` while rendering animated skeleton loaders, then updates the DOM and browser URL query parameters (`history.replaceState`) seamlessly.
- **Dynamic Shortlist Toggle**: Clicking the heart ("Mark as Interested") button on any listing card or detail page calls `api/toggle_interest.php`. If unauthenticated, the Login modal opens automatically; if authenticated, the backend toggles the row in `interested_users` and returns the updated count and state, triggering an instant toast notification and navbar badge update.
- **React Integration**: Both the interactive Property Explorer (`property_list.php`) and the Student Shortlist Manager (`dashboard.php`) are implemented as modular React 18 components using hooks (`useState`, `useEffect`, `useCallback`).
- **UI/UX Enhancements**: Incorporated verified property badges, multi-category rating progress bars (Cleanliness, Food, Safety), interactive image thumbnail galleries, and a one-click demo student login autofill for rapid evaluation.

## 5. Testing & Deployment Approach
- Tested responsive layouts across desktop and mobile viewports, verified all SQL queries and prepared statements, and validated AJAX endpoints (`api/properties.php`, `api/toggle_interest.php`, `api/login.php`, `api/signup.php`, `api/shortlist.php`).
- Packaged with `database/pglife.sql`, `.htaccess`, `Dockerfile`, and `docker-compose.yml` so the application can be deployed effortlessly on shared PHP/MySQL hosts (InfinityFree, cPanel) or containerized cloud platforms (Render, Railway).
