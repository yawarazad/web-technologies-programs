CREATE TABLE members (id INT PRIMARY KEY, name VARCHAR(60) NOT NULL);
CREATE TABLE books (id INT PRIMARY KEY, title VARCHAR(100) NOT NULL, copies INT NOT NULL);
CREATE TABLE loans (
  book_id INT NOT NULL,
  member_id INT NOT NULL,
  issued_on DATE NOT NULL,
  returned_on DATE,
  PRIMARY KEY (book_id, member_id, issued_on),
  FOREIGN KEY (book_id) REFERENCES books (id),
  FOREIGN KEY (member_id) REFERENCES members (id)
);
