<?php
session_start();
require "../includes/db.php";
if (!isset($_SESSION['user_id'])) { header("Location: /portal/auth/login.php"); exit; }
include "../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $mobile = preg_replace('/\D/','',$_POST['mobile']);
  $uid = intval($_SESSION['user_id']);
  if ($mobile) {
    mysqli_query($conn, "INSERT INTO contacts (user_id,name,mobile) VALUES ($uid,'".mysqli_real_escape_string($conn,$name)."','$mobile')");
    echo "<div class='alert alert-success'>Contact added</div>";
  }
}
?>
<div class="card p-3">
  <h4>Add Contact</h4>
  <form method="POST">
    <input name="name" class="form-control mb-2" placeholder="Name">
    <input name="mobile" class="form-control mb-2" placeholder="Mobile number">
    <button class="btn btn-primary">Add</button>
  </form>
</div>
<?php include "../includes/footer.php"; ?>
