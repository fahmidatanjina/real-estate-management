<?php require_once 'config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

$success = '';
$error = '';

// Update profile
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $user_id = $_SESSION['user_id'];

    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, password=? WHERE id=?");
        $stmt->execute([$name, $phone, $password, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
        $stmt->execute([$name, $phone, $user_id]);
    }
    $_SESSION['user_name'] = $name;
    $success = "Profile updated successfully!";
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - RealEstate</title>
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
                <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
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

<div class="container my-5">
    <div class="row">
        <!-- Profile Sidebar -->
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 text-center p-4">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width:100px;height:100px;font-size:3rem;">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h4 class="fw-bold"><?= htmlspecialchars($user['name']) ?></h4>
                <p class="text-muted"><?= $user['email'] ?></p>
                <span class="badge bg-<?= $user['role']=='admin'?'danger':($user['role']=='agent'?'warning':'primary') ?> fs-6">
                    <?= ucfirst($user['role']) ?>
                </span>
                <hr>
                <div class="text-start">
                    <p><i class="fas fa-phone text-primary me-2"></i><?= $user['phone'] ?? 'Not set' ?></p>
                    <p><i class="fas fa-calendar text-primary me-2"></i>Joined: <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                </div>
                <a href="my-inquiries.php" class="btn btn-outline-primary w-100 mt-2">
                    <i class="fas fa-envelope me-2"></i>My Inquiries
                </a>
            </div>
        </div>

        <!-- Profile Form -->
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Profile</h5>
                </div>
                <div class="card-body p-4">
                    <?php if($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                            <small class="text-muted">Email cannot be changed</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave empty to keep current password">
                        </div>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                </div>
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