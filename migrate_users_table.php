<?php
// Migration script to update existing users table
// Run this if you already have a users table with the old structure

$host = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=PoultryFarm", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to PoultryFarm database successfully.<br>";
    
    // Check if full_name and email columns exist
    $columns = $pdo->query("SHOW COLUMNS FROM Users")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('full_name', $columns)) {
        echo "Adding full_name column...<br>";
        $pdo->exec("ALTER TABLE Users ADD COLUMN full_name VARCHAR(100) NOT NULL DEFAULT 'User' AFTER user_id");
        echo "full_name column added successfully.<br>";
    }
    
    if (!in_array('email', $columns)) {
        echo "Adding email column...<br>";
        echo "Adding email column...<br>";
        $pdo->exec("ALTER TABLE Users ADD COLUMN email VARCHAR(100) NOT NULL DEFAULT 'user@example.com' AFTER full_name");
        echo "email column added successfully.<br>";
    }
    
    // Update existing admin user if it exists
    $stmt = $pdo->prepare("SELECT user_id FROM Users WHERE username = 'admin'");
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "Updating existing admin user...<br>";
        $pdo->exec("UPDATE Users SET full_name = 'Administrator', email = 'admin@poultrypro.com' WHERE username = 'admin'");
        echo "Admin user updated successfully.<br>";
    }
    
    echo "<br><strong>Migration completed successfully!</strong><br>";
    echo "<a href='index.php'>Go to PoultryPro</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
