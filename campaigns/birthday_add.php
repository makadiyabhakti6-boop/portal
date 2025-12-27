<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

include "../config/db.php";

/* ---------- SAVE DATA (NO OUTPUT BEFORE THIS) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name       = $_POST['name'];
    $dob        = $_POST['dob'];
    $type       = $_POST['type'];
    $mobile     = $_POST['mobile'];
    $wish_time  = $_POST['wish_time'];
    $template   = $_POST['template'];
    $is_active  = 1;

    $sql = "INSERT INTO birthday_campaign
            (name, dob, type, mobile, wish_time, template, is_active, created_at)
            VALUES
            ('$name','$dob','$type','$mobile','$wish_time','$template','$is_active',NOW())";

    if (mysqli_query($conn, $sql)) {
        header("Location: birthday_campaign.php");
        exit;
    } else {
        $error = "Failed to save data!";
    }
}

/* ---------- NOW LOAD HEADER ---------- */
include "../includes/header.php";
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h5>Add Birthday Campaign</h5>
        </div>
        <div class="card-body">

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="Customer">Customer</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Mobile</label>
                    <input type="text" name="mobile" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Wish Time</label>
                    <input type="time" name="wish_time" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Template</label>
                    <textarea name="template" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">Save</button>
                <a href="birthday_campaign.php" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
