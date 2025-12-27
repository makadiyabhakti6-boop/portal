<?php
// api/send_wa.php
require "../includes/db.php";
require "../includes/whatsapp.php";

session_start();
if (!isset($_SESSION['user_id'])) { echo "Not logged in"; exit; }

$uid = intval($_SESSION['user_id']);
$numbers_text = trim($_POST['numbers'] ?? '');
$campaign_name = trim($_POST['campaign_name'] ?? '');
$template_key = trim($_POST['template_key'] ?? '');
$country_code = trim($_POST['country_code'] ?? '91');

if (empty($numbers_text)) { echo "No numbers provided"; exit; }

$numbers = preg_split("/\r\n|\n|\r/", $numbers_text);
$results = [];
foreach ($numbers as $n) {
    $n = preg_replace('/\D/', '', $n); // remove non digits
    if (strlen($n) === 0) continue;
    $phone = $country_code . $n;
    // If template selected, here we send text fallback with template_key for demo.
    // A real template call needs the template name + components per Cloud API format.
    $message = $campaign_name ?: "Hello from WA Portal";
    $resp = send_whatsapp_text($conn, $phone, $message);
    $results[] = ['phone'=>$phone, 'resp'=>$resp];
}

// Save campaign record
$stmt = mysqli_prepare($conn, "INSERT INTO campaigns (user_id,campaign_name,template_id,numbers,country_code,status) VALUES (?,?,?,?,?,?)");
$numbers_serial = implode(",", $numbers);
$status = 'sent';
$tplId = null;
mysqli_stmt_bind_param($stmt, "isssss", $uid, $campaign_name, $tplId, $numbers_serial, $country_code, $status);
@mysqli_stmt_execute($stmt);

echo "<div class='container mt-3'><h4>Results</h4><pre>";
print_r($results);
echo "</pre><a href='/portal/dashboard/index.php' class='btn btn-secondary'>Back</a></div>";
