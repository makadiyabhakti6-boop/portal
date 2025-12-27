<?php
session_start();
require "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch tags
$tags = mysqli_query($conn, "SELECT * FROM tags WHERE user_id=$user_id");
?>

<?php include "../includes/header.php"; ?>

<div class="card p-4">
    <h4>📌 Send By Tags</h4>

    <form method="POST" action="tags_process.php">

        <!-- TEMPLATE -->
        <label class="mt-3">Select Official Template</label>
        <select name="template_id" class="form-control" required>
            <option value="">Select Template</option>
            <option value="1">Welcome Template</option>
            <option value="2">Offer Template</option>
        </select>

        <!-- TAG -->
        <label class="mt-3">Select by Tags</label>
        <select name="tag_id" class="form-control" required>
            <option value="">Select Tag</option>
            <?php while($t = mysqli_fetch_assoc($tags)) { ?>
                <option value="<?= $t['id']; ?>">
                    <?= htmlspecialchars($t['tag_name']); ?>
                </option>
            <?php } ?>
        </select>

        <!-- OPTIONS -->
        <div class="mt-3">
            <label>
                <input type="checkbox" name="exclude_past" value="1">
                Exclude Past Campaigns
            </label>
            &nbsp;&nbsp;
            <label>
                <input type="checkbox" name="exclude_numbers" value="1">
                Exclude Numbers
            </label>
        </div>

        <!-- BUTTONS -->
        <div class="mt-4">
            <button class="btn btn-primary">🚀 Send Now</button>
            <button type="button" class="btn btn-secondary">📅 Schedule Date</button>
        </div>

    </form>
</div>

<?php include "../includes/footer.php"; ?>
