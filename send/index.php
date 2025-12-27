<?php
session_start();

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}
?>

<?php include "../includes/header.php"; ?>

<div style="padding:30px;">
    <h2>Send WhatsApp Message</h2>
    <p>This page is inside the <b>send/</b> folder. You can create your message form here.</p>
</div>

<?php include "../includes/footer.php"; ?>
