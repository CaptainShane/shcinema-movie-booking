# SHCinema — Movie Booking System (Full-Stack Monorepo)

A complete Movie Booking System branded **SHCinema**, designed with Laravel backend APIs, Node.js real-time service, and React (Vite) frontend, backed by SQLite/PostgreSQL and Redis.

## 📁 Project Architecture
```text
movie-booking-system/
├── backend/
│   ├── laravel-api/          # Core Laravel API (Auth, Movies, Theaters, Bookings, RBAC)
│   ├── node-api/             # Node.js service (Prisma / Socket.io real-time seat lock)
│   └── python-ai/            # Optional AI recommendation service
├── docs/                     # System specifications & database diagrams
├── frontend/                 # React + Vite frontend
├── Checklist.md              # Requirements and feature checklist
├── docker-compose.yml        # Multi-container orchestration (PostgreSQL, Redis, APIs)
├── docker-compose.qa.yml     # QA/Staging container configuration
├── .env.example              # Environment variables template
└── README.md
```

## 👥 Role-Based Access Control (RBAC)
- **Admin (Top)**: Full access to all tables including `users` and `logs`.
- **Employee (Mid)**: Access to Movies, Theaters, Showtimes, Seats, and Bookings. Can **approve/reject reservations**. `Users` and `Logs` links are hidden from their dashboard.
- **Customer (Low)**: Can browse movies and schedules, reserve seats, and track reservation status.

## 🚀 Quick Start
1. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
2. Start containers via Docker Compose:
   ```bash
   docker compose up -d
   ```
3. Run migrations and seed data in Laravel:
   ```bash
   docker compose exec laravel-api php artisan migrate --seed
   ```
