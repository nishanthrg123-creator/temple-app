<?php
session_start();
include "../api/db.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM notices WHERE id=$id")->fetch_assoc();

if ($_POST) {
  $msg = $_POST['message'];
  $conn->query("UPDATE notices SET message='$msg' WHERE id=$id");
  header("Location: manage-notice.php");
}
?>

<link rel="stylesheet" href="admin.css">

<div class="admin-header">✏️ Edit Notice</div>

<div class="admin-container">
  <div class="card">
    <form method="post">
      <textarea name="message"><?= $data['message'] ?></textarea>
      <button class="btn">Update</button>
    </form>
  </div>
</div>
