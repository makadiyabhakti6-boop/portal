<?php
// dashboard/send-message.php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: /portal/auth/login.php"); exit; }
require "../includes/db.php";
include "../includes/header.php";

$uid = intval($_SESSION['user_id']);
$templates = mysqli_query($conn, "SELECT * FROM templates WHERE user_id=$uid OR user_id=0");
?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4><img src="https://img.icons8.com/color/48/whatsapp.png" width="30"> Quick WAPP Message</h4>
  </div>

  <form method="POST" action="/portal/api/send_wa.php">
    <div class="row g-2">
      <div class="col-md-4">
        <label>Template</label>
        <select name="template_key" class="form-control">
          <option value="">Select Official Template</option>
          <?php while($t = mysqli_fetch_assoc($templates)): ?>
            <option value="<?=htmlspecialchars($t['template_key'])?>"><?=htmlspecialchars($t['template_name'])?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label>Campaign Name</label>
        <input name="campaign_name" class="form-control" placeholder="enter text">
      </div>

      <div class="col-md-2">
        <label>Country</label>
        <select name="country_code" class="form-control">
          <option value="91">India (+91)</option>
          <option value="1">USA (+1)</option>
        </select>
      </div>

      <div class="col-md-2">
        <label>&nbsp;</label>
        <button type="button" class="btn btn-danger w-100">Exclude Past Campaigns</button>
      </div>
    </div>

    <label class="mt-3">Numbers</label>
    <textarea name="numbers" rows="6" class="form-control" placeholder="Paste one number per line (without country code)"></textarea>

    <div class="d-flex justify-content-between mt-3">
      <button type="submit" class="btn btn-primary">Send Now</button>
      <button type="button" class="btn btn-purple">Schedule Date</button>
    </div>
  </form>
</div>

<?php include "../includes/footer.php"; ?>
