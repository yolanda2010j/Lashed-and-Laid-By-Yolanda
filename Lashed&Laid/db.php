<?php
$conn = new mysqli("127.0.0.1", "root", "", "lashed_laid");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Connection is now ready to use with $conn
?>
