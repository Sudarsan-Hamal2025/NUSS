-- Database schema for Nepal Unified Government Services (NUSS)

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS nuss_db;
USE nuss_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Service categories table
CREATE TABLE service_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    requirements TEXT,
    process TEXT,
    documents_needed TEXT,
    fees VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE SET NULL
);

-- Government offices table
CREATE TABLE government_offices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category_id INT,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(150),
    working_hours VARCHAR(100),
    services_offered TEXT,
    location_lat DECIMAL(10, 8),
    location_lng DECIMAL(11, 8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE SET NULL
);

-- User service applications table
CREATE TABLE user_service_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    application_data JSON,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Insert default service categories
INSERT INTO service_categories (name, description) VALUES
('District Services (DAO)', 'Citizenship, Documentation, Local Services'),
('Transport Services', 'License, Registration, Vehicle Services'),
('Health Services', 'Hospital Info, Appointments, Health Records'),
('Education Services', 'School Info, Admissions, Certificates'),
('Job Portal', 'Government and private job listings'),
('Police Services', 'Nepal Police related services'),
('Area Services', 'District and local area services'),
('Medical Services', 'Healthcare and medical services'),
('Private Services', 'Private sector related services'),
('Route Services', 'Bus and flight ticket services');

-- Insert some sample services
INSERT INTO services (name, description, category_id, requirements, process, documents_needed, fees) VALUES
('Citizenship Application', 'Apply for Nepali citizenship', 1, 'Birth certificate, parents documents', 'Submit application, verification, approval', 'Birth certificate, citizenship of parents', 'Rs. 100'),
('Vehicle Registration', 'Register your vehicle with TMO', 2, 'Purchase documents, insurance', 'Submit documents, inspection, payment', 'Purchase invoice, insurance, address proof', 'Varies by vehicle type'),
('Health Card', 'Get health card for medical services', 3, 'Identity proof, address proof', 'Fill application, submit documents, verification', 'Identity card, address proof, photo', 'Free'),
('Education Certificate Verification', 'Verify education certificates', 4, 'Original certificate', 'Submit certificate, verification process', 'Original certificate, application form', 'Rs. 50 per certificate');