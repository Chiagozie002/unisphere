-- ==========================================================================
-- UniSphere database — PHASE 1 FOUNDATION (more tables are added per phase)
-- Import: mysql -u root -p < database.sql
-- ==========================================================================
CREATE DATABASE IF NOT EXISTS unisphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unisphere;

-- One account table for all three roles; role-specific data lives in profile tables.
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role          ENUM('business','lecturer','admin') NOT NULL,
  full_name     VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  phone         VARCHAR(20) NULL,
  password_hash VARCHAR(255) NOT NULL,
  avatar        VARCHAR(255) NULL,
  status        ENUM('pending','active','inactive','rejected') NOT NULL DEFAULT 'pending',
  must_change_password TINYINT(1) NOT NULL DEFAULT 0,   -- lecturers' first login
  deleted_at    DATETIME NULL,                           -- soft delete (Trash)
  deleted_by    INT UNSIGNED NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_role_status (role, status),
  INDEX idx_deleted (deleted_at)
) ENGINE=InnoDB;

-- Key/value site settings (name, contact info, upload limits, grading scale...).
CREATE TABLE settings (
  setting_key   VARCHAR(80) PRIMARY KEY,
  setting_value TEXT NULL,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES
 ('site_name','UniSphere'),
 ('max_upload_mb','10'),
 ('rank_min_reviews','5');

-- ==========================================================================
-- PHASE 2 — public content tables
-- ==========================================================================
CREATE TABLE business_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE businesses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL, description TEXT NOT NULL,
  image VARCHAR(255) NULL, whatsapp VARCHAR(20) NULL,           -- stored as 234XXXXXXXXXX
  status ENUM('pending','approved','rejected','inactive') NOT NULL DEFAULT 'pending',
  deleted_at DATETIME NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES business_categories(id),
  INDEX idx_pub (status, deleted_at, category_id)
) ENGINE=InnoDB;

CREATE TABLE products (   -- max 6 per business is enforced in the endpoint (Phase 4)
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, business_id INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL, description VARCHAR(500) NULL, price DECIMAL(12,2) NULL, image VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, business_id INT UNSIGNED NOT NULL,
  reviewer_name VARCHAR(80) NOT NULL, rating TINYINT UNSIGNED NOT NULL, body VARCHAR(1000) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
  CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5), INDEX idx_biz (business_id)
) ENGINE=InnoDB;

CREATE TABLE scholarship_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE scholarships (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, category_id INT UNSIGNED NOT NULL,
  title VARCHAR(160) NOT NULL, image VARCHAR(255) NULL, description VARCHAR(500) NOT NULL,
  eligibility TEXT NULL,                                   -- one requirement per line
  deadline DATE NOT NULL, apply_url VARCHAR(500) NOT NULL,
  status ENUM('active','expired') NOT NULL DEFAULT 'active',
  deleted_at DATETIME NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES scholarship_categories(id),
  INDEX idx_pub (status, deadline, deleted_at)
) ENGINE=InnoDB;

CREATE TABLE leaders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL, image VARCHAR(255) NULL,
  position VARCHAR(120) NOT NULL, organisation VARCHAR(120) NOT NULL, detail VARCHAR(160) NULL,
  status ENUM('major','minor') NOT NULL DEFAULT 'minor', deleted_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE landmarks (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(140) NOT NULL, image VARCHAR(255) NULL,
  directions TEXT NULL,                                    -- one step per line
  maps_url VARCHAR(500) NOT NULL, deleted_at DATETIME NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE resources (   -- course materials AND past questions in one structured table
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kind ENUM('material','past_question') NOT NULL,
  title VARCHAR(160) NOT NULL, course_title VARCHAR(160) NOT NULL, course_code VARCHAR(20) NOT NULL,
  level SMALLINT UNSIGNED NOT NULL, description VARCHAR(500) NULL,
  file_path VARCHAR(255) NOT NULL, original_name VARCHAR(255) NOT NULL,   -- stored vs display filename
  access ENUM('free','premium') NOT NULL DEFAULT 'free',                  -- admin-controlled; ready for payments
  uploader_id INT UNSIGNED NULL, uploader_name VARCHAR(120) NULL,         -- name kept if lecturer is deleted
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (uploader_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_find (kind, level, course_code)
) ENGINE=InnoDB;

INSERT INTO settings (setting_key, setting_value) VALUES ('grading_scale','{"A":5,"B":4,"C":3,"D":2,"E":1,"F":0}'); -- UNCONFIRMED, edit in admin settings

-- ==========================================================================
-- PHASE 3 — authentication support tables
-- ==========================================================================
CREATE TABLE login_attempts (   -- failed logins only; cleared on success; used for rate limiting
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL, ip VARCHAR(45) NOT NULL,
  attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email, attempted_at), INDEX idx_ip (ip, attempted_at)
) ENGINE=InnoDB;

CREATE TABLE admin_otps (       -- OTP stored hashed, never in plain text
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, code_hash VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL, attempts TINYINT UNSIGNED NOT NULL DEFAULT 0, resends TINYINT UNSIGNED NOT NULL DEFAULT 0,
  used TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, INDEX idx_user (user_id, used)
) ENGINE=InnoDB;

-- ==========================================================================
-- PHASE 4 — business review reports (shown to the admin in Phase 6)
-- ==========================================================================
CREATE TABLE review_reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, review_id INT UNSIGNED NOT NULL, business_id INT UNSIGNED NOT NULL,
  reason VARCHAR(500) NOT NULL, status ENUM('pending','under_review','resolved') NOT NULL DEFAULT 'pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
  FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
  UNIQUE KEY uq_review (review_id)         -- one report per review
) ENGINE=InnoDB;

-- ==========================================================================
-- PHASE 5 — verified email changes for lecturers
-- ==========================================================================
CREATE TABLE email_changes (   -- the old email stays active until the new one is verified
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, new_email VARCHAR(190) NOT NULL,
  token_hash CHAR(64) NOT NULL, expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, INDEX idx_token (token_hash)
) ENGINE=InnoDB;

-- ==========================================================================
-- PHASE 6 (part A) — admin: approvals, lecturer courses, activity log
-- ==========================================================================
ALTER TABLE businesses
  ADD COLUMN reviewed_by INT UNSIGNED NULL, ADD COLUMN reviewed_at DATETIME NULL,
  ADD COLUMN rejection_reason VARCHAR(300) NULL;                       -- rejections are recorded, not just flagged

CREATE TABLE lecturer_courses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, course_code VARCHAR(20) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, UNIQUE KEY uq_lc (user_id, course_code)
) ENGINE=InnoDB;

CREATE TABLE activity_log (   -- shown as "Recent activity" on the admin dashboard
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, admin_id INT UNSIGNED NULL, action VARCHAR(60) NOT NULL, detail VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL, INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- ==========================================================================
-- PHASE 6 (part B1) — content management support
-- ==========================================================================
ALTER TABLE scholarships ADD COLUMN deleted_by INT UNSIGNED NULL;      -- who moved it to Trash
ALTER TABLE leaders      ADD COLUMN deleted_by INT UNSIGNED NULL, ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE landmarks    ADD COLUMN deleted_by INT UNSIGNED NULL;

-- Initial configuration data (NOT sample records). Admins edit these lists in Settings (next update).
INSERT IGNORE INTO business_categories (name) VALUES ('Food'),('Fashion'),('Tech Services'),('Tutoring'),('Printing & Design'),('Housing'),('Other');
INSERT IGNORE INTO scholarship_categories (name) VALUES ('Undergraduate'),('Postgraduate'),('Industry'),('International'),('Other');
