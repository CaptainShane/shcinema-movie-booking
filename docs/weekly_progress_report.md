# SHCinema (Movie Booking System) — Individual Weekly Progress Report

---

## 1. Summary/List of Completed Tasks and Current Status

As an **individual full-stack developer** on the **SHCinema Movie Booking System** project, I structured the week's deliverables into modular milestones and completed all required tasks:

| Task / Milestone | Implementation Details | Status |
| :--- | :--- | :---: |
| **1. Individual Task Planning & Module Breakdown** | Organized all project responsibilities across 4 core engineering tracks: (1) Relational Database & Migrations, (2) Authentication & Jetstream RBAC Customization, (3) Administrator Control Panel & Audit Logging, and (4) Module CRUD Forms & Display Views. | **Completed (100%)** |
| **2. Database Tables, Migrations & Seeding in Laravel** | Created and configured 8 relational migrations (`users`, `movies`, `theaters`, `seats`, `showtimes`, `bookings`, `booking_seats`, `logs`) in `backend/laravel-api/database/migrations` along with Eloquent models and `DatabaseSeeder.php`. | **Completed (100%)** |
| **3. Login & Registration Forms, Views & Controllers** | Built [`AuthController.php`](../backend/laravel-api/app/Http/Controllers/AuthController.php) and Blade views ([`auth/login.blade.php`](../backend/laravel-api/resources/views/auth/login.blade.php), [`auth/register.blade.php`](../backend/laravel-api/resources/views/auth/register.blade.php)) with email/password validation, role selection, session management, quick-fill demo credentials, and automatic login/registration audit logging. | **Completed (100%)** |
| **4. Enhanced & Customized Laravel Jetstream Layout & Profile** | Customized the application shell ([`layouts/app.blade.php`](../backend/laravel-api/resources/views/layouts/app.blade.php), [`navigation-menu.blade.php`](../backend/laravel-api/resources/views/navigation-menu.blade.php)) and Jetstream user profile management ([`ProfileController.php`](../backend/laravel-api/app/Http/Controllers/ProfileController.php), [`profile/show.blade.php`](../backend/laravel-api/resources/views/profile/show.blade.php)) to support 3-tier Role-Based Access Control (`admin`, `employee`, `customer`), profile editing, and Bcrypt password updates. | **Completed (100%)** |
| **5. Administrator-Side Functionalities & Forms** | Developed [`AdminController.php`](../backend/laravel-api/app/Http/Controllers/AdminController.php) and administrator views ([`admin/dashboard.blade.php`](../backend/laravel-api/resources/views/admin/dashboard.blade.php), [`admin/users.blade.php`](../backend/laravel-api/resources/views/admin/users.blade.php), [`admin/logs.blade.php`](../backend/laravel-api/resources/views/admin/logs.blade.php)) featuring KPI metric cards, quick movie creation, reservation Approve/Reject controls, user account & role management, and a full system audit log table. | **Completed (100%)** |
| **6. Configuring Module Forms & Corresponding Display Views** | Built [`MovieController.php`](../backend/laravel-api/app/Http/Controllers/MovieController.php) and [`ModuleController.php`](../backend/laravel-api/app/Http/Controllers/ModuleController.php) with side-by-side creation/editing forms and live database table views for Movies ([`movies/index.blade.php`](../backend/laravel-api/resources/views/movies/index.blade.php), [`movies/show.blade.php`](../backend/laravel-api/resources/views/movies/show.blade.php)), Theaters ([`modules/theaters.blade.php`](../backend/laravel-api/resources/views/modules/theaters.blade.php)), Showtimes ([`modules/showtimes.blade.php`](../backend/laravel-api/resources/views/modules/showtimes.blade.php)), Bookings ([`modules/bookings.blade.php`](../backend/laravel-api/resources/views/modules/bookings.blade.php)), and the full relational schema viewer ([`tables.blade.php`](../backend/laravel-api/resources/views/tables.blade.php)). | **Completed (100%)** |

---

## 2. Remaining or Added Future Tasks and Plans for Completion

1. **Interactive Seat Map Selection in Customer Portal:**
   * *Plan:* Connect the visual theater seat grid to live seat status (`available`, `reserved`, `booked`) per showtime so customers can click individual seats when submitting a booking form.
