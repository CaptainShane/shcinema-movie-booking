# Movie Booking System - Project Checklist

## Project Requirements & Database Design
- [x] **Users Table**: User authentication with roles (`admin`, `employee`, `customer`)
- [x] **Movies Table**: `movie_id`, `title`, `genre`, `duration`, `release_date`, `description`
- [x] **Theaters Table**: `theater_id`, `theater_name`, `location`, `capacity`
- [x] **Seats Table**: `seat_id`, `theater_id`, `seat_number`, `seat_status`
- [x] **Showtimes Table**: `showtime_id`, `movie_id`, `theater_id`, `show_date`, `show_time`, `available_seats`
- [x] **Bookings Table**: `booking_id`, `showtime_id`, `user_id`, `booking_date`, `num_tickets`, `status`
- [x] **Logs Table**: Audit logging for actions (visible to Admin only)

---

## Role-Based Access Control (RBAC)
- [x] **Top: Admin**
  - [x] Add, edit, and view all tables (Movies, Theaters, Showtimes, Seats, Bookings, Users, Logs)
  - [x] View full audit logs and user management with live filtering & search
- [x] **Mid: Employee**
  - [x] Add, edit, and view all tables EXCEPT `users` and `logs`
  - [x] Sidebar duplicated from Admin with `Users` and `Logs` links hidden
  - [x] Responsible for approving/rejecting reservations in real-time
- [x] **Low: Customer**
  - [x] View list of movies and schedules with genre filtering and search
  - [x] Interactive visual theater seat map with real-time seat lock and selection
  - [x] Reserve seats (creates pending reservations)
  - [x] View own reservation status (`pending`, `approved`, `rejected`)

---

## Infrastructure & Setup
- [x] Directory structure created matching project architecture
- [x] Laravel backend initialized in `backend/laravel-api`
- [x] Database migrations created for all required tables (`users`, `movies`, `theaters`, `seats`, `showtimes`, `bookings`, `booking_seats`, `logs`)
- [x] Eloquent models created with proper relationships and RBAC helper methods
- [x] Comprehensive database seeder with realistic test data (`admin`, `employee`, `customer`, movies, theaters, seats, showtimes, bookings, logs)
- [x] Automated Feature/Unit tests passing 100% (`php artisan test`)
- [x] Laravel Login & Registration forms, views, and `AuthController` (`/login`, `/register`)
- [x] Customized Laravel Jetstream Navigation & Profile Management (`/user/profile`, `ProfileController`)
- [x] Administrator Dashboard, User & Role Management, and Audit Logs (`/dashboard`, `/admin/users`, `/admin/logs`, `AdminController`)
- [x] Module Forms & Corresponding Display Views (`/movies`, `/theaters`, `/showtimes`, `/bookings`, `MovieController`, `ModuleController`)
- [x] Individual Weekly Progress Report (`docs/WEEKLY_PROGRESS_REPORT.md`)
- [x] PostgreSQL + Redis Docker Compose setup (`docker-compose.yml`, Dockerfiles for Laravel, Node, and Frontend)
- [x] Node.js API initialized in `backend/node-api` (Express + Socket.io real-time event service)
- [x] React + Vite Frontend initialized in `frontend` (Rich dark-mode UI, glassmorphism, responsive seat map, full 3-tier RBAC)
