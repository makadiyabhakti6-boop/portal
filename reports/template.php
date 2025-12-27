<?php
// 1. SESSION & REDIRECT PROTECTION
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. DATABASE CONNECTION
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'whatsapp'; // Assuming your DB name is 'whatsapp', change to 'template' if needed

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. IMPORT HEADER
include "../includes/header.php"; 

// 4. FETCH DATA FROM TABLE: template
$sql = "SELECT * FROM template ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Flow Response Report</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        body { background-color: #fcfcfc; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        
        .template-header { 
            padding: 15px 20px; 
            background: #fff; border-bottom: 1px solid #eee;
        }
        .template-header h4 { margin: 0; color: #4e5d78; font-weight: 400; font-size: 24px; }
        
        /* Buttons from image_ae6ac5.png */
        .btn-download-flow { background-color: #2196f3; color: white; border: none; padding: 8px 20px; border-radius: 5px; font-weight: 500; }

        /* Date Badge Teal */
        .date-badge { 
            background-color: #1abc9c; color: white; padding: 8px 15px; 
            border-radius: 5px; font-size: 14px; cursor: pointer; display: inline-block;
        }

        /* Table Design */
        .table-thead-custom { background-color: #1abc9c; color: white; }
        .table-thead-custom th { border: none; padding: 12px; font-weight: 500; text-align: center; }
        .table-container { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="template-header">
    <h4>Flow Response Report</h4>
</div>

<div class="container-fluid px-4 mt-4">
    <div class="table-container shadow-sm">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                Show <select class="form-select d-inline-block w-auto mx-1"><option>10</option></select> entries
            </div>
            
            <div class="d-flex gap-2">
                <button class="btn btn-download-flow">Download Flow Response</button>
                <div id="reportrange" class="date-badge">
                    <span>December 26, 2024 - December 26, 2025</span> <i class="fa fa-caret-down ms-2"></i>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table id="templateTable" class="table table-hover table-bordered w-100">
                <thead class="table-thead-custom">
                    <tr>
                        <th style="width: 40px;">+</th>
                        <th>From Number</th>
                        <th>To Number</th>
                        <th>Response Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="text-center align-middle">
                            <td class="text-success"><i class="fa fa-plus-circle"></i></td>
                            <td><?php echo htmlspecialchars($row['from_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['to_number']); ?></td>
                            <td><?php echo date('d-M-Y H:i', strtotime($row['response_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No data available in table</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="px-3 py-2 border rounded" style="color: #2196f3; background-color: #f8faff;">
                Showing 0 to 0 of 0 entries
            </div>
            <div class="btn-group">
                <button class="btn btn-sm btn-light border">Previous</button>
                <button class="btn btn-sm btn-light border">Next</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
$(document).ready(function() {
    // Calendar Dates from image_ae6ac5.png
    var start = moment('2024-12-26');
    var end = moment('2025-12-26');

    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
           'Today': [moment(), moment()],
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
<?php ob_end_flush(); ?>