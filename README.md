# Almaz Hotel

A full hotel booking website for **Almaz Hotel** in Addis Ababa, Ethiopia — built from scratch with a lightweight custom MVC in pure PHP (no framework). Guests can browse rooms, check availability, book online, pay via Chapa, manage their bookings, and leave reviews, while administrators get a full dashboard to manage rooms, bookings, customers, reviews, and reports.

## Features

### Guest / customer side
- **Room catalogue** — browse room types (Standard, Deluxe, Executive Suite, Presidential Suite) with photos, amenities, capacity, and nightly rates
- **Availability search** — check-in / check-out / guests date search that filters out rooms already booked
- **Online booking** — works for guests and registered customers; instant price calculation (nights × price per night)
- **Chapa payment integration** — Ethiopian payment gateway with a callback flow that updates the booking and payment records
- **Customer dashboard** — view upcoming and past bookings, cancel within the cancellation window
- **Reviews** — verified guests can rate and review the room they stayed in (moderated by admins)
- **Contact form** — messages stored in the database
- **Auth** — register / login / logout, profile editing
- **Info pages** — About, FAQ, photo gallery

### Admin side
- **Dashboard** — overview of bookings, revenue, customers
- **Room management** — create / edit / hide / delete room types
- **Booking management** — list and change booking statuses (Pending → Confirmed → CheckedIn → CheckedOut / Cancelled), plus a **calendar view**
- **Customer management** — browse customers and their booking history
- **Review moderation** — approve / hide guest reviews
- **Reports** — booking and revenue reporting

## Tech stack

- **PHP 8+** (custom MVC: `Core/Router`, `Core/Database`, `Core/Model`)
- **MySQL** (raw PDO, no ORM)
- **PHPMailer** for transactional email (Gmail SMTP)
- **Chapa** payment gateway API
- **Composer** for dependency management
- Vanilla HTML / CSS / JavaScript

## Project structure

```
almaz-hotel/
├── app/
│   ├── Controllers/        # Request handlers (frontend + admin)
│   ├── Models/             # Data models
│   └── Views/              # PHP templates (layouts, pages, admin)
├── Core/                   # Router, Database, Model, Auth, Mailer, Chapa, helpers
├── config/                 # database, constants, mail, chapa settings
├── database/schema.sql     # Full schema + starter data + default admin
├── public/                 # Document root (index.php, assets, .htaccess)
├── routes/                 # web.php + admin.php route definitions
├── storage/logs/           # Runtime logs (gitignored)
└── composer.json
```

## Installation

### 1. Prerequisites
- XAMPP (or any PHP 8 + Apache + MySQL stack)
- [Composer](https://getcomposer.org/)

### 2. Clone & install dependencies

```bash
git clone https://github.com/TemesgenBelay21/almaz-hotel.git
cd almaz-hotel
composer install
```

### 3. Configure the app

- Create `config/database.php` and set your MySQL host / dbname / user / password.
- Import the database schema (phpMyAdmin → import, or CLI):
  ```bash
  mysql -u root -p almaz_hotel < database/schema.sql
  ```
- Create your local config files from the templates and fill in real values:
  ```bash
  cp config/mail.php.example config/mail.php    # Gmail address + App Password
  cp config/chapa.php.example config/chapa.php  # Chapa test/live secret key
  ```
- In `config/constants.php`, set `BASE_URL` to where the app is served (e.g. `/almaz-hotel/public` locally, `''` at a domain root) and `SITE_URL` to the absolute URL.

### 4. Serve it

Point Apache's document root at the `public/` folder (or visit `http://localhost/almaz-hotel/public` with XAMPP). The front controller handles routing via `public/.htaccess`.

### 5. Default admin

A starter admin account is seeded by `database/schema.sql`:

| Field | Value |
| --- | --- |
| Email | `admin@almazhotel.com` |
| Password | `admin1234` |

> **IMPORTANT:** change this password immediately after your first login.

## Configuration

| File | Purpose | Notes |
| --- | --- | --- |
| `config/database.php` | MySQL connection | gitignored — create it locally |
| `config/constants.php` | `BASE_URL`, `SITE_URL`, cancellation window | committed |
| `config/mail.php` | Gmail SMTP credentials for PHPMailer | gitignored — copy from `mail.php.example` |
| `config/chapa.php` | Chapa API secret key | gitignored — copy from `chapa.php.example` |

## Security notes

- Sensitive config files (`config/mail.php`, `config/chapa.php`) are gitignored — only `.example` templates are committed.
- Passwords are hashed with `password_hash()`.
- SQL queries use prepared statements via PDO.
- Admin routes are protected by `Core/Middleware` and role checks.
- The seeded admin password is only a placeholder — rotate it on first deploy.

## License

Private project.
