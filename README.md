# INS-KINO 🎬 Movie Ticket Booking

A database-driven cinema booking web app built for **CS2111 Web Development** (Effat University, Fall 2025). Visitors browse movies, read and post reviews, pick a seat on an interactive seat map and book a ticket.

![Home page](docs/screenshots/01-home.png)

## Problem and solution

The course asked for a full-stack web application that uses every language taught in the class (HTML, CSS, JavaScript, PHP and SQL), with user accounts, a normalized database and working create/read operations.

INS-KINO is a small cinema site. Registered users log in, choose a showing, pick a free seat and confirm the booking. Seats that are already booked are blocked for everyone else.

## Features

- **Accounts:** registration and login with `password_hash()` / `password_verify()` and PHP sessions
- **Movie pages:** genre, running time, showtimes and live average rating
- **Reviews:** logged-in users post a 1–5 star rating and comment; the average updates automatically
- **Interactive seat map:** a 5 × 10 grid built in JavaScript; booked seats are fetched from the database and disabled
- **Booking flow:** seat → payment form (mock, nothing is charged) → confirmation, saved to `seats` and `bookings`
- **Prepared statements** (MySQLi) for every query
- Responsive layout with Bootstrap 5

## Screenshots

| Movie details | Reviews |
|---|---|
| ![Movie details](docs/screenshots/03-movie-details.png) | ![Reviews](docs/screenshots/04-reviews.png) |

| Seat selection | Booking confirmed |
|---|---|
| ![Seat selection](docs/screenshots/05-seat-selection.png) | ![Booking confirmed](docs/screenshots/07-booking-confirmed.png) |

<img src="docs/screenshots/08-mobile-home.png" alt="Mobile view" width="260">

## Tech stack

PHP 8 · MySQL / MariaDB (MySQLi) · HTML5 · CSS3 · JavaScript · Bootstrap 5.3

## Database

```
users (id, name, email UNIQUE, password, created_at)
bookings (id, user_id → users.id, movie, seat, created_at)
seats (id, movie, seat, is_taken)        UNIQUE (movie, seat)
reviews (id, movie, username, rating 1–5, comment, created_at)
```

## How to run (XAMPP)

1. Copy this folder into `htdocs/` (for example `htdocs/ins-kino`).
2. Start **Apache** and **MySQL** in XAMPP.
3. In phpMyAdmin, import `sql/schema.sql` (creates the `ins_kino` database).
4. Open <http://localhost/ins-kino/>, register an account and log in.

Database credentials default to XAMPP's (`root`, no password). You can override them with the `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables (see `config/db.php`).

Without XAMPP: `php -S localhost:8080` from this folder, with a local MySQL/MariaDB running.

## Project structure

```
├── index.php            Home page with movie cards
├── movie.php            Movie details, rating, showtimes
├── reviews.php          Reviews list and form
├── booking.php          Seat map
├── payment.php          Mock payment form
├── submit_booking.php   Saves seat and booking, shows confirmation
├── login.php / register.php / validate_login.php / register_user.php / logout.php
├── movies.php           Alternative movie-card snippet (not linked)
├── config/db.php        MySQLi connection
├── partials/            Navbar and footer
├── css/style.css        Shared stylesheet
├── js/seats.js          Seat-map logic and validation
├── sql/schema.sql       Database schema
└── images/              Placeholder posters and background
```

## About this version (please read)

The original source survived, but some supporting files from the submission did not. So that the project runs again, these files were **rebuilt in December 2026**, based on how the original code uses them:

| File | What was done |
|---|---|
| `sql/schema.sql` | Recreated from the SQL queries in the PHP files |
| `config/db.php` | Same connection as the original, plus optional environment variables |
| `partials/navbar.php`, `css/style.css`, `js/seats.js` | Rewritten to match the class names and element IDs the pages expect |
| `images/*` | Plain placeholder posters (the original film posters are copyrighted and were not included) |

Small fixes to the original pages: removed a duplicated "Showtimes" block in `movie.php`, and added the mobile `viewport` meta tag to each page.

**Known limitations:** the movie list is a PHP array rather than a database table. There is no admin panel, and no update or delete actions are implemented. The payment form is a mock, and some user-supplied values are echoed without HTML escaping.

## Team

Course group project by **Albaraa Sait**, **Yunus ben Aissa** and **Omar Almutairi**.

## Portfolio

Case study: <https://saitalbaraa.github.io/project.html?id=ins-kino-movie-booking>
