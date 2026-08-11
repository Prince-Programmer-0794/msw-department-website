# DKMS Database Schema Directory
### PG & Research Department of Social Work, Sacred Heart College (Autonomous), Tirupattur

---

## 🏗️ Structural Standards
1. **Third Normal Form (3NF)**: All tables are normalized, separating chief guests, keywords, and logs to eliminate redundancy.
2. **Naming Conventions**: Snake-case format is standard for all table names and columns.
3. **Auditing**: Operational tables include `created_at` (TIMESTAMP) and `updated_at` (TIMESTAMP) columns.
4. **Char Set & Collation**: Configured with `utf8mb4` and `utf8mb4_unicode_ci` to support special characters.

---

## 📊 Table Directories

### 1. `roles`
*   **Purpose**: Stores permissions and role labels for system users.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `role_name` (VARCHAR(50), UNIQUE, NOT NULL)
    *   `permissions` (JSON, NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)

### 2. `users`
*   **Purpose**: Manages system authentication accounts and user roles.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `email` (VARCHAR(150), UNIQUE, NOT NULL)
    *   `password_hash` (VARCHAR(255), NOT NULL)
    *   `name` (VARCHAR(100), NOT NULL)
    *   `role_id` (INT, Foreign Key, NOT NULL)
    *   `is_active` (TINYINT(1), Default 1)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**: `role_id` REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 3. `faculties`
*   **Purpose**: Stores profiles and portfolios for faculty members.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `user_id` (INT, UNIQUE, Foreign Key)
    *   `designation` (VARCHAR(100), NOT NULL)
    *   `qualification` (VARCHAR(150), NOT NULL)
    *   `specialization` (VARCHAR(150), NOT NULL)
    *   `joining_date` (DATE, NOT NULL)
    *   `retiring_date` (DATE, NULL)
    *   `orcid_id` (VARCHAR(50), UNIQUE, NULL)
    *   `scholar_link` (VARCHAR(255), NULL)
    *   `bio` (TEXT, NULL)
    *   `profile_image_url` (VARCHAR(255), NULL)
    *   `status` (ENUM('active', 'retired', 'alumni'), Default 'active')
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**: `user_id` REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 4. `batches`
*   **Purpose**: Manages student academic intake groupings.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `batch_name` (VARCHAR(50), UNIQUE, NOT NULL)
    *   `start_year` (INT, NOT NULL)
    *   `end_year` (INT, NOT NULL)

### 5. `students`
*   **Purpose**: Database of enrolled MSW students.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `user_id` (INT, UNIQUE, Foreign Key, NULL)
    *   `roll_no` (VARCHAR(20), UNIQUE, NOT NULL)
    *   `name` (VARCHAR(100), NOT NULL)
    *   `batch_id` (INT, Foreign Key, NOT NULL)
    *   `specialization_stream` (ENUM('HRM', 'CD', 'YD', 'MP'), NOT NULL)
    *   `phone_number` (VARCHAR(20), NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**: 
    *   `user_id` REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    *   `batch_id` REFERENCES `batches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 6. `villages`
*   **Purpose**: Profiles villages adopted or monitored under developmental schemes.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `village_name` (VARCHAR(100), UNIQUE, NOT NULL)
    *   `block_name` (VARCHAR(100), NOT NULL)
    *   `taluk` (VARCHAR(100), NOT NULL)
    *   `district` (VARCHAR(100), NOT NULL)
    *   `latitude` / `longitude` (DECIMAL)
    *   `population` / `households` (INT, Default 0)
    *   `history` / `future_plans` (TEXT, NULL)
    *   `profile_image_url` (VARCHAR(255), NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)

### 7. `ngos`
*   **Purpose**: NGO partner alliances.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `ngo_name` (VARCHAR(150), UNIQUE, NOT NULL)
    *   `registration_no` (VARCHAR(100), NULL)
    *   `director_name` (VARCHAR(100), NOT NULL)
    *   `focus_areas` (JSON, NOT NULL)
    *   `contact_email` (VARCHAR(100), NULL)
    *   `contact_phone` (VARCHAR(20), NULL)
    *   `website_url` (VARCHAR(255), NULL)
    *   `address` (TEXT, NOT NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)

### 8. `ngo_mous`
*   **Purpose**: Tracks Memorandums of Understanding (MoU) details and timelines.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `ngo_id` (INT, Foreign Key, NOT NULL)
    *   `start_date` / `end_date` (DATE, NOT NULL)
    *   `mou_pdf_url` (VARCHAR(255), NOT NULL)
*   **Relationships**: `ngo_id` REFERENCES `ngos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 9. `events`
*   **Purpose**: Stores institutional event details.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `event_title` / `event_slug` (VARCHAR(255), UNIQUE, NOT NULL)
    *   `event_date` (DATE, NOT NULL)
    *   `event_time` (TIME, NULL)
    *   `location` (VARCHAR(255), NOT NULL)
    *   `poster_url` (VARCHAR(255), NULL)
    *   `schedule_timeline` (JSON, NULL)
    *   `registration_link` / `feedback_form_url` (VARCHAR(255), NULL)
    *   `status` (ENUM('upcoming', 'completed', 'cancelled'), Default 'upcoming')
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)

