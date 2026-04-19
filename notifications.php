<?php require_once 'config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

// Mark as read
if(isset($_GET['read'])){
    $stmt = $pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?");
    $stmt->execute([$_GET['read'], $_SESSION['user_id']]);
    header('Location: notifications.php');
    exit;
}

// Mark all as read
if(isset($_GET['read_all'])){
    $stmt = $pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    header('Location: notifications.php');
    exit;
}

$notifications = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$notifications->execute([$_SESSION['user_id']]);
$notifications = $notifications->fetchAll();

$unread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
$unread->execute([$_SESSION['user_id']]);
$unread_count = $unread->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - RealEstate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background:#f8f9fa;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🏠 RealEstate</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="properties.php">Properties</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
                <li class="nav-item">
                    <a class="nav-link active" href="notifications.php">
                        <i class="fas fa-bell me-1"></i>Notifications
                        <?php if($unread_count > 0): ?>
                        <span class="badge bg-danger"><?= $unread_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="notifications.php">
        <i class="fas fa-bell me-1"></i>
        <?php
        $notif_count = 0;
        if(isset($_SESSION['user_id'])){
            $n = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
            $n->execute([$_SESSION['user_id']]);
            $notif_count = $n->fetchColumn();
        }
        if($notif_count > 0) echo '<span class="badge bg-danger">'.$notif_count.'</span>';
        ?>
    </a>
</li>
<li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<div class="bg-dark text-white py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-bell me-2"></i>Notifications</h2>
            <p class="mb-0"><?= $unread_count ?> unread notifications</p>
        </div>
        <?php if($unread_count > 0): ?>
        <a href="?read_all=1" class="btn btn-outline-light">
            <i class="fas fa-check-double me-2"></i>Mark All as Read
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="container my-5">
    <?php if($notifications): ?>
    <?php foreach($notifications as $notif): ?>
    <div class="card border-0 shadow-sm mb-3 <?= $notif['is_read'] ? '' : 'border-start border-primary border-4' ?>">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <?php
                    $icon_color = 'primary';
                    $icon = 'bell';
                    if($notif['type'] == 'inquiry'){ $icon = 'envelope'; $icon_color = 'warning'; }
                    elseif($notif['type'] == 'property'){ $icon = 'home'; $icon_color = 'success'; }
                    elseif($notif['type'] == 'reply'){ $icon = 'reply'; $icon_color = 'info'; }
                    elseif($notif['type'] == 'register'){ $icon = 'user-plus'; $icon_color = 'primary'; }
                    ?>
                    <div class="bg-<?= $icon_color ?> text-white rounded-circle d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                        <i class="fas fa-<?= $icon ?>"></i>
                    </div>
                </div>
                <div>
                    <h6 class="fw-bold mb-1">
                        <?= htmlspecialchars($notif['title']) ?>
                        <?php if(!$notif['is_read']): ?>
                        <span class="badge bg-danger ms-2">New</span>
                        <?php endif; ?>
                    </h6>
                    <p class="text-muted mb-1"><?= htmlspecialchars($notif['message']) ?></p>
                    <small class="text-muted"><i class="fas fa-clock me-1"></i><?= date('d M Y, h:i A', strtotime($notif['created_at'])) ?></small>
                </div>
            </div>
            <?php if(!$notif['is_read']): ?>
            <a href="?read=<?= $notif['id'] ?>" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-check me-1"></i>Mark Read
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">No notifications yet!</h4>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
    <p>&copy; 2026 RealEstate Management System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>