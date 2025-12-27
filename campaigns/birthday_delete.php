<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

include "../config/db.php";

/* ---------- CHECK ID ---------- */
if (!isset($_GET['id'])) {
    die("ID not provided.");
}

$id = intval($_GET['id']);

/* ---------- DELETE ---------- */
$sql = "DELETE FROM birthday_campaign WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: birthday_campaign.php");
    exit;
} else {
    echo "Delete failed!";
}
