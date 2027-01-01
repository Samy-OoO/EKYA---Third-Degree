-- Sahayog database. Shared by the PHP website and the Java Admin Desk.
-- Run order: schema.sql, seed_places.sql, seed_demo.sql (setup.bat does all three)

DROP DATABASE IF EXISTS sahayog;
CREATE DATABASE sahayog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sahayog;

CREATE TABLE organisations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    type        ENUM('ngo','club','ward') NOT NULL DEFAULT 'ngo',
    contact     VARCHAR(150),
    verified    TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    phone           VARCHAR(20),
    password_hash   VARCHAR(255) NOT NULL,
    role            ENUM('reporter','volunteer','coordinator','operator','admin') NOT NULL DEFAULT 'reporter',
    organisation_id INT NULL,
    email_verified  TINYINT(1) NOT NULL DEFAULT 0,
    verify_code     VARCHAR(10) NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organisation_id) REFERENCES organisations(id) ON DELETE SET NULL
);

CREATE TABLE volunteer_profiles (
    user_id     INT PRIMARY KEY,
    skills      VARCHAR(255) NOT NULL DEFAULT '',   -- comma list: medical,driving,rescue,cooking
    district    VARCHAR(60),
    available   TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE places (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    alt_names   VARCHAR(255) NOT NULL DEFAULT '',
    type        ENUM('local_level','district') NOT NULL,
    district    VARCHAR(60) NOT NULL,
    province    VARCHAR(30) NOT NULL,
    lat         DECIMAL(8,5) NOT NULL,
    lng         DECIMAL(8,5) NOT NULL,
    INDEX idx_places_district (district)
);

CREATE TABLE disaster_zones (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150) NOT NULL,
    disaster_type ENUM('flood','landslide','earthquake','fire','other') NOT NULL,
    district      VARCHAR(60) NOT NULL,
    active_from   DATE NOT NULL,
    active_to     DATE NULL,
    created_by    INT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- one row per message received, from any channel
CREATE TABLE messages (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    channel         ENUM('web','sms','paste','hotline','import') NOT NULL,
    raw_text        TEXT NOT NULL,
    reporter_id     INT NULL,
    contact_name    VARCHAR(100) NULL,   -- when reporting on behalf of someone
    contact_phone   VARCHAR(20) NULL,
    photo_path      VARCHAR(255) NULL,
    photo_hash      VARCHAR(16) NULL,    -- average hash, to spot reused images
    photo_taken_at  DATETIME NULL,       -- from EXIF, before we strip it
    lat             DECIMAL(8,5) NULL,
    lng             DECIMAL(8,5) NULL,
    ip_address      VARCHAR(45) NULL,
    hidden          TINYINT(1) NOT NULL DEFAULT 0,   -- admin moderation
    received_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_messages_photo_hash (photo_hash)
);

-- an incident is one real-world need; several messages can be merged into it
CREATE TABLE incidents (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    category        ENUM('request','people_affected','damage','help_offered','not_actionable') NOT NULL,
    needs           VARCHAR(100) NOT NULL DEFAULT '',  -- comma list: rescue,medical,food,shelter
    urgency         ENUM('critical','high','medium','low') NOT NULL DEFAULT 'low',
    place_id        INT NULL,
    people_count    INT NULL,
    trust_score     INT NOT NULL DEFAULT 50,
    status          ENUM('new','verified','assigned','on_the_way','resolved','fake') NOT NULL DEFAULT 'new',
    report_count    INT NOT NULL DEFAULT 1,
    summary         VARCHAR(255) NOT NULL,
    reporter_confirmed TINYINT(1) NOT NULL DEFAULT 0,
    version         INT NOT NULL DEFAULT 1,           -- optimistic locking
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (place_id) REFERENCES places(id) ON DELETE SET NULL,
    INDEX idx_incidents_status_urgency (status, urgency),
    INDEX idx_incidents_place (place_id),
    INDEX idx_incidents_created (created_at)
);

CREATE TABLE incident_messages (
    incident_id INT NOT NULL,
    message_id  INT NOT NULL,
    PRIMARY KEY (incident_id, message_id),
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
    FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE
);

CREATE TABLE predictions (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    message_id    INT NOT NULL,
    category      VARCHAR(30) NOT NULL,
    confidence    DECIMAL(5,4) NOT NULL,
    top_words     JSON NULL,
    model_version VARCHAR(30) NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE
);

CREATE TABLE status_history (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    incident_id INT NOT NULL,
    from_status VARCHAR(20) NULL,
    to_status   VARCHAR(20) NOT NULL,
    changed_by  INT NULL,
    note        VARCHAR(255) NULL,
    changed_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- why the trust score is what it is
CREATE TABLE trust_signals (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    incident_id INT NOT NULL,
    signal_name VARCHAR(50) NOT NULL,
    points      INT NOT NULL,
    reason      VARCHAR(255) NOT NULL,
    FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE
);

CREATE TABLE audit_log (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NULL,
    action      VARCHAR(50) NOT NULL,
    entity      VARCHAR(30) NULL,
    entity_id   INT NULL,
    ip          VARCHAR(45) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE rate_limits (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    limit_key   VARCHAR(100) NOT NULL,
    hit_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_rate_key_time (limit_key, hit_at)
);
