<?php
$conn = new mysqli('localhost', 'root', '', 'record_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>