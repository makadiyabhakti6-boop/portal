<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

/* ADD GROUP */
if (isset($_POST['group_name'])) {

    $group_name = trim($_POST['group_name']);

    if ($group_name == "") {
        header("Location: add.php");
        exit;
    }

    $stmt = mysqli_prepare($conn,
        "INSERT INTO groups (group_name, created_at) VALUES (?, NOW())"
    );
    mysqli_stmt_bind_param($stmt, "s", $group_name);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

/* DELETE GROUP */
if (isset($_POST['delete_id'])) {

    $id = intval($_POST['delete_id']);
    mysqli_query($conn, "DELETE FROM groups WHERE id=$id");

    header("Location: index.php");
    exit;
}
