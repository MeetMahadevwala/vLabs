CREATE DATABASE IF NOT EXISTS labdb;

DROP USER IF EXISTS 'lab'@'localhost';
CREATE USER IF NOT EXISTS 'lab'@'%' IDENTIFIED BY 'lab123';

GRANT ALL PRIVILEGES ON labdb.* TO 'lab'@'%';
FLUSH PRIVILEGES;

USE labdb;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(50)
);

INSERT INTO users (username, password)
SELECT 'admin', 'admin123'
WHERE NOT EXISTS (
  SELECT 1 FROM users WHERE username='admin'
);
