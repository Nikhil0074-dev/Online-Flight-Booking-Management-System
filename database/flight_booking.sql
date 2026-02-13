-- Online Flight Booking Management System Database Schema
-- MySQL 8.x compatible

-- Create database
CREATE DATABASE IF NOT EXISTS flight_booking;
USE flight_booking;

-- Users table
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('passenger', 'admin') DEFAULT 'passenger',
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Airlines table
CREATE TABLE airlines (
    airline_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL,
    country VARCHAR(50),
    logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Flights table
CREATE TABLE flights (
    flight_id INT PRIMARY KEY AUTO_INCREMENT,
    airline_id INT NOT NULL,
    flight_number VARCHAR(20) UNIQUE NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    seats_available INT NOT NULL DEFAULT 150,
    aircraft_type VARCHAR(50),
    status ENUM('active', 'cancelled', 'delayed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (airline_id) REFERENCES airlines(airline_id) ON DELETE CASCADE
);

-- Bookings table
CREATE TABLE bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    seats_booked INT NOT NULL DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('confirmed', 'cancelled', 'pending') DEFAULT 'pending',
    passenger_name VARCHAR(100),
    passenger_email VARCHAR(150),
    passenger_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE
);

-- Payments table
CREATE TABLE payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'debit_card', 'paypal', 'bank_transfer') DEFAULT 'credit_card',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    transaction_id VARCHAR(100) UNIQUE,
    status ENUM('completed', 'failed', 'pending', 'refunded') DEFAULT 'pending',
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
);

-- Indexes for better performance
CREATE INDEX idx_flights_origin_destination ON flights(origin, destination);
CREATE INDEX idx_flights_departure ON flights(departure_time);
CREATE INDEX idx_bookings_user ON bookings(user_id);
CREATE INDEX idx_bookings_flight ON bookings(flight_id);
CREATE INDEX idx_payments_booking ON payments(booking_id);

-- Insert sample data

-- Sample airlines
INSERT INTO airlines (name, code, country) VALUES
('Air India', 'AI', 'India'),
('IndiGo', '6E', 'India'),
('SpiceJet', 'SG', 'India'),
('GoAir', 'G8', 'India'),
('Vistara', 'UK', 'India');

-- Sample users (passwords are hashed using password_hash in PHP)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@flightbooking.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger'), -- password: password
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger'); -- password: password

-- Sample flights
INSERT INTO flights (airline_id, flight_number, origin, destination, departure_time, arrival_time, price, seats_available) VALUES
(1, 'AI101', 'Delhi', 'Mumbai', '2024-01-15 08:00:00', '2024-01-15 10:00:00', 5500.00, 150),
(1, 'AI102', 'Mumbai', 'Delhi', '2024-01-15 11:00:00', '2024-01-15 13:00:00', 5500.00, 150),
(2, '6E201', 'Delhi', 'Bangalore', '2024-01-15 09:00:00', '2024-01-15 11:30:00', 4200.00, 180),
(2, '6E202', 'Bangalore', 'Delhi', '2024-01-15 12:00:00', '2024-01-15 14:30:00', 4200.00, 180),
(3, 'SG301', 'Delhi', 'Chennai', '2024-01-15 07:00:00', '2024-01-15 09:30:00', 3800.00, 160),
(3, 'SG302', 'Chennai', 'Delhi', '2024-01-15 10:00:00', '2024-01-15 12:30:00', 3800.00, 160),
(4, 'G8401', 'Mumbai', 'Bangalore', '2024-01-15 14:00:00', '2024-01-15 15:30:00', 3200.00, 140),
(4, 'G8402', 'Bangalore', 'Mumbai', '2024-01-15 16:00:00', '2024-01-15 17:30:00', 3200.00, 140),
(5, 'UK501', 'Delhi', 'Kolkata', '2024-01-15 06:00:00', '2024-01-15 08:30:00', 4800.00, 120),
(5, 'UK502', 'Kolkata', 'Delhi', '2024-01-15 09:00:00', '2024-01-15 11:30:00', 4800.00, 120);

-- Sample bookings
INSERT INTO bookings (user_id, flight_id, seats_booked, total_amount, status, passenger_name, passenger_email, passenger_phone) VALUES
(2, 1, 1, 5500.00, 'confirmed', 'John Doe', 'john@example.com', '9876543210'),
(3, 3, 2, 8400.00, 'confirmed', 'Jane Smith', 'jane@example.com', '9876543211');

-- Sample payments
INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES
(1, 5500.00, 'credit_card', 'TXN_001', 'completed'),
(2, 8400.00, 'paypal', 'TXN_002', 'completed');
