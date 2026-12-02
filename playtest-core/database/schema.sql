-- database/schema.sql (SQLite and MySQL compatible)
CREATE TABLE sessions (
	id INTEGER PRIMARY KEY,
	title VARCHAR(200) NOT NULL,
	platform VARCHAR(20) NOT NULL,
	starts_at DATETIME NOT NULL,
	capacity INTEGER NOT NULL CHECK (capacity > 0)
);

CREATE INDEX idx_sessions_starts_platform ON sessions (starts_at, platform);

CREATE TABLE signups (
	session_id INTEGER NOT NULL REFERENCES sessions (id) ON DELETE CASCADE,
	name VARCHAR(120) NOT NULL,
	email VARCHAR(190) NOT NULL,
	UNIQUE (session_id, email)
);