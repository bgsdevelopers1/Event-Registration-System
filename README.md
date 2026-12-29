# Event Registration System with QR Code — Cloudflare D1 & Render (Docker)

A PHP 8.2 web application for managing events, guest lists, QR code passes, real-time attendance check-ins, and attendance reports — backed by **Cloudflare D1 (SQLite over REST API)** and deployed via **Render (Docker)**.

## Features

- **Registrar Portal (`/` → `/portal.php` & `/registrar/`)**
  - Assigned events listing with live search and status badges (`Pending`, `On-Going`, `Done`).
  - Live attendee dashboard polling real-time check-ins from Cloudflare D1.
  - Built-in **QR Code Scanner** (`html5-qrcode`) plus manual QR hash check-in fallback.
  - Registration cut-off time enforcement and duplicate check-in prevention.
- **Admin Panel (`/admin/`)**
  - Dashboard metrics (total events, listed audience, finished events, on-going events).
  - Event CRUD (title uniqueness, venue, schedule, assigned registrar, optional cut-off timer).
  - Audience CRUD with automatic QR code PNG generation and printable QR pass badge.
  - User management (Admin & Registrar roles, bcrypt passwords, avatar uploads).
  - Filterable & printable Event Attendance Reports.
  - System Settings (name, short name, contact info, logo).
- **Security Hardening**
  - Parameterized `?` SQL queries via Cloudflare D1 REST API (`includes/D1Client.php`).
  - Bcrypt password hashing (`password_hash` / `password_verify`) and `session_regenerate_id(true)`.
  - Strict role-based authorization on all admin/registrar pages, modals, and AJAX endpoints.
  - Strict `?page=` allowlists (no LFI), HTML escaping (`e()`), validated image uploads.
  - Proxy-aware secure session cookies (`HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS).
  - `.htaccess` blocks direct access to `.env`, `schema.sql`, `includes/`, and PHP execution in `uploads/` and `temp/`.

## Default Seeded Accounts

| Role | Portal | Username | Password |
| :--- | :--- | :--- | :--- |
| Administrator | `/admin/login.php` | `admin` | `admin123` |
| Registrar | `/portal.php` | `jsmith` | `jsmith` |

> Change default passwords after your first login in production.

## Environment Variables

Configure these variables (supports both `CLOUDFLARE_*` and `CF_*` prefixes):

| Variable | Description |
| :--- | :--- |
| `CLOUDFLARE_ACCOUNT_ID` | Your Cloudflare Account ID |
| `CLOUDFLARE_API_TOKEN` | Cloudflare API Token with D1 Edit permissions |
| `CLOUDFLARE_D1_DATABASE_ID` | Target Cloudflare D1 Database UUID |
| `APP_TIMEZONE` | PHP timezone (default: `Asia/Kolkata`) |

Copy `.env.example` to `.env` for local development. `.env` is ignored by Git and Docker.

## Health Check

`/health.php` pings Cloudflare D1 and returns HTTP 200 JSON:

```json
{"status":"ok","database":"connected"}
```

## Deploying on Render (Docker)

1. Push this repository to GitHub (`main` branch).
2. In Render, create or redeploy your **Web Service** (`Docker` runtime, root `Dockerfile`).
3. Add your Cloudflare D1 variables under **Environment** (`Add from .env`).
4. Set **Health Check Path** to `/health.php`.
5. Deploy and verify `/`, `/admin/`, and `/health.php`.
