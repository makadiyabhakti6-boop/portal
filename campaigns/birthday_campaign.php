<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}
include "../includes/header.php";
include "../config/db.php"; // <-- make sure this is NOT commented
?>


<div class="container-fluid mt-4">

    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="mb-0">🎂 Birthday Campaign</h4>
            <a href="birthday_add.php" class="btn btn-success">+ Add</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table id="birthdayTable" class="table table-bordered text-center align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Type</th>
                        <th>Mobile</th>
                        <th>Wish Time</th>
                        <th>Next Trigger</th>
                        <th>Template</th>
                        <th>Added On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM birthday_campaign ORDER BY id DESC");
                if (mysqli_num_rows($q) > 0) {
                    while ($row = mysqli_fetch_assoc($q)) {
                ?>
                    <tr>
                        <td><?= $row['name'] ?></td>
                        <td><?= date('d-m-Y', strtotime($row['dob'])) ?></td>
                        <td><?= $row['type'] ?></td>
                        <td><?= $row['mobile'] ?></td>
                        <td><?= $row['wish_time'] ?></td>
                        <td><?= date('d-m-Y', strtotime($row['next_trigger'])) ?></td>
                        <td><?= $row['template'] ?></td>
                        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $row['is_active'] ? 'success' : 'danger' ?>">
                                <?= $row['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <a href="birthday_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="birthday_delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Delete?')"
                               class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr>
                        <td colspan="10">No data available in table</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('#birthdayTable').DataTable();
});
</script>

<?php include "../includes/footer.php"; ?>
