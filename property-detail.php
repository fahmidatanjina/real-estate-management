<?php require_once 'config.php';

if(!isset($_GET['id'])){
    header('Location: properties.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if(!$property){
    header('Location: properties.php');
    exit;
}

$success = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(!isset($_SESSION['user_id'])){
        $error = "Please login first!";
    } else {
        $message = $_POST['message'];
        $user_id = $_SESSION['user_id'];
        $stmt2 = $pdo->prepare("INSERT INTO inquiries (property_id, user_id, message) VALUES (?,?,?)");
        $stmt2->execute([$id, $user_id, $message]);
        $success = "Inquiry sent successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($property['title']) ?> - RealEstate</title>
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
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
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
                <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link btn btn-primary text-white px-3" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row">
        <!-- Property Details -->
        <div class="col-md-8">
            <!-- Image -->
            <img src="<?= $property['image'] ? 'uploads/'.$property['image'] : 'images/default.jpg' ?>" 
                 class="img-fluid rounded-3 w-100 mb-4" style="max-height:450px;object-fit:cover;">

            <!-- Title & Price -->
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="fw-bold"><?= htmlspecialchars($property['title']) ?></h2>
                    <p class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($property['location']) ?></p>
                </div>
                <div class="text-end">
                    <h3 class="text-primary fw-bold">$<?= number_format($property['price']) ?></h3>
                    <span class="badge bg-<?= $property['type']=='sale'?'danger':'success' ?> fs-6">
                        <?= $property['type'] == 'sale' ? 'For Sale' : 'For Rent' ?>
                    </span>
                </div>
            </div>

            <!-- Details -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 border-0 bg-light">
                        <i class="fas fa-bed text-primary fa-2x mb-2"></i>
                        <h6><?= $property['bedrooms'] ?? 'N/A' ?> Bedrooms</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 border-0 bg-light">
                        <i class="fas fa-bath text-primary fa-2x mb-2"></i>
                        <h6><?= $property['bathrooms'] ?? 'N/A' ?> Bathrooms</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 border-0 bg-light">
                        <i class="fas fa-ruler-combined text-primary fa-2x mb-2"></i>
                        <h6><?= $property['area'] ?? 'N/A' ?> sqft</h6>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card text-center p-3 border-0 bg-light">
                        <i class="fas fa-home text-primary fa-2x mb-2"></i>
                        <h6><?= ucfirst($property['category']) ?></h6>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <?php if($property['description']): ?>
            <div class="card border-0 bg-light p-4 mb-4">
                <h5 class="fw-bold mb-3">📝 Description</h5>
                <p class="text-muted"><?= nl2br(htmlspecialchars($property['description'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Google Map -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Property Location</h5>
                </div>
                <div class="card-body p-0">
                    <iframe
                        width="100%"
                        height="350"
                        style="border:0;"
                        loading="lazy"
                        allowfullscreen
                        src="https://maps.google.com/maps?q=<?= urlencode($property['location']) ?>&output=embed">
                    </iframe>
                </div>
                <div class="card-footer">
                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                    <strong><?= htmlspecialchars($property['location']) ?></strong>
                </div>
            </div>

            <a href="properties.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Properties
            </a>
        </div>

        <!-- Inquiry Form -->
        <div class="col-md-4">
            <div class="card shadow sticky-top" style="top:80px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📨 Send Inquiry</h5>
                </div>
                <div class="card-body p-4">
                    <?php if($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                        <a href="login.php" class="btn btn-sm btn-primary d-block mt-2">Login</a>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Property</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($property['title']) ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Message</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="I am interested in this property..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Inquiry
                        </button>
                    </form>

                    <!-- Property Info -->
                    <hr>
                    <div class="mt-3">
                        <p class="mb-2"><i class="fas fa-tag text-primary me-2"></i><strong>Price:</strong> $<?= number_format($property['price']) ?></p>
                        <p class="mb-2"><i class="fas fa-home text-primary me-2"></i><strong>Type:</strong> <?= ucfirst($property['type']) ?></p>
                        <p class="mb-2"><i class="fas fa-building text-primary me-2"></i><strong>Category:</strong> <?= ucfirst($property['category']) ?></p>
                        <p class="mb-0"><i class="fas fa-info-circle text-primary me-2"></i><strong>Status:</strong> 
                            <span class="badge bg-<?= $property['status']=='available'?'success':($property['status']=='sold'?'danger':'warning') ?>">
                                <?= ucfirst($property['status']) ?>
                            </span>
                        </p>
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