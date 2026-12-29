CREATE DATABASE IF NOT EXISTS pharmacy_db;
USE pharmacy_db;

CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    brand VARCHAR(100) DEFAULT NULL,
    dosage VARCHAR(80) DEFAULT NULL,
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    expiry_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO medicines
(medicine_name, category, brand, dosage, quantity, unit_price, expiry_date)
VALUES
('Paracetamol', 'Analgesic', 'Biogesic', '500 mg', 120, 2.50, '2027-12-31'),
('Cetirizine', 'Antihistamine', 'Allerkid', '10 mg', 60, 5.00, '2027-08-30'),
('Amoxicillin', 'Antibiotic', 'Generic', '500 mg', 40, 8.00, '2027-05-15'),
('Vitamin C', 'Vitamins', 'Ceelin', '500 mg', 85, 4.50, '2028-02-28');
