<?php
// Database connection
$host = 'localhost';
$db   = 'record_system';
$user = 'root';
$pass = ''; // XAMPP default

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// === ADD RECORD ===
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $date = $_POST['date'];
    $fileName = $_POST['fileName'];
    $noOfDocs = $_POST['noOfDocs'];
    $sectionId = $_POST['sectionId'];
    $enteredBy = $_POST['enteredBy'];
    $cupboardId = $_POST['cupboardId'];
    $rack = $_POST['rack'];
    $description = $_POST['description'];

    $sql = "INSERT INTO records (date, fileName, noOfDocs, sectionId, enteredBy, cupboardId, rack, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssss", $date, $fileName, $noOfDocs, $sectionId, $enteredBy, $cupboardId, $rack, $description);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Record added successfully!"]);
    } else {
        echo json_encode(["error" => "Failed to add record."]);
    }
    $stmt->close();
    exit;
}

// === UPDATE RECORD ===
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $date = $_POST['date'];
    $fileName = $_POST['fileName'];
    $noOfDocs = $_POST['noOfDocs'];
    $sectionId = $_POST['sectionId'];
    $enteredBy = $_POST['enteredBy'];
    $cupboardId = $_POST['cupboardId'];
    $rack = $_POST['rack'];
    $description = $_POST['description'];

    $sql = "UPDATE records SET date=?, fileName=?, noOfDocs=?, sectionId=?, enteredBy=?, cupboardId=?, rack=?, description=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssssi", $date, $fileName, $noOfDocs, $sectionId, $enteredBy, $cupboardId, $rack, $description, $id);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Record updated successfully!"]);
    } else {
        echo json_encode(["error" => "Failed to update record."]);
    }
    $stmt->close();
    exit;
}

// === DELETE RECORD ===
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = $_POST['id'];

    $sql = "DELETE FROM records WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "Record deleted successfully!"]);
    } else {
        echo json_encode(["error" => "Failed to delete record."]);
    }
    $stmt->close();
    exit;
}

