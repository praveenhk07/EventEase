-- EventEase Database Schema
-- Created for MyEvents project
-- Date: March 10, 2026

-- Create the database
CREATE DATABASE IF NOT EXISTS event_db;
USE event_db;

-- Users table for storing user accounts
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    contact VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Upcoming events table for displaying available events
CREATE TABLE IF NOT EXISTS upcoming_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Booked events table for storing user event bookings
CREATE TABLE IF NOT EXISTS booked_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_type VARCHAR(100) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    location VARCHAR(255),
    guests INT,
    budget DECIMAL(10,2),
    requirements TEXT,
    catering VARCHAR(50),
    decoration VARCHAR(50),
    message TEXT,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contact messages table for storing user inquiries
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample admin user
INSERT INTO users (full_name, username, email, contact, password, role) VALUES
('Administrator', 'admin', 'admin@eventease.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample upcoming events
INSERT INTO upcoming_events (title, event_date, event_time, venue) VALUES
('Marathon 2026', '2026-05-15', '06:00:00', 'Central Park, New York'),
('Tech Conference 2026', '2026-06-20', '09:00:00', 'Convention Center, San Francisco'),
('Music Festival', '2026-07-10', '18:00:00', 'Outdoor Stadium, Los Angeles'),
('Corporate Summit', '2026-08-05', '10:00:00', 'Grand Hotel, Chicago');</content>
<parameter name="filePath">c:\xampp2\htdocs\MyEvents\events_database.sql