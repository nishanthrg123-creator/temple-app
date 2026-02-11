<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include "../api/db.php";

if ($_POST) {
  $msg = $_POST['message'];
  $conn->query("INSERT INTO notices (message) VALUES ('$msg')");
  echo "<p style='color:green'>Notice added successfully</p>";
}
?>
<link rel="stylesheet" href="admin.css">

<div class="admin-header">
  📢 Add Temple Notice
</div>

<div class="admin-container">
  <div class="card">
    <h3>Notice Message</h3>

    <form method="post">
      <textarea name="message" placeholder="Enter notice..." required></textarea>
      <button class="btn">Publish Notice</button>
    </form>
  </div>

  <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
