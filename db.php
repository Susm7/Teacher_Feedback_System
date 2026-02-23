<?php
$host = "localhost";
$dbname = "teacher_feedback"; // your existing database
$username = "root";                  // XAMPP default
$password = "";                      // XAMPP default

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // optional test
?>