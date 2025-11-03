-- ========================================================
-- 🚗 Vehicle Rental Database Schema
-- Author: Yash + GPT
-- ========================================================

CREATE DATABASE IF NOT EXISTS vehicle_rental;
USE vehicle_rental;

-- ===================== USERS =====================
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================== VEHICLES =====================
CREATE TABLE vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(100) NOT NULL,
  model VARCHAR(100) NOT NULL,
  type ENUM('car', 'bike') NOT NULL,
  description TEXT,
  seats INT,
  price_per_day DECIMAL(10,2) NOT NULL,
  qty INT DEFAULT 1,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample vehicle data
INSERT INTO vehicles (brand, model, type, description, seats, price_per_day, qty, image)
VALUES
('Toyota', 'Corolla', 'car', 'Comfortable sedan, good for city and highway.', 5, 2400.00, 3, 'car1.jpeg'),
('Hyundai', 'Creta', 'car', 'SUV with high ground clearance.', 5, 3500.00, 2, 'car2.jpeg'),
('Bajaj', 'Pulsar', 'bike', 'Sporty commuter bike.', 2, 700.00, 5, 'bike1.jpeg');

-- ===================== BOOKINGS =====================
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);

-- ===================== REVIEWS =====================
CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  user_id INT NOT NULL,
  rating INT CHECK (rating >= 1 AND rating <= 5),
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
