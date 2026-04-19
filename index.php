<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 600px;
            display: flex;
            align-items: center;
        }
        .hero-section h1 { font-size: 3.5rem; font-weight: 800; }
        .stat-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .stat-box:hover { transform: translateY(-10px); }
        .property-card { transition: 0.3s; border: none; border-radius: 15px; overflow: hidden; }
        .property-card:hover { transform: translateY(-5px); box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important; }
        .search-box { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-top: -50px; position: relative; z-index: 10; }
        .section-title { font-size: 2rem; font-weight: 700; position: relative; }
        .section-title::after { content: ''; display: block; width: 60px; height: 4px; background: #0d6efd; margin: 10px auto 0; border-radius: 2px; }
        .feature-icon { width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 15px; }
    </style>
</head>
<body style="background:#f8f9fa;">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">🏠 RealEstate</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="properties.php">Properties</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin/index.php"><i class="fas fa-cog me-1"></i>Admin</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fas fa-user me-1"></i>Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
                <?php else: ?>
                <li class="nav-item ms-2"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item ms-2"><a class="btn btn-primary px-4" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7 animate__animated animate__fadeInLeft">
                <h1 class="mb-4">Find Your <span class="text-warning">Dream</span> Property</h1>
                <p class="lead mb-4 opacity-75">Discover thousands of properties for sale and rent. Your perfect home is just a click away!</p>
                <div class="d-flex gap-3">
                    <a href="properties.php" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-search me-2"></i>Browse Properties
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-phone me-2"></i>Contact Us
                    </a>
                </div>
            </div>
            <div class="col-md-5 animate__animated animate__fadeInRight d-none d-md-block">
                <div class="text-center">
                    <i class="fas fa-building" style="font-size:15rem;opacity:0.1;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search Box -->
<div class="container">
    <div class="search-box">
        <form method="GET" action="properties.php" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="🔍 Search location or title...">
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select form-select-lg">
                    <option value="">All Types</option>
                    <option value="sale">For Sale</option>
                    <option value="rent">For Rent</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select form-select-lg">
                    <option value="">All Categories</option>
                    <option value="apartment">Apartment</option>
                    <option value="house">House</option>
                    <option value="villa">Villa</option>
                    <option value="land">Land</option>
                    <option value="commercial">Commercial</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-lg">
                    <option value="">All Status</option>
                    <option value="available">Available</option>
                    <option value="sold">Sold</option>
                    <option value="rented">Rented</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Stats Section -->
<?php
$total_properties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_inquiries = $pdo->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$available = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='available'")->fetchColumn();
?>
<div class="container my-5">
    <div class="row g-4">
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="text-primary mb-2"><i class="fas fa-home fa-2x"></i></div>
                <h2 class="fw-bold text-primary"><?= $total_properties ?>+</h2>
                <p class="text-muted mb-0">Total Properties</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="text-success mb-2"><i class="fas fa-check-circle fa-2x"></i></div>
                <h2 class="fw-bold text-success"><?= $available ?>+</h2>
                <p class="text-muted mb-0">Available Now</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="text-warning mb-2"><i class="fas fa-users fa-2x"></i></div>
                <h2 class="fw-bold text-warning"><?= $total_users ?>+</h2>
                <p class="text-muted mb-0">Happy Users</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box">
                <div class="text-danger mb-2"><i class="fas fa-envelope fa-2x"></i></div>
                <h2 class="fw-bold text-danger"><?= $total_inquiries ?>+</h2>
                <p class="text-muted mb-0">Inquiries</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Properties -->
<div class="container my-5">
    <h2 class="section-title text-center mb-5">🏠 Featured Properties</h2>
    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM properties WHERE status='available' LIMIT 6");
        $properties = $stmt->fetchAll();
        if($properties):
            foreach($properties as $property):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card property-card shadow-sm h-100">
                <div style="position:relative;overflow:hidden;">
                    <img src="<?= $property['image'] ? 'uploads/'.$property['image'] : 'images/default.jpg' ?>" 
                         class="card-img-top" style="height:220px;object-fit:cover;transition:0.3s;">
                    <span class="badge bg-<?= $property['type']=='sale'?'danger':'success' ?>" 
                          style="position:absolute;top:15px;left:15px;font-size:0.85rem;padding:8px 12px;">
                        <?= $property['type'] == 'sale' ? '🏷️ For Sale' : '🔑 For Rent' ?>
                    </span>
                </div>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($property['title']) ?></h5>
                    <p class="text-muted"><i class="fas fa-map-marker-alt text-danger"></i> <?= htmlspecialchars($property['location']) ?></p>
                    <h4 class="text-primary fw-bold">$<?= number_format($property['price']) ?></h4>
                    <div class="d-flex gap-3 text-muted">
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
            <h4 class="text-muted">No properties available yet!</h4>
        </div>
        <?php endif; ?>
    </div>
    <div class="text-center mt-3">
        <a href="properties.php" class="btn btn-outline-primary btn-lg px-5">
            View All Properties <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<!-- Why Choose Us -->
<div class="bg-dark text-white py-5">
    <div class="container">
        <h2 class="section-title text-center text-white mb-5">Why Choose Us?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="feature-icon bg-primary"><i class="fas fa-search text-white"></i></div>
                <h5>Easy Search</h5>
                <p class="text-muted">Find properties easily with our advanced search and filter system.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-success"><i class="fas fa-shield-alt text-white"></i></div>
                <h5>Secure Platform</h5>
                <p class="text-muted">Your data is safe with our secure authentication system.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-warning"><i class="fas fa-headset text-white"></i></div>
                <h5>24/7 Support</h5>
                <p class="text-muted">Our team is always ready to help you find your perfect property.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-danger"><i class="fas fa-home text-white"></i></div>
                <h5>Best Properties</h5>
                <p class="text-muted">We offer the best properties at the most competitive prices.</p>
            </div>
        </div>
    </div>
</div>

<!-- Back to Top Button -->
<button onclick="window.scrollTo({top:0,behavior:'smooth'})" 
        id="backToTop"
        style="position:fixed;bottom:30px;right:30px;display:none;z-index:999;" 
        class="btn btn-primary rounded-circle shadow" 
        title="Back to top">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Footer -->
<footer class="bg-black text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">🏠 RealEstate</h5>
                <p class="text-muted">Your trusted partner in finding the perfect property. Buy, sell or rent with ease.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li><a href="properties.php" class="text-muted text-decoration-none">Properties</a></li>
                    <li><a href="about.php" class="text-muted text-decoration-none">About</a></li>
                    <li><a href="contact.php" class="text-muted text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Contact Info</h5>
                <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Sylhet, Bangladesh</p>
                <p class="text-muted"><i class="fas fa-phone me-2"></i>+880 1700-000000</p>
                <p class="text-muted"><i class="fas fa-envelope me-2"></i>info@realestate.com</p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center">
            <p class="text-muted mb-0">&copy; 2026 RealEstate Management System. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Back to top button
window.onscroll = function(){
    var btn = document.getElementById('backToTop');
    if(document.documentElement.scrollTop > 300){
        btn.style.display = 'block';
    } else {
        btn.style.display = 'none';
    }
};
</script>
</body>
</html>