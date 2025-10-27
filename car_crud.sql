
-- car_crud.sql
CREATE DATABASE IF NOT EXISTS car_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE car_db;

CREATE TABLE IF NOT EXISTS cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(100) NOT NULL,
  model VARCHAR(100) NOT NULL,
  year INT NOT NULL,
  color VARCHAR(50),
  price DECIMAL(10,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO cars (brand, model, year, color, price) VALUES
('Toyota','Corolla',2018,'Prata',65000.00),
('Honda','Civic',2016,'Preto',58000.00),
('Volkswagen','Gol',2014,'Branco',30000.00),
('Chevrolet','Onix',2020,'Vermelho',75000.00);