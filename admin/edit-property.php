<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

$id = $_GET['id'];
$property = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$property->execute([$id]);
$p = $property->fetch();

if(!$p){
    header('Location: properties.php');
    exit;
}

// Update property
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $type = $_POST['type'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $area = $_POST['area'];
    $status = $_POST['status'];
    $image = $p['image'];

    if($_FILES['image']['name']){
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$image);
    }

    $stmt = $pdo->prepare("UPDATE properties SET title=?,description=?,price=?,type=?,category=?,location=?,bedrooms=?,bathrooms=?,area=?,image=?,status=? WHERE id=?");
    $stmt->execute([$title,$description,$price,$type,$category,$location,$bedrooms,$bathrooms,$area,$image,$status,$id]);
    header('Location: properties.php?msg=updated');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property - Admin</title>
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
            <a href="../index.php"><i class="fas fa-globe me-2"></i> View Site</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4">✏️ Edit Property</h2>
            <div class="card shadow">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($p['title']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($p['location']) ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" name="price" class="form-control" value="<?= $p['price'] ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="sale" <?= $p['type']=='sale'?'selected':'' ?>>For Sale</option>
                                    <option value="rent" <?= $p['type']=='rent'?'selected':'' ?>>For Rent</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="apartment" <?= $p['category']=='apartment'?'selected':'' ?>>Apartment</option>
                                    <option value="house" <?= $p['category']=='house'?'selected':'' ?>>House</option>
                                    <option value="villa" <?= $p['category']=='villa'?'selected':'' ?>>Villa</option>
                                    <option value="land" <?= $p['category']=='land'?'selected':'' ?>>Land</option>
                                    <option value="commercial" <?= $p['category']=='commercial'?'selected':'' ?>>Commercial</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control" value="<?= $p['bedrooms'] ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control" value="<?= $p['bathrooms'] ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Area (sqft)</label>
                                <input type="number" name="area" class="form-control" value="<?= $p['area'] ?>">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="available" <?= $p['status']=='available'?'selected':'' ?>>Available</option>
                                    <option value="sold" <?= $p['status']=='sold'?'selected':'' ?>>Sold</option>
                                    <option value="rented" <?= $p['status']=='rented'?'selected':'' ?>>Rented</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <?php if($p['image']): ?>
                                <div class="mb-2">
                                    <img src="../uploads/<?= $p['image'] ?>" width="100" height="70" style="object-fit:cover;border-radius:5px;">
                                    <small class="text-muted d-block">Current image</small>
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($p['description']) ?></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success me-2">
                            <i class="fas fa-save me-2"></i>Update Property
                        </button>
                        <a href="properties.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
