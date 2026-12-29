CREATE DATABASE shop CHARACTER SET utf8mb4;
USE shop;
CREATE TABLE customers (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE);
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL,
  price DECIMAL(10, 2) NOT NULL CHECK (price >= 0), stock INT NOT NULL CHECK (stock >= 0));
CREATE TABLE orders (id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL,
  ordered_at DATETIME NOT NULL DEFAULT (UTC_TIMESTAMP()),
  FOREIGN KEY (customer_id) REFERENCES customers (id));
CREATE TABLE order_items (order_id INT, product_id INT, quantity INT NOT NULL CHECK (quantity > 0),
  price DECIMAL(10, 2) NOT NULL,             -- price at the time of the order
  PRIMARY KEY (order_id, product_id),
  FOREIGN KEY (order_id) REFERENCES orders (id), FOREIGN KEY (product_id) REFERENCES products (id));
INSERT INTO customers (name, email) VALUES ('Asha Verma', 'asha@example.edu');
INSERT INTO products (name, price, stock) VALUES ('Pen', 10.50, 100), ('Notebook', 45, 40);
INSERT INTO orders (customer_id) VALUES (1);
INSERT INTO order_items VALUES (1, 1, 4, 10.50), (1, 2, 2, 45);
UPDATE products SET price = 12 WHERE id = 1;
SELECT o.id, c.name, SUM(i.quantity * i.price) AS total
FROM orders AS o JOIN customers AS c ON c.id = o.customer_id
JOIN order_items AS i ON i.order_id = o.id
GROUP BY o.id;
