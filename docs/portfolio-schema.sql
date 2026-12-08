-- Run only against the dedicated portfolio database, never PDTV.
CREATE TABLE IF NOT EXISTS portfolio_records (
 id CHAR(32) PRIMARY KEY,
 revision INT UNSIGNED NOT NULL DEFAULT 1,
 draft MEDIUMTEXT NOT NULL,
 published MEDIUMTEXT NULL,
 archived TINYINT NOT NULL DEFAULT 0,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 published_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS portfolio_login_limit (
 bucket CHAR(64) PRIMARY KEY,
 attempts INT UNSIGNED NOT NULL,
 window_start BIGINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Additive v0.4 migration. Dedicated portfolio DB only. Back up first.
CREATE TABLE IF NOT EXISTS portfolio_media (
 id CHAR(32) PRIMARY KEY,
 record_id CHAR(32) NOT NULL,
 sha256 CHAR(64) NOT NULL,
 mime VARCHAR(32) NOT NULL,
 filename VARCHAR(180) NOT NULL,
 bytes INT UNSIGNED NOT NULL,
 body MEDIUMBLOB NOT NULL,
 UNIQUE KEY media_dedup(record_id,sha256),
 CONSTRAINT portfolio_media_record FOREIGN KEY(record_id) REFERENCES portfolio_records(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS portfolio_media_lock (
 id TINYINT PRIMARY KEY
) ENGINE=InnoDB;
INSERT IGNORE INTO portfolio_media_lock(id) VALUES (1);

CREATE TABLE IF NOT EXISTS portfolio_owner (
 id TINYINT PRIMARY KEY,
 config_anchor CHAR(64) NULL,
 password_hash VARCHAR(255) NULL,
 recovery_hash CHAR(64) NULL
) ENGINE=InnoDB;
INSERT IGNORE INTO portfolio_owner(id) VALUES(1);
