CREATE USER 'campusapp'@'localhost' IDENTIFIED BY 'change-this';
GRANT SELECT, INSERT, UPDATE, DELETE ON campus.* TO 'campusapp'@'localhost';
