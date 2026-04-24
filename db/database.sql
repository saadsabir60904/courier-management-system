-- ============================================================
-- Courier Management System - Database Schema & Seed Data
-- ============================================================

CREATE DATABASE IF NOT EXISTS courier_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE courier_system;

-- ─── ADMINS ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── AGENTS ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS agents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    branch_city VARCHAR(100) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── USERS ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ─── COURIERS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS couriers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    consignment_no VARCHAR(20) NOT NULL UNIQUE,
    sender_name VARCHAR(100) NOT NULL,
    sender_address TEXT NOT NULL,
    sender_city VARCHAR(100) NOT NULL,
    sender_phone VARCHAR(20) NOT NULL,
    receiver_name VARCHAR(100) NOT NULL,
    receiver_address TEXT NOT NULL,
    receiver_city VARCHAR(100) NOT NULL,
    receiver_phone VARCHAR(20) NOT NULL,
    courier_type ENUM('standard','express','fragile','document') DEFAULT 'standard',
    delivery_date DATE,
    company VARCHAR(100),
    weight DECIMAL(8,2),
    charges DECIMAL(10,2),
    status ENUM('booked','in_transit','out_for_delivery','delivered') DEFAULT 'booked',
    agent_id INT UNSIGNED,
    created_by_role ENUM('admin','agent') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE SET NULL
);

-- ─── SMS LOGS ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS sms_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    courier_id INT UNSIGNED NOT NULL,
    type ENUM('from_to','delivery') NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (courier_id) REFERENCES couriers(id) ON DELETE CASCADE
);

-- ─── REPORTS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    generated_by INT UNSIGNED NOT NULL,
    role ENUM('admin','agent') NOT NULL,
    filter_type ENUM('date','city') NOT NULL,
    filter_value VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SEED DATA
-- ============================================================

-- ============================================================
-- DEFAULT PASSWORD FOR ALL SEED ACCOUNTS: Admin@1234
-- (All accounts below share the same bcrypt hash)
-- Admin login: username=admin  | password=Admin@1234
-- Agent logins: agent_karachi, agent_lahore, agent_islamabad | password=Admin@1234
-- User logins: use email (e.g. bilal@email.com)             | password=Admin@1234
-- ============================================================

