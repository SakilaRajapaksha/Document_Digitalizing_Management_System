<?php
// Initialize the session
session_start();

// Destroy the session
session_destroy();

// Redirect to the login page after logout
header("location: login.php");
exit;
