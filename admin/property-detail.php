<?php require_once '../config.php';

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
        
        // Save inquiry
        $stmt2 = $pdo->prepare("INSERT INTO inquiries (property_id, user_id, message) VALUES (?,?,?)");
        $stmt2->execute([$id, $user_id, $message]);

        // Get user name
        $user = $pdo->prepare("SELECT name FROM users WHERE id=?");
        $user->execute([$user_id]);
        $user = $user->fetch();

        // Send notification to all admins
        $admins = $pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
        foreach($admins as $admin){
            $notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?,?,?,?)");
            $notif->execute([
                $admin['id'],
                "New Inquiry Received!",
                $user['name']." sent an inquiry about: ".htmlspecialchars($property['title']),
                'inquiry'
            ]);
        }

        $success = "Inquiry sent successfully!";
    }
}

// Similar properties
$similar = $pdo->prepare("SELECT * FROM properties WHERE category=? AND id!=? AND status='available' LIMIT 3");
$similar->execute([$property['category'], $id]);
$similar_properties = $similar->fetchAll();

// Notification count
$notif_count = 0;
if(isset($_SESSION['user_id'])){
    $n = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
    $n->execute([$_SESSION['user_id']]);
    $notif_count = $n->fetchColumn();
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
                        <?php if($notif_count > 0): ?>
                        <span class="badge bg-danger"><?= $notif_count ?></span>
                        <?php endif; ?>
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

            <!-- Share Buttons -->
            <div class="mb-4">
                <span class="text-muted me-2">Share:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://localhost/real-estate/property-detail.php?id='.$id) ?>" 
                   target="_blank" class="btn btn-sm btn-primary me-2">
                    <i class="fab fa-facebook me-1"></i>Facebook
                </a>
                <a href="https://wa.me/?text=<?= urlencode('Check out this property: '.$property['title'].' - http://localhost/real-estate/property-detail.php?id='.$id) ?>" 
                   target="_blank" class="btn btn-sm btn-success me-2">
                    <i class="fab fa-whatsapp me-1"></i>WhatsApp
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href);alert('Link copied!')" 
                        class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-copy me-1"></i>Copy Link
                </button>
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
                    <div class="card text-cent