-- Admin
INSERT INTO admins (username, password_hash, name, email) VALUES
('admin', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG', 'System Administrator', 'admin@couriersystem.com');

-- Agents: password = Admin@1234 (same hash for all)
INSERT INTO agents (username, password_hash, name, email, phone, branch_city, status) VALUES
('agent_karachi',   '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG', 'Imran Khan',    'imran@cms.com',    '0312-1234567', 'Karachi',    'active'),
('agent_lahore',    '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG', 'Sara Ahmed',    'sara@cms.com',     '0321-9876543', 'Lahore',     'active'),
('agent_islamabad', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG', 'Ali Hassan',    'ali@cms.com',      '0333-5556677', 'Islamabad',  'active');

-- Users: password = Admin@1234 (same hash for all)
INSERT INTO users (name, email, phone, password_hash) VALUES
('Muhammad Bilal',  'bilal@email.com',   '0311-1111111', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG'),
('Ayesha Siddiqui', 'ayesha@email.com',  '0322-2222222', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG'),
('Usman Tariq',     'usman@email.com',   '0333-3333333', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG'),
('Fatima Zahra',    'fatima@email.com',  '0344-4444444', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG'),
('Hassan Raza',     'hassan@email.com',  '0355-5555555', '$2y$12$WGSjM.gF7pF8O8.MBAO8mO7f3q3cRdXm8e1j4CvwNX6rqbI7YMJMG');

-- Sample Couriers
INSERT INTO couriers (consignment_no, sender_name, sender_address, sender_city, sender_phone, receiver_name, receiver_address, receiver_city, receiver_phone, courier_type, delivery_date, company, weight, charges, status, agent_id, created_by_role) VALUES
('CMS-2026-00001', 'Muhammad Bilal',  '12-A Street 5, DHA',         'Karachi',   '0311-1111111', 'Ayesha Siddiqui', '44 Gulberg III',          'Lahore',    '0322-2222222', 'express',  '2026-04-10', 'TCS Express',   1.5,  450.00, 'in_transit',       1, 'admin'),
('CMS-2026-00002', 'Usman Tariq',     '78 Johar Town',               'Lahore',    '0333-3333333', 'Hassan Raza',     'G-10 Markaz',            'Islamabad', '0355-5555555', 'standard', '2026-04-12', 'CMS Logistics', 2.0,  320.00, 'booked',           2, 'admin'),
('CMS-2026-00003', 'Fatima Zahra',    'F-8, Islamabad',              'Islamabad', '0344-4444444', 'Muhammad Bilal',  '15A PECHS Block 2',      'Karachi',   '0311-1111111', 'fragile',  '2026-04-09', 'SafeShip',      0.8,  780.00, 'out_for_delivery', 3, 'agent'),
('CMS-2026-00004', 'Hassan Raza',     'G-11 Sector 3, Islamabad',    'Islamabad', '0355-5555555', 'Usman Tariq',     '17 Model Town',          'Lahore',    '0333-3333333', 'document', '2026-04-08', 'QuickDoc',      0.2,  150.00, 'delivered',        3, 'agent'),
('CMS-2026-00005', 'Ayesha Siddiqui', 'Liberty Market, Lahore',      'Lahore',    '0322-2222222', 'Fatima Zahra',    'H-13 Gulshan Iqbal',     'Karachi',   '0344-4444444', 'standard', '2026-04-15', 'CMS Logistics', 3.2,  520.00, 'booked',           1, 'admin'),
('CMS-2026-00006', 'Muhammad Bilal',  '22 Clifton Block 4, Karachi', 'Karachi',   '0311-1111111', 'Ali Hassan',      'Blue Area, F-7',         'Islamabad', '0333-5556677', 'express',  '2026-04-11', 'TCS Express',   1.0,  600.00, 'in_transit',       1, 'agent'),
('CMS-2026-00007', 'Sara Ahmed',      '100 Canal Bank Rd, Lahore',   'Lahore',    '0321-9876543', 'Ayesha Siddiqui', '206 Tariq Road',         'Karachi',   '0322-2222222', 'standard', '2026-04-14', 'CMS Logistics', 4.5,  480.00, 'delivered',        2, 'admin'),
('CMS-2026-00008', 'Hassan Raza',     'I-10/3 Islamabad',            'Islamabad', '0355-5555555', 'Muhammad Bilal',  'Gulshan-e-Iqbal Block 7','Karachi',   '0311-1111111', 'fragile',  '2026-04-16', 'SafeShip',      2.5,  950.00, 'booked',           3, 'admin'),
('CMS-2026-00009', 'Usman Tariq',     'Defence Rd, Lahore',          'Lahore',    '0333-3333333', 'Fatima Zahra',    'Clifton Block 9',        'Karachi',   '0344-4444444', 'express',  '2026-04-13', 'TCS Express',   0.5,  350.00, 'in_transit',       2, 'agent'),
('CMS-2026-00010', 'Fatima Zahra',    'Sector F-6, Islamabad',       'Islamabad', '0344-4444444', 'Hassan Raza',     'Johar Town, Lahore',     'Lahore',    '0355-5555555', 'document', '2026-04-17', 'QuickDoc',      0.3,  180.00, 'out_for_delivery', 3, 'admin');

-- Sample SMS Logs
INSERT INTO sms_logs (courier_id, type, phone_number, message, sent_at) VALUES
(1, 'from_to',  '0311-1111111', 'Dear Muhammad Bilal, your courier CMS-2026-00001 has been booked and is now In Transit. Expected delivery: 10-Apr-2026.', '2026-04-07 10:00:00'),
(1, 'from_to',  '0322-2222222', 'Dear Ayesha Siddiqui, your parcel CMS-2026-00001 from Karachi is In Transit and will arrive by 10-Apr-2026.', '2026-04-07 10:01:00'),
(4, 'delivery', '0333-3333333', 'Dear Usman Tariq, your parcel CMS-2026-00004 has been DELIVERED successfully. Thank you for choosing CMS Logistics!', '2026-04-08 14:30:00'),
(7, 'delivery', '0322-2222222', 'Dear Ayesha Siddiqui, your parcel CMS-2026-00007 has been DELIVERED successfully. Thank you for choosing CMS Logistics!', '2026-04-08 16:00:00');
