
<?php
session_start();
include "../api/db.php";

if ($_POST) {
  $u = $_POST['username'];
  $p = md5($_POST['password']);

  $q = $conn->query("SELECT * FROM admin_users WHERE username='$u' AND password='$p'");
  if ($q->num_rows > 0) {
    $_SESSION['admin'] = $u;
    header("Location: dashboard.php");
  } else {
    echo "Invalid login";
  }
}
?>
<link rel="stylesheet" href="admin.css">

<div class="admin-header">
  🛕 Suttrumpuram Mahadeva Temple – Admin
</div>

<div class="admin-container">
  <div class="card">
    <h3>Admin Login</h3>

    <form method="post">
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <button class="btn">Login</button>
    </form>
  </div>
</div>
