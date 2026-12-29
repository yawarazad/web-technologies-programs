CREATE DATABASE college CHARACTER SET utf8mb4;
USE college;

CREATE TABLE students (
  roll_no    VARCHAR(10) PRIMARY KEY,
  name       VARCHAR(60) NOT NULL,
  department VARCHAR(10) NOT NULL,
  marks      INT NULL CHECK (marks BETWEEN 0 AND 100)  -- NULL: absent
);

CREATE TABLE books (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  title  VARCHAR(100) NOT NULL,
  author VARCHAR(60)  NOT NULL,
  copies INT NOT NULL CHECK (copies >= 0)
);

CREATE TABLE issues (
  book_id   INT NOT NULL,
  roll_no   VARCHAR(10) NOT NULL,
  issued_on DATE NOT NULL,
  PRIMARY KEY (book_id, roll_no),
  FOREIGN KEY (book_id) REFERENCES books (id),
  FOREIGN KEY (roll_no) REFERENCES students (roll_no)
);

INSERT INTO students VALUES
  ('CS-101', 'Asha Verma', 'CSE', 82),   ('CS-102', 'Imran Khan', 'CSE', 74),
  ('CS-103', 'Kavya Rao', 'CSE', 91),    ('CS-104', 'Mohit Jain', 'CSE', NULL),
  ('IT-101', 'Neha Gupta', 'IT', 67),    ('IT-102', 'Ravi Kumar', 'IT', 58),
  ('IT-103', 'Sana Mir', 'IT', 88),      ('EC-101', 'Arjun Singh', 'ECE', 39),
  ('EC-102', 'Divya Nair', 'ECE', 71),   ('EC-103', 'Farhan Ali', 'ECE', 64),
  ('ME-101', 'Gurpreet Kaur', 'ME', 77), ('ME-102', 'Rahul Das', 'ME', 45);

INSERT INTO books (title, author, copies) VALUES
  ('Programming in C', 'A. Sharma', 2), ('Database Systems', 'R. Iyer', 1),
  ('Computer Networks', 'S. Bose', 0);

CREATE USER 'webapp'@'localhost' IDENTIFIED BY 'change-this';
GRANT SELECT, INSERT, UPDATE, DELETE ON college.* TO 'webapp'@'localhost';
