# Timetjek – Staff Time Registration (Development Test)

A simple staff time registration web application built for the Timetjek fullstack developer test. It provides login by personal identity number, clock in/out with optional GPS, time entry overview and editing, and profile management (including password change).

## Tech stack

- **Backend:** PHP 8.2+ / Laravel 12, Laravel Breeze (Vue stack), Laravel Sanctum
- **Frontend:** Vue 3, TypeScript, Vite, Inertia.js, Tailwind CSS
- **Database:** SQLite (default) or MariaDB/MySQL

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm
- MariaDB/MySQL (optional; SQLite is used by default for local development)

## Installation

1. **Clone or open the project and install PHP dependencies:**

   ```bash
   composer install
   ```

2. **Configure environment:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   For **MariaDB**, set in `.env`:

   ```
   DB_CONNECTION=mariadb
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=timetjek
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

   Leave the default `DB_CONNECTION=sqlite` to use SQLite (no extra setup).

3. **Run migrations and seed test users:**

   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

4. **Install frontend dependencies and build:**

   ```bash
   npm install --legacy-peer-deps
   npm run build
   ```

   (Use `--legacy-peer-deps` if you see peer dependency conflicts between Vite and plugins.)

## Running the application

1. **Start the Laravel server:**

   ```bash
   php artisan serve
   ```

2. **For development with hot reload, run Vite in another terminal:**

   ```bash
   npm run dev
   ```

3. Open **http://localhost:8000** in your browser.

## Test user credentials

After seeding, you can log in with:

| Personal identity number | Password |
|--------------------------|----------|
| `900101-1234`            | `password` |
| `850615-5678`            | `password` |

## Features

- **Login** using personal identity number and password
- **Profile:** edit name, personal identity number, optional email; change password
- **Time registration:** clock in and clock out (current time), optional GPS coordinates
- **Time entries list:** view all entries with date, times, duration, and GPS indicator
- **Edit entries:** change clock in/out times; validation prevents overlapping intervals
- **Mobile-friendly** layout (responsive, large tap targets)

## API (REST-style)

All API routes require authentication (session cookie via Sanctum stateful SPA).

- `GET /api/me` – current user
- `GET /api/profile` – profile; `PUT /api/profile` – update (name, personal_identity_number, password)
- `GET /api/time-entries` – list entries
- `POST /api/time-entries/clock-in` – clock in (optional body: `gps_lat`, `gps_lng`)
- `POST /api/time-entries/clock-out/{id}` – clock out (optional GPS)
- `POST /api/time-entries` – create manual entry
- `PUT /api/time-entries/{id}` – update entry
- `DELETE /api/time-entries/{id}` – delete entry

## Assumptions and simplifications

- User registration is manual (seeded users); no public registration form required.
- GPS is optional; the app works without location permission.
- Time overlap validation runs only on the backend when creating/updating entries.
- The app runs with SQLite by default; MariaDB is supported via `.env` and is documented in `.env.example`.

## Time spent

Approximate total time from start to finish: **X hours** (to be filled by the candidate).

## Use of AI tools

(To be filled by the candidate: briefly describe how AI-based tools were used and in which parts they were helpful, to give insight into workflow and what was developed independently.)

---

Laravel is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
