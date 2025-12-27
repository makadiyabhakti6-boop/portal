<?php
session_start();
require "../includes/db.php";

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: /portal/dashboard/index.php");
    exit;
}

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // Fetch user by email
    $query = "SELECT id, name, email, password, profile_image FROM users WHERE email = ?";
    $stmt  = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user   = mysqli_fetch_assoc($result);

    // Verify login
    if ($user && password_verify($pass, $user['password'])) {

        // STORE SESSION DATA (IMPORTANT)
        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user_name']     = $user['name'];
        $_SESSION['profile_image'] = $user['profile_image'];

        header("Location: /portal/dashboard/index.php");
        exit();

    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width:400px;">
    <h3 class="mb-3 text-center">Login</h3>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" class="form-control mb-2" placeholder="Enter Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Enter Password" required>
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>

</body>
</html>
