<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">
  🛕 Suttrumpuram Mahadeva Temple – Dashboard
</div>

<div class="admin-container">

  <div class="card">
    <h3>Welcome, Admin 🙏</h3>
    <p>Manage temple activities from here.</p>
  </div>

  <div class="admin-links">
    <a href="add-pooja.php">🔔 Add / Manage Pooja</a>
    <a href="add-notice.php">📢 Add Temple Notice</a>
    <a href="logout.php">🚪 Logout</a>
    <a href="manage-pooja.php">🔔 Manage Poojas</a>
<a href="manage-notice.php">📢 Manage Notices</a>
  </div>

</div>

<div class="admin-footer">
  © Suttrumpuram Mahadeva Temple
</div>
