<?php
// Database setup script for PoultryPro
// Run this script once to set up your database

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Create connection without database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to MySQL successfully.<br>";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS PoultryFarm";
    $pdo->exec($sql);
    echo "Database 'PoultryFarm' created successfully.<br>";
    
    // Select the database
    $pdo->exec("USE PoultryFarm");
    
    // Create tables
    $tables = [
        // Users table for authentication
        "CREATE TABLE IF NOT EXISTS Users (
            user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'staff') DEFAULT 'staff',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        // Flocks table
        "CREATE TABLE IF NOT EXISTS Flocks (
            flock_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            breed VARCHAR(100) NOT NULL,
            total_birds INT(11) NOT NULL,
            start_date DATE NOT NULL,
            age_weeks INT(11) DEFAULT 0,
            notes TEXT
        )",
        
        // Egg Production table
        "CREATE TABLE IF NOT EXISTS EggProduction (
            production_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            flock_id INT(11),
            date DATE NOT NULL,
            total_eggs INT(11) NOT NULL,
            cracked_eggs INT(11) DEFAULT 0,
            FOREIGN KEY (flock_id) REFERENCES Flocks(flock_id) ON DELETE CASCADE
        )",
        
        // Employees table
        "CREATE TABLE IF NOT EXISTS Employees (
            employee_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            role VARCHAR(100),
            contact VARCHAR(50),
            salary DECIMAL(10,2),
            hire_date DATE
        )",
        
        // Expenses table
        "CREATE TABLE IF NOT EXISTS Expenses (
            expense_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            category ENUM('Feed','Medicine','Maintenance','Labor','Other') NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            description TEXT,
            date DATE NOT NULL
        )",
        
        // Feed table
        "CREATE TABLE IF NOT EXISTS Feed (
            feed_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            feed_type VARCHAR(100) NOT NULL,
            quantity_kg DECIMAL(10,2) NOT NULL,
            cost DECIMAL(10,2) NOT NULL,
            date_purchased DATE NOT NULL
        )",
        
        // Health Records table
        "CREATE TABLE IF NOT EXISTS HealthRecords (
            record_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            flock_id INT(11),
            treatment_type VARCHAR(100) NOT NULL,
            medicine VARCHAR(100),
            date DATE NOT NULL,
            notes TEXT,
            FOREIGN KEY (flock_id) REFERENCES Flocks(flock_id) ON DELETE CASCADE
        )",
        
        // Sales table
        "CREATE TABLE IF NOT EXISTS Sales (
            sale_id INT(11) AUTO_INCREMENT PRIMARY KEY,
            product_type ENUM('Eggs','Meat') NOT NULL,
            quantity INT(11) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            date DATE NOT NULL,
            customer_name VARCHAR(100)
        )"
    ];
    
    foreach ($tables as $sql) {
        $pdo->exec($sql);
    }
    echo "All tables created successfully.<br>";
    
    // Insert default admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "INSERT IGNORE INTO Users (full_name, email, username, password, role) VALUES ('Administrator', 'admin@poultrypro.com', 'admin', ?, 'admin')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$admin_password]);
    echo "Default admin user created (username: admin, password: admin123)<br>";
    
    // Insert sample data
    $sample_data = [
        "INSERT IGNORE INTO Flocks (breed, total_birds, start_date, age_weeks, notes) VALUES 
        ('Rhode Island Red', 500, '2024-01-15', 20, 'Laying hens'),
        ('Leghorn', 300, '2024-02-01', 18, 'White egg layers')",
        
        "INSERT IGNORE INTO Employees (name, role, contact, salary, hire_date) VALUES 
        ('John Smith', 'Farm Manager', 'john@farm.com', 3500.00, '2023-06-01'),
        ('Mary Johnson', 'Farm Worker', 'mary@farm.com', 2500.00, '2023-08-15')",
        
        "INSERT IGNORE INTO Feed (feed_type, quantity_kg, cost, date_purchased) VALUES 
        ('Layer Pellets', 1000.00, 500.00, '2024-01-10'),
        ('Starter Feed', 500.00, 300.00, '2024-01-05')"
    ];
    
    foreach ($sample_data as $sql) {
        try {
            $pdo->exec($sql);
        } catch (PDOException $e) {
            echo "Sample data insert: " . $e->getMessage() . "<br>";
        }
    }
    echo "Sample data inserted successfully.<br>";
    
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "You can now log in with:<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "<br><a href='index.php'>Go to PoultryPro</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