2. **Real-Time WebSocket Broadcasts for Reservation Approvals:**
   * *Plan:* Connect the Laravel booking status updates (`Approve` / `Reject`) with the Socket.io event server (`backend/node-api`) so seat availability updates instantaneously across open browser sessions.
3. **Search, Filtering & Pagination Enhancements:**
   * *Plan:* Add query-string filtering by movie genre, screening date, and booking status (`pending`, `approved`, `rejected`), plus printable/downloadable ticket receipts.

---

## 3. Screenshots of Outputs and Code (Routes to Open & Capture)

Start the Laravel server inside `backend/laravel-api`:

```bash
cd backend/laravel-api
php artisan migrate:fresh --seed
php artisan serve
```

Then capture the following **Outputs** in your browser and **Code** files in your editor:

### A. Output Screenshots to Capture
1. **Login Form (`/login`) & Registration Form (`/register`):**
   * URL: `http://127.0.0.1:8000/login` and `http://127.0.0.1:8000/register`
   * Shows the finalized authentication input fields, role selector, and demo quick-fill buttons.
2. **Customized Laravel Jetstream Profile (`/user/profile`):**
   * URL: `http://127.0.0.1:8000/user/profile`
   * Shows the customized Jetstream navigation bar, role badge, Profile Information form, and Update Password form.
3. **Administrator Dashboard (`/dashboard`), Users (`/admin/users`) & Audit Logs (`/admin/logs`):**
   * URL: `http://127.0.0.1:8000/dashboard`, `http://127.0.0.1:8000/admin/users`, and `http://127.0.0.1:8000/admin/logs`
   * Shows KPI summary cards, quick movie form, reservation Approve/Reject workflow, user role management, and system audit trail.
4. **Module Forms & Display Views (`/movies`, `/theaters`, `/showtimes`, `/bookings`, `/tables`):**
   * URL: `http://127.0.0.1:8000/movies`, `http://127.0.0.1:8000/theaters`, `http://127.0.0.1:8000/showtimes`, `http://127.0.0.1:8000/bookings`, and `http://127.0.0.1:8000/tables`
   * Shows each module's input form alongside its live database display table.

### B. Code Screenshots to Capture
1. **Database Migrations:** `backend/laravel-api/database/migrations/2026_10_14_000001_create_movies_table.php` and `2026_10_14_000005_create_bookings_table.php`
2. **Authentication & Jetstream Controllers:** `backend/laravel-api/app/Http/Controllers/AuthController.php` and `ProfileController.php`
3. **Administrator & Module Controllers:** `backend/laravel-api/app/Http/Controllers/AdminController.php`, `MovieController.php`, and `ModuleController.php`
4. **Web Routes & Blade Views:** `backend/laravel-api/routes/web.php` and `backend/laravel-api/resources/views/movies/index.blade.php`

---

## 4. Group Members with Their Finished Tasks (Individual Project)

| Developer Name | Role / Designation | Finished Tasks & Modules Delivered |
| :--- | :--- | :--- |
| **Shane (Individual Project)** | **Project Lead & Full-Stack Laravel Developer** | • **Task Planning & Architecture:** Designed the 8-table ERD and 3-tier RBAC specification (`admin`, `employee`, `customer`).<br>• **Database & Migrations:** Created and seeded all 8 Laravel migrations (`users`, `movies`, `theaters`, `seats`, `showtimes`, `bookings`, `booking_seats`, `logs`) and Eloquent models.<br>• **Authentication & Jetstream Customization:** Built Login (`/login`), Registration (`/register`), and customized Jetstream Profile (`/user/profile`) forms, views, and controllers.<br>• **Administrator Functionalities:** Built the Admin Control Center (`/dashboard`), User & Role Management (`/admin/users`), Reservation Approval/Rejection actions, and System Audit Logs (`/admin/logs`).<br>• **Module Forms & Display Views:** Configured forms and Blade table views for Movies (`/movies`), Theaters (`/theaters`), Showtimes (`/showtimes`), Bookings (`/bookings`), and Database Schema (`/tables`). |
