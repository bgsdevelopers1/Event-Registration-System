-- Cloudflare D1 (SQLite) Schema for Event Registration System with QR Code
-- NOTE: Do not wrap in BEGIN TRANSACTION / COMMIT; Cloudflare D1 manages transactions.

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  firstname TEXT NOT NULL,
  lastname TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  last_login TEXT DEFAULT NULL,
  type INTEGER NOT NULL DEFAULT 2 CHECK (type IN (1, 2)),
  date_added TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS event_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL UNIQUE,
  description TEXT NOT NULL DEFAULT '',
  venue TEXT NOT NULL DEFAULT '',
  limit_registration INTEGER NOT NULL DEFAULT 0 CHECK (limit_registration IN (0, 1)),
  datetime_start TEXT NOT NULL,
  datetime_end TEXT NOT NULL,
  limit_time REAL NOT NULL DEFAULT 0 CHECK (limit_time >= 0),
  user_id INTEGER NOT NULL,
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_update TEXT DEFAULT (datetime('now')),
  CHECK (datetime_end > datetime_start),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS event_audience (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  event_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  contact TEXT NOT NULL,
  email TEXT NOT NULL,
  remarks TEXT NOT NULL DEFAULT '',
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT (datetime('now')),
  FOREIGN KEY (event_id) REFERENCES event_list(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS registration_history (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  event_id INTEGER NOT NULL,
  audience_id INTEGER NOT NULL,
  user_id INTEGER NOT NULL,
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  UNIQUE (event_id, audience_id),
  FOREIGN KEY (event_id) REFERENCES event_list(id) ON DELETE CASCADE,
  FOREIGN KEY (audience_id) REFERENCES event_audience(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS system_info (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  meta_field TEXT NOT NULL UNIQUE,
  meta_value TEXT NOT NULL DEFAULT ''
);

-- Indexes
CREATE INDEX IF NOT EXISTS idx_event_list_user ON event_list (user_id);
CREATE INDEX IF NOT EXISTS idx_event_list_dates ON event_list (datetime_start, datetime_end);
CREATE INDEX IF NOT EXISTS idx_event_audience_event ON event_audience (event_id, name);
CREATE INDEX IF NOT EXISTS idx_reg_history_event ON registration_history (event_id, id);
CREATE INDEX IF NOT EXISTS idx_users_username ON users (username);

-- Seed Users with valid PHP bcrypt ($2y$) password hashes (idempotent)
-- Admin:     admin / admin123
-- Registrar: jsmith / jsmith
INSERT OR IGNORE INTO users (id, firstname, lastname, username, password, avatar, last_login, type, date_added, date_updated) VALUES
(1, 'Administrator', 'Admin', 'admin', '$2y$10$oxLu6EthxR3DFGu7oXUAeuun2QLvMAaa1QnRdf5p/0zBHuvdudy3W', 'uploads/1627261440_avatar.png', NULL, 1, '2026-12-20 09:00:00', '2026-12-20 09:00:00'),
(3, 'John', 'Smith', 'jsmith', '$2y$10$1N0dMMBJpQhEG.ejcBoyuOBM1OR.xo96K4rPtnqhIJGf/ytKjY5CW', 'uploads/1627264800_avatar.png', NULL, 2, '2026-12-20 09:05:00', '2026-12-20 09:05:00');

-- Seed Events with current/future dates (idempotent)
INSERT OR IGNORE INTO event_list (id, title, description, venue, limit_registration, datetime_start, datetime_end, limit_time, user_id, date_created, date_update) VALUES
(1, 'Annual Tech Summit 2027', 'Keynote talks, workshops, and live networking sessions for developers and product leaders.', 'Grand Auditorium Hall A', 0, '2027-01-15 09:00:00', '2027-01-15 17:00:00', 0, 3, '2026-12-28 10:00:00', '2026-12-28 10:00:00'),
(3, 'Startup Founders Meetup', 'Pitch showcase and founder Q&A with investors and mentors.', 'Innovation Center Room 202', 1, '2027-01-22 14:00:00', '2027-01-22 18:00:00', 30, 3, '2026-12-28 11:00:00', '2026-12-28 11:00:00');

-- Seed Event Audience (IDs 1 and 3 match existing QR PNGs in temp/)
INSERT OR IGNORE INTO event_audience (id, event_id, name, contact, email, remarks, status, date_created, date_updated) VALUES
(1, 1, 'Claire Blake', '09123456789', 'cblake@sample.com', 'VIP Guest', 0, '2026-12-28 12:00:00', '2026-12-28 12:00:00'),
(3, 1, 'Mike Williams', '09123654789', 'mwilliams@sample.com', 'Speaker', 0, '2026-12-28 12:15:00', '2026-12-28 12:15:00');

-- Seed Registration History (idempotent)
INSERT OR IGNORE INTO registration_history (id, event_id, audience_id, user_id, date_created) VALUES
(1, 1, 3, 3, '2026-12-29 10:00:00'),
(2, 1, 1, 3, '2026-12-29 10:05:00');

-- Seed System Info (idempotent)
INSERT OR IGNORE INTO system_info (meta_field, meta_value) VALUES
('name', 'Event Registration System with QR Code'),
('short_name', 'ERS-QR'),
('address', 'Mumbai, India'),
('contact', '+91 9876543210'),
('email', 'info@events.example.com'),
('fb_page', ''),
('logo', 'uploads/1627260420_checklist.jpg');
