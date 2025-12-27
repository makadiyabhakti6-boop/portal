<?php
session_start();
require "../includes/db.php";

// Security check
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid Request");
}

// ===== FORM DATA =====
$template_id   = $_POST['template_id'] ?? '';
$country_code  = $_POST['country_code'] ?? '91';
$mobile_column = $_POST['mobile_column'] ?? 'A';
$user_id       = $_SESSION['user_id'];

// ===== FILE CHECK =====
if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== 0) {
    die("CSV file is required");
}

// ===== UPLOAD CSV =====
$uploadDir = "../uploads/csv/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = time() . "_" . basename($_FILES['csv_file']['name']);
$filePath = $uploadDir . $fileName;

move_uploaded_file($_FILES['csv_file']['tmp_name'], $filePath);

// ===== READ CSV =====
$handle = fopen($filePath, "r");
if (!$handle) {
    die("Unable to read CSV file");
}

// Convert column letter to index (A=0, B=1 ...)
$colIndex = ord(strtoupper($mobile_column)) - 65;

$numbers = [];
$row = 0;

while (($data = fgetcsv($handle, 1000, ",")) !== false) {
    $row++;

    // Skip header
    if ($row == 1) continue;

    if (!isset($data[$colIndex])) continue;

    $mobile = preg_replace('/\D/', '', $data[$colIndex]);

    if (strlen($mobile) >= 10) {
        $numbers[] = $country_code . $mobile;
    }
}
fclose($handle);

if (empty($numbers)) {
    die("No valid numbers found in CSV");
}

// ===== SAVE CAMPAIGN =====
$campaign_name = "CSV Campaign " . date("Y-m-d H:i:s");

$sql = "INSERT INTO campaigns 
        (user_id, campaign_name, template_id, numbers, type, created_at) 
        VALUES (?, ?, ?, ?, 'csv', NOW())";

$stmt = mysqli_prepare($conn, $sql);
$numbers_json = json_encode($numbers);

mysqli_stmt_bind_param(
    $stmt,
    "isss",
    $user_id,
    $campaign_name,
    $template_id,
    $numbers_json
);

mysqli_stmt_execute($stmt);

// ===== REDIRECT =====
header("Location: /portal/send/csv.php?success=1");
exit;
