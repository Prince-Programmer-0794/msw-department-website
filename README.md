# Department Knowledge Management System (DKMS) — v1.0.0
### PG & Research Department of Social Work (Aided), Sacred Heart College (Autonomous), Tirupattur

---

## 📋 Project Overview
The Department Knowledge Management System (DKMS) is a secure, institutional intranet and repository platform designed to collect, archive, and manage departmental assets, academic achievements, research publications, adopted village reports, field engagement logs, student dissertations, and news. 

It provides the Head of Department (HOD) and faculty members with aggregate oversight and administrative control panel views, while ensuring a secure, roles-gated, and audited operational flow.

---

## 🚀 Key Features

*   **Central Dashboard**: Visual aggregate charts, storage usage graphs, server configurations, and system alerts.
*   **Central Media Library**: High-performance drag-and-drop file uploader with dynamic WebP conversion, auto-thumbnailing, alt-tagging, and file classification.
*   **Dissertations & Research Repository**: Fully cataloged student dissertations and faculty publications indexed by supervisor, academic year, and searchable keywords.
*   **Adopted Villages & Field Engagements**: Geolocation-aware mapping (Leaflet.js) of villages and activities tracking Sustainable Development Goals (SDGs) and beneficiary demographics.
*   **News & Events Manager**: Academic notices and upcoming institutional calendar entries with chief guests and printable event reports.
*   **Digital Archive**: Categorized cataloging of decade-wise historical documents dating back to the department's founding.
*   **Secure Administration**: Complete user management panel with administrative role assignments (Super Admin, HOD, Faculty, Viewer), password resets, and dynamic brute-force rate-limiting.
*   **Compliance & Hardening**: Centralized Content Security Policy (CSP), CSRF protection tokens, XSS mitigation, secure cookies, and automated database backups.

---

## 🛠️ Technology Stack

*   **Backend**: PHP 8.1+ (Object-Oriented Architecture)
*   **Frontend**: HTML5, Vanilla JavaScript (ES6), Bootstrap 5.3 UI Components
*   **Database**: MySQL 8.0+ (InnoDB Engine, 3NF Normalized relational schema)
*   **Styling**: Vanilla CSS3 (Custom responsive layouts)
*   **Libraries**: Chart.js (Dashboard), Leaflet.js (Geospatial maps), SweetAlert2 (Interactive dialogs)
*   **Web Server Compatibility**: Apache 2.4+ (Standard GoDaddy Linux Shared Hosting compliant)

---

## 📂 Folder Structure

```text
dsw-website-final/
├── admin/                     # Administrative Panel & Sub-modules
│   ├── backup-db.php          # Database export utility
│   ├── dashboard.php          # HOD Central aggregate console
│   ├── users.php              # User control and RBAC panel
│   └── [modules].php          # Listing and editor files (faculty, villages, etc.)
├── app/                       # Backend Logic (MVC architecture)
│   ├── Controllers/           # Request and mutation handlers
│   └── Helpers/               # Security, authentication, and media wrappers
├── assets/                    # Static Assets (Images, Icons)
├── config/                    # Global Configuration files
│   ├── database.php           # PDO connection and .env parser
│   └── security.php           # Security headers, CSRF, and session wrappers
├── css/                       # Stylesheets (Bootstrap & overrides)
├── js/                        # Client-side routing scripts and components
├── logs/                      # Secure execution logs (php_errors.log)
├── uploads/                   # Writable destination directory for media
│   └── .htaccess              # Direct block of PHP executions
├── .env.example               # Environment variables configuration template
├── index.html                 # Main portal homepage
├── robots.txt                 # Search engine crawler policies
└── sitemap.xml                # XML Sitemap index
```

---

## ⚙️ Quick Installation

For full deployment instructions, please refer to [INSTALL.md](file:///d:/Dsw_Website%20Final/INSTALL.md).
1. Import `data/schema.sql` into your MySQL server.
2. Rename `.env.example` to `.env` and fill in DB host and SMTP options.
3. Access `/admin/install.php` to initialize default administrator accounts.

---

## 👥 User Roles

1.  **Super Admin**: Core system administration, user management, audit logs, and SQL database backups.
2.  **Department Admin (HOD)**: Operations aggregate oversight, content publication approvals, and editor actions.
3.  **Faculty / Editor**: Content logging (villages, field logs, publications, research, news).
4.  **Viewer / Student**: Read-only repository access.

---

## 🔐 Default Login (First Run)
*   **Super Admin User**: `superadmin`
*   **Default Password**: Generated during first run of `admin/install.php`. Please change immediately.

---

## 📜 License & Copyright
© 2026 PG & Research Department of Social Work, Sacred Heart College (Autonomous), Tirupattur. All rights reserved.
Licensed under proprietary institutional license.
