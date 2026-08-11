# System Backup & Recovery Manual
### DKMS Disaster Recovery Plan

---

## 💾 1. Backup Operations

To protect the system's operational continuity, backups of both the **relational database schema** and the **physical media library** must be performed on a regular schedule.

### A. Database Backups
1. **Administrative Exporter (Recommended)**:
   - Log in to the DKMS Portal as a `Super Admin`.
   - In the sidebar or dashboard quick actions, click **Backup Database**.
   - Save the downloaded `.sql` file in a secure local drive.
2. **cPanel Backup Wizard**:
   - Log in to your **GoDaddy cPanel** account.
   - Click the **Backup Wizard** under the Files section.
   - Select **MySQL Databases** and choose the database `dsw_dkms` to download.

### B. Media Library Backups
1. Log in to GoDaddy cPanel and open the **File Manager**.
2. Navigate to the root directory and locate the `/uploads/` folder.
3. Compress the folder into a `.zip` archive (e.g. `uploads_backup_YYYYMMDD.zip`).
4. Download the compressed file to your local backup system.

---

## 🔄 2. Restore & System Recovery

In the event of a hosting provider failure, database corruption, or system migration, follow these steps to restore the portal to an operational state:

### A. Database Recovery
1. Open GoDaddy cPanel and launch **phpMyAdmin**.
2. Select your target database `dsw_dkms`.
3. Check all existing tables, scroll to the bottom, and select **Drop** to clean the database.
4. Click the **Import** tab.
5. Click **Choose File**, select your latest SQL backup file (e.g., `dsw_dkms_backup_YYYYMMDD_HHMMSS.sql`), and click **Go**.

### B. Uploads Folder Recovery
1. Open the cPanel File Manager and navigate to the project directory root.
2. Delete the compromised or empty `/uploads/` directory if present.
3. Upload your compressed uploads backup file (`uploads_backup_YYYYMMDD.zip`).
4. Extract the folder directly into the directory root.
5. Verify folder permissions of `/uploads/` are configured to **`0755`** or **`0775`**.

### C. Configuration Verification
1. Confirm that `.env` in the root folder contains the correct database user credentials, names, and passwords.
2. Access the portal and log in to verify account status, news logs, adopted village coordinates, and media library attachments.
