-- Campus event registration: tables (MySQL 8.4). Rules are in SPEC.md.
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  roll_no       VARCHAR(20)  UNIQUE,               -- NULL for organisers
  name          VARCHAR(80)  NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('student', 'organiser') NOT NULL DEFAULT 'student'
);

CREATE TABLE events (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  title     VARCHAR(120) NOT NULL,
  category  ENUM('technical', 'cultural', 'sports') NOT NULL,
  venue     VARCHAR(80)  NOT NULL,
  starts_at DATETIME     NOT NULL,                 -- UTC
  capacity  INT NULL CHECK (capacity >= 0),        -- 0: no seats, NULL: no limit
  status    ENUM('open', 'closed') NOT NULL DEFAULT 'open'
);

CREATE TABLE registrations (
  event_id      INT NOT NULL,
  user_id       INT NOT NULL,
  registered_at DATETIME NOT NULL DEFAULT (UTC_TIMESTAMP()),
  PRIMARY KEY (event_id, user_id),                 -- one registration per student
  FOREIGN KEY (event_id) REFERENCES events (id),
  FOREIGN KEY (user_id)  REFERENCES users (id)
);
