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
        <div class="card-header d-flex align-items-center gap-2">
            <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" width="35">
            <h5 class="mb-0">Quick WAPP Message</h5>
        </div>

        <div class="card-body">
            <form method="POST" action="send_quick.php">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Template</label>
                        <select class="form-select" name="template">
                            <option value="">Select Official Template</option>
                            <option value="hello_template">Hello Template</option>
                            <option value="offer_template">Offer Template</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Campaign Name</label>
                        <input type="text" name="campaign_name" class="form-control" placeholder="enter text" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Country</label>
                        <select class="form-select" name="country">
                            <option value="+91">India (+91)</option>
                            <option value="+1">USA (+1)</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger w-100">
                            Exclude Past Campaigns
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Numbers</label>
                    <textarea name="numbers" class="form-control" rows="5"
                        placeholder="" required></textarea>
                    <small class="text-muted">One number per line</small>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" name="send_now" class="btn btn-primary">
                        Send Now
                    </button>

                    <button type="submit" name="schedule" class="btn btn-secondary">
                        Schedule Date
                    </button>

                    <select class="form-select w-25 ms-auto">
                        <option></option>
                    </select>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
