<?php
session_start();
require "../includes/db.php";
include "../includes/header.php";

// Fetch groups
$groups = mysqli_query($conn, "SELECT * FROM groups ORDER BY id DESC");
?>

<style>
.group-card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}
.btn-green{
    background:#20c997;
    color:#fff;
    font-weight:600;
}
.table thead{
    background:#20c997;
    color:#fff;
}
</style>

<div class="container-fluid mt-4">
<div class="group-card">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="bi bi-people"></i> Group Master</h4>
    <div>
        <button class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addGroupModal">
            Create Group
        </button>
        <button class="btn btn-green">Fetch from WAChannel</button>
    </div>
</div>

<!-- TABLE -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Group Name</th>
            <th>Created On</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if(mysqli_num_rows($groups) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($groups)): ?>
            <tr>
                <td><?= htmlspecialchars($row['group_name']) ?></td>
                <td><?= date("d-m-Y H:i", strtotime($row['created_at'])) ?></td>
                <td>0</td>
                <td>•••</td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center">No Groups Found</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</div>
</div>

<!-- ADD GROUP MODAL -->
<div class="modal fade" id="addGroupModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<form method="POST" action="group_process.php">

<div class="modal-header">
    <h5 class="modal-title">Create New Group</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <label class="mb-2">Group Name</label>
    <input type="text" name="group_name" class="form-control" required>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-green">Save Group</button>
</div>

</form>

</div>
</div>
</div>

<?php include "../includes/footer.php"; ?>
