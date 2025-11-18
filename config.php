<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'uc_ict_congress';

// Create connection
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    $conn->select_db($database);
} else {
    die("Error creating database: " . $conn->error);
}

// Create registration table
$sql = "CREATE TABLE IF NOT EXISTS registration (
    studnum VARCHAR(20) PRIMARY KEY,
    studcam VARCHAR(50),
    studFname VARCHAR(50),
    studLname VARCHAR(50),
    amountPaid DECIMAL(10,2),
    attendad ENUM('Yes', 'No') DEFAULT 'No'
)";

if ($conn->query($sql) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// Sample data
$sample_data = [
    ["2345678", "Banilad", "Janeth", "Borja", 400.00, "No"],
    ["7654321", "Mandaue", "Ruby", "Sumbra", 400.00, "No"],
    ["0987654", "Main", "Roy", "Perez", 400.00, "No"]
];

foreach ($sample_data as $data) {
    $sql = "INSERT IGNORE INTO registration (studnum, studcam, studFname, studLname, amountPaid, attendad) 
            VALUES ('{$data[0]}', '{$data[1]}', '{$data[2]}', '{$data[3]}', {$data[4]}, '{$data[5]}')";
    $conn->query($sql);
}
?>