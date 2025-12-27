<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

if ($_POST) {

    $name  = $_POST['name'];
    $phone = $_POST['phone'];

    // IF IMAGE UPLOADED
    if (!empty($_FILES['profile_image']['name'])) {

        $image_name = time() . "_" . $_FILES['profile_image']['name'];
        $path = "../uploads/" . $image_name;

        move_uploaded_file($_FILES['profile_image']['tmp_name'], $path);

        // Update database with image
        $sql = "UPDATE users SET name=?, phone=?, profile_image=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $image_name, $uid);
    } 
    else {
        // No image uploaded
        $sql = "UPDATE users SET name=?, phone=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssi", $name, $phone, $uid);
    }

    mysqli_stmt_execute($stmt);
    header("Location: index.php");
    exit();
}

// Fetch user info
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
    <input type="text" name="name" class="form-control mb-2" value="<?php echo $user['name']; ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" class="form-control mb-2" value="<?php echo $user['phone']; ?>">

    <label>Profile Image</label>
    <input type="file" name="profile_image" class="form-control mb-3">

    <button class="btn btn-success">Save Changes</button>
</form>

<?php include "../includes/footer.php"; ?>
