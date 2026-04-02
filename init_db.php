<?php
$host = 'localhost';
$user = 'root';
$pass = '';

mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

try {
    $conn = new mysqli($host, $user, $pass);
    
    // Create database
    $conn->query("CREATE DATABASE IF NOT EXISTS water_supply_db");
    $conn->select_db('water_supply_db');

    $tables = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            phone VARCHAR(20) NOT NULL,
            address TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS areas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            area_name VARCHAR(100) UNIQUE NOT NULL,
            pincode VARCHAR(10) NOT NULL,
            supply_schedule VARCHAR(255) NOT NULL,
            status ENUM('Normal', 'Interrupted', 'Maintenance') DEFAULT 'Normal'
        )",
        "CREATE TABLE IF NOT EXISTS complaints (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            area_id INT NOT NULL,
            complaint_type VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            status ENUM('Pending', 'In Progress', 'Resolved') DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE CASCADE
        )"
    ];

    foreach ($tables as $query) {
        $conn->query($query);
    }
    
    echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'>";
    echo "<h2>🎉 Database Initialized Successfully!</h2>";
    echo "<p>All required tables and structural elements have been generated.</p>";
    echo "<a href='index.php' style='padding:10px 20px; background:#0284c7; color:#fff; text-decoration:none; border-radius:5px;'>Proceed to Dashboard</a>";
    echo "</div>";

} catch (Exception $e) {
    die("Error during initialization: " . $e->getMessage());
}
?>
