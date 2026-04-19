<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties - RealEstate</title>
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
                <li class="nav-item"><a class="nav-link active" href="properties.php">Properties</a></li>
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
                        $n = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
                        $n->execute([$_SESSION['user_id']]);
                        $nc = $n->fetchColumn();
                        if($nc > 0) echo '<span class="badge bg-danger">'.$nc.'</span>';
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
        <h2>🏠 All Properties</h2>
        <p class="mb-0">Find your perfect property</p>
    </div>
</div>

<!-- Search & Filter -->
<div class="bg-light py-4 shadow-sm">
    <div class="container">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="🔍 Search title or location..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="sale" <?= isset($_GET['type']) && $_GET['type']=='sale' ? 'selected' : '' ?>>For Sale</option>
                    <option value="rent" <?= isset($_GET['type']) && $_GET['type']=='rent' ? 'selected' : '' ?>>For Rent</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <option value="apartment" <?= isset($_GET['category']) && $_GET['category']=='apartment' ? 'selected' : '' ?>>Apartment</option>
                    <option value="house" <?= isset($_GET['category']) && $_GET['category']=='house' ? 'selected' : '' ?>>House</option>
                    <option value="villa" <?= isset($_GET['category']) && $_GET['category']=='villa' ? 'selected' : '' ?>>Villa</option>
                    <option value="land" <?= isset($_GET['category']) && $_GET['category']=='land' ? 'selected' : '' ?>>Land</option>
                    <option value="commercial" <?= isset($_GET['category']) && $_GET['category']=='commercial' ? 'selected' : '' ?>>Commercial</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="price_range" class="form-select">
                    <option value="">All Prices</option>
                    <option value="0-100000" <?= isset($_GET['price_range']) && $_GET['price_range']=='0-100000' ? 'selected' : '' ?>>Under $100K</option>
                    <option value="100000-500000" <?= isset($_GET['price_range']) && $_GET['price_range']=='100000-500000' ? 'selected' : '' ?>>$100K - $500K</option>
                    <option value="500000-1000000" <?= isset($_GET['price_range']) && $_GET['price_range']=='500000-1000000' ? 'selected' : '' ?>>$500K - $1M</option>
                    <option value="1000000-999999999" <?= isset($_GET['price_range']) && $_GET['price_range']=='1000000-999999999' ? 'selected' : '' ?>>Above $1M</option>
                </select>
            </div>
            <div class="col-md-1">
                <select name="status" class="form-select">
                    <option value="">Status</option>
                    <option value="available" <?= isset($_GET['status']) && $_GET['status']=='available' ? 'selected' : '' ?>>Available</option>
                    <option value="sold" <?= isset($_GET['status']) && $_GET['status']=='sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="rented" <?= isset($_GET['status']) && $_GET['status']=='rented' ? 'selected' : '' ?>>Rented</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="properties.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Properties List -->
<div class="container my-5">
    <?php
    $where = "WHERE 1=1";
    $params = [];

    if(!empty($_GET['search'])){
        $where .= " AND (title LIKE ? OR location LIKE ?)";
        $params[] = '%'.$_GET['search'].'%';
        $params[] = '%'.$_GET['search'].'%';
    }
    if(!empty($_GET['type'])){
        $where .= " AND type = ?";
        $params[] = $_GET['type'];
    }
    if(!empty($_GET['category'])){
        $where .= " AND category = ?";
        $params[] = $_GET['category'];
    }
    if(!empty($_GET['status'])){
        $where .= " AND status = ?";
        $params[] = $_GET['status'];
    }
    if(!empty($_GET['price_range'])){
        $range = explode('-', $_GET['price_range']);
        $where .= " AND price BETWEEN ? AND ?";
        $params[] = $range[0];
        $params[] = $range[1];
    }

    $stmt = $pdo->prepare("SELECT * FROM properties $where ORDER BY created_at DESC");
    $stmt->execute($params);
    $properties = $stmt->fetchAll();
    ?>

    <div class="row mb-3">
        <div class="col">
            <p class="text-muted">Found <strong><?= count($properties) ?></strong> properties</p>
        </div>
    </div>

    <div class="row">
        <?php if($properties): foreach($properties as $property): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm" style="border-radius:15px;overflow:hidden;transition:0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div style="position:relative;">
                    <img src="<?= $property['image'] ? 'uploads/'.$property['image'] : 'images/default.jpg' ?>"
                         class="card-img-top" style="height:220px;object-fit:cover;">
                    <span class="badge bg-<?= $property['type']=='sale'?'danger':'success' ?>"
                          style="position:absolute;top:10px;left:10px;font-size:0.85rem;padding:8px 12px;">
                        <?= $property['type'] == 'sale' ? '🏷️ For Sale' : '🔑 For Rent' ?>
                    </span>
                    <span class="badge bg-dark"
                          style="position:absolute;top:10px;right:10px;">
                        <?= ucfirst($property['category']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($property['title']) ?></h5>
                    <p class="text-muted mb-1"><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($property['location']) ?></p>
                    <h4 class="text-primary fw-bold mt-2">$<?= number_format($property['price']) ?></h4>
                    <div class="d-flex gap-3 text-muted mt-2">
                        <?php if($property['bedrooms']): ?>
                        <small><i class="fas fa-bed text-primary"></i> <?= $property['bedrooms'] ?> Beds</small>
                        <?php endif; ?>
                        <?php if($property['bathrooms']): ?>
                        <small><i class="fas fa-bath text-primary"></i> <?= $property['bathrooms'] ?> Baths</small>
                        <?php endif; ?>
                        <?php if($property['area']): ?>
                        <small><i class="fas fa-ruler-combined text-primary"></i> <?= $property['area'] ?>sqft</small>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="property-detail.php?id=<?= $property['id'] ?>" class="btn btn-primary w-100">
                        <i class="fas fa-eye me-1"></i> View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-home fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No properties found!</h4>
            <a href="properties.php" class="btn btn-primary mt-3">View All Properties</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4">
    <p>&copy; 2026 RealEstate Management System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>