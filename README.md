# Timetjek – Staff Time Registration (Development Test)

A simple staff time registration web application built for the Timetjek fullstack developer test. It provides login by personal identity number, clock in/out with optional GPS, time entry overview and editing, and profile management (including password change).

## Tech stack

Laravel 11 (PHP 8.3), MariaDB, Vue 3 + TypeScript + Vite, Tailwind CSS via Laravel Breeze.

## Requirements

- PHP 8.3
- Composer
- Node.js 18+ and npm
- MariaDB (SQLite optional for local development)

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

   Set `APP_URL` in `.env` to the exact URL you use in the browser (e.g. `http://127.0.0.1:8000`). A mismatch can cause "CSRF token mismatch". For local dev, `SESSION_DRIVER=file` in `.env` is enough (no sessions table required).

   **MariaDB** (default): set in `.env`:

   ```
   DB_CONNECTION=mariadb
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=timetjek
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

   For local dev without MariaDB, set `DB_CONNECTION=sqlite` in `.env` (and ensure `database/database.sqlite` exists).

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

## Testing

Run the test suite (uses SQLite in-memory by default):

```bash
php artisan test
```

See `docs/CODE_REVIEW.md` for a senior-level code review and target architecture.

## Test user credentials

After seeding, you can log in with:

| Personal identity number | Password |
|--------------------------|----------|
| `900101-1234`            | `password` |
| `850615-5678`            | `password` |

## Features

- **Login** using email or personal identity number and password; **Register** (optional, configurable)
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
- MariaDB is the default database; SQLite is supported for local dev via `.env`.

## Time spent

Approximate total time from start to finish: **4 hours**.

## Use of AI tools

AI-based tools (e.g. Cursor, GitHub Copilot, or ChatGPT) were used in the following ways:

- **Scaffolding and setup:** Generating the initial Laravel + Breeze (Vue/TypeScript) project structure, migrations, and config (e.g. API routes, Sanctum stateful setup) was done with AI assistance. The overall architecture (Laravel API + Vue SPA, auth flow, data model) was decided by the candidate and then implemented with AI help for boilerplate.
- **Backend logic:** Controllers, validation rules, and the time-entry overlap validator were written with AI support (suggestions and edits). The candidate reviewed and adjusted the logic (e.g. overlap conditions, GPS handling, error responses) to match the requirements.
- **Frontend (Vue/TypeScript):** Dashboard (clock in/out, list, edit modal), Login and Profile forms, and the geolocation flow were implemented with AI assistance. Styling and layout choices (Tailwind, mobile-friendly structure) were refined by the candidate.
- **Independent work:** Requirement interpretation, API design (REST-style endpoints), database schema (users, time_entries), security (auth by personal identity number, password handling), and end-to-end integration were led by the candidate. Debugging (e.g. location not working, dependency conflicts) and final testing were done manually.

In short: AI was used to speed up implementation and explore syntax/patterns; the candidate drove design, reviewed and corrected all code, and ensured the application meets the assignment.

---

Laravel is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
