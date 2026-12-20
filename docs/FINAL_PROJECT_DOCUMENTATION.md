# SHCinema - Movie Booking System
## Final Project Documentation (ITELEC3 - Web Applications Development Using PHP)

**Student Name:** Shane Cruz (Individual Project)  
**Section:** [Insert Your Section]  
**Project Title:** SHCinema - Movie Booking System  
**Hosted Website Link:** https://shcinema-movie-booking.onrender.com

---

## 1. Information About the Website

### Introduction and Background
SHCinema is a full-stack web application built with the **Laravel PHP framework**, **Eloquent ORM**, **Blade Templates**, and a relational database. The platform streamlines cinema operations by connecting moviegoers, theater staff, and system administrators in a single responsive web portal.

Traditional box-office booking often leads to long queues, manual seat tracking errors, and slow reservation verification. SHCinema solves these issues by providing:
- A public **Now Showing** movie catalog with real-time keyword search and uploaded movie posters.
- A **Customer Reservations Portal** where registered users can select showtimes and seats, submit ticket reservations, and track live approval status (`pending`, `approved`, `rejected`).
- A **3-Tier Role-Based Access Control (RBAC)** system separating **Customer**, **Employee**, and **Administrator** privileges using custom Laravel middleware (`RoleMiddleware`).
- Complete **CRUD Operations** with server-side validation, **Image Upload** to Laravel public storage, **Multi-Table SQL JOINs**, **Soft Delete & Restore** archiving (`deleted_at`), **SweetAlert2** confirmation dialogs, and an **Admin-Only System Audit Trail**.

### Key Features Implemented
1. **User Registration, Authentication, Google OAuth & RBAC:** Secure Bcrypt password hashing, session authentication, **Continue with Google (Laravel Socialite OAuth 2.0)**, profile photo upload (`storage/app/public/avatars`), password updates, and strict middleware enforcement (`auth`, `role:admin,employee`, `role:admin`).
2. **Movies Module (CRUD, Search, Image Upload & Soft Delete):** 10 seeded movies (including 2025–2026 releases *Avengers: Doomsday*, *Avatar: Fire and Ash*, and *Superman*) with poster images, keyword search, create/edit/upload (`storage/app/public/movies`), soft-delete to Archived Records (`displayarchived.blade.php`), and restore back to Active Records (`displayactive.blade.php`) with SweetAlert2 popups.
3. **Joining Tables View:** Combines 6 relational tables (`bookings`, `users`, `showtimes`, `movies`, `theaters`, `seats`) into a unified searchable bookings report.
4. **Theaters, Showtimes & Bookings Approval Workflow:** Creating a theater automatically generates seat records matching its capacity; staff can schedule showtimes and approve or reject customer reservations with one click.
5. **Admin Control Center & Audit Logs:** KPI summary metrics, user creation & role assignment, database schema viewer, and automatic logging of logins, registrations, bookings, and CRUD changes.

---

## 2. Working Accounts (Per User Type)

| User Role | Name | Email / Username | Password | Permissions |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator** | Shane Cruz (Admin) | `admin@shcinema.com` | `password123` | Full system access: Dashboard, Movies (CRUD/Soft Delete/Restore), Joined Bookings, Theaters, Showtimes, Bookings Approval, Users Management, System Audit Logs, and Database Tables Viewer. |
| **Employee** | Theater Staff (Employee) | `employee@shcinema.com` | `password123` | Staff access: Dashboard, Movies, Theaters, Showtimes, and Bookings Approval/Rejection. Restricted from Users Management and Audit Logs (`403 Forbidden`). |
| **Customer** | John Moviegoer (Customer) | `customer@shcinema.com` | `password123` | Customer access: Browse/Search Now Showing catalog, submit ticket reservations, view own reservation status (`pending`, `approved`, `rejected`), and manage own profile. Restricted from Staff/Admin pages (`403 Forbidden`). |

---

## 3. Database & Tables Screenshots
*(Insert screenshots from MySQL Workbench / phpMyAdmin or `/tables` here)*
1. Database Schema / ERD (8 tables: `users`, `movies`, `theaters`, `seats`, `showtimes`, `bookings`, `booking_seats`, `logs`)
2. `users` table
3. `movies` table (showing `image` and `deleted_at` columns)
4. `theaters` and `seats` tables
5. `showtimes`, `bookings`, `booking_seats`, and `logs` tables

---

## 4. Source Code Screenshots (Per PHP File)
*(Insert readable screenshots of each PHP file below)*
- **Migrations (`database/migrations/`):**
  - `0001_01_01_000000_create_users_table.php`
  - `2026_10_14_000001_create_movies_table.php`
  - `2026_12_05_000001_add_soft_deletes_to_movies_table.php`
  - `2026_10_14_000002_create_theaters_table.php` through `2026_10_14_000007_create_logs_table.php`
- **Models (`app/Models/`):**
  - `User.php`, `Movie.php` (with `SoftDeletes` and `$fillable`), `Theater.php`, `Seat.php`, `Showtime.php`, `Booking.php`, `Log.php`
- **Middleware (`app/Http/Middleware/`):**
  - `RoleMiddleware.php` and `bootstrap/app.php`
- **Controllers (`app/Http/Controllers/`):**
  - `AuthController.php`
  - `ProfileController.php`
  - `AdminController.php`
  - `MovieController.php` (CRUD, Search, Image Upload, Joined Tables, Soft Delete & Restore)
  - `ModuleController.php` (Theaters, Showtimes, Bookings Approval, Customer My Reservations)
- **Routes (`routes/`):**
  - `routes/web.php`

---

## 5. System Output Screenshots
*(Insert screenshots of the hosted website here)*
1. Public Homepage / Now Showing Catalog (`/`) with Search
2. Login (`/login`) and Registration (`/register`) Pages
3. Customer View: My Reservations (`/my-bookings`) & 403 Access Denied when accessing Admin URL
4. Employee View: Dashboard (`/dashboard`) & Bookings Approval (`/bookings`) with Users/Logs hidden
5. Admin View: Dashboard (`/dashboard`), Active Movies (`/movies`), Add Movie with Image Upload (`/movies/create`), Archived Movies (`/movies/archived`) + SweetAlert2 popup, Joined Bookings (`/movies/joined`), Theaters (`/theaters`), Showtimes (`/showtimes`), User Management (`/admin/users`), Audit Logs (`/admin/logs`), and Profile (`/user/profile`).

---

## 6. Group Members and Contribution

| Member Name | Role | Contribution |
| :--- | :--- | :--- |
| **Shane Cruz** (Individual Project) | Full-Stack Developer & Project Lead | Designed the 8-table relational database schema and migrations; implemented Eloquent models and seeders; built authentication, Bcrypt password security, and 3-tier RBAC middleware (`admin`, `employee`, `customer`); developed all controllers (`AuthController`, `ProfileController`, `AdminController`, `MovieController`, `ModuleController`), Blade views, search filtering, image upload, SQL table joins, soft delete/restore with SweetAlert2 dialogs, automated feature tests, and live web hosting deployment. |
