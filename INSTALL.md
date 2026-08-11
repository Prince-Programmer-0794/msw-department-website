# Installation & Deployment Guide
### DKMS Portal — GoDaddy Linux Shared Hosting

---

## 📋 System Requirements

*   **Operating System**: Linux Shared Hosting (GoDaddy or similar cPanel based server)
*   **Web Server**: Apache 2.4+
*   **PHP Version**: PHP 8.1 or higher (PHP 8.2 recommended)
*   **Database**: MySQL 8.0+ / MariaDB 10.4+
*   **PHP Extensions Required**: `pdo_mysql`, `gd` (image processing), `json`, `mbstring`, `openssl`

---

## 🚀 Step-by-Step Deployment Steps

### 1. Database Creation & Import
1. Log in to your **GoDaddy cPanel** account.
2. Under the **Databases** section, open the **MySQL® Database Wizard**.
3. Create a new database named (e.g. `dsw_dkms`).
4. Create a new database user (e.g. `dsw_user`) and generate a secure password.
5. Grant the user **All Privileges** on the created database.
6. Open **phpMyAdmin** from cPanel, select your database, and click the **Import** tab.
7. Choose the file located in `data/schema.sql` (or search for database schema SQL script in your directories) and click **Go** to build schemas.

### 2. File Uploading
1. Compress your project workspace directory (excluding local development configurations like `.git`) into a `.zip` file.
2. In GoDaddy cPanel, open the **File Manager** and navigate to your web root (`public_html` or target subdomain directory).
3. Upload the `.zip` archive and extract the files directly into the directory.

### 3. Environment Configuration (.env)
1. Inside the cPanel File Manager, locate `.env.example` in the directory root.
2. Rename `.env.example` to `.env`.
3. Edit `.env` and configure your database parameters:
   ```ini
   DB_HOST=localhost
   DB_USER=your_godaddy_db_user
   DB_PASS=your_godaddy_secure_password
   DB_NAME=your_godaddy_db_name

   APP_ENV=production
   DISPLAY_ERRORS=Off
   ```

### 4. Folder Permissions
GoDaddy Linux Shared Hosting web processes typically run under the owner's user account (using suPHP or FastCGI). Ensure the directories are configured with the following permissions:
*   Folders `/uploads/` and `/logs/` must be configured with permissions **`0755`** (or `0775` depending on server settings) to allow media file writes and error reporting.
*   All other files should be **`0644`**.
*   All other folders should be **`0755`**.

### 5. SSL & HTTPS Enforcement
1. In cPanel, navigate to **SSL/TLS Status** and confirm your domain's certificate is active (GoDaddy AutoSSL or Let's Encrypt).
2. Append the following Apache rewrite rules to your root `.htaccess` file to enforce SSL redirects:
   ```apache
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### 6. Email Configuration (SMTP)
Configure mail transfer parameters inside your `.env` file to support system dispatches (resets and invites) via GoDaddy's mail relays or Google SMTP relays:
```ini
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your_gmail_address@gmail.com
SMTP_PASS=your_app_specific_password
SMTP_FROM_NAME="DKMS Department Administrator"
```

---

## 🔑 Initial System Wizard Access

1. Open your browser and navigate to `https://yourdomain.com/admin/install.php` (or `install_system.php`).
2. Run the migration wizard to initialize default Super Admin and HOD login credentials.
3. Once installation completes successfully, **immediately delete** `admin/install.php` and `admin/install_system.php` files from your server to secure configurations.
