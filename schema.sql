-- ============================================================
-- INSIGHT FORGE — FULL SCHEMA
-- Run after: DROP DATABASE insightforge; CREATE DATABASE insightforge …
-- Order matters: parent tables before children.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;   -- only for the CREATE pass; harmless on empty DB

-- ---------- 1. USERS & AUTH ----------
CREATE TABLE IF NOT EXISTS users (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name              VARCHAR(120)  NOT NULL,
  email             VARCHAR(254)  NOT NULL UNIQUE,
  password_hash     VARCHAR(255)  NOT NULL,
  phone             VARCHAR(40)   NULL,
  role              ENUM('customer','staff','admin') NOT NULL DEFAULT 'customer',
  email_verified_at TIMESTAMP     NULL,
  created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_resets (
  email      VARCHAR(254) NOT NULL PRIMARY KEY,
  token_hash VARCHAR(255) NOT NULL,
  expires_at TIMESTAMP    NOT NULL,
  INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessions (
  id         CHAR(64)     NOT NULL PRIMARY KEY,
  user_id    BIGINT UNSIGNED NOT NULL,
  expires_at TIMESTAMP    NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_expires (expires_at),
  CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 2. HOME PAGE CONTENT ----------
CREATE TABLE IF NOT EXISTS trust_items (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon       VARCHAR(60)  NOT NULL,
  title      VARCHAR(120) NOT NULL,
  subtitle   VARCHAR(200) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS services (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(120) NOT NULL,
  description VARCHAR(500) NOT NULL,
  image       VARCHAR(255) NOT NULL DEFAULT '',
  link_url    VARCHAR(255) NOT NULL DEFAULT '',
  link_label  VARCHAR(80)  NOT NULL DEFAULT '',
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_active_sort (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS why_points (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(160) NOT NULL,
  body       VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS how_steps (
  id        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  step_no   INT NOT NULL,
  title     VARCHAR(120) NOT NULL,
  body      VARCHAR(300) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS faqs (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  question   VARCHAR(255) NOT NULL,
  answer     TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 3. TEAM (home preview + team.html) ----------
CREATE TABLE IF NOT EXISTS team_members (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(120) NOT NULL,
  role         VARCHAR(160) NOT NULL,
  bio          VARCHAR(500) NOT NULL DEFAULT '',
  photo        VARCHAR(255) NOT NULL DEFAULT '',
  facebook     VARCHAR(255) NOT NULL DEFAULT '',
  twitter      VARCHAR(255) NOT NULL DEFAULT '',
  github       VARCHAR(255) NOT NULL DEFAULT '',
  rating       TINYINT UNSIGNED NOT NULL DEFAULT 3,   -- 0..5 stars
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  show_on_home TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 4. SHOP ----------
CREATE TABLE IF NOT EXISTS products (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(160) NOT NULL,
  price        DECIMAL(10,2) NOT NULL,
  image        VARCHAR(255) NOT NULL DEFAULT '',
  category     VARCHAR(60)  NOT NULL DEFAULT 'general',
  description  TEXT NULL,
  stock        INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  show_on_home TINYINT(1) NOT NULL DEFAULT 1,
  sort_order   INT NOT NULL DEFAULT 0,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_active_home (is_active, show_on_home, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_images (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  product_id BIGINT UNSIGNED NOT NULL,
  image      VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_pimg_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id    BIGINT UNSIGNED NULL,
  name       VARCHAR(120) NOT NULL,
  phone      VARCHAR(40)  NOT NULL,
  total      DECIMAL(10,2) NOT NULL DEFAULT 0,
  status     ENUM('new','confirmed','delivered','paid','cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id   BIGINT UNSIGNED NOT NULL,
  product_id BIGINT UNSIGNED NOT NULL,
  qty        INT NOT NULL DEFAULT 1,
  price      DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_items_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 5. SERVICES PAGE ----------
CREATE TABLE IF NOT EXISTS faults (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category     ENUM('apple','pc') NOT NULL,
  device_tag   VARCHAR(60)  NOT NULL,
  icon         VARCHAR(60)  NOT NULL,
  title        VARCHAR(160) NOT NULL,
  signs        VARCHAR(400) NOT NULL,
  what_we_do   VARCHAR(400) NOT NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  INDEX idx_cat_sort (category, is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS symptom_guide (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  symptom       VARCHAR(200) NOT NULL,
  possible_cause VARCHAR(300) NOT NULL,
  what_to_do    VARCHAR(400) NOT NULL,
  sort_order    INT NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 6. ABOUT PAGE ----------
CREATE TABLE IF NOT EXISTS lab_photos (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  image      VARCHAR(255) NOT NULL,
  caption    VARCHAR(160) NOT NULL,
  icon       VARCHAR(60)  NOT NULL DEFAULT 'fa fa-wrench',
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS lab_tools (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon       VARCHAR(60)  NOT NULL,
  title      VARCHAR(160) NOT NULL,
  body       VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS training_modes (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon       VARCHAR(60)  NOT NULL,
  title      VARCHAR(120) NOT NULL,
  body       VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS course_rates (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  mode        ENUM('online','physical') NOT NULL,
  icon        VARCHAR(60)  NOT NULL,
  duration    VARCHAR(60)  NOT NULL DEFAULT '3 months',
  days        VARCHAR(80)  NOT NULL,
  time_slot   VARCHAR(80)  NOT NULL,
  fee         DECIMAL(10,2) NOT NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS compliance_points (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  icon       VARCHAR(60)  NOT NULL,
  title      VARCHAR(160) NOT NULL,
  body       VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS client_care_steps (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  step_no    INT NOT NULL,
  title      VARCHAR(120) NOT NULL,
  body       VARCHAR(300) NOT NULL,
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 7. COURSES & ENROLLMENTS (enroll.html) ----------
CREATE TABLE IF NOT EXISTS courses (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(160) NOT NULL,
  description VARCHAR(500) NOT NULL,
  icon        VARCHAR(60)  NOT NULL DEFAULT 'fa fa-graduation-cap',
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS enrollments (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(120) NOT NULL,
  email          VARCHAR(254) NOT NULL,
  phone          VARCHAR(40)  NOT NULL,
  town           VARCHAR(120) NOT NULL DEFAULT '',
  course_id      BIGINT UNSIGNED NULL,
  course_label   VARCHAR(160) NOT NULL,
  mode           ENUM('online','physical') NOT NULL,
  preferred_start VARCHAR(7)  NOT NULL DEFAULT '',   -- "YYYY-MM"
  level          VARCHAR(80)  NOT NULL DEFAULT '',
  has_device     VARCHAR(80)  NOT NULL DEFAULT '',
  why            TEXT NULL,
  hear_about_us  VARCHAR(80)  NOT NULL DEFAULT '',
  status         ENUM('new','contacted','enrolled','declined') NOT NULL DEFAULT 'new',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at),
  CONSTRAINT fk_enrollments_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 8. BOOKINGS (home page) ----------
CREATE TABLE IF NOT EXISTS bookings (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  phone      VARCHAR(40)  NOT NULL,
  service    VARCHAR(120) NOT NULL,
  message    TEXT NULL,
  status     ENUM('new','contacted','done','cancelled') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- 9. SELL-A-DEVICE (sell.html) ----------
CREATE TABLE IF NOT EXISTS device_submissions (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name            VARCHAR(120) NOT NULL,
  phone           VARCHAR(40)  NOT NULL,
  email           VARCHAR(254) NOT NULL,
  device_type     VARCHAR(80)  NOT NULL,
  model           VARCHAR(160) NOT NULL,
  serial          VARCHAR(120) NOT NULL,
  year_bought     VARCHAR(8)   NOT NULL DEFAULT '',
  condition_label VARCHAR(80)  NOT NULL,
  fault_desc      TEXT NOT NULL,
  lock_status     VARCHAR(120) NOT NULL,
  accessories     VARCHAR(255) NOT NULL DEFAULT '',   -- CSV: "Charger,Original box"
  asking_price    VARCHAR(40)  NOT NULL DEFAULT '',
  handover        VARCHAR(120) NOT NULL,
  proof_type      VARCHAR(120) NOT NULL,
  payout_phone    VARCHAR(40)  NOT NULL,
  status          ENUM('new','reviewing','offered','bought','declined') NOT NULL DEFAULT 'new',
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status_created (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;