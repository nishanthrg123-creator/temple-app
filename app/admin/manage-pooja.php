<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php"); exit;
}
include "../api/db.php";
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">🔔 Manage Poojas</div>

<div class="admin-container">
  <div class="card">
    <h3>All Poojas</h3>

    <table width="100%" cellpadding="10">
      <tr>
        <th>Name</th>
        <th>Time</th>
        <th>Amount</th>
        <th>Action</th>
      </tr>

      <?php
      $q = $conn->query("SELECT * FROM pooja");
      while ($row = $q->fetch_assoc()) {
        echo "
        <tr>
          <td>{$row['name']}</td>
          <td>{$row['time']}</td>
          <td>₹{$row['amount']}</td>
          <td>
            <a href='edit-pooja.php?id={$row['id']}'>✏️</a> |
            <a href='delete-pooja.php?id={$row['id']}' 
               onclick=\"return confirm('Delete this pooja?')\">🗑️</a>
          </td>
        </tr>";
      }
      ?>
    </table>
  </div>

  <a href="dashboard.php">⬅ Back</a>
</div>
