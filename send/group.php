<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

// Dummy data (later replace with DB)
$templates = [
    "festival_offer" => "Festival Offer",
    "new_launch"     => "New Product Launch"
];

$groups = [
    "customers" => "Customers",
    "leads"     => "Leads",
    "dealers"   => "Dealers"
];

$senders = [
   /* "918400098981" => "918400098981 (Suvarna Prakash)",
    "919876543210" => "919876543210 (Test User)"*/
    "1234567890" => "123456789 (Test User)"
];
?>

<?php include "../includes/header.php"; ?>

<style>
.card-box{background:#fff;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,.06);padding:25px}
.form-select{height:45px}
.btn-send{background:#4f6df5;color:#fff;font-weight:600}
.btn-schedule{background:#7b5cd6;color:#fff;font-weight:600}
.btn-green{background:#12b886;color:#fff;font-weight:600}
.btn-red{background:#fa5252;color:#fff;font-weight:600}
</style>

<div class="container-fluid mt-4">
<div class="card-box">

<h4 class="mb-4">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" width="35">
    Send by Group
</h4>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<form method="POST" action="group_process.php">

<div class="row g-3">

    <!-- Template -->
    <div class="col-md-3">
        <label>Official Template</label>
        <select name="template" class="form-select" required>
            <option value="">Select Official Template</option>
            <?php foreach ($templates as $k => $v): ?>
                <option value="<?= $k ?>"><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Group -->
    <div class="col-md-3">
        <label>Select Group</label>
        <select name="group" class="form-select" required>
            <option value="">Select Group</option>
            <?php foreach ($groups as $k => $v): ?>
                <option value="<?= $k ?>"><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Add Group -->
    <div class="col-md-2 d-flex align-items-end">
        <a href="/portal/groups/add.php" class="btn btn-green w-100">+ Add Group</a>
    </div>

    <!-- Country -->
    <div class="col-md-2">
        <label>Country</label>
        <select name="country" class="form-select">
            <option value="+91">India (+91)</option>
            <option value="+1">USA (+1)</option>
            <option value="+44">UK (+44)</option>
        </select>
    </div>

    <!-- Exclude -->
    <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-red w-100">Exclude Past Campaigns</button>
    </div>

</div>

<hr class="my-4">

<div class="row align-items-center">

    <div class="col-md-4">
        <button type="submit" class="btn btn-send me-2">Send Now</button>
        <button type="button" class="btn btn-schedule">Schedule Date</button>
    </div>

    <div class="col-md-4 offset-md-4">
        <select name="sender" class="form-select" required>
            <?php foreach ($senders as $k => $v): ?>
                <option value="<?= $k ?>"><?= $v ?></option>
            <?php endforeach; ?>
        </select>
    </div>

</div>

</form>
</div>
</div>

<?php include "../includes/footer.php"; ?>
