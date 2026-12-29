CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  roll_no VARCHAR(10) NOT NULL UNIQUE,
  name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password CHAR(32) NOT NULL,          -- md5, only for the faulty program
  password_hash VARCHAR(255) NOT NULL
);
