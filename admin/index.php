<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

// Get statistics
$total_properties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_inquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$available_properties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='available'")->fetchColumn();

// Unread notifications
$unread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
$unread->execute([$_SESSION['user_id']]);
$unread_count = $unread->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RealEstate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e, #16213e);
            padding: 20px 0;
        }
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        .sidebar .brand { font-size: 1.5rem; font-weight: bold; padding: 20px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .stat-card { border-radius: 15px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .top-bar { background: white; padding: 15px 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="brand">🏠 RealEstate<br><small style="font-size:0.7rem;opacity:0.7">Admin Panel</small></div>
            <a href="index.php"><i class="fas fa-dashboard me-2"></i> Dashboard</a>
            <a href="properties.php"><i class="fas fa-home me-2"></i> Properties</a>
            <a href="users.php"><i class="fas fa-users me-2"></i> Users</a>
            <a href="inquiries.php"><i class="fas fa-envelope me-2"></i> Inquiries</a>
            <a href="agents.php"><i class="fas fa-user-tie me-2"></i> Agents</a>
            <a href="../notifications.php">
                <i class="fas fa-bell me-2"></i> Notifications
                <?php if($unread_count > 0): ?>
                <span class="badge bg-danger"><?= $unread_count ?></span>
                <?php endif; ?>
            </a>
            <a href="../index.php"><i class="fas fa-globe me-2"></i> View Site</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <!-- Top Bar -->
            <div class="top-bar mb-4 rounded-3">
                <h4 class="mb-0">📊 Dashboard</h4>
                <div class="d-flex align-items-center gap-3">
                    <a href="../notifications.php" class="btn btn-outline-primary position-relative">
                        <i class="fas fa-bell"></i>
                        <?php if($unread_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $unread_count ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <span class="text-muted">Welcome, <strong><?= $_SESSION['user_name'] ?></strong>!</span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-primary text-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Total Properties</h6>
                                <h2><?= $total_properties ?></h2>
                            </div>
                            <i class="fas fa-home fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-success text-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Total Users</h6>
                                <h2><?= $total_users ?></h2>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-warning text-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Inquiries</h6>
                                <h2><?= $total_inquiries ?></h2>
                            </div>
                            <i class="fas fa-envelope fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-info text-white p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6>Available</h6>
                                <h2><?= $available_properties ?></h2>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card p-3 shadow-sm">
                        <h5>Properties Overview</h5>
                        <canvas id="propertyChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card p-3 shadow-sm">
                        <h5>User Statistics</h5>
                        <canvas id="userChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
new Chart(document.getElementById('propertyChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Sold', 'Rented'],
        datasets: [{
            data: [<?= $available_properties ?>, 
                   <?= $pdo->query("SELECT COUNT(*) FROM properties WHERE status='sold'")->fetchColumn() ?>,
                   <?= $pdo->query("SELECT COUNT(*) FROM properties WHERE status='rented'")->fetchColumn() ?>],
            backgroundColor: ['#0d6efd', '#dc3545', '#198754']
        }]
    }
});

new Chart(document.getElementById('userChart'), {
    type: 'bar',
    data: {
        labels: ['Admin', 'Agent', 'User'],
        datasets: [{
            label: 'Users',
            data: [<?= $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn() ?>,
                   <?= $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn() ?>,
                   <?= $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn() ?>],
            backgroundColor: ['#dc3545', '#fd7e14', '#0d6efd']
        }]
    }
});
</script>
</body>
</html>
