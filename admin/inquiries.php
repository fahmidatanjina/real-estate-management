<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

// Delete inquiry
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: inquiries.php?msg=deleted');
    exit;
}

// Mark as replied & send notification to user
if(isset($_GET['reply'])){
    $inq_id = $_GET['reply'];
    
    // Get inquiry details
    $inq = $pdo->prepare("SELECT i.*, p.title as property_title, u.name as user_name FROM inquiries i LEFT JOIN properties p ON i.property_id=p.id LEFT JOIN users u ON i.user_id=u.id WHERE i.id=?");
    $inq->execute([$inq_id]);
    $inq_data = $inq->fetch();

    // Update status
    $stmt = $pdo->prepare("UPDATE inquiries SET status='replied' WHERE id = ?");
    $stmt->execute([$inq_id]);

    // Send notification to user
    if($inq_data && $inq_data['user_id']){
        $notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?,?,?,?)");
        $notif->execute([
            $inq_data['user_id'],
            "Your Inquiry Has Been Replied!",
            "Admin has replied to your inquiry about: ".($inq_data['property_title'] ?? 'General Inquiry'),
            'reply'
        ]);
    }

    header('Location: inquiries.php?msg=replied');
    exit;
}

$inquiries = $pdo->query("
    SELECT i.*, u.name as user_name, u.email as user_email, p.title as property_title 
    FROM inquiries i 
    LEFT JOIN users u ON i.user_id = u.id 
    LEFT JOIN properties p ON i.property_id = p.id 
    ORDER BY i.created_at DESC
")->fetchAll();

// Unread notifications
$unread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
$unread->execute([$_SESSION['user_id']]);
$unread_count = $unread->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inquiries - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e, #16213e);
            padding: 20px 0;
        }
        .sidebar a { color: #fff; padding: 12px 20px; display: block; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); }
        .sidebar .brand { font-size: 1.5rem; font-weight: bold; padding: 20px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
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
            <h2 class="mb-4">📨 Manage Inquiries</h2>

            <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php
                if($_GET['msg'] == 'deleted') echo 'Inquiry deleted!';
                elseif($_GET['msg'] == 'replied') echo 'Marked as replied & user notified!';
                ?>
            </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">📋 All Inquiries (<?= count($inquiries) ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if($inquiries): ?>
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Property</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($inquiries as $inq): ?>
                            <tr>
                                <td><?= $inq['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($inq['user_name']) ?></strong>
                                    <small class="d-block text-muted"><?= $inq['user_email'] ?></small>
                                </td>
                                <td><?= htmlspecialchars($inq['property_title'] ?? 'General') ?></td>
                                <td><?= htmlspecialchars(substr($inq['message'], 0, 50)) ?>...</td>
                                <td>
                                    <?php $badge = $inq['status'] == 'pending' ? 'warning' : 'success'; ?>
                                    <span class="badge bg-<?= $badge ?>"><?= $inq['status'] ?></span>
                                </td>
                                <td><?= date('d M Y', strtotime($inq['created_at'])) ?></td>
                                <td>
                                    <?php if($inq['status'] == 'pending'): ?>
                                    <a href="?reply=<?= $inq['id'] ?>" class="btn btn-success btn-sm me-1">
                                        <i class="fas fa-check me-1"></i>Reply
                                    </a>
                                    <?php endif; ?>
                                    <a href="?delete=<?= $inq['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No inquiries yet!</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
