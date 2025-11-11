-- Database setup for Job Portal
CREATE DATABASE IF NOT EXISTS job_portal;
USE job_portal;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    category VARCHAR(50),
    base_price DECIMAL(10,2) DEFAULT 0
);

-- Workers table
CREATE TABLE workers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    location VARCHAR(100),
    experience INT,
    rating DECIMAL(2,1) DEFAULT 0,
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    worker_id INT,
    service_id INT,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(15) NOT NULL,
    customer_address TEXT NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    special_requirements TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (worker_id) REFERENCES workers(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Insert default user
INSERT INTO users (email, password) VALUES ('2', '123');

-- Insert services
INSERT INTO services (name, slug, description, category, base_price) VALUES
('AC Repair', 'ac-repair', 'Air conditioning repair and maintenance services', 'Appliances', 500.00),
('Appliance Repair', 'appliance-repair', 'Repair services for all home appliances', 'Appliances', 300.00),
('Auto Mechanic', 'auto-mechanic', 'Car repair and maintenance services', 'Automotive', 800.00),
('Carpenter', 'carpenter', 'Woodwork, furniture making, and repairs', 'Construction', 600.00),
('Electric Workers', 'electric-workers', 'Electrical installation and repair services', 'Electrical', 400.00),
('Tailoring', 'tailoring', 'Custom clothing, repairs, and alterations', 'Fashion', 200.00),
('Plumbing', 'plumbing', 'All types of plumbing repairs and installation', 'Construction', 450.00),
('Cook / Chef', 'chef', 'Professional cooking and catering services', 'Culinary', 1000.00),
('Beauty Services', 'beauty-services', 'Makeup, hairstyling, and skincare', 'Personal Care', 350.00),
('Babysitting', 'babysitting', 'Childcare and babysitting services', 'Child Care', 250.00),
('Welding', 'welding', 'Metal welding and fabrication services', 'Construction', 700.00),
('Photographer', 'photographer', 'Event, portrait, and commercial photography', 'Media', 1500.00),
('Mehendi Artist', 'mehendi-artist', 'Traditional henna art for weddings and events', 'Art & Culture', 300.00),
('Home Tutor', 'home-tutor', 'Personalized tutoring sessions for all ages', 'Education', 400.00);

-- Insert sample workers
INSERT INTO workers (service_id, name, phone, location, experience, rating) VALUES
-- AC Repair workers
(1, 'Ravi Kumar', '9876543210', 'Hyderabad', 5, 4.8),
(1, 'Arjun Singh', '9123456780', 'Vijayawada', 3, 4.2),
(1, 'Sai Teja', '9012345678', 'Guntur', 4, 4.9),
-- Appliance Repair workers
(2, 'Vikram Reddy', '9876543211', 'Hyderabad', 6, 4.7),
(2, 'Kiran Kumar', '9123456781', 'Vijayawada', 4, 4.3),
(2, 'Rajesh Babu', '9012345679', 'Guntur', 5, 4.6),
-- Auto Mechanic workers
(3, 'Suresh Goud', '9876543212', 'Hyderabad', 8, 4.9),
(3, 'Ramesh Yadav', '9123456782', 'Vijayawada', 6, 4.4),
(3, 'Mahesh Kumar', '9012345680', 'Guntur', 7, 4.8);