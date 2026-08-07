# FacilityOps-Care

**A comprehensive facility management platform for mosque operations — registry, maintenance, field visits, projects, and governance in one place.**

FacilityOps-Care is a production-oriented web application that streamlines the day-to-day care and operations of mosques. Built on Laravel 13 with a role-based permission system, a full audit trail, and Docker-ready deployment, it gives mosque administrators, sector supervisors, and field researchers a single source of truth for every asset, report, and decision.

---

## Badges

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.3-8892BF?logo=php&logoColor=white)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](composer.json)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)](docker-compose.yml)
[![Docker](https://img.shields.io/badge/Docker-ready-2496ED?logo=docker&logoColor=white)](Dockerfile)
[![CI](https://github.com/anomalyco/opencode/workflows/CI/badge.svg)](.github/workflows/ci.yml)

---

## Features

- **Mosque registry** — Centralized profiles with region assignment, city, neighborhood, address, geo-coordinates, capacity, imam/muezzin details, construction year, ownership type, and status. Soft-deleted records and media attachments per mosque.
- **Maintenance reports** — Report, track, assign, and resolve maintenance issues. Category and priority fields, full status lifecycle, approver/rejecter workflow, and report attachments linked to the mosque.
- **Field visits** — Schedule and record on-site visits with purpose, notes, and before/after photos (`VisitPhoto`), optionally linked to an open maintenance report.
- **Projects & initiatives** — Manage projects across one or more mosques (many-to-many), with categories, status, and related expenses.
- **Expense tracking** — Record and manage expenses tied to mosques and projects.
- **Files & published reports** — Upload documents, run them through an approve/reject workflow, and publish them (optional WordPress sync via `WordPressSyncService`).
- **Governance & disclosure** — Maintain official records and disclosures with a publish workflow for public transparency.
- **Role-based access control** — 5 roles and 70 granular permissions enforced per-route via a custom `permission` middleware (e.g. `mosques.view`, `reports.approve`, `files.publish`).
- **Full audit trail** — `AuditLogService` records every mutation with user, module, and old/new values for complete accountability.
- **Private file storage** — All uploads live under `storage/app/private/` and are served only through an authenticated download route — no public symlink.
- **Dashboard & settings** — At-a-glance operations dashboard, application settings, update checks, and cache management.
- **Arabic RTL interface** — Fully localized Arabic (RTL) UI with Tajawal typography, ready for other locales via Laravel localization.
- **Demo data** — Seeders populate regions, roles, permissions, and realistic demo records (skipped automatically when users already exist).

---

## Tech Stack

| Layer        | Technology |
|--------------|------------|
| Backend      | PHP 8.3 · Laravel 13 · Composer 2.x |
| Frontend     | Blade templates · Tailwind CSS 4 · Vite 8 · Laravel Vite plugin |
| Database     | MySQL 8.0 · Eloquent ORM · 21 migrations |
| Auth & RBAC  | Laravel auth · per-route permission middleware |
| Storage      | `storage/app/private/` (no public symlink) |
| Containerization | Docker · PHP-FPM 8.3 · Nginx · Docker Compose |
| Quality      | PHPUnit 12 · Laravel Pint · GitHub Actions CI |

---

## Architecture

The application follows the standard **Laravel MVC** pattern:

- **Routes** (`routes/web.php`) declare every endpoint under the `auth` middleware, and each resource route is additionally guarded by a specific permission (`permission:module.action`).
- **Controllers** (`app/Http/Controllers`) handle request lifecycle and orchestrate the models; 14 controllers cover auth, dashboard, and every domain module.
- **Models** (`app/Models`) provide the Eloquent layer over 16 entities, including relationships between mosques, reports, visits, projects, and expenses.
- **Services** (`app/Services`) encapsulate cross-cutting logic — `AuditLogService` for change tracking and `WordPressSyncService` for external publication.
- **Views** (`resources/views`) render a consistent RTL Blade layout with sidebar, top bar, and per-module screens.

### Request flow

```
Browser (RTL UI)
       │
       ▼
Nginx :80  ── FastCGI ──►  PHP 8.3-FPM
                                │
   Middleware (auth · permission) → Controller → Service
                                │
                                ▼
                            MySQL 8.0
              (audit_logs, mosque/report/visit tables, …)
```

### Project Structure

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/          # 14 controllers (Auth, Dashboard, per-module)
│   │   └── Middleware/           # auth, permission (CheckPermission), TrustProxies
│   ├── Models/                   # 16 Eloquent models
│   ├── Services/                 # AuditLogService · WordPressSyncService
│   └── Providers/                # Laravel service providers
├── bootstrap/
├── config/                       # Application configuration
├── database/
│   ├── migrations/               # 21 migrations (MySQL 8.0)
│   ├── factories/
│   └── seeders/                  # 13 seeders (roles, permissions, demo data)
├── lang/                         # Localization files
├── public/                       # Web root (index.php, Vite build output)
├── resources/
│   ├── css/                      # Tailwind CSS entry point
│   ├── js/                       # app.js entry point
│   └── views/                    # Blade layouts & module views (RTL Arabic)
├── routes/
│   └── web.php                   # All routes with per-route permissions
├── storage/
│   └── app/private/              # Uploaded files (auth-protected only)
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example                  # Environment template
├── .github/workflows/ci.yml      # CI pipeline
├── Dockerfile                    # PHP-FPM + Nginx image
├── composer.json                 # PHP dependencies & scripts
├── docker-compose.yml            # app + MySQL services
├── nginx.conf                    # Nginx FastCGI server config
├── package.json                  # Frontend tooling (Vite)
└── vite.config.js                # Vite build configuration
```

---

## Getting Started

### Prerequisites

- PHP **8.3+** (with `pdo_mysql`, `mbstring`, `gd`, `zip`, `opcache` extensions)
- Composer **2.x**
- Node.js **20+** and npm
- MySQL **8.0** (or run the Docker option below)

### Local Setup

```bash
# 1. Clone the repository
git clone <repository-url> FacilityOps-Care
cd FacilityOps-Care

# 2. Install PHP dependencies
composer install

# 3. Configure the environment
cp .env.example .env
php artisan key:generate

# 4. Point .env at your MySQL database
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=facilityops
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Run migrations (and seed demo data)
php artisan migrate --seed

# 6. Build frontend assets
npm install
npm run build

# 7. Start the development server
php artisan serve
# → http://localhost:8000
```

### Docker (recommended for deployment)

```bash
# Set the required environment variables (APP_KEY, DB_*)
cp .env.example .env
php artisan key:generate

# Build and start app + MySQL
docker compose up -d --build
# → http://localhost:8000
```

The container boots with `start.sh`, which waits for MySQL to become healthy, runs migrations, seeds the database only when it is empty, and (in `production`) caches config, routes, and views before starting PHP-FPM and Nginx.

### Demo Accounts

Seed with `php artisan migrate --seed` (or via Docker) and sign in with:

| Email                      | Password   | Role                  |
|----------------------------|------------|-----------------------|
| `admin@mosques-care.sa`    | `password` | General Manager       |
| `abdullah.s@mosques-care.sa` | `password` | Administrative Manager|
| `saeed.m@mosques-care.sa`  | `password` | Sector Supervisor     |
| `fahad.o@mosques-care.sa`  | `password` | Field Researcher      |
| `sara.a@mosques-care.sa`   | `password` | Viewer                |

---

## Scripts

| Command                            | Description                                                |
|------------------------------------|------------------------------------------------------------|
| `composer install`                 | Install PHP dependencies                                   |
| `composer run setup`               | Full one-shot local setup (deps, .env, key, migrate, assets)|
| `composer run dev`                 | Run dev servers: `php artisan serve`, queue listener, pail, Vite |
| `composer run test`                | Clear config and run the test suite (`php artisan test`)   |
| `php artisan key:generate`         | Generate the application encryption key                    |
| `php artisan migrate`              | Run database migrations                                    |
| `php artisan db:seed`              | Seed demo data                                             |
| `php artisan serve`                | Start the PHP development server                           |
| `php artisan config:cache`         | Cache configuration (production)                          |
| `php artisan route:cache`          | Cache routes (production)                                  |
| `php artisan view:cache`           | Compile Blade views (production)                           |
| `npm install`                      | Install frontend dependencies                              |
| `npm run dev`                      | Start the Vite dev server (hot reload)                     |
| `npm run build`                    | Build production frontend assets                           |
| `vendor/bin/pint`                  | Run Laravel Pint code style fixer                          |
| `vendor/bin/pint --test`           | Check code style without modifying files                   |

---

## Testing

```bash
# Run the full test suite (Feature + Unit)
php artisan test

# Run through Composer
composer run test

# Check code style with Laravel Pint (CI runs --test)
vendor/bin/pint
vendor/bin/pint --test
```

CI (`.github/workflows/ci.yml`) runs on every push/PR to `main` and verifies Pint style compliance before running the test suite on PHP 8.3.

---

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details on the contribution workflow, coding standards, and the pull request process. We use Laravel Pint for style and PHPUnit for tests.

## Security

If you discover a security vulnerability, please follow the responsible disclosure process described in [SECURITY.md](SECURITY.md). Do **not** open a public issue for security problems.

## License

This project is open-sourced under the [MIT License](LICENSE).
