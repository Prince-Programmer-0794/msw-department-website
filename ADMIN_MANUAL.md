# DKMS Administrative User Manual
### For the Head of Department (HOD) & Administrators

---

## 📊 1. Overview Control Dashboard
The **HOD Overview Control Panel** is the nerve center of the DKMS portal. 
*   **System Status Overview**: Displays indicators of write permissions on the server, upload path states, and server timing.
*   **Storage Usage Chart**: Tracks the remaining files allocation storage limits.
*   **Visual Metric Counts**: Summary cards displaying total publications, news posts, event counts, adopted village statistics, and fieldwork activities.
*   **Quick Action Shortcuts**: Single-click actions to upload files, publish news, log field engagement records, or create upcoming event timelines.

---

## 📂 2. Managing the Central Media Library
The Media Library manages all document files, images, PDFs, and thumbnails in the portal.
*   **File Uploads**: Drag and drop multiple files inside the upload zone or choose local files. The backend automatically converts images to WebP formats and generates compressed thumbnail options.
*   **Alt Tags & Category Settings**: Edit file meta descriptions, set category classifications (Syllabus, Publications, Event Poster), and write accessibility alt text.
*   **Asset Picker Integration**: Accessible directly within editors (e.g. News or Event creation) as a modal picker to prevent file redundancies.

---

## 📰 3. News & Notifications Management
Publish alerts, academic notifications, or placement announcements:
*   **Create Article**: Navigate to "News Manager" -> Click "Create News".
*   **Write Details**: Fill in the title, slug, publication date, category, and paste rich content into the editor area.
*   **Attach Banner**: Select an image cover directly from the Media Library picker.
*   **Status Toggles**: Save as `Draft` to edit later or select `Published` to output it to the public department timeline.

---

## 📢 4. Events & Calendar Timeline
Publish upcoming workshops, guest lectures, or conferences:
*   **Schedule Event**: Input title, dates, venues, timeline schedules (in JSON format), and registration links.
*   **Invite Chief Guests**: Input guest speaker credentials, organizations, summaries, and photo banners.
*   **Printable Event Reports**: After an event concludes, log participant demographics, summary descriptions, volunteer counts, and upload event reports & feedback rating scores.

---

## 🎓 5. Repository Sub-modules

### A. Research Repository & Publications
*   Faculty publications can be cataloged and index-linked to specific contributors.
*   Log journals, conference papers, or book chapters, defining publishers, index statuses (Scopus, UGC Care), citation formats, and link paths.

### B. Student Dissertation Registry
*   Record student master's thesis metadata, academic years, supervisor guidelines, and abstracts.
*   Search dissertations by student roll numbers, guides, or full-text keywords.

---

## 🏡 6. Adoption Schemes & Field Engagement Logbook

### A. Adopted Village Directory
*   Log demographics, household densities, population densities, location coordinates, historical summaries, and future developmental targets.

### B. Field Engagement Logs
*   Track student fieldwork campaigns.
*   Define the village, supervisor, program type, objectives, activity descriptions, outcomes, beneficiary headcounts, and check off the **Sustainable Development Goals (SDGs)** addressed.

---

## ⚙️ 7. System Administration & Backups

### A. User Management Panel (Super Admin Exclusive)
*   Manage system logins, configure role assignments (Super Admin, HOD, Faculty, Viewer), toggles user status activations, and triggers password resets.

### B. Database Backups
*   Super Admins can click the **Backup Database** shortcut inside the dashboard sidebar or quick actions.
*   The system dynamically executes a query stream and constructs a downloadable SQL backup file including full schemas and data seeds.
*   Store this database file in a secure local drive at regular intervals.
