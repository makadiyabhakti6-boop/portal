<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'whatsapp'; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Include your header/layout
include "../includes/header.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Number - Tags</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        .tag-header { display: flex; align-items: center; padding: 15px 20px; gap: 10px; background: #fff; border-bottom: 1px solid #eee; }
        .title-box { display: flex; align-items: center; min-width: 150px; }
        .title-box img { width: 35px; margin-right: 10px; }
        .title-box h4 { margin: 0; color: #4e5d78; font-size: 22px; }
        .btn-add-user { background-color: #1abc9c; color: white; border: none; padding: 6px 15px; border-radius: 5px; }
        .btn-add-tag { background-color: #2196f3; color: white; border: none; padding: 6px 15px; border-radius: 5px; }
        .btn-edit-keys { background-color: #7d5ebe; color: white; border: none; padding: 6px 15px; border-radius: 5px; }
        .btn-search { background-color: #2196f3; color: white; border: none; padding: 8px 25px; border-radius: 0 5px 5px 0; }
        .table-thead-custom { background-color: #1abc9c; color: white; }
        .table-thead-custom th { border: none; padding: 12px; text-align: center; }
    </style>
</head>
<body>

<div class="tag-header">
    <div class="title-box">
        <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" alt="icon">
        <h4>User Number</h4>
    </div>
    <button class="btn btn-add-user">Add UserNumber</button>
    <button class="btn btn-add-tag">Add New Tag</button>
    <button class="btn btn-edit-keys">Edit UserNumber Keys</button>

    <div class="ms-auto d-flex gap-2">
        <select class="form-select w-auto"><option>Search by keys (All)</option></select>
        <div class="input-group" style="width: 300px;">
            <input type="text" class="form-control" placeholder="Search here...">
            <button class="btn btn-search">Search</button>
        </div>
    </div>
</div>

<div class="container-fluid px-4 mt-4">
    <div class="bg-white p-3 rounded shadow-sm border">
        
        <div class="d-flex justify-content-between mb-3">
           
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-sm" style="background-color: #2196f3; border:none;">Select All</button>
                <button class="btn btn-sm" style="background-color: #7d5ebe; color:white;">More Action</button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tagTable" class="table table-hover table-bordered w-100">
                <thead class="table-thead-custom">
                    <tr>
                        <th style="width: 40px;">+</th>
                        <th>Mobile No</th>
                        <th>Tags</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
<?php
$sql = "SELECT * FROM teg ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
<tr class="text-center">
    <td><i class="fa fa-plus-circle text-success"></i></td>
    <td><?= htmlspecialchars($row['mobile_no']) ?></td>
    <td><?= htmlspecialchars($row['tag_name']) ?></td>
    <td>
        <button class="btn btn-sm btn-outline-primary">
            <i class="fa fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger">
            <i class="fa fa-trash"></i>
        </button>
    </td>
</tr>
<?php endwhile; else: ?>
<tr class="text-center text-muted">
    <td></td>
    <td>No data available</td>
    <td></td>
    <td></td>
</tr>
<?php endif; ?>
</tbody>

            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Re-initialize to ensure 4 columns are recognized
    if ($.fn.DataTable.isDataTable('#tagTable')) {
        $('#tagTable').DataTable().destroy();
    }

    $('#tagTable').DataTable({
        "paging": true,
        "ordering": true,
        "columnDefs": [
            { "orderable": false, "targets": [0, 3] } // Columns 1 and 4 are not sortable
        ]
    });
});
</script>

</body>
</html>
<?php ob_end_flush(); ?>