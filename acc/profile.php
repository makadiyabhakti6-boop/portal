<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    // IMAGE UPLOAD
    if (!empty($_FILES['profile_image']['name'])) {

        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            die("Only JPG, JPEG, PNG allowed");
        }

        $image_name = "user_" . $uid . "_" . time() . "." . $ext;
        $path = "../uploads/" . $image_name;

        move_uploaded_file($_FILES['profile_image']['tmp_name'], $path);

        $sql = "UPDATE users SET name=?, phone=?, profile_image=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $image_name, $uid);
    } else {
        $sql = "UPDATE users SET name=?, phone=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $uid);
    }

    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit();
}

// FETCH USER
$query = "SELECT * FROM users WHERE id=?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

include "../includes/header.php";
?>

<h2>Edit Profile</h2>

<form method="POST" enctype="multipart/form-data" style="width:400px;">

    <label>Name</label>
    <input type="text" name="name" class="form-control mb-2"
        value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" class="form-control mb-2"
        value="<?= htmlspecialchars($user['phone']) ?>">

    <label>Profile Image</label><br>
    <?php if (!empty($user['profile_image'])): ?>
        <img src="../uploads/<?= $user['profile_image'] ?>" width="100" class="mb-2"><br>
    <?php endif; ?>

    <input type="file" name="profile_image" class="form-control mb-3">

    <button class="btn btn-success">Save Changes</button>
</form>

<?php include "../includes/footer.php"; ?>
