<?php


// Protect pages
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

// Safe session variables
$userName = $_SESSION['user_name'] ?? 'User';
$profileImage = !empty($_SESSION['profile_image'])
    ? "/portal/uploads/" . $_SESSION['profile_image']
    : "/portal/assets/default-user.png";

// Get current page for active menu
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portal</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    margin: 0;
    background: #f5f7fb;
}

/* ===== TOPBAR ===== */
.topbar {
    background: #ffffff;
    padding: 12px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.menu {
    display: flex;
    gap: 20px;
    font-weight: 500;
}

.menu a {
    text-decoration: none;
    color: #444;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    padding: 6px 10px;
    border-radius: 6px;
    transition: color 0.2s ease;
}

.menu a:hover {
    color: #0d6efd;
}

.menu a.active {
    color: #0d6efd;
    font-weight: 600;
    background: transparent;
}

/* ===== DROPDOWNS ===== */
.dropdown {
    position: relative;
}

.dropdown-toggle {
    cursor: pointer;
}

.dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background: white;
    min-width: 200px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    z-index: 1000;
}

.dropdown-menu a {
    padding: 10px 15px;
    display: block;
    color: #444;
    text-decoration: none;
    transition: color 0.2s ease, background 0.2s ease;
}

.dropdown-menu a:hover {
    background: #f0f0f0;
    color: #0d6efd;
}

/* Open dropdown */
.dropdown.active .dropdown-menu {
    display: block;
}

/* ===== RIGHT SIDE ===== */
.right-icons {
    display: flex;
    align-items: center;
    gap: 20px;
}

.right-icons a {
    text-decoration: none;
    color: #444;
    display: flex;
    align-items: center;
    gap: 5px;
}

.right-icons a:hover {
    color: #0d6efd;
}

.profile img {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
    border: 1px solid #ccc;
}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">

    <!-- LEFT MENU -->
    <div class="menu">
        <a href="/portal/dashboard/index.php" class="<?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <!-- SEND WA DROPDOWN -->
        <div class="dropdown <?php echo in_array($currentPage, ['quick.php','csv.php','tags.php','group.php','birthday.php']) ? 'active' : ''; ?>">
            <a class="dropdown-toggle">
                <i class="bi bi-send"></i> Send WA
            </a>
            <div class="dropdown-menu">
                <a href="/portal/send/quick.php">Send Quick Campaign</a>
                <a href="/portal/send/csv.php">Send CSV Campaign</a>
                <a href="/portal/send/tags.php">Send By Tags</a>
                <a href="/portal/send/group.php">Send By Group</a>
                <a href="/portal/campaigns/birthday_add.php">Send Birthday Campaign</a>
            </div>
        </div>

        <!-- REPORTS DROPDOWN -->
        <div class="dropdown <?php echo in_array($currentPage, ['send.php','scheduled.php','tag.php','form.php','template.php']) ? 'active' : ''; ?>">
            <a class="dropdown-toggle">
                <i class="bi bi-envelope-paper"></i> Reports
            </a>
            <div class="dropdown-menu">
                <a href="/portal/reports/send.php">Sending History</a>
                <a href="/portal/reports/scheduled.php">Scheduled Log</a>
                <a href="/portal/reports/tag.php">Tagging Numbers</a>
                <a href="/portal/reports/form.php">WhatsApp Forms</a>
                <a href="/portal/reports/template.php">Flow Template Responses</a>
            </div>
        </div>

        <!-- SETTINGS DROPDOWN -->
        <div class="dropdown <?php echo in_array($currentPage, ['manage_official.php','optOut.php','tags.php','manage_agent.php','agent_report.php','catalog_orders.php','qr_generator.php']) ? 'active' : ''; ?>">
            <a class="dropdown-toggle">
                <i class="bi bi-gear"></i> Settings
            </a>
            <div class="dropdown-menu">
                <a href="/portal/setting/manage_official.php">Manage Official Numbers</a>
                <a href="/portal/setting/optOut.php">OptOut / BlackList</a>
                <a href="/portal/setting/tags.php">Tags</a>
                <a href="/portal/setting/manage_agent.php">Manage Agent</a>
                <a href="/portal/setting/agent_report.php">Agent Report</a>
                <a href="/portal/setting/catalog_orders.php">Catalog Orders</a>
                <a href="/portal/setting/qr_generator.php">QR Generator</a>
            </div>
        </div>

        <!-- RESELLER DROPDOWN -->
        <div class="dropdown <?php echo in_array($currentPage, ['manage_user.php','manage_credit.php','credit_history.php','credit_license.php','duration_license.php','voucher_manage.php']) ? 'active' : ''; ?>">
            <a class="dropdown-toggle">
                <i class="bi bi-people"></i> Reseller
            </a>
            <div class="dropdown-menu">
                <a href="/portal/reseller/manage_user.php">Manage User</a>
                <a href="/portal/reseller/manage_credit.php">Manage Credit</a>
                <a href="/portal/reseller/credit_history.php">Credit History</a>
                <a href="/portal/reseller/credit_license.php">Credit Licence</a>
                <a href="/portal/reseller/duration_license.php">Duration Licence</a>
                <a href="/portal/reseller/voucher_manage.php">Voucher Manage</a>
            </div>
        </div>

        <!-- SINGLE LINKS -->
        <a href="/portal/chat/index.php">Chat</a>
        <a href="/portal/chatbot/index.php">ChatBot</a>
        <a href="/portal/api/index.php">API</a>
        <a href="/portal/template/index.php">Template</a>
    </div>

    <!-- RIGHT SIDE -->
    <div class="right-icons">
        <a href="/portal/notifications/index.php">
            <i class="bi bi-bell fs-5"></i>
        </a>

        <a href="/portal/acc/profile.php" class="profile">
            <img src="<?php echo $profileImage; ?>" alt="Profile"> <?php echo htmlspecialchars($userName); ?>
        </a>

        <a href="/portal/auth/logout.php" class="text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

</div>

<!-- UNIVERSAL DROPDOWN JS -->
<script>
document.addEventListener("DOMContentLoaded", function(){
    document.querySelectorAll('.dropdown-toggle').forEach(function(toggle){
        toggle.addEventListener('click', function(e){
            e.preventDefault();

            // Close other dropdowns
            document.querySelectorAll('.dropdown').forEach(function(dd){
                if(dd !== toggle.parentElement){
                    dd.classList.remove('active');
                }
            });

            // Toggle current dropdown
            toggle.parentElement.classList.toggle('active');
        });
    });

    // Close dropdown if click outside
    document.addEventListener('click', function(e){
        if(!e.target.closest('.dropdown')){
            document.querySelectorAll('.dropdown').forEach(function(dd){
                dd.classList.remove('active');
            });
        }
    });
});
</script>
</body>
</html>
