# DKMS Technical & Architecture Documentation
### System & Security Engineering Guide

---

## 🏗️ Architectural Framework
The Department Knowledge Management System (DKMS) is built using a clean, object-oriented Model-View-Controller (MVC) helper paradigm in native PHP, ensuring low overhead and fast execution under GoDaddy Linux Shared Hosting constraints.

```mermaid
graph TD
    User([Browser Client]) -->|Requests| SecurityHeaders[Security & CSP Gating]
    SecurityHeaders -->|Valid Request| Router[Physical Page Controllers /admin/*.php]
    Router -->|Queries| Controller[Controller Handlers /app/Controllers/]
    Controller -->|Fetches| DB[Database Helper /app/Helpers/Database Connection]
    DB -->|Executes SQL| MySQL[(MySQL Database)]
    Controller -->|Applies Security| SecurityHelper[Security CSRF/Session Helper]
    Controller -->|Applies Media| MediaHelper[Media Image Converter Helper]
    Controller -->|Renders JSON/HTML| Router
    Router -->|Sends HTML View| User
```

---

## 📁 Key Controllers & Helpers

### 1. Controllers (`app/Controllers/`)
*   **`AuthController`**: Processes login audits, password resets, session validations, and profile modifications.
*   **`DashboardController`**: Compiles metrics counts, storage allocations, activity logs, and system status charts.
*   **`SystemController`**: Handles administrative user creation, status locks, and role management.
*   **`MediaController`**: Processes media listings, folder updates, metadata edits, and category filters.

### 2. Helpers (`app/Helpers/`)
*   **`AuthHelper`**: Contains authentication checks, role-based authorization gating, rate-limiting, and client IP detection.
*   **`MediaHelper`**: Handles file transfers, validates MIME formats, resizes images, and converts files to WebP.

---

## 🔒 Security Architectures & Enforcements

### 1. Centralized HTTP Security Headers
All HTTP responses output strict security directives configured in `config/security.php`:
*   **Content-Security-Policy (CSP)**: Systematically locks script and style targets, blocking unauthorized cross-site scripts while enabling OpenStreetMap tiles, Leaflet, Bootstrap, and Google Fonts.
*   **X-Frame-Options (SAMEORIGIN)**: Defends against Clickjacking attacks while permitting local media picker iframe embeds.
*   **X-Content-Type-Options (nosniff)**: Eliminates browser-side MIME-type sniffing vulnerabilities.
*   **Strict-Transport-Security (HSTS)**: Enforces SSL connections for 1 year when running over active HTTPS.

### 2. Project-Wide CSRF Enforcement
*   Forms embed a hidden `<input type="hidden" name="csrf_token" value="...">` variable.
*   AJAX operations pass a `csrf_token` key inside their payload.
*   All controllers validate parameters before committing database updates using `validateCSRFToken()`.

### 3. Password Hashing Algorithm Resolver
To guarantee compatibility with standard shared hosting environments:
*   `AuthHelper::getPasswordAlgo()` dynamically checks if the hosting runtime environment supports `PASSWORD_ARGON2ID`.
*   If supported, it leverages Argon2id; otherwise, it falls back to `PASSWORD_BCRYPT` transparently.
*   Authenticating existing passwords remains fully compatible because PHP's native `password_verify()` parses the algorithm metadata prefix directly from the stored string.

### 4. Brute-Force Rate Limiting
*   `AuthHelper::checkRateLimit($ip)` logs and tracks failed login attempts.
*   If a threshold of **5 failed attempts** is exceeded within the lockout window, subsequent login requests from that IP address are blocked for **15 minutes**.

### 5. Audit Logging Control
*   The `audit_logs` table records system modifications.
*   Logs track the actor, action description, timestamp, IP address, and target module (e.g. Villages, Media, Settings), providing a permanent ledger of administrative mutations.
