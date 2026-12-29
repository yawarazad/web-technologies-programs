-- Sample data for the acceptance tests in SPEC.md. All people are invented.
-- '!' is not a valid hash, so nobody can log in until a password is set.
INSERT INTO users (id, roll_no, name, email, password_hash, role) VALUES
  (1, 'CS-101', 'Asha Verma',   'asha@example.edu',      '!', 'student'),
  (2, 'CS-102', 'Imran Khan',   'imran@example.edu',     '!', 'student'),
  (3, 'IT-101', 'Neha Gupta',   'neha@example.edu',      '!', 'student'),
  (4, 'IT-102', 'Ravi Kumar',   'ravi@example.edu',      '!', 'student'),
  (5, NULL,     'Event Office', 'organiser@example.edu', '!', 'organiser');

INSERT INTO events (id, title, category, venue, starts_at, capacity, status) VALUES
  (1, 'Web Design Workshop', 'technical', 'Lab 2',         '2027-02-10 04:30:00', 3,    'open'),
  (2, 'Annual Day',          'cultural',  'Main Ground',   '2027-03-05 11:30:00', NULL, 'open'),
  (3, 'Chess Tournament',    'sports',    'Common Room',   '2027-02-15 05:00:00', 2,    'open'),
  (4, 'Guest Lecture',       'technical', 'Seminar Hall',  '2027-02-20 06:00:00', 0,    'open'),
  (5, 'Coding Contest',      'technical', 'Lab 1',         '2027-02-12 04:30:00', 40,   'closed'),
  (6, 'Republic Day Run',    'sports',    'Main Gate',     '2027-01-26 01:30:00', 100,  'open');

INSERT INTO registrations (event_id, user_id, registered_at) VALUES
  (1, 1, '2027-01-20 05:00:00'), (1, 2, '2027-01-20 05:10:00'),
  (2, 1, '2027-01-21 06:00:00'),
  (3, 1, '2027-01-22 04:00:00'), (3, 2, '2027-01-22 04:05:00'),
  (6, 2, '2027-01-18 09:00:00');
