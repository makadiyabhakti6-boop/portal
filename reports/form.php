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
$db   = 'whatsapp'; // Using your provided DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. IMPORT HEADER
include "../includes/header.php"; 

// 4. FETCH DATA FROM TABLE: form
$sql = "SELECT * FROM form ORDER BY created_on DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WappForm Report</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        
        .form-header { 
            display: flex; align-items: center; padding: 15px 20px; gap: 15px; 
            background: #fff; border-bottom: 1px solid #eee; flex-wrap: wrap;
        }
        .title-box h4 { margin: 0; color: #4e5d78; font-weight: 400; font-size: 24px; }
        
        /* Buttons from your image_a47314.png */
        .btn-create-form { background-color: #2196f3; color: white; border: none; padding: 8px 20px; border-radius: 5px; }
        .btn-view-responses { background-color: #f39c12; color: white; border: none; padding: 8px 20px; border-radius: 5px; }

        /* Calendar Badge (The Teal Button) */
        .date-badge { 
            background-color: #1abc9c; color: white; padding: 8px 15px; 
            border-radius: 5px; font-size: 14px; cursor: pointer; display: inline-block;
            border: none;
        }

        /* Table UI */
        .table-thead-custom { background-color: #1abc9c; color: white; }
        .table-thead-custom th { border: none; padding: 12px; font-weight: 500; text-align: center; }
        .table-container { background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #eee; }
    </style>
</head>
<body>

<div class="form-header">
    <div class="title-box">
        <h4>WappForm Report</h4>
    </div>
    <div class="ms-auto d-flex gap-2">
        <button class="btn btn-create-form">Create Form</button>
        <button class="btn btn-view-responses">View All Form Responses</button>
    </div>
</div>

<div class="container-fluid px-4 mt-4">
    <div class="table-container shadow-sm">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                Show <select class="form-select d-inline-block w-auto mx-1"><option>10</option></select> entries
            </div>
            
            <div id="reportrange" class="date-badge">
                <i class="fa fa-calendar me-2"></i>
                <span></span> <i class="fa fa-caret-down ms-2"></i>
            </div>
        </div>

        <div class="table-responsive">
            <table id="formTable" class="table table-hover table-bordered w-100">
                <thead class="table-thead-custom">
                    <tr>
                        <th style="width: 40px;">+</th>
                        <th>Form name</th>
                        <th>Notes</th>
                        <th>Created On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="text-center align-middle">
                            <td class="text-success"><i class="fa fa-plus-circle"></i></td>
                            <td><?php echo htmlspecialchars($row['form_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['notes']); ?></td>
                            <td><?php echo date('d-M-Y', strtotime($row['created_on'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">No data available in table</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="small text-muted">Showing 0 to 0 of 0 entries</div>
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
    // Initialize DateRangePicker logic for form.php
    // Setting default range to match your image (2020 to 2025)
    var start = moment('2020-12-26');
    var end = moment('2025-12-26');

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

    // Optional: Filter table based on date selection
    $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
        console.log("Selected Date Range: " + picker.startDate.format('YYYY-MM-DD') + " to " + picker.endDate.format('YYYY-MM-DD'));
        // You can add an AJAX call here to refresh the table based on the date
    });
});
</script>

</body>
</html>
<?php ob_end_flush(); ?>