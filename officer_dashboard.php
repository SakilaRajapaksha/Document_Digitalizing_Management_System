<?php
session_start();
include("connection.php");

// Login Check - Only Officer
if (!isset($_SESSION['ID']) || $_SESSION['role'] !== 'officer') {
    header("Location: login.php");
    exit();
}

// Officer Name
$officerName = $_SESSION['Name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Officer Dashboard</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
      margin: 0;
      padding: 20px;
      text-align: center;
    }
    h1 {
      color: #1e293b;
      margin-bottom: 40px;
      font-size: 2.2rem;
    }
    .btn {
      display: inline-block;
      padding: 50px 60px;
      background-color: #007BFF;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-size: 16px;
      margin: 15px;
      box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
      transition: all 0.3s ease;
      min-width: 280px;
    }
    .btn:hover {
      background-color: #0056b3;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 123, 255, 0.4);
    }
    .logout {
      background-color: #dc3545;
    }
    .logout:hover {
      background-color: #c82333;
    }
    .footer {
      margin-top: 60px;
      color: #64748b;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <h1>Welcome, <?= htmlspecialchars($officerName) ?>!</h1>

  <!-- Add, Search & Delete Records -->
  <a href="index.php" class="btn">
    Add, Search & Delete Records
  </a>

  <!-- Logout -->
  <a href="logout.php" class="btn logout">
    Logout
  </a>

</body>
</html>