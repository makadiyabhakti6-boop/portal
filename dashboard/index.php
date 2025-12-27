<?php
session_start();

// Protect page: redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /portal/auth/login.php");
    exit;
}

// Safe session variables
$userName = $_SESSION['user_name'] ?? 'User';
$profileImage = !empty($_SESSION['profile_image'])
    ? "/portal/uploads/" . $_SESSION['profile_image']
    : "/portal/assets/default-user.png";
?>

<?php include "../includes/header.php"; ?>

<style>
/* ===== DASHBOARD CONTENT ===== */
.dashboard-container {
    padding: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    margin: 0;
    color: #4b63f2;
    font-size: 20px;
}

.card p {
    margin-top: 10px;
    color: #555;
}

.dashboard-header {
    margin-bottom: 30px;
}
</style>

<!-- DASHBOARD CONTENT -->
<div class="dashboard-container">

    <div class="dashboard-header">
        <h2>Welcome, <b><?php echo htmlspecialchars($userName); ?></b></h2>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Users</h3>
            <p>Total registered users</p>
        </div>

        <div class="card">
            <h3>Activity</h3>
            <p>Recent login activity</p>
        </div>

        <div class="card">
            <h3>Messages</h3>
            <p>System notifications</p>
        </div>

        <div class="card">
            <h3>Support</h3>
            <p>Help & assistance</p>
        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
