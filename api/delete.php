<?php
include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM employees where id = $id";

if ($conn->query($sql)) {
    header("Location: read.php");
} else {
    echo "error: " . $conn->error;
}

?>