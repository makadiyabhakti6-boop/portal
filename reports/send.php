<?php
// 1. Database Connection
$conn = new mysqli('localhost', 'root', '', 'whatsapp');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// 2. Header Import
include "../includes/header.php"; 

// 3. Data Query
$result = $conn->query("SELECT * FROM sending_history ORDER BY submit_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Message History</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        body { background-color: #fcfcfc; font-family: 'Segoe UI', sans-serif; font-size: 14px; }
        .header-custom { display: flex; align-items: center; padding: 15px; background: #fff; border-bottom: 1px solid #eee; gap: 10px; }
        .teal-header { background-color: #1abc9c; color: white; text-align: center; }
        /* Teal Calendar Button Styling */
        .date-btn { background-color: #1abc9c; color: white; padding: 8px 15px; border-radius: 5px; cursor: pointer; border: none; min-width: 250px; }
        .btn-purple { background-color: #7d5ebe; color: white; border: none; padding: 8px 20px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="header-custom">
    <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" width="35">
    <h5 class="m-0">Official Message History</h5>
    <input type="text" class="form-control w-auto ms-auto" id="customSearch" placeholder="Search here">
    <button class="btn btn-primary">Search</button>
    <button class="btn btn-purple">Download All</button>
</div>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between mb-3">
        <div class="btn-group">
            <button class="btn btn-outline-secondary active">All Type</button>
            <button class="btn btn-outline-secondary">WEB</button>
            <button class="btn btn-outline-secondary">API</button>
        </div>
        <div id="reportrange" class="date-btn">
            <i class="fa fa-calendar"></i>&nbsp;<span></span> <i class="fa fa-caret-down ms-2"></i>
        </div>
    </div>

    <div class="bg-white p-3 border rounded shadow-sm">
        <table id="sendTable" class="table table-hover w-100">
            <thead class="teal-header">
                <tr>
                    <th>+</th>
                    <th>Type</th>
                    <th>Template</th>
                    <th>Mobile</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>READ</th>
                    <th>DLVD</th>
                    <th>FAIL</th>
                    <th>DL</th>
                    <th>RS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="text-center">
                    <td class="text-success"><i class="fa fa-plus-circle"></i></td>
                    <td><?= $row['type'] ?></td>
                    <td><?= $row['template_name'] ?></td>
                    <td><?= $row['mobile'] ?></td>
                    <td class="text-start"><?= substr($row['message'], 0, 25) ?>...</td>
                    <td><?= date('d M Y', strtotime($row['submit_date'])) ?></td>
                    <td class="text-primary fw-bold"><?= $row['read_count'] ?></td>
                    <td class="text-success fw-bold"><?= $row['dlvd_count'] ?></td>
                    <td class="text-danger fw-bold"><?php echo $row['failed_count']; ?></td>
                    <td><i class="fa fa-download text-muted"></i></td>
                    <td><i class="fa fa-redo text-muted"></i></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Table
    var table = $('#sendTable').DataTable({ "dom": 'rtip' });

    // Initialize Calendar
    function cb(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }

    $('#reportrange').daterangepicker({
        startDate: moment().subtract(29, 'days'),
        endDate: moment(),
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()]
        }
    }, cb);

    cb(moment().subtract(29, 'days'), moment());
});
</script>
</body>
</html>