// === GET RECORDS (Search) ===
if (isset($_GET['action']) && $_GET['action'] === 'get') {
    $search = $_GET['q'] ?? '';
    $searchTerm = "%$search%";
    
    $sql = "SELECT * FROM records WHERE fileName LIKE ? OR sectionId LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    echo json_encode($records);
    $stmt->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Record System - Full CRUD</title>
  <style>
    body { font-family: sans-serif; background: #f2f2f2; padding: 20px; }
    form, table { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 0 10px #ccc; }
    input, textarea { width: 100%; padding: 8px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    button { background: #004d40; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 2px; }
    button:hover { background: #00332a; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    th { background: #004d40; color: white; }
    tr:hover { background: #f9f9f9; }
    #searchInput { padding: 8px; width: 300px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
    .message { color: green; font-weight: bold; margin: 10px 0; }
    .error { color: red; }
    .actions { white-space: nowrap; }
    .edit-form { display: none; background: #f9f9f9; padding: 10px; margin-top: 10px; border-radius: 4px; }
  </style>
</head>
<body>

<h2>Add New Record</h2>
<div id="addMessage"></div>
<form id="recordForm">
  <input type="date" id="date" required>
  <input type="text" id="fileName" placeholder="File Name" required>
  <input type="number" id="noOfDocs" placeholder="No. of Documents" required min="1">
  <input type="text" id="sectionId" placeholder="Section ID" required>
  <input type="text" id="enteredBy" placeholder="Entered By" required>
  <input type="text" id="cupboardId" placeholder="Cupboard ID" required>
  <input type="text" id="rack" placeholder="Rack Number" required>
  <textarea id="description" placeholder="Description" rows="3"></textarea>
  <button type="submit">Add Record</button>
</form>

<h3>Search Records</h3>
<input type="text" id="searchInput" placeholder="Search by file name or section ID...">

<table>
  <thead>
    <tr>
      <th>ID</th><th>Date</th><th>File Name</th><th>No. of Docs</th><th>Section ID</th>
      <th>Entered By</th><th>Cupboard ID</th><th>Rack</th><th>Description</th><th>Actions</th>
    </tr>
  </thead>
  <tbody id="recordsTableBody"></tbody>
</table>

<script>
  // Load records on page load
  fetchRecords();

  // Add Record
  document.getElementById("recordForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('date', document.getElementById("date").value);
    formData.append('fileName', document.getElementById("fileName").value);
    formData.append('noOfDocs', document.getElementById("noOfDocs").value);
    formData.append('sectionId', document.getElementById("sectionId").value);
    formData.append('enteredBy', document.getElementById("enteredBy").value);
    formData.append('cupboardId', document.getElementById("cupboardId").value);
    formData.append('rack', document.getElementById("rack").value);
    formData.append('description', document.getElementById("description").value);

    const res = await fetch('', { method: 'POST', body: formData });
    const data = await res.json();
    document.getElementById("addMessage").innerHTML = `<p class="${data.message ? 'message' : 'error'}">${data.message || data.error}</p>`;
    this.reset();
    fetchRecords();
  });

  // Get Records
  async function fetchRecords(query = '') {
    const res = await fetch(`?action=get&q=${encodeURIComponent(query)}`);
    const records = await res.json();
    const tbody = document.getElementById("recordsTableBody");
    tbody.innerHTML = "";
    records.forEach(r => {
      const row = document.createElement("tr");
      row.innerHTML = `
        <td>${r.id}</td>
        <td>${r.date}</td>
        <td>${r.fileName}</td>
        <td>${r.noOfDocs}</td>
        <td>${r.sectionId}</td>
        <td>${r.enteredBy}</td>
        <td>${r.cupboardId}</td>
        <td>${r.rack}</td>
        <td>${r.description || ''}</td>
        <td class="actions">
          <button onclick="editRecord(${r.id}, '${r.date}', '${r.fileName}', ${r.noOfDocs}, '${r.sectionId}', '${r.enteredBy}', '${r.cupboardId}', '${r.rack}', '${r.description || ''}')">Edit</button>
          <button onclick="deleteRecord(${r.id})">Delete</button>
        </td>
      `;
      tbody.appendChild(row);
    });
  }

  // Edit Record
  function editRecord(id, date, fileName, noOfDocs, sectionId, enteredBy, cupboardId, rack, description) {
    // Create inline edit form (simple modal-like)
    const editDiv = document.createElement('div');
    editDiv.className = 'edit-form';
    editDiv.innerHTML = `
      <form id="editForm_${id}">
        <input type="hidden" value="${id}" id="editId">
        <input type="date" value="${date}" id="editDate" required>
        <input type="text" value="${fileName}" id="editFileName" placeholder="File Name" required>
        <input type="number" value="${noOfDocs}" id="editNoOfDocs" placeholder="No. of Documents" required min="1">
        <input type="text" value="${sectionId}" id="editSectionId" placeholder="Section ID" required>
        <input type="text" value="${enteredBy}" id="editEnteredBy" placeholder="Entered By" required>
        <input type="text" value="${cupboardId}" id="editCupboardId" placeholder="Cupboard ID" required>
        <input type="text" value="${rack}" id="editRack" placeholder="Rack Number" required>
        <textarea id="editDescription" placeholder="Description" rows="3">${description}</textarea>
        <button type="button" onclick="updateRecord(${id})">Update</button>
        <button type="button" onclick="this.parentElement.remove()">Cancel</button>
      </form>
    `;
    document.body.appendChild(editDiv);
    editDiv.style.display = 'block'; // Show it
  }

  // Update Record
  async function updateRecord(id) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('id', id);
    formData.append('date', document.getElementById(`editDate`).value);
    formData.append('fileName', document.getElementById(`editFileName`).value);
    formData.append('noOfDocs', document.getElementById(`editNoOfDocs`).value);
    formData.append('sectionId', document.getElementById(`editSectionId`).value);
    formData.append('enteredBy', document.getElementById(`editEnteredBy`).value);
    formData.append('cupboardId', document.getElementById(`editCupboardId`).value);
    formData.append('rack', document.getElementById(`editRack`).value);
    formData.append('description', document.getElementById(`editDescription`).value);

    const res = await fetch('', { method: 'POST', body: formData });
    const data = await res.json();
    alert(data.message || data.error);
    if (data.message) {
      fetchRecords(document.getElementById("searchInput").value);
      // Remove edit form
      document.querySelector('.edit-form').remove();
    }
  }

  // Delete Record
  async function deleteRecord(id) {
    if (confirm("Are you sure you want to delete this record?")) {
      const formData = new FormData();
      formData.append('action', 'delete');
      formData.append('id', id);

      const res = await fetch('', { method: 'POST', body: formData });
      const data = await res.json();
      alert(data.message || data.error);
      if (data.message) fetchRecords(document.getElementById("searchInput").value);
    }
  }

  // Live search
  let timeout;
  document.getElementById("searchInput").addEventListener("input", function() {
    clearTimeout(timeout);
    timeout = setTimeout(() => fetchRecords(this.value), 300);
  });
</script>

</body>
</html>