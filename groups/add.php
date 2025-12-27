<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}
?>

<?php include "../includes/header.php"; ?>

<style>
.card-box{background:#fff;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,.06);padding:25px}
</style>

<div class="container mt-5">
<div class="card-box col-md-6 mx-auto">

<h4 class="mb-4">➕ Create New Group</h4>

<form method="POST" action="group_process.php">

<div class="mb-3">
    <label>Group Name</label>
    <input type="text" name="group_name" class="form-control" required>
</div>

<button class="btn btn-success">Save Group</button>
<a href="index.php" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

<?php include "../includes/footer.php"; ?>
