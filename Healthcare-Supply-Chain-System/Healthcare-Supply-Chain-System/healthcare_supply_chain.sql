
CREATE DATABASE IF NOT EXISTS healthcare_supply_chain;
USE healthcare_supply_chain;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'super_admin',
        'hospital_admin',
        'inventory_manager',
        'warehouse_staff',
        'pharmacist',
        'supplier',
        'logistics_staff'
    ) NOT NULL,
    phone VARCHAR(20),
    profile_image VARCHAR(255),
    status ENUM('active','inactive','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medical_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    reliability_score DECIMAL(5,2) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE warehouses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    warehouse_name VARCHAR(255) NOT NULL,
    location TEXT,
    capacity INT,
    temperature_status VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medical_supplies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supply_name VARCHAR(255) NOT NULL,
    category_id INT,
    supplier_id INT,
    warehouse_id INT,
    batch_number VARCHAR(100),
    quantity INT DEFAULT 0,
    unit_price DECIMAL(10,2),
    expiration_date DATE,
    storage_temperature VARCHAR(50),
    barcode VARCHAR(255),
    stock_status ENUM(
        'in_stock',
        'low_stock',
        'out_of_stock',
        'expired'
    ) DEFAULT 'in_stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES medical_categories(id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
);

CREATE TABLE inventory_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supply_id INT,
    user_id INT,
    action_type ENUM(
        'add',
        'update',
        'transfer',
        'remove',
        'expired'
    ),
    quantity INT,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (supply_id) REFERENCES medical_supplies(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE purchase_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_number VARCHAR(100),
    requested_by INT,
    supplier_id INT,
    total_amount DECIMAL(12,2),
    status ENUM(
        'pending',
        'approved',
        'rejected',
        'completed'
    ) DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
);

CREATE TABLE shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_code VARCHAR(100),
    supplier_id INT,
    warehouse_id INT,
    delivery_status ENUM(
        'pending',
        'in_transit',
        'delivered',
        'cancelled'
    ) DEFAULT 'pending',
    expected_delivery DATE,
    actual_delivery DATE,
    temperature_monitor VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
);

CREATE TABLE delivery_vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(255),
    plate_number VARCHAR(100),
    driver_name VARCHAR(255),
    cold_chain_supported BOOLEAN DEFAULT FALSE,
    status ENUM(
        'available',
        'on_delivery',
        'maintenance'
    ) DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alert_title VARCHAR(255),
    alert_message TEXT,
    alert_type ENUM(
        'low_stock',
        'expiration',
        'emergency',
        'shipment_delay',
        'temperature_issue'
    ),
    status ENUM('active','resolved') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    activity TEXT,
    ip_address VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (
    fullname,
    email,
    password,
    role
) VALUES (
    'System Administrator',
    'admin@healthcare.com',
    'admin123',
    'super_admin'
);