### 10. `event_chief_guests`
*   **Purpose**: Profiles guests invited to events (one-to-many relationship).
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `event_id` (INT, Foreign Key, NOT NULL)
    *   `guest_name` (VARCHAR(100), NOT NULL)
    *   `designation` / `organization` (VARCHAR(150), NOT NULL)
    *   `profile_summary` (TEXT, NULL)
    *   `photo_url` (VARCHAR(255), NULL)
*   **Relationships**: `event_id` REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 11. `event_reports`
*   **Purpose**: Holds completed event summaries and feedback metrics.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `event_id` (INT, UNIQUE, Foreign Key, NOT NULL)
    *   `summary_report` (TEXT, NOT NULL)
    *   `participants_count` (INT, Default 0)
    *   `activities` (TEXT, NOT NULL)
    *   `report_pdf_url` / `attendance_pdf_url` (VARCHAR(255), NULL)
    *   `feedback_average_rating` (DECIMAL(3,2), NULL)
*   **Relationships**: `event_id` REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 12. `event_downloads`
*   **Purpose**: Mapped templates or resources associated with events.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `event_id` (INT, Foreign Key, NOT NULL)
    *   `file_title` (VARCHAR(150), NOT NULL)
    *   `file_path` (VARCHAR(255), NOT NULL)
    *   `download_count` (INT, Default 0)
