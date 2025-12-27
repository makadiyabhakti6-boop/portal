<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

$user_id     = $_SESSION['user_id'];
$template_id = $_POST['template_id'] ?? null;
$tag_id      = $_POST['tag_id'] ?? null;

if (!$template_id || !$tag_id) {
    die("Template or Tag missing");
}

/* ---------------------------------
   FETCH NUMBERS BY TAG
--------------------------------- */
$sql = "
SELECT DISTINCT c.phone
FROM contacts c
JOIN contact_tags ct ON c.id = ct.contact_id
WHERE ct.tag_id = ?
AND c.user_id = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $tag_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$numbers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $numbers[] = $row['phone'];
}

if (empty($numbers)) {
    die("No contacts found for this tag");
}

$numbers_str = implode(",", $numbers);

/* ---------------------------------
   INSERT INTO CAMPAIGNS
--------------------------------- */
$insert = "
INSERT INTO campaigns
(user_id, campaign_name, template_id, numbers, status)
VALUES (?, 'Send By Tag Campaign', ?, ?, 'queued')
";

$stmt2 = mysqli_prepare($conn, $insert);
mysqli_stmt_bind_param($stmt2, "iis", $user_id, $template_id, $numbers_str);
mysqli_stmt_execute($stmt2);

/* ---------------------------------
   DONE
--------------------------------- */
header("Location: /portal/reports/index.php");
exit;
