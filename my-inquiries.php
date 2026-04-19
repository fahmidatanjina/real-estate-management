<?php require_once 'config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$inquiries = $pdo->prepare("
    SELECT i.*, p.title as property_title, p.image as property_image, p.location as property_location
    FROM inquiries i 
    LEFT JOIN properties p ON i.property_id = p.id 
    WHERE i.user_id = ?
    ORDER BY i.created_at DESC
");
$inquiries->execute([$user_id]);
$inquiries = $inquiries->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Inquiries - RealEstate</title>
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
    <div class="container">
        <h2><i class="fas fa-envelope me-2"></i>My Inquiries</h2>
        <p class="mb-0">All inquiries you have sent</p>
    </div>
</div>

<div class="container my-5">
    <?php if($inquiries): ?>
    <div class="row">
        <?php foreach($inquiries as $inq): ?>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= $inq['property_image'] ? 'uploads/'.$inq['property_image'] : 'images/default.jpg' ?>" 
                             width="80" height="60" style="object-fit:cover;border-radius:8px;" class="me-3">
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($inq['property_title'] ?? 'General Inquiry') ?></h6>
                            <small class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($inq['property_location'] ?? '') ?></small>
                        </div>
                    </div>
                    <p class="text-muted"><?= htmlspecialchars($inq['message']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($inq['created_at'])) ?></small>
                        <span class="badge bg-<?= $inq['status']=='pending'?'warning':'success' ?>">
                            <?= ucfirst($inq['status']) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">No inquiries yet!</h4>
        <a href="properties.php" class="btn btn-primary mt-3">
            <i class="fas fa-home me-2"></i>Browse Properties
        </a>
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