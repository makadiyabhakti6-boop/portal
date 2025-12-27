<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}
include "../includes/header.php";
?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-spreadsheet text-success"></i>
                Wapp Message Dynamic (Official) By CSV/XLS
            </h5>
        </div>

        <div class="card-body">
            <form action="csv_process.php" method="POST" enctype="multipart/form-data">

                <!-- TEMPLATE -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Template</label>
                        <select name="template" class="form-select" required>
                            <option value="">Select Official Template</option>
                            <option value="welcome_template">Welcome Template</option>
                            <option value="offer_template">Offer Template</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Select Media Link Column (optional)
                        </label>
                        <select name="media_column" class="form-select">
                            <option value="">NA</option>
                            <option value="B">Column B</option>
                            <option value="C">Column C</option>
                        </select>
                    </div>
                </div>

                <!-- MOBILE COLUMN -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Country</label>
                        <select name="country_code" class="form-select">
                            <option value="+91">India (+91)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Mobile Column</label>
                        <select name="mobile_column" class="form-select" required>
                            <option value="A">Column A</option>
                            <option value="B">Column B</option>
                        </select>
                    </div>
                </div>

                <!-- CSV UPLOAD -->
                <div class="mb-4">
                    <label class="form-label">
                        Upload Number CSV / Excel File (Max 20MB)
                    </label>
                    <input type="file" name="csv_file"
                           class="form-control"
                           accept=".csv,.xls,.xlsx"
                           required>
                    <small class="text-muted">
                        Only mobile numbers in selected column
                    </small>
                </div>

                <!-- ACTIONS -->
                <div class="d-flex gap-3">
                    <button type="submit" name="send_now" class="btn btn-primary">
                        <i class="bi bi-send"></i> Send Now
                    </button>

                    <button type="submit" name="schedule" class="btn btn-secondary">
                        <i class="bi bi-calendar"></i> Schedule Date
                    </button>

                    <button type="submit" name="exclude" class="btn btn-danger">
                        Exclude Past Campaigns
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
