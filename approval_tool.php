<?php
session_start();

$ADMIN_USER = "admin";
$ADMIN_PASS = "12345";

// 🔐 LOGIN
if (!isset($_SESSION['logged_in'])) {
  if (isset($_POST['username'], $_POST['password'])) {
    if ($_POST['username'] === $ADMIN_USER && $_POST['password'] === $ADMIN_PASS) {
      $_SESSION['logged_in'] = true;
    } else $error = "Invalid username or password.";
  }

  ?>
  <!DOCTYPE html>
  <html><head>
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="assets/img/logo.png" type="image/x-icon">
  </head><body class="bg-light d-flex justify-content-center align-items-center vh-100">
  <form method="POST" class="card shadow p-4" style="width:350px;">
    <h3 class="text-center text-success mb-4">Admin Login</h3>
    <?php if(isset($error)) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>
    <input class="form-control mb-3" name="username" placeholder="Username" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-success w-100 fw-bold">Login</button>
  </form></body></html>
  <?php exit;
}

// ✅ LOAD ENTRIES
$jsonFile = 'entries.json';
if (!file_exists($jsonFile)) file_put_contents($jsonFile, '[]');
$entries = json_decode(file_get_contents($jsonFile), true);

// ✅ APPROVE ENTRY
if (isset($_GET['approve'])) {
  $id = $_GET['approve'];
  foreach ($entries as &$entry) {
    if ($entry['entry_id'] === $id) {
      $entry['status'] = 'Approved';
      break;
    }
  }
  file_put_contents($jsonFile, json_encode($entries, JSON_PRETTY_PRINT));
  header("Location: approval_tool.php");
  exit;
}

// ✅ DELETE ENTRY
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $entries = array_filter($entries, fn($entry) => $entry['entry_id'] !== $id);
  file_put_contents($jsonFile, json_encode(array_values($entries), JSON_PRETTY_PRINT));
  header("Location: approval_tool.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - Pending Entries</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar{background:#0b3f30;}
.navbar-brand{color:#f4b63a!important;}
th{background:#0b3f30;color:#f4b63a;}
.btn-approve{background:#28a745;color:#fff;border:none;padding:6px 12px;border-radius:5px;}
.btn-delete{background:#dc3545;color:#fff;border:none;padding:6px 12px;border-radius:5px;}
.btn-approve:hover{background:#218838;}
.btn-delete:hover{background:#c82333;}
</style>
</head>
<body>
<nav class="navbar navbar-dark px-3">
  <span class="navbar-brand">Lucky Feckers Admin</span>
  <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
</nav>

<div class="container py-5">
  <h2 class="text-center text-success fw-bold mb-4">Manage Entries</h2>

  <div class="table-responsive shadow">
  <table class="table table-bordered table-striped text-center align-middle">
  <tr><th>Name</th><th>Email</th><th>Phone</th><th>Entry ID</th><th>Status</th><th>Actions</th></tr>
  <?php
  if (empty($entries)) {
    echo "<tr><td colspan='6' class='py-4 text-muted'>No entries found.</td></tr>";
  } else {
    foreach ($entries as $e) {
      $statusBadge = $e['status'] === 'Approved'
        ? "<span class='badge bg-success'>Approved</span>"
        : "<span class='badge bg-warning text-dark'>Pending</span>";

      $approveBtn = $e['status'] === 'Approved'
        ? ""
        : "<a href='?approve={$e['entry_id']}' class='btn-approve me-2'>Approve</a>";

      echo "<tr>
              <td>{$e['customer_name']}</td>
              <td>{$e['email']}</td>
              <td>{$e['phone']}</td>
              <td>{$e['entry_id']}</td>
              <td>$statusBadge</td>
              <td>
                $approveBtn
                <a href='?delete={$e['entry_id']}' class='btn-delete' onclick='return confirm(\"Delete this entry?\")'>Delete</a>
              </td>
            </tr>";
    }
  }
  ?>
  </table>
  </div>
</div>
</body>
</html>
