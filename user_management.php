<?php
// Connect to record_system database
$conn = new mysqli('localhost', 'root', '', 'record_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ADD USER
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $role = $_POST['role'];
    $fullname = $_POST['fullname'];

    if ($password !== $confirmPassword) {
        echo json_encode(["error" => "Passwords do not match!"]);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role, fullname) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $hashedPassword, $role, $fullname);

    if ($stmt->execute()) {
        echo json_encode(["message" => "User added successfully!"]);
    } else {
        echo json_encode(["error" => "Username already exists!"]);
    }
    exit;
}

// EDIT USER
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $fullname = $_POST['fullname'];

    $sql = "UPDATE users SET username=?, role=?, fullname=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $username, $role, $fullname, $id);
    $stmt->execute();
    echo json_encode(["message" => "User updated successfully!"]);
    exit;
}

// DELETE USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM users WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: user_management.php");
    exit;
}

// GET ALL USERS
$users = [];
$result = $conn->query("SELECT id, username, role, fullname FROM users ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management - record_system</title>
  <style>
    body { font-family: sans-serif; background: #f9f9f9; padding: 30px; }
    .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    h1 { text-align: center; color: #114b5f; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
    button { margin-top: 15px; padding: 10px 15px; background: #1d72b8; color: white; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background: #155d91; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    thead { background-color: #114b5f; color: white; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    .actions button { background: none; color: #1d72b8; border: none; cursor: pointer; font-size: 14px; }
    .actions button:hover { text-decoration: underline; }
    .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
    .success { background: #d4edda; color: #155724; }
    .error { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
  <div class="container">
    <h1>User Management System</h1>

    <div class="form-box">
      <h2>Add New User</h2>
      <div id="message"></div>
      <form id="userForm">
        <label>Username</label>
        <input type="text" id="username" required>

        <label>Password</label>
        <input type="password" id="password" required>

        <label>Confirm Password</label>
        <input type="password" id="confirmPassword" required>

        <label>Role</label>
        <select id="role" required>
          <option value="">Select Role</option>
          <option value="Admin">Admin</option>
          <option value="Officer">Officer</option>
        </select>

        <label>Full Name</label>
        <input type="text" id="fullname" required>

        <button type="submit">Add User</button>
      </form>
    </div>

    <div class="table-box">
      <h2>All Users (<?= count($users) ?>)</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Full Name</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td><?= htmlspecialchars($u['username']) ?></td>
              <td><?= $u['role'] ?></td>
              <td><?= htmlspecialchars($u['fullname']) ?></td>
              <td class="actions">
                <button onclick="editUser(<?= $u['id'] ?>, '<?= addslashes($u['username']) ?>', '<?= $u['role'] ?>', '<?= addslashes($u['fullname']) ?>')">Edit</button>
                <button onclick="if(confirm('Delete this user?')) window.location='?delete=<?= $u['id'] ?>'">Delete</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    document.getElementById('userForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData();
      formData.append('action', 'add');
      formData.append('username', document.getElementById('username').value);
      formData.append('password', document.getElementById('password').value);
      formData.append('confirmPassword', document.getElementById('confirmPassword').value);
      formData.append('role', document.getElementById('role').value);
      formData.append('fullname', document.getElementById('fullname').value);

      const res = await fetch('', { method: 'POST', body: formData });
      const data = await res.json();

      document.getElementById('message').innerHTML = 
        `<div class="message ${data.message ? 'success' : 'error'}">
          ${data.message || data.error}
        </div>`;

      if (data.message) {
        this.reset();
        setTimeout(() => location.reload(), 1000);
      }
    });

    function editUser(id, username, role, fullname) {
      const newUsername = prompt("Edit Username:", username);
      const newRole = prompt("Edit Role (Admin/Officer):", role);
      const newFullname = prompt("Edit Full Name:", fullname);

      if (newUsername && newRole && newFullname) {
        const formData = new FormData();
        formData.append('action', 'edit');
        formData.append('id', id);
        formData.append('username', newUsername);
        formData.append('role', newRole);
        formData.append('fullname', newFullname);

        fetch('', { method: 'POST', body: formData })
          .then(res => res.json())
          .then(data => {
            alert(data.message);
            location.reload();
          });
      }
    }
  </script>
</body>
</html>