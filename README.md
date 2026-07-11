# نظام رعاية — Masajed Care System

نظام متكامل لإدارة وتشغيل أعمال العناية بالمساجد. ويب أبلكيشن مبني على Laravel، واجهة عربية RTL، صلاحيات متعددة الأدوار، وسجل عمليات شامل.

---

## Architecture

```
┌──────────────────────────────────────────────────────────────┐
│                       Blade Views (RTL)                       │
│              mosques · reports · visits · projects ·           │
│           expenses · files · governance · users · audit        │
├──────────────────────────────────────────────────────────────┤
│                     Routes (web.php)                          │
│         Per-action permission middleware on every route        │
│        permission:mosques.view · permission:mosques.create    │
├──────────────┬───────────────┬───────────────┬───────────────┤
│   Auth       │  Permission   │  AuditLog     │  WordPress    │
│  Middleware  │  Middleware    │  Service      │  Sync Service │
├──────────────┴───────────────┴───────────────┴───────────────┤
│                     Controllers (14)                          │
│  Auth · Dashboard · Mosque · Report · Visit · Project ·       │
│  Expense · FilesReport · Governance · User · Role ·           │
│  AuditLog · Setting                                           │
├──────────────────────────────────────────────────────────────┤
│                      Eloquent Models (16)                     │
│  User · Role · Permission · Region · Mosque ·                 │
│  MosqueAttachment · MaintenanceReport ·                       │
│  MaintenanceReportAttachment · FieldVisit · VisitPhoto ·      │
│  Project · Expense · FilesReport · GovernanceRecord ·         │
│  Setting · AuditLog                                           │
├──────────────────────────────────────────────────────────────┤
│                    MySQL (21 migrations)                      │
│  roles · permissions · role_permissions · regions · users ·   │
│  mosques · mosque_attachments · maintenance_reports ·         │
│  maintenance_report_attachments · field_visits ·              │
│  visit_photos · projects · project_mosques · expenses ·       │
│  files_reports · governance_records · settings ·              │
│  audit_logs · sessions · cache · jobs                         │
├──────────────────────────────────────────────────────────────┤
│                  Private File Storage                         │
│            storage/app/private/ (no public symlink)           │
│         Served via authenticated /files/download/ route       │
└──────────────────────────────────────────────────────────────┘
```

### Key Design Decisions

- **Per-action RBAC**: Every route has its own permission middleware (`view`, `create`, `edit`, `delete`, `approve`, `publish`) — not grouped by module
- **Private storage**: All uploaded files (images, PDFs, attachments) stored in `storage/app/private/` with no public symlink. Files served only through an authenticated route
- **Audit logging**: Every write operation (create/update/delete/status change) is automatically logged via `AuditLogService` with user, action, module, old/new values
- **WordPress sync stub**: `WordPressSyncService` fires on publish events, ready to POST to a configured `WORDPRESS_SYNC_URL`

---

## Project Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # 14 controllers
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── MosqueController.php
│   │   │   ├── ReportController.php
│   │   │   ├── VisitController.php
│   │   │   ├── ProjectController.php
│   │   │   ├── ExpenseController.php
│   │   │   ├── FilesReportController.php
│   │   │   ├── GovernanceController.php
│   │   │   ├── UserController.php
│   │   │   ├── RoleController.php
│   │   │   ├── AuditLogController.php
│   │   │   └── SettingController.php
│   │   └── Middleware/
│   │       └── CheckPermission.php
│   ├── Models/                   # 16 Eloquent models
│   └── Services/
│       ├── AuditLogService.php
│       └── WordPressSyncService.php
├── config/
├── database/
│   ├── migrations/               # 21 migrations
│   └── seeders/                  # 11 seeders
│       ├── DatabaseSeeder.php
│       ├── RegionSeeder.php
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── PermissionSeeder.php
│       ├── MosqueSeeder.php
│       ├── ProjectSeeder.php
│       ├── MaintenanceReportSeeder.php
│       ├── FieldVisitSeeder.php
│       ├── GovernanceSeeder.php
│       └── FilesReportSeeder.php
├── resources/views/              # 40+ Blade views
│   ├── layouts/app.blade.php     # Main layout (sidebar + topbar)
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── mosques/                  # index, create, edit, show
│   ├── reports/                  # index, create, edit, show
│   ├── visits/                   # index, create, edit, show
│   ├── projects/                 # index, create, edit, show
│   ├── expenses/                 # index, create
│   ├── files/                    # index, create
│   ├── governance/               # index, create, edit, show
│   ├── users/                    # index, create, edit, roles
│   ├── audit/index.blade.php
│   └── settings/index.blade.php
├── routes/web.php                # All routes with per-action middleware
├── storage/app/private/          # Uploaded files (no public access)
├── .env.production               # Production environment template
├── DEPLOYMENT.md                 # Setup & deployment guide
└── DEVIATIONS.md                 # Spec deviations documentation
```

---

## Endpoints

All endpoints require authentication (`auth` middleware) unless noted. Each endpoint has its own permission middleware.

### Authentication

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/login` | — | Login page |
| POST | `/login` | — | Process login |
| POST | `/logout` | — | Logout |

