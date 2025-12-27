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

/* ---------- UPDATE LOGIC ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = $_POST['name'];
    $dob        = $_POST['dob'];
    $type       = $_POST['type'];
    $mobile     = $_POST['mobile'];
    $wish_time  = $_POST['wish_time'];
    $template   = $_POST['template'];
    $is_active  = $_POST['is_active'];

    $sql = "UPDATE birthday_campaign SET
            name='$name',
            dob='$dob',
            type='$type',
            mobile='$mobile',
            wish_time='$wish_time',
            template='$template',
            is_active='$is_active'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: birthday_campaign.php");
        exit;
    } else {
        $error = "Update failed!";
    }
}

/* ---------- FETCH RECORD ---------- */
$result = mysqli_query($conn, "SELECT * FROM birthday_campaign WHERE id=$id");

if (mysqli_num_rows($result) == 0) {
    die("Record not found.");
}

$row = mysqli_fetch_assoc($result);

/* ---------- NOW LOAD HEADER ---------- */
include "../includes/header.php";
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h5>Edit Birthday Campaign</h5>
        </div>
        <div class="card-body">

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" value="<?= $row['dob'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option <?= $row['type']=="Customer"?"selected":"" ?>>Customer</option>
                        <option <?= $row['type']=="Staff"?"selected":"" ?>>Staff</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Mobile</label>
                    <input type="text" name="mobile" value="<?= $row['mobile'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Wish Time</label>
                    <input type="time" name="wish_time" value="<?= $row['wish_time'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Template</label>
                    <textarea name="template" class="form-control"><?= $row['template'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1" <?= $row['is_active'] ? "selected" : "" ?>>Active</option>
                        <option value="0" <?= !$row['is_active'] ? "selected" : "" ?>>Inactive</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="birthday_campaign.php" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
