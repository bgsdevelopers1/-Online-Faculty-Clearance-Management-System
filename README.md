# Online Faculty Clearance Management System

A full-stack PHP 8.2 web application for managing college faculty clearance workflows, requirement submissions, designee approvals, messaging notifications, and Personal Data Sheets (CS Form 212), backed by **Cloudflare D1 (SQLite)** and ready for **Render (Docker)** deployment.

---

## Key Features

- **Role-Based Portals (Strict Session & Role Isolation)**:
  - **Admin**: Manage faculty accounts (add, edit, view PDS & clearance status, deactivate, delete), filter by campus (`Talisay`, `Alijis`, `Binalbagan`, `Fortune Towne`) and department (`COE`, `CIT`, `SAS`, `CBMA`, `CFAC`, `IIT`), view cleared/inactive lists, add admin users, and manage clearance submission deadlines.
  - **Designee (30 Offices / Area Chairs)**: Review active faculty (filtered by course program for Area Chairmen), view/download submitted requirement files, approve or drop requirements, approve faculty clearance status, post custom clearance requirements, and send notifications to faculty.
  - **Faculty**: View real-time 15-signatory clearance certification status, update clearance validity date & mailing address, upload requirement documents per designee office, read designee notifications, update profile picture, and maintain a complete 8-section Personal Data Sheet (PDS).
- **Cloudflare D1 (SQLite) Integration**:
  - Parameterized `?` query bindings via `includes/D1Client.php` (`curl` primary + TLS `file_get_contents` stream fallback) and atomic `batch()` transactions.
- **Security Hardening**:
  - Bcrypt password hashing (`password_hash` / `password_verify`) with server-side verification for password changes.
  - `HttpOnly`, `SameSite=Lax`, proxy-aware `Secure` session cookies and `session_regenerate_id(true)` on login.
  - HTML output escaping via `e()`, validated file uploads in `requirements/`, and Apache `.htaccess` protection for `.env`, `schema.sql`, `includes/`, and `DATABASE/`.

---

## Seeded Demo Credentials

All seeded accounts use bcrypt hashes in `schema.sql` with default password **`1234`** (change passwords after deployment via the UI):

| Role | Login Identifier | Password | Portal Redirect |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `1234` | `production/admin1.php` |
| **Designee** | `accountant` *(or `supplyofficer`, `registrar`, `dean`, `hrm`, `head`, `areachairman_bsce`, etc.)* | `1234` | `production/designee.php` |
| **Faculty** | `1` *(or `2`, `3`, ..., `2222222`, `99`)* | `1234` | `production/faculty.php` |

---

## Local Development Setup

1. **Copy environment template**:
   ```bash
   cp .env.example .env
   ```
   Fill in your Cloudflare credentials in `.env`:
   ```env
   CF_ACCOUNT_ID=your_cloudflare_account_id
   CF_API_TOKEN=your_cloudflare_api_token
   CF_D1_DATABASE_ID=your_cloudflare_d1_database_id
   APP_ENV=development
   ```
2. **Initialize Cloudflare D1 Schema**:
   Execute `schema.sql` against your D1 database (via Wrangler `wrangler d1 execute <db-name> --remote --file=schema.sql` or Cloudflare Dashboard D1 Console).
3. **Run Local PHP Server**:
   ```bash
   php -S 127.0.0.1:8000
   ```
   Open `http://127.0.0.1:8000` and verify `http://127.0.0.1:8000/health.php` returns `{"status":"ok","database":"connected"}`.

---

## Deploying to Render (Docker)

1. Push this repository to GitHub (`main` branch).
2. In **Render Dashboard**, click **New +** -> **Web Service** (or **Blueprint** using `render.yaml`).
3. Connect the GitHub repository and select **Docker** runtime.
4. Set **Health Check Path** to `/health.php`.
5. Under **Environment** -> **Add from .env** (or **Environment Variables**), add:
   - `CF_ACCOUNT_ID`
   - `CF_API_TOKEN`
   - `CF_D1_DATABASE_ID`
   - `APP_ENV=production`
6. Deploy and verify `/health.php` returns HTTP `200`.

---

## Project Structure

```text
├── index.php                  # Public landing page & role login modal
├── health.php                 # D1 connectivity health check endpoint
├── connect.php                # D1 client + security bootstrap
├── schema.sql                 # SQLite schema & seed data for Cloudflare D1
├── Dockerfile                 # PHP 8.2 + Apache container with dynamic $PORT
├── render.yaml                # Render Docker service blueprint
├── .htaccess                  # Protects internal files & sets security headers
├── includes/
│   ├── env.php                # .env loader (non-overwriting)
│   ├── D1Client.php           # Cloudflare D1 REST API & PDO-compatible client
│   ├── security.php           # Sessions, role checks, XSS escaping, safe uploads
│   ├── admin_list_page.php    # Shared Admin list renderer
│   └── faculty_designee_page.php # Shared Faculty requirement page renderer
├── production/                # Authenticated Admin, Designee, and Faculty pages
├── requirements/              # Uploaded clearance documents & faculty photos
├── build/, css/, js/, vendors/, images/, img/, fonts/  # Frontend assets
```