*   **Relationships**: `event_id` REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 13. `gallery_albums`
*   **Purpose**: Media photo gallery albums.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `album_name` (VARCHAR(150), NOT NULL)
    *   `description` (TEXT, NULL)
    *   `cover_photo_url` (VARCHAR(255), NULL)
    *   `event_id` / `village_id` (INT, Foreign Key, NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**:
    *   `event_id` REFERENCES `events` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    *   `village_id` REFERENCES `villages` (`id`) ON DELETE SET NULL ON UPDATE CASCADE.

### 14. `gallery_photos`
*   **Purpose**: Mapped photo elements inside albums.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `album_id` (INT, Foreign Key, NOT NULL)
    *   `photo_url` (VARCHAR(255), NOT NULL)
    *   `caption` (VARCHAR(255), NULL)
*   **Relationships**: `album_id` REFERENCES `gallery_albums` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 15. `research_areas`
*   **Purpose**: Taxonomy classification lookup for publications.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `area_name` (VARCHAR(100), UNIQUE, NOT NULL)

### 16. `keywords`
*   **Purpose**: Indexing tags for research papers and publications.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `keyword_name` (VARCHAR(100), UNIQUE, NOT NULL)

### 17. `student_dissertations`
*   **Purpose**: Tracks master's degree student dissertations.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` (VARCHAR(255), NOT NULL)
    *   `student_id` (INT, Foreign Key, NOT NULL)
    *   `guide_id` (INT, Foreign Key, NOT NULL)
    *   `academic_year` (VARCHAR(10), NOT NULL)
    *   `research_area_id` (INT, Foreign Key, NOT NULL)
    *   `abstract` (TEXT, NOT NULL)
    *   `pdf_file_path` (VARCHAR(255), NOT NULL)
    *   `citation_apa` (TEXT, NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**:
    *   `student_id` REFERENCES `students` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `guide_id` REFERENCES `faculties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `research_area_id` REFERENCES `research_areas` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 18. `dissertation_keywords` (Junction Table)
*   **Purpose**: Connects dissertations and keywords.
*   **Fields**:
    *   `dissertation_id` (INT, Foreign Key, Primary Key)
    *   `keyword_id` (INT, Foreign Key, Primary Key)
*   **Relationships**:
    *   `dissertation_id` REFERENCES `student_dissertations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    *   `keyword_id` REFERENCES `keywords` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 19. `student_publications`
*   **Purpose**: Scholarly publications authored by students.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` (VARCHAR(255), NOT NULL)
    *   `student_id` (INT, Foreign Key, NOT NULL)
    *   `co_author_faculty_id` (INT, Foreign Key, NULL)
    *   `journal_name` (VARCHAR(255), NOT NULL)
    *   `issn` / `volume_issue` (VARCHAR(50), NULL)
    *   `publication_date` (DATE, NOT NULL)
    *   `citation_link` / `pdf_url` (VARCHAR(255), NULL)
*   **Relationships**:
    *   `student_id` REFERENCES `students` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `co_author_faculty_id` REFERENCES `faculties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE.

### 20. `faculty_publications`
*   **Purpose**: Research and books authored by faculty members.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `faculty_id` (INT, Foreign Key, NOT NULL)
    *   `title` (VARCHAR(255), NOT NULL)
    *   `co_authors` (TEXT, NULL)
    *   `publication_type` (ENUM('journal', 'book_chapter', 'book', 'conference_paper'))
    *   `journal_or_publisher` (VARCHAR(255), NOT NULL)
    *   `issn_isbn` / `volume_issue` (VARCHAR(50), NULL)
    *   `publication_date` (DATE, NOT NULL)
    *   `index_type` (SET('UGC_CARE', 'Scopus', 'Web_of_Science', 'None'), Default 'None')
    *   `citation_apa` (TEXT, NULL)
    *   `link_url` / `pdf_file_path` (VARCHAR(255), NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**: `faculty_id` REFERENCES `faculties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 21. `publication_keywords` (Junction Table)
*   **Purpose**: Mapped tags of faculty publications.
*   **Fields**:
    *   `publication_id` (INT, Foreign Key, Primary Key)
    *   `keyword_id` (INT, Foreign Key, Primary Key)
*   **Relationships**:
    *   `publication_id` REFERENCES `faculty_publications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    *   `keyword_id` REFERENCES `keywords` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 22. `field_work_records`
*   **Purpose**: Logs developmental fieldwork site logs.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `village_id` (INT, Foreign Key, NOT NULL)
    *   `date` (DATE, NOT NULL)
    *   `batch_id` (INT, Foreign Key, NOT NULL)
    *   `supervisor_faculty_id` (INT, Foreign Key, NOT NULL)
    *   `programme_type` (VARCHAR(150), NOT NULL)
    *   `objectives` / `activities` / `reflection` / `outcome` / `future_followup` (TEXT)
    *   `beneficiaries_count` (INT, Default 0)
    *   `report_pdf_url` (VARCHAR(255), NULL)
    *   `sdgs_list` (JSON, NOT NULL)
    *   `latitude` / `longitude` (DECIMAL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**:
    *   `village_id` REFERENCES `villages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `batch_id` REFERENCES `batches` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `supervisor_faculty_id` REFERENCES `faculties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 23. `field_work_students` (Junction Table)
*   **Purpose**: Connects fieldwork records and students who attended.
*   **Fields**:
    *   `field_work_id` (INT, Foreign Key, Primary Key)
    *   `student_id` (INT, Foreign Key, Primary Key)
*   **Relationships**:
    *   `field_work_id` REFERENCES `field_work_records` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
    *   `student_id` REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 24. `group_work_records`
*   **Purpose**: Logs reports of students' group work assignments.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `student_id` (INT, Foreign Key, NOT NULL)
    *   `target_group` (VARCHAR(150), NOT NULL)
    *   `sessions_count` (INT, NOT NULL)
    *   `objectives` / `outcomes` (TEXT, NOT NULL)
    *   `session_reports_pdf_url` (VARCHAR(255), NOT NULL)
*   **Relationships**: `student_id` REFERENCES `students` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 25. `case_work_records`
*   **Purpose**: logs casework files and records.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `student_id` (INT, Foreign Key, NOT NULL)
    *   `case_code` (VARCHAR(50), UNIQUE, NOT NULL)
    *   `age` (INT, NOT NULL)
    *   `gender` (ENUM('male', 'female', 'other'), NOT NULL)
    *   `problem_definition` / `interventions` / `outcome` (TEXT, NOT NULL)
    *   `session_count` (INT, Default 0)
    *   `case_study_pdf_url` (VARCHAR(255), NOT NULL)
*   **Relationships**: `student_id` REFERENCES `students` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 26. `community_projects`
*   **Purpose**: Developmental projects in adopted villages.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `project_title` (VARCHAR(255), NOT NULL)
    *   `description` / `outcomes` (TEXT, NOT NULL)
    *   `budget` (DECIMAL, Default 0.00)
    *   `duration_weeks` (INT, NOT NULL)
    *   `village_id` (INT, Foreign Key, NOT NULL)
    *   `ngo_id` (INT, Foreign Key, NULL)
    *   `coordinator_faculty_id` (INT, Foreign Key, NOT NULL)
*   **Relationships**:
    *   `village_id` REFERENCES `villages` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
    *   `ngo_id` REFERENCES `ngos` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
    *   `coordinator_faculty_id` REFERENCES `faculties` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 27. `extension_activities`
*   **Purpose**: Community extension awareness drives.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `activity_title` (VARCHAR(255), NOT NULL)
    *   `date` (DATE, NOT NULL)
    *   `location` (VARCHAR(255), NOT NULL)
    *   `activities_conducted` / `objective` / `outcome` (TEXT, NOT NULL)
    *   `participants_count` / `volunteer_hours` (INT, Default 0)
    *   `report_pdf_url` (VARCHAR(255), NULL)

### 28. `news`
*   **Purpose**: Portal announcements and stories.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` / `slug` (VARCHAR(200), UNIQUE, NOT NULL)
    *   `content` (TEXT, NOT NULL)
    *   `thumbnail_url` (VARCHAR(255), NULL)
    *   `category` (ENUM('academic', 'placement', 'extracurricular'))
    *   `publish_date` (DATE, NOT NULL)
    *   `status` (ENUM('draft', 'published'), Default 'draft')
    *   `created_by_user_id` (INT, Foreign Key, NOT NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
    *   `deleted_at` (TIMESTAMP, NULL)
*   **Relationships**: `created_by_user_id` REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE.

### 29. `annual_reports`
*   **Purpose**: Department annual report metadata.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `academic_year` (VARCHAR(10), UNIQUE, NOT NULL)
    *   `report_summary` (TEXT, NULL)
    *   `report_pdf_url` (VARCHAR(255), NOT NULL)

### 30. `newsletters`
*   **Purpose**: Published PDF newsletters.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` (VARCHAR(150), NOT NULL)
    *   `volume` / `issue` (INT, NOT NULL)
    *   `publication_date` (DATE, NOT NULL)
    *   `pdf_url` (VARCHAR(255), NOT NULL)
    *   `cover_image_url` (VARCHAR(255), NULL)
*   **Constraints**: Combination of `volume` and `issue` must be UNIQUE.

### 31. `downloads`
*   **Purpose**: Direct download files (forms, templates).
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` (VARCHAR(150), NOT NULL)
    *   `file_path` (VARCHAR(255), NOT NULL)
    *   `category` (ENUM('syllabus', 'forms', 'materials'))
    *   `download_count` (INT, Default 0)
    *   `is_restricted` (TINYINT(1), Default 0)

### 32. `student_achievements`
*   **Purpose**: Tracks students' sports and academic awards.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `student_id` (INT, Foreign Key, NOT NULL)
    *   `title` (VARCHAR(200), NOT NULL)
    *   `category` (ENUM('academic', 'sports', 'extracurricular'))
    *   `date_achieved` (DATE, NOT NULL)
    *   `description` (TEXT, NULL)
    *   `certificate_file_url` (VARCHAR(255), NULL)
    *   `is_featured` (TINYINT(1), Default 0)
*   **Relationships**: `student_id` REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE.

### 33. `visitor_logs`
*   **Purpose**: Logs visitor requests for analytics reporting.
*   **Fields**:
    *   `id` (BIGINT, Primary Key, Auto-increment)
    *   `ip_hash` (VARCHAR(64), NOT NULL)
    *   `request_url` / `referrer` (VARCHAR(255))
    *   `search_query` (VARCHAR(150))
    *   `device_type` (VARCHAR(50))
    *   `visited_at` (TIMESTAMP)

### 34. `site_settings`
*   **Purpose**: System configurations.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `meta_title` (VARCHAR(100))
    *   `meta_description` (VARCHAR(255))
    *   `facebook_url` / `instagram_url` / `linkedin_url` (VARCHAR(255))
    *   `is_maintenance_mode` (TINYINT(1), Default 0)

### 35. `digital_archives`
*   **Purpose**: PDF and images mapping the decades-long history of the department.
*   **Fields**:
    *   `id` (INT, Primary Key, Auto-increment)
    *   `title` (VARCHAR(200), NOT NULL)
    *   `description` (TEXT, NULL)
    *   `decade` (ENUM('1970s', '1980s', '1990s', '2000s', '2010s', '2020s'))
    *   `file_url` (VARCHAR(255), NOT NULL)
    *   `file_type` (ENUM('image', 'pdf', 'document'))
    *   `historical_date` (DATE, NULL)
    *   `tags_json` (JSON, NULL)
    *   `created_at` / `updated_at` (TIMESTAMP)