### Dashboard

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/dashboard` | — | Dashboard (auth required) |

### Mosques

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/mosques` | `mosques.view` | List mosques (search, filter by city/status, paginate) |
| GET | `/mosques/create` | `mosques.create` | Create form |
| POST | `/mosques` | `mosques.create` | Store mosque |
| GET | `/mosques/{id}` | `mosques.view` | Show mosque detail (4 tabs) |
| GET | `/mosques/{id}/edit` | `mosques.edit` | Edit form |
| PUT | `/mosques/{id}` | `mosques.edit` | Update mosque |
| DELETE | `/mosques/{id}` | `mosques.delete` | Delete mosque |
| POST | `/mosques/{id}/attachments` | `mosques.edit` | Upload attachment |

### Maintenance Reports

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/reports` | `reports.view` | List reports (filter by status/mosque) |
| GET | `/reports/create` | `reports.create` | Create form |
| POST | `/reports` | `reports.create` | Store report |
| GET | `/reports/{id}` | `reports.view` | Show report detail |
| GET | `/reports/{id}/edit` | `reports.edit` | Edit form |
| PUT | `/reports/{id}` | `reports.edit` | Update report |
| DELETE | `/reports/{id}` | `reports.delete` | Delete report |
| POST | `/reports/{id}/approve` | `reports.approve` | Approve report |
| POST | `/reports/{id}/reject` | `reports.approve` | Reject report |

### Field Visits

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/visits` | `visits.view` | List visits (filter by status/mosque) |
| GET | `/visits/create` | `visits.create` | Create form |
| POST | `/visits` | `visits.create` | Store visit |
| GET | `/visits/{id}` | `visits.view` | Show visit detail (before/after photos) |
| GET | `/visits/{id}/edit` | `visits.edit` | Edit form |
| PUT | `/visits/{id}` | `visits.edit` | Update visit |
| DELETE | `/visits/{id}` | `visits.delete` | Delete visit |
| POST | `/visits/{id}/photos` | `visits.edit` | Upload before/after photos |
| DELETE | `/visit-photos/{id}` | `visits.delete` | Delete visit photo |

### Projects

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/projects` | `projects.view` | List projects (filter by category/status/date) |
| GET | `/projects/create` | `projects.create` | Create form |
| POST | `/projects` | `projects.create` | Store project (multi-mosque) |
| GET | `/projects/{id}` | `projects.view` | Show project + expenses tab |
| GET | `/projects/{id}/edit` | `projects.edit` | Edit form |
| PUT | `/projects/{id}` | `projects.edit` | Update project |
| DELETE | `/projects/{id}` | `projects.delete` | Delete project |

### Expenses

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/expenses` | `expenses.view` | List expenses (filter by project/mosque/date) |
| GET | `/expenses/create` | `expenses.create` | Create form |
| POST | `/expenses` | `expenses.create` | Store expense + attachment |
| DELETE | `/expenses/{id}` | `expenses.delete` | Delete expense |

### Files & Reports

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/files` | `files.view` | List files (filter by type/status) |
| GET | `/files/create` | `files.create` | Create form |
| POST | `/files` | `files.create` | Store file + upload |
| POST | `/files/{id}/approve` | `files.approve` | Approve file |
| POST | `/files/{id}/reject` | `files.approve` | Reject file |
| POST | `/files/{id}/publish` | `files.publish` | Publish file (triggers WordPress sync) |

### Governance

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/governance` | `governance.view` | List records (filter by type/status) |
| GET | `/governance/create` | `governance.create` | Create form |
| POST | `/governance` | `governance.create` | Store record + file |
| GET | `/governance/{id}` | `governance.view` | Show record detail |
| GET | `/governance/{id}/edit` | `governance.edit` | Edit form |
| PUT | `/governance/{id}` | `governance.edit` | Update record |
| DELETE | `/governance/{id}` | `governance.delete` | Delete record |
| POST | `/governance/{id}/publish` | `governance.publish` | Publish record (triggers WordPress sync) |

### Users & Roles

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/users` | `users.view` | List users |
| GET | `/users/create` | `users.create` | Create form |
| POST | `/users` | `users.create` | Store user |
| GET | `/users/{id}` | `users.view` | Show user |
| GET | `/users/{id}/edit` | `users.edit` | Edit form |
| PUT | `/users/{id}` | `users.edit` | Update user |
| DELETE | `/users/{id}` | `users.delete` | Delete user |
| GET | `/roles` | `users.view` | List roles + permissions matrix |

### Audit Log

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/audit-logs` | `audit.view` | List all audit log entries |

### Settings

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/settings` | `settings.view` | Settings page |
| PUT | `/settings` | `settings.edit` | Update settings |

### File Download (Private Storage)

| Method | URI | Permission | Description |
|--------|-----|------------|-------------|
| GET | `/files/download/{path}` | — (auth required) | Serve file from private storage |

---

## Roles & Permissions Matrix

| Module | مدير عام (R1) | مدير إداري (R2) | مشرف قطاع (R3) | باحث ميداني (R4) | مطّلع (R5) |
|--------|:---:|:---:|:---:|:---:|:---:|
| Mosques | view create edit delete | view create edit delete | view edit | view | view |
| Reports | view create edit delete approve | view create edit approve | view create edit approve | view create | view |
| Visits | view create edit delete approve | view approve | view create edit approve | view create edit | view |
| Projects | view create edit delete approve | view create edit approve | view | — | view |
| Expenses | view create edit delete approve | view create edit approve | view create | — | view |
| Files | view create edit delete approve publish | view create edit approve publish | view create | — | view |
| Governance | view create edit delete publish | view create edit publish | — | — | view |
| Users | view create edit delete | view create edit | — | — | — |
| Audit | view | view | — | — | — |
| Settings | view edit | view edit | — | — | — |
