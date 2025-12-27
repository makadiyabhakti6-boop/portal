<?php
session_start();
require "../includes/db.php";
if (!isset($_SESSION['user_id'])) { header("Location: /portal/auth/login.php"); exit; }
include "../includes/header.php";
$uid = intval($_SESSION['user_id']);
$res = mysqli_query($conn, "SELECT * FROM contacts WHERE user_id=$uid ORDER BY created_at DESC");
?>
<div class="card p-3">
  <h4>Contacts</h4>
  <table class="table">
    <thead><tr><th>#</th><th>Name</th><th>Mobile</th></tr></thead>
    <tbody>
      <?php $i=1; while($r = mysqli_fetch_assoc($res)): ?>
      <tr><td><?=$i++?></td><td><?=htmlspecialchars($r['name'])?></td><td><?=htmlspecialchars($r['mobile'])?></td></tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include "../includes/footer.php"; ?>
