-- Sahayog database. Shared by the PHP website and the Java Admin Desk.
-- Run order: schema.sql, seed_demo.sql (setup.bat does both)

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
