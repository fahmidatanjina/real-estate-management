<?php require_once 'config.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!isset($_SESSION['user_id'])){
        $error = "Please login first to send inquiry!";
    } else {
        $property_id = $_POST['property_id'] ?? null;
        $message = $_POST['message'];
        $user_id = $_SESSION['user_id'];

        // Save inquiry
        $stmt = $pdo->prepare("INSERT INTO inquiries (property_id, user_id, message) VALUES (?,?,?)");
        $stmt->execute([$property_id, $user_id, $message]);

        // Get user name
        $user = $pdo->prepare("SELECT name FROM users WHERE id=?");
        $user->execute([$user_id]);
        $user = $user->fetch();

        // Get property title
        $property_title = "General Inquiry";
        if($property_id){
            $prop = $pdo->prepare("SELECT title FROM properties WHERE id=?");
            $prop->execute([$property_id]);
            $prop = $prop->fetch();
            $property_title = $prop['title'] ?? "General Inquiry";
        }

        // Send notification to all admins
        $admins = $pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
        foreach($admins as $admin){
            $notif_stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?,?,?,?)");
            $notif_stmt->execute([
                $admin['id'],
                "New Inquiry Received!",
                $user['name']." sent an inquiry about: ".$property_title,
                'inquiry'
            ]);
        }

        $success = "Your inquiry has been sent successfully!";
    }
}

$properties = $pdo->query("SELECT id, title FROM properties WHERE status='available'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - RealEstate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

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
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="notifications.php"><i class="fas fa-bell me-1"></i>Notifications</a></li>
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

<!-- Page Header -->
<div class="bg-dark text-white py-4">
    <div class="container">
        <h2>📨 Contact Us</h2>
        <p class="mb-0">Send us your inquiry</p>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <!-- Contact Form -->
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h4 class="mb-4">📝 Send Inquiry</h4>

                    <?php if($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    </div>
                    <?php endif; ?>

                    <?php if($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                        <a href="login.php" class="btn btn-sm btn-primary ms-2">Login</a>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Select Property</label>
                            <select name="property_id" class="form-select">
                                <option value="">General Inquiry</option>
                                <?php foreach($properties as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Message</label>
                            <textarea name="message" class="form-control" rows="6" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-5">
            <div class="card shadow border-0 h-100">
                <div class="card-body p-4">
                    <h4 class="mb-4">📞 Contact Information</h4>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Address</h6>
                            <p class="text-muted mb-0">Sylhet, Bangladesh</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success text-white rounded-circle p-3 me-3">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Phone</h6>
                            <p class="text-muted mb-0">+880 1700-000000</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-warning text-white rounded-circle p-3 me-3">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Email</h6>
                            <p class="text-muted mb-0">info@realestate.com</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-info text-white rounded-circle p-3 me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Working Hours</h6>
                            <p class="text-muted mb-0">Sat - Thu: 9AM - 6PM</p>
                        </div>
                    </div>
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