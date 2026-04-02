<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // default XAMPP DB password
$dbname = 'water_supply_db';

// Using error reporting to catch errors
mysqli_report(MYSQLI_REPORT_STRICT | MYSQLI_REPORT_ERROR);

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
} catch (mysqli_sql_exception $e) {
    die("<h3>Database Connection Failed!</h3><p>Make sure MySQL is running in XAMPP.</p><p>If the database 'water_supply_db' doesn't exist, please run <a href='init_db.php'>Database Initialization</a> first.</p>");
}
?>
