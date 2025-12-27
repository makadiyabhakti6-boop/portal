<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

$template = $_POST['template'];
$campaign = $_POST['campaign_name'];
$country  = $_POST['country'];
$numbers  = trim($_POST['numbers']);

$numbersArray = explode("\n", $numbers);

// 🔹 LOOP & SEND (API INTEGRATION PLACE)
foreach ($numbersArray as $number) {
    $number = trim($number);
    if ($number == '') continue;

    $fullNumber = $country . $number;

    // 👉 Call WhatsApp API here
    // sendWhatsApp($fullNumber, $template);

    // Save log (optional)
    // mysqli_query($conn, "INSERT INTO campaigns (...) VALUES (...)");
}

header("Location: quick.php?success=1");
exit;
