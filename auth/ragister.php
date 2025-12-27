<?php
session_start();
require "../includes/db.php";   // Database connection

// When form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // Check if email exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $exists = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($exists) > 0) {
        $error = "Email already registered!";
    } else {
        // Hash password
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        // Insert new user
        $query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt  = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Account created successfully! Please login.";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<h3>Register</h3>

<?php if (!empty($error)) : ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<?php if (!empty($success)) : ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<form method="POST">
    <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Enter Email" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Enter Password" required>
    <button class="btn btn-primary w-100">Register</button>
</form>

<p class="mt-3">Already have an account? <a href="login.php">Login</a></p>

<?php include "../includes/footer.php"; ?>
