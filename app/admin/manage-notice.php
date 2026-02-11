<?php
session_start();
include "../api/db.php";
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">📢 Manage Notices</div>

<div class="admin-container">
  <div class="card">
    <h3>All Notices</h3>

    <?php
    $q = $conn->query("SELECT * FROM notices ORDER BY id DESC");
    while ($row = $q->fetch_assoc()) {
      echo "
      <div class='card'>
        {$row['message']} <br><br>
        <a href='edit-notice.php?id={$row['id']}'>✏️ Edit</a> |
        <a href='delete-notice.php?id={$row['id']}'
           onclick=\"return confirm('Delete this notice?')\">🗑️ Delete</a>
      </div>";
    }
    ?>
  </div>

  <a href='dashboard.php'>⬅ Back</a>
</div>
