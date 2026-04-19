<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - RealEstate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🏠 RealEstate</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="properties.php">Properties</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin Panel</a></li>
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
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link btn btn-primary text-white px-3" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<div class="bg-dark text-white py-5">
    <div class="container text-center py-3">
        <h1 class="display-5 fw-bold">About RealEstate</h1>
        <p class="lead">Your trusted partner in finding the perfect property</p>
    </div>
</div>

<!-- About Section -->
<div class="container my-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Who We Are</h2>
            <p class="text-muted">RealEstate Management System is a modern online platform that helps people buy, sell, and rent properties easily. We connect property owners with potential buyers and renters through our easy-to-use platform.</p>
            <p class="text-muted">Our system provides a seamless experience for both property owners and seekers, with features like property listing, search, filtering, and inquiry management.</p>
            <a href="properties.php" class="btn btn-primary mt-2">
                <i class="fas fa-home me-2"></i>Browse Properties
            </a>
        </div>
        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-6">
                    <div class="card text-center p-4 shadow-sm border-0 bg-primary text-white rounded-3">
                        <h2 class="fw-bold">
                            <?= $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn() ?>+
                        </h2>
                        <p class="mb-0">Properties</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card text-center p-4 shadow-sm border-0 bg-success text-white rounded-3">
                        <h2 class="fw-bold">
                            <?= $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?>+
                        </h2>
                        <p class="mb-0">Users</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card text-center p-4 shadow-sm border-0 bg-warning text-white rounded-3">
                        <h2 class="fw-bold">
                            <?= $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn() ?>+
                        </h2>
                        <p class="mb-0">Inquiries</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card text-center p-4 shadow-sm border-0 bg-info text-white rounded-3">
                        <h2 class="fw-bold">100%</h2>
                        <p class="mb-0">Satisfaction</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features -->
    <h2 class="text-center fw-bold mb-4">Why Choose Us?</h2>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center h-100">
                <div class="bg-primary text-white rounded-circle p-3 mx-auto mb-3" style="width:60px;height:60px;">
                    <i class="fas fa-search"></i>
                </div>
                <h5>Easy Search</h5>
                <p class="text-muted">Search and filter properties by location, price, type and category easily.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center h-100">
                <div class="bg-success text-white rounded-circle p-3 mx-auto mb-3" style="width:60px;height:60px;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5>Secure Platform</h5>
                <p class="text-muted">Your data is safe with us. We use secure authentication and data encryption.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center h-100">
                <div class="bg-warning text-white rounded-circle p-3 mx-auto mb-3" style="width:60px;height:60px;">
                    <i class="fas fa-headset"></i>
                </div>
                <h5>24/7 Support</h5>
                <p class="text-muted">Our team is always ready to help you find your perfect property.</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
    <p>&copy; 2026 RealEstate Management System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>