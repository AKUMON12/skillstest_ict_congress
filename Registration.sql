-- UC ICT Congress Registration System Database
CREATE DATABASE IF NOT EXISTS uc_ict_congress;
USE uc_ict_congress;

CREATE TABLE IF NOT EXISTS registration (
    studnum VARCHAR(20) PRIMARY KEY,
    studcam VARCHAR(50),
    studFname VARCHAR(50),
    studLname VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attendad ENUM('Yes', 'No') DEFAULT 'No'
);

-- Sample data
INSERT IGNORE INTO registration VALUES 
('2345678', 'Banilad', 'Janeth', 'Borja', 400.00, 'No'),
('7654321', 'Mandaue', 'Ruby', 'Sumbra', 400.00, 'No'),
('0987654', 'Main', 'Roy', 'Perez', 400.00, 'No');