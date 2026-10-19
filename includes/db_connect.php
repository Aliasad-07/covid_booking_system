<?php
// Database connection details
$servername = "localhost";
$username = "root"; // XAMPP default username
$password = ""; // XAMPP default password
$dbname = "covid_db"; 

// Connection create
$conn = new mysqli($servername, $username, $password, $dbname);

// Connection check 
if ($conn->connect_error) {
    
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Connection successfule
// echo "Connected successfully"; 


?>