<?php
session_start();
include("connection.php");

// Login Check
if (!isset($_SESSION['ID'])) {
    header("Location: login.php");
    exit();
}

$user_role = $_SESSION['role'] ?? 'Officer'; // Default: Officer
$is_admin = ($user_role === 'Admin');

// Real Data
$totalRecords = $conn->query("SELECT COUNT(*) FROM records")->fetch_row()[0];
$departments = $conn->query("SELECT COUNT(DISTINCT section_id) FROM records")->fetch_row()[0];
$totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$todayRecords = $conn->query("SELECT COUNT(*) FROM records WHERE DATE(date) = CURDATE()")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $is_admin ? 'Admin' : 'Officer' ?> Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #1d4ed8;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --dark: #111827;
      --light: #f9fafb;
    }
    body {
      background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
      font-family: 'Segoe UI', sans-serif;
      color: #1f2937;
    }
    header {
      background: var(--dark);
      color: white;
      text-align: center;
      padding: 1.5rem 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    nav {
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    nav .nav-link {
      font-weight: 600;
      color: #374151;
      padding: 1rem 1.5rem;
      border-bottom: 3px solid transparent;
      transition: all 0.3s ease;
    }
    nav .nav-link:hover, nav .nav-link.active {
      color: var(--primary);
      border-bottom: 3px solid var(--primary);
      background: #eff6ff;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }
    .card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      text-align: center;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      transition: 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    .card h3 {
      margin: 0 0 0.5rem;
      color: #4b5563;
      font-size: 1.1rem;
    }
    .card p {
      margin: 0;
      font-size: 2.2rem;
      font-weight: bold;
      color: var(--primary);
    }
    .admin-only { display: <?= $is_admin ? 'block' : 'none' ?>; }
    footer {
      text-align: center;
      padding: 1.5rem 0;
      background: var(--dark);
      color: #9ca3af;
      margin-top: 3rem;
    }
  </style>
</head>
<body>

  <header>
    <h1><?= $is_admin ? 'Admin' : 'Officer' ?> Dashboard</h1>
  </header>

  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item <?= !$is_admin ? 'admin-only' : '' ?>">
          <a class="nav-link" href="user_management.php">User Management</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="index.php">Records</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <main class="container">
    <section>
      <h2 class="text-white text-center mb-4">
        Welcome, <?= htmlspecialchars($_SESSION['Name'] ?? 'User') ?>!
        <small class="d-block text-white-50">(<?= $user_role ?>)</small>
      </h2>

      <div class="cards">
        <div class="card">
          <h3>Total Records</h3>
          <p><?= number_format($totalRecords) ?></p>
        </div>
        <div class="card">
          <h3>Departments</h3>
          <p><?= $departments ?></p>
        </div>
        <div class="card admin-only">
          <h3>Total Officers</h3>
          <p><?= $totalUsers ?></p>
        </div>
        <div class="card">
          <h3>Today's Entries</h3>
          <p><?= $todayRecords ?></p>
        </div>
      </div>

      <!-- Admin Only: Quick Stats -->
      <div class="admin-only card p-4 mt-4">
        <h4 class="mb-3">Admin Quick Actions</h4>
        <div class="row g-3">
          <div class="col-md-4">
            <a href="user_management.php" class="btn btn-primary w-100">
              <i class="fas fa-users"></i> Manage Users
            </a>
          </div>
          <div class="col-md-4">
            <a href="index.php" class="btn btn-success w-100">
              <i class="fas fa-plus-circle"></i> Add Record
            </a>
          </div>
          <div class="col-md-4">
            <a href="backup.php" class="btn btn-warning w-100">
              <i class="fas fa-download"></i> Backup DB
            </a>
          </div>
        </div>
      </div>

      <!-- Officer: Record Entry Shortcut -->
      <?php if (!$is_admin): ?>
        <div class="card p-4 mt-4 text-center">
          <h4>Quick Record Entry</h4>
          <a href="index.php" class="btn btn-success btn-lg">
            <i class="fas fa-plus-circle me-2"></i> Add New Record
          </a>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>&copy; <?= date('Y') ?> Office Records Management System | Role: <strong><?= $user_role ?></strong></p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>