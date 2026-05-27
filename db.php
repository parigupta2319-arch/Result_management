<?php
$conn = new mysqli("localhost", "root", "Pari@2319", "result_management");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>