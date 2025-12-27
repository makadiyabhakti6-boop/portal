<?php
// 1. SESSION START - This must be at the VERY top to prevent redirects to index.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. DATABASE CONNECTION
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'whatsapp'; // Your database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. INCLUDE HEADER
// If you still get redirected, it means your session variables aren't set in header.php
include "../includes/header.php";

// 4. FETCH DATA FROM TABLE: scheduled
$sql = "SELECT * FROM scheduled ORDER BY schedule_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule Message Log</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        
        /* Top Navigation Header */
        .schedule-header { 
            display: flex; align-items: center; padding: 15px 20px; gap: 15px; 
            background: #fff; border: 1px solid #e1e4e8; border-radius: 8px; margin-bottom: 20px;
        }
        .title-box { display: flex; align-items: center; min-width: 250px; }
        .title-box img { width: 40px; margin-right: 12px; }
        .title-box h4 { margin: 0; color: #4e5d78; font-weight: 500; font-size: 22px; }
        
        /* Button Colors from image_a1cf81.png */
        .btn-search { background-color: #2196f3; color: white; border: none; padding: 8px 25px; border-radius: 0 5px 5px 0; }
        .btn-download-all { background-color: #7d5ebe; color: white; border: none; padding: 8px 20px; border-radius: 5px; box-shadow: 0 4px 6px rgba(125, 94, 190, 0.3); }
        .btn-cancel-top { background-color: #f39c12; color: white; border: none; padding: 8px 20px; border-radius: 5px; }
        .btn-delete-top { background-color: #eb4d4b; color: white; border: none; padding: 8px 20px; border-radius: 5px; }
        .btn-select-all { background-color: #2196f3; color: white; border: none; padding: 5px 15px; border-radius: 4px; }
        .btn-cancel-all { background-color: #4834d4; color: white; border: none; padding: 5px 15px; border-radius: 4px; }

        /* Date Badge */
        .date-badge { 
            background-color: #1abc9c; color: white; padding: 8px 15px; 
            border-radius: 5px; font-size: 14px; cursor: pointer; display: inline-block;
        }

        /* Table UI */
        .table-thead-custom { background-color: #1abc9c; color: white; }
        .table-thead-custom th { border: none; padding: 12px; font-weight: 500; text-align: center; }
        .input-group-text { background-color: #f8f9fa; border-right: none; }
    </style>
</head>
<body>

<div class="container-fluid p-4">
    <div class="schedule-header">
        <div class="title-box">
            <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" alt="icon">
            <h4>Schedule Message Log</h4>
        </div>
        <div class="input-group w-auto ms-auto">
            <span class="input-group-text">Search by</span>
            <select class="form-select" style="width: 120px;"><option>Number</option></select>
        </div>
        <div class="input-group w-auto">
            <input type="text" class="form-control" placeholder="Search here...">
            <button class="btn btn-search">Search</button>
        </div>
    </div>

    <div class="bg-white p-3 rounded shadow-sm border">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>Show <select class="form-select d-inline-block w-auto mx-1"><option>10</option></select> entries</div>
            <div class="d-flex gap-2">
                <button class="btn btn-cancel-top">CANCEL</button>
                <button class="btn btn-delete-top">DELETE</button>
                <button class="btn btn-download-all">Download All</button>
                <div id="reportrange" class="date-badge">
                    <span></span> <i class="fa fa-caret-down ms-2"></i>
                </div>
            </div>
        </div>

        <div class="text-end mb-2">
            <button class="btn btn-select-all">Select All</button>
            <button class="btn btn-cancel-all ms-1">CANCEL ALL</button>
        </div>

        <div class="table-responsive">
            <table id="scheduleTable" class="table table-hover table-bordered w-100">
                <thead class="table-thead-custom">
                    <tr>
                        <th style="width: 40px;">+</th>
                        <th>Camp Name</th>
                        <th>Total</th>
                        <th>Message</th>
                        <th>Schedule Date</th>
                        <th>Status</th>
                        <th>Download</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td class="text-success"><i class="fa fa-plus-circle"></i></td>
                            <td><?php echo htmlspecialchars($row['camp_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['total']); ?></td>
                            <td class="text-start"><?php echo htmlspecialchars(substr($row['message'], 0, 40)); ?>...</td>
                            <td><?php echo date('d-M-Y H:i', strtotime($row['schedule_date'])); ?></td>
                            <td><span class="badge bg-info"><?php echo htmlspecialchars($row['status']); ?></span></td>
                            <td><i class="fa fa-download text-muted"></i></td>
                            <td><button class="btn btn-sm btn-outline-danger">Cancel</button></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">No data available in table</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DateRangePicker logic
    var start = moment('2025-12-26');
    var end = moment('2026-12-26');

    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);
    cb(start, end);
});
</script>
</body>
</html>