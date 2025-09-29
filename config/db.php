<?php
// Database configuration
$host = 'localhost';
$dbname = 'recipe_platform';
$username = 'root';
$password = '';

// Establish database connection with error handling
$conn = mysqli_connect($host, $username, $password, $dbname);

if($conn) {
    echo "Connected to the database successfully";
}else {
    echo "Connection failed";   
}
