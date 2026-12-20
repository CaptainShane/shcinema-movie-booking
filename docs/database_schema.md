# SHCinema - Database Schema Documentation

This document describes the complete relational database design, table structures, foreign key constraints, and Role-Based Access Control (RBAC) specifications for the Movie Booking System.

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "places"
    USERS ||--o{ LOGS : "generates"
    MOVIES ||--o{ SHOWTIMES : "scheduled for"
    THEATERS ||--o{ SHOWTIMES : "hosts"
    THEATERS ||--o{ SEATS : "contains"
    SHOWTIMES ||--o{ BOOKINGS : "booked in"
    BOOKINGS ||--o{ BOOKING_SEATS : "reserves"
    SEATS ||--o{ BOOKING_SEATS : "assigned to"

    USERS {
        bigint user_id PK
        string name
        string email UK
        string password
        enum role "admin, employee, customer"
        timestamp created_at
        timestamp updated_at
    }

    MOVIES {
        bigint movie_id PK
        string title
        string genre
        int duration "in minutes"
        date release_date
        text description
        string image "uploaded poster path"
        timestamp created_at
        timestamp updated_at
    }

    THEATERS {
        bigint theater_id PK
        string theater_name
        string location
        int capacity
        timestamp created_at
        timestamp updated_at
    }

    SEATS {
        bigint seat_id PK
        bigint theater_id FK
        string seat_number
        string seat_status "available, booked, reserved"
        timestamp created_at
        timestamp updated_at
    }

    SHOWTIMES {
        bigint showtime_id PK
        bigint movie_id FK
        bigint theater_id FK
        date show_date
        time show_time
        int available_seats
        decimal price
        timestamp created_at
        timestamp updated_at
    }

    BOOKINGS {
        bigint booking_id PK
        bigint showtime_id FK
        bigint user_id FK
        bigint seat_id FK "optional direct seat"
        datetime booking_date
        int num_tickets
        enum status "pending, approved, rejected, cancelled"
        decimal total_price
        timestamp created_at
        timestamp updated_at
    }

    BOOKING_SEATS {
        bigint id PK
        bigint booking_id FK
        bigint seat_id FK
        bigint showtime_id FK
        timestamp created_at
        timestamp updated_at
    }

    LOGS {
        bigint log_id PK
        bigint user_id FK
        string action
        string table_name
        bigint record_id
        text details
        string ip_address
        timestamp created_at
        timestamp updated_at
    }
```

---

## 📋 Tables Specification

### 1. `users` Table
Handles authentication and user roles across the system.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `user_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique identifier for each user |
| `name` | `VARCHAR(255)` | `NOT NULL` | Full name of the user |
| `email` | `VARCHAR(255)` | `UNIQUE`, `NOT NULL` | Email address (used for login) |
| `password` | `VARCHAR(255)` | `NOT NULL` | Hashed password (Bcrypt) |
| `role` | `ENUM` | `DEFAULT 'customer'` | One of `'admin'`, `'employee'`, `'customer'` |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

---

### 2. `movies` Table
Stores movie listings, synopsis, duration, and release metadata.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `movie_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique movie identifier |
| `title` | `VARCHAR(255)` | `NOT NULL` | Title of the film |
| `genre` | `VARCHAR(255)` | `NOT NULL` | Genre(s) (e.g., Action, Sci-Fi) |
| `duration` | `INT` | `NOT NULL` | Running time in minutes |
| `release_date` | `DATE` | `NOT NULL` | Official release date |
| `description` | `TEXT` | `NULLABLE` | Movie summary / synopsis |
| `image` | `VARCHAR(255)` | `NULLABLE` | Relative storage path for uploaded movie poster (`movies/*.png`) |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

---

### 3. `theaters` Table
Defines cinema halls / screening rooms and seating capacities.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `theater_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique theater identifier |
| `theater_name` | `VARCHAR(255)` | `NOT NULL` | Theater name (e.g., "Cinema Hall 1", "IMAX Screen") |
| `location` | `VARCHAR(255)` | `NOT NULL` | Physical location / mall / level |
| `capacity` | `INT` | `NOT NULL` | Maximum seating capacity |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

---

### 4. `seats` Table
Represents physical seats belonging to a specific theater.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `seat_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique seat identifier |
| `theater_id` | `BIGINT` | `FOREIGN KEY` -> `theaters(theater_id)` (`ON DELETE CASCADE`) | The theater this seat belongs to |
| `seat_number` | `VARCHAR(20)` | `NOT NULL` | Seat code (e.g., "A1", "B5") |
| `seat_status` | `VARCHAR(50)` | `DEFAULT 'available'` | Status: `'available'`, `'booked'`, `'reserved'` |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

> **Constraint:** Unique composite key `(theater_id, seat_number)` ensures seat numbers cannot be duplicated within the same theater hall.

---

### 5. `showtimes` Table
Schedules specific movies in specific theaters with dates, times, and available seats.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `showtime_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique showtime identifier |
| `movie_id` | `BIGINT` | `FOREIGN KEY` -> `movies(movie_id)` (`ON DELETE CASCADE`) | The movie being screened |
| `theater_id` | `BIGINT` | `FOREIGN KEY` -> `theaters(theater_id)` (`ON DELETE CASCADE`) | The theater hosting the screening |
| `show_date` | `DATE` | `NOT NULL` | Date of the screening |
| `show_time` | `TIME` | `NOT NULL` | Screening start time |
| `available_seats`| `INT` | `NOT NULL` | Count of currently unreserved seats |
| `price` | `DECIMAL(8,2)`| `DEFAULT 10.00` | Ticket price for this showtime |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

---

### 6. `bookings` Table
Tracks ticket reservation orders made by customers.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `booking_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique booking identifier |
| `showtime_id` | `BIGINT` | `FOREIGN KEY` -> `showtimes(showtime_id)` (`ON DELETE CASCADE`) | Showtime booked |
| `user_id` | `BIGINT` | `FOREIGN KEY` -> `users(user_id)` (`ON DELETE CASCADE`) | Customer who made the reservation |
| `seat_id` | `BIGINT` | `NULLABLE`, `FOREIGN KEY` -> `seats(seat_id)` (`ON DELETE SET NULL`) | Direct seat reference (for single-seat bookings) |
| `booking_date` | `DATETIME` | `DEFAULT CURRENT_TIMESTAMP` | Date and time booking was requested |
| `num_tickets` | `INT` | `DEFAULT 1` | Quantity of tickets booked |
| `status` | `ENUM` | `DEFAULT 'pending'` | Reservation state: `'pending'`, `'approved'`, `'rejected'`, `'cancelled'` |
| `total_price` | `DECIMAL(8,2)`| `NULLABLE` | Total payment amount |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

---

### 7. `booking_seats` Table (Pivot)
Associates one or more specific seats with a booking order for a particular showtime.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Pivot record identifier |
| `booking_id` | `BIGINT` | `FOREIGN KEY` -> `bookings(booking_id)` (`ON DELETE CASCADE`) | The parent booking |
| `seat_id` | `BIGINT` | `FOREIGN KEY` -> `seats(seat_id)` (`ON DELETE CASCADE`) | The reserved seat |
| `showtime_id` | `BIGINT` | `FOREIGN KEY` -> `showtimes(showtime_id)` (`ON DELETE CASCADE`) | Showtime context |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Record creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Record update timestamp |

> **Constraint:** Unique composite key `(booking_id, seat_id)`.

---

### 8. `logs` Table
Audit logs recording significant system activities, visible to Administrators only.

| Column | Type | Constraints | Description |
|---|---|---|---|
| `log_id` | `BIGINT` | `PRIMARY KEY`, `AUTO_INCREMENT` | Unique audit log identifier |
| `user_id` | `BIGINT` | `NULLABLE`, `FOREIGN KEY` -> `users(user_id)` (`ON DELETE SET NULL`) | User who performed the action |
| `action` | `VARCHAR(255)`| `NOT NULL` | Action performed (e.g., `'APPROVE_RESERVATION'`, `'UPDATE_MOVIE'`) |
| `table_name` | `VARCHAR(255)`| `NULLABLE` | Affected database table |
| `record_id` | `BIGINT` | `NULLABLE` | ID of the affected entity |
| `details` | `TEXT` | `NULLABLE` | JSON or textual description of the action |
| `ip_address` | `VARCHAR(45)` | `NULLABLE` | Originating IP address |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Log creation timestamp |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Log update timestamp |

---

## 👥 Role-Based Access Control (RBAC) Matrix

| Feature / Table | Admin (Top) | Employee (Mid) | Customer (Low) |
|---|---|---|---|
| **Movies Table** | View, Add, Edit, Delete | View, Add, Edit | View Only |
| **Theaters Table** | View, Add, Edit, Delete | View, Add, Edit | View Only |
| **Showtimes Table**| View, Add, Edit, Delete | View, Add, Edit | View Schedules |
| **Seats Table** | View, Add, Edit, Delete | View, Add, Edit | Reserve Seats |
| **Bookings Table** | View, Add, Edit, Delete | View, Edit, **Approve/Reject** | View Own Status & Reserve |
| **Users Table** | Full Control (Add, Edit, View, Delete) | ❌ **Hidden (No access)** | Edit Own Profile |
| **Logs Table** | Full View (Audit Trail) | ❌ **Hidden (No access)** | ❌ **No access** |
| **Sidebar Menu** | All links visible | Identical to Admin, **minus Users & Logs links** | Customer booking portal |

---

## 🛠️ Commands to Run & Verify

Inside `backend/laravel-api`:

```bash
# Run migrations and seed with test data
php artisan migrate:fresh --seed

# Run automated database tests
php artisan test
```

### Pre-seeded Demo Credentials:
- **Admin**: `admin@moviebooking.com` / `password123`
- **Employee**: `employee@moviebooking.com` / `password123`
- **Customer**: `customer@moviebooking.com` / `password123`
