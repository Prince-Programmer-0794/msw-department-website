# Changelog — DKMS Portal
### Version 1.0.0 Stable Release Candidate (RC1)

---

## 🚀 [1.0.0-RC1] — 2026-07-17

This is the initial stable release candidate of the **Department Knowledge Management System (DKMS)** version 1.0. The platform is ready for production rollout.

### ➕ Implemented Functional Modules
*   **Authentication & Authorization**: Core secure login gate with brute-force protection tracking and lockout thresholds.
*   **User Management**: Complete RBAC users configuration table allowing Super Admins to allocate role levels and edit account records.
*   **Central Media Library**: Multi-file drag-and-drop file uploader with dynamic WebP resizing, image alt tagging, and asset classifications.
*   **Dashboard Console**: Aggregate overview metrics grid, Leaflet geoposition maps, dynamic charts, server health checks, and alerts.
*   **News & Notifications Manager**: Category classification announcements timeline with status toggles and banner selections.
*   **Events Calendar Planner**: Event booking timeline with chief guest parameters, registration forms, and printable summaries.
*   **Research Repository**: Mapped index registry for faculty publications (ISSN, UGC CARE status, and APA citations).
*   **Student Dissertation Registry**: Searchable database of student master's thesis metadata and searchable keywords.
*   **Adopted Village Directory**: Geolocation markers, demographic distributions, household densities, and developmental plans.
*   **Field Engagement Logbook**: Log details of student campaigns mapped to targeted villages, coordinator, and Sustainable Development Goals (SDGs).
*   **NGO Directory**: Active NGO alliances directory including FCRA status, CSR status, and MoU timelines.
*   **Student Achievements**: Wall of Fame student awards with featured highlights.
*   **Downloads Center**: Centralized syllabus formats, template guidelines, and form files.
*   **Digital Archive**: Historical collection records cataloged decade-wise since the department's founding in the 1970s.
*   **System settings**: Metadata administration controls and maintenance mode toggles.

### 🛡️ Security Hardening Remediations
*   **Administrative Access Gating**: Enforced strict Role-Based Access Control (RBAC) verification checks on all sensitive subpages, restricting access exclusively to `Super Admin` session roles.
*   **Form & Endpoints CSRF Guards**: Embedded unique CSRF tokens into every editor form and verified token states inside AJAX mutation routes.
*   **Stored XSS Defenses**: Patched client-side AJAX listing pages (cards, grids, tables) by escaping all dynamic database fields using a secure, custom JavaScript `escapeHTML()` wrapper.
*   **Password Algorithm Fallback**: Refactored password controls to check if the hosting platform supports `PASSWORD_ARGON2ID`. The system automatically falls back to `PASSWORD_BCRYPT` transparently to prevent hosting environment crashes.
*   **Upload Directory Hardening**: Configured `/uploads/.htaccess` rule matrices to block direct execution of script files and disabled directory index indexing.
*   **Central Security Headers**: Implemented a global dispatcher for Content-Security-Policy (CSP), clickjacking defenses (X-Frame-Options), MIME protection (X-Content-Type-Options), and HSTS directives.

### 🛠️ Compatibility & System Integration
*   Tested on **Apache 2.4 / PHP 8.1+ / MySQL 8.0** configurations typical of standard GoDaddy shared Linux plans.

### ⚠️ Known Limitations & Exclusions
*   No integrated video transcoding support; streaming audio/video formats must be compressed prior to upload.
*   Maps require an internet connection to fetch OpenStreetMap tile elements.
