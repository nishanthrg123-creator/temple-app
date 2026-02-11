<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include "../api/db.php";

if ($_POST) {
  $name = $_POST['name'];
  $time = $_POST['time'];
  $amount = $_POST['amount'];

  $conn->query("INSERT INTO pooja (name, time, amount)
                VALUES ('$name', '$time', '$amount')");

  echo "<p style='color:green'>Pooja added successfully</p>";
}
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">
  🔔 Add Pooja
</div>

<div class="admin-container">
  <div class="card">
    <h3>Pooja Details</h3>

    <form method="post">
      <input name="name" placeholder="Pooja Name" required>
      <input name="time" placeholder="Time (eg: 6:30 AM)" required>
      <input name="amount" placeholder="Amount (₹)" required>
      <button class="btn">Save Pooja</button>
    </form>
  </div>

  <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
