<?php
session_start();
require "../includes/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $group_name = trim($_POST['group_name']);

    if (!empty($group_name)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO groups (group_name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $group_name);
        mysqli_stmt_execute($stmt);
    }
}

header("Location: index.php");
exit;
