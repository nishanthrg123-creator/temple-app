<?php
session_start();
include "../api/db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM pooja WHERE id=$id")->fetch_assoc();

if ($_POST) {
  $name = $_POST['name'];
  $time = $_POST['time'];
  $amount = $_POST['amount'];

  $conn->query("UPDATE pooja 
                SET name='$name', time='$time', amount='$amount' 
                WHERE id=$id");

  header("Location: manage-pooja.php");
}
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">✏️ Edit Pooja</div>

<div class="admin-container">
  <div class="card">
    <form method="post">
      <input name="name" value="<?= $data['name'] ?>">
      <input name="time" value="<?= $data['time'] ?>">
      <input name="amount" value="<?= $data['amount'] ?>">
      <button class="btn">Update</button>
    </form>
  </div>
</div>
