<?php
session_start();
ob_start(); // Output buffering start
include("connection.php");

// Clear any previous output
if (ob_get_length()) ob_clean();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
    $error = "කරුණාකර Username සහ Password පුරවන්න!";
    } else {
        $stmt = $conn->prepare("SELECT ID, Username, Password, FullName, role FROM staff WHERE Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['Password'])) {
                // Session set
                $_SESSION['ID'] = $user['ID'];
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['Name'] = $user['FullName'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                $redirect = ($user['role'] === 'admin') ? 'admin_dashboard.php' : 'officer_dashboard.php';
                header("Location: $redirect");
                exit();
            } else {
                $error = "Password එක වැරදියි!";
            }
        } else {
            $error = "Username එක හමු නොවුණා!";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      width: 320px;
    }
    h2 { text-align: center; margin-bottom: 20px; color: #333; }
    input {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #1877f2;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover { background: #166fe5; }
    .error { color: #d32f2f; text-align: center; margin-top: 10px; font-size: 14px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Login</button>
      <p class="error"><?= $error ?></p>
    </form>
  </div>
</body>
</html>