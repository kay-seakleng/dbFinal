<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbFinal";

try {
    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        throw new Exception($conn->connect_error);
        
    }
} catch (Exception  $e) {
    die("Connection failed: " . $e->getMessage());
}
