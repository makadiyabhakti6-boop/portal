<?php
session_start();
require "../includes/db.php";
if (!isset($_SESSION['user_id'])) { header("Location: /portal/auth/login.php"); exit; }
$uid = intval($_SESSION['user_id']);

$existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM whatsapp_settings WHERE user_id=$uid LIMIT 1"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $token = trim($_POST['access_token']);
  $phone_id = trim($_POST['phone_number_id']);
  $business_id = trim($_POST['business_account_id']);
  $version = trim($_POST['api_version']);

  if ($existing) {
    mysqli_query($conn, "UPDATE whatsapp_settings SET access_token='".mysqli_real_escape_string($conn,$token)."', phone_number_id='".mysqli_real_escape_string($conn,$phone_id)."', business_account_id='".mysqli_real_escape_string($conn,$business_id)."', api_version='".mysqli_real_escape_string($conn,$version)."' WHERE user_id=$uid");
  } else {
    mysqli_query($conn, "INSERT INTO whatsapp_settings (user_id,access_token,phone_number_id,business_account_id,api_version) VALUES ($uid,'".mysqli_real_escape_string($conn,$token)."','".mysqli_real_escape_string($conn,$phone_id)."','".mysqli_real_escape_string($conn,$business_id)."','".mysqli_real_escape_string($conn,$version)."')");
  }
  header("Location: /portal/settings/api.php");
  exit;
}

include "../includes/header.php";
?>
<div class="card p-3">
  <h4>WhatsApp API Settings</h4>
  <form method="POST">
    <label>Access Token</label>
    <input name="access_token" class="form-control mb-2" value="<?=htmlspecialchars($existing['access_token'] ?? '')?>" required>
    <label>Phone Number ID</label>
    <input name="phone_number_id" class="form-control mb-2" value="<?=htmlspecialchars($existing['phone_number_id'] ?? '')?>" required>
    <label>Business Account ID</label>
    <input name="business_account_id" class="form-control mb-2" value="<?=htmlspecialchars($existing['business_account_id'] ?? '')?>">
    <label>API Version</label>
    <input name="api_version" class="form-control mb-2" value="<?=htmlspecialchars($existing['api_version'] ?? 'v20.0')?>">
    <button class="btn btn-primary">Save</button>
  </form>
</div>
<?php include "../includes/footer.php"; ?>
