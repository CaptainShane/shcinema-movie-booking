# SHCinema - Final Project Presentation Script (3-5 Minutes)

Use this script while screen-recording your live hosted website (e.g., via OBS Studio, Windows Game Bar `Win + G`, or Zoom).

---

### 1. Introduction (0:00 - 0:30)
> "Good day everyone! My name is **Shane Cruz** from **[Your Section]**, and this is my individual final project for ITELEC3: **SHCinema — a Full-Stack Movie Booking System** built using **Laravel PHP**, **Eloquent ORM**, **Blade Templates**, and **Role-Based Access Control**.
>
> Here is the live hosted website URL: **[mention your live URL]**. On the public homepage, visitors can browse all currently showing movies, view uploaded movie posters, and search movies by title or genre."

*(Action: Type `Sci-Fi` in the Search bar on the homepage and click Search, then click Reset.)*

---

### 2. Customer Flow & RBAC Check (0:30 - 1:30)
> "Let's test the **Customer** account first. I'll click **Log In**, use the customer credentials (`customer@shcinema.com`), and sign in."

*(Action: Sign in as Customer -> redirects automatically to Now Showing.)*

> "As a Customer, the navigation bar only shows **Now Showing**, **My Reservations**, and **Profile**. If I click **Reserve Tickets**, I can choose a showtime, seat, and ticket quantity and submit a booking."

*(Action: Submit a reservation on `/my-bookings` -> show the SweetAlert2 success popup and the new `PENDING` reservation in the table.)*

> "To demonstrate security and Role-Based Access Control, if a Customer tries to manually visit `/dashboard` or `/admin/users`, our custom `RoleMiddleware` blocks access with a **403 Access Denied** page."

*(Action: Briefly open `/admin/users` in the address bar -> show the 403 page -> click Log Out.)*

---

### 3. Employee Flow (1:30 - 2:30)
> "Next, let's log in as an **Employee** (`employee@shcinema.com`)."

*(Action: Sign in as Employee -> lands on Dashboard.)*

> "Employees can view the Dashboard, manage Movies, Theaters, Showtimes, and approve or reject customer reservations. Notice that **Users** and **Audit Logs** are hidden from the navigation bar and restricted to Administrators only.
>
> Let's go to **Bookings** and approve the reservation we just created."

*(Action: Click **Approve** on the pending booking -> show the status change to `APPROVED` -> click Log Out.)*

---

### 4. Administrator Flow: CRUD, Image Upload, Joins, Soft Delete & Audit Logs (2:30 - 4:30)
> "Finally, let's log in as the **Administrator** (`admin@shcinema.com`)."

*(Action: Sign in as Admin -> show Dashboard with KPI cards and Recent Audit Logs.)*

> "The Admin has full access to every module, including **Users**, **Audit Logs**, and **Tables**.
> - In **Movies**, I can search active records, upload a new movie poster image stored in Laravel's public storage, edit records, or **Soft Delete** a movie. Let's click **Delete**—you can see the SweetAlert2 confirmation popup. After confirming, it moves to **Archived Movies** with a `deleted_at` timestamp, and clicking **Restore** brings it right back to Active Records.
> - In **Bookings (Joined)**, we use Eloquent `JOIN` statements across `bookings`, `users`, `showtimes`, `movies`, `theaters`, and `seats` to display combined reservation data with live search.
> - In **Users**, Admins can create accounts and update user roles.
> - In **Audit Logs**, every login, registration, movie change, soft delete, restore, and booking approval is automatically recorded for accountability."

*(Action: Briefly click through Movies -> Soft Delete -> Restore -> Bookings (Joined) -> Users -> Audit Logs.)*

---

### 5. Closing (4:30 - 4:45)
> "That concludes my presentation of **SHCinema**. All features—authentication, 3-tier RBAC, full CRUD, search, image upload, table joins, soft delete/restore, and audit logging—are live and working. Thank you for watching!"
