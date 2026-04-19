<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

// Delete property
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: properties.php?msg=deleted');
    exit;
}

// Add property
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
    $user_id = $_SESSION['user_id'];

    // Image upload
    $image = '';
    if($_FILES['image']['name']){
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/'.$image);
    }

    $stmt = $pdo->prepare("INSERT INTO properties (title,description,price,type,category,location,bedrooms,bathrooms,area,image,status,user_id) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$title,$description,$price,$type,$category,$location,$bedrooms,$bathrooms,$area,$image,$status,$user_id]);
    header('Location: properties.php?msg=added');
    exit;
}

$properties = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Properties - Admin</title>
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
            <h2 class="mb-4">🏠 Manage Properties</h2>

            <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?= $_GET['msg'] == 'added' ? 'Property added successfully!' : 'Property deleted!' ?>
            </div>
            <?php endif; ?>

            <!-- Add Property Form -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ Add New Property</h5>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="sale">For Sale</option>
                                    <option value="rent">For Rent</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="apartment">Apartment</option>
                                    <option value="house">House</option>
                                    <option value="villa">Villa</option>
                                    <option value="land">Land</option>
                                    <option value="commercial">Commercial</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Area (sqft)</label>
                                <input type="number" name="area" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="available">Available</option>
                                    <option value="sold">Sold</option>
                                    <option value="rented">Rented</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Property
                        </button>
                    </form>
                </div>
            </div>

            <!-- Properties Table -->
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">📋 All Properties</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($properties): foreach($properties as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td>
                                    <?php if($p['image']): ?>
                                    <img src="../uploads/<?= $p['image'] ?>" width="60" height="40" style="object-fit:cover;border-radius:5px;">
                                    <?php else: ?>
                                    <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['title']) ?></td>
                                <td><?= htmlspecialchars($p['location']) ?></td>
                                <td>$<?= number_format($p['price']) ?></td>
                                <td><span class="badge bg-primary"><?= $p['type'] ?></span></td>
                                <td>
                                    <?php
                                    $badge = $p['status'] == 'available' ? 'success' : ($p['status'] == 'sold' ? 'danger' : 'warning');
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= $p['status'] ?></span>
                                </td>
                                <td>
                                    <a href="edit-property.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm me-1">
                                             <i class="fas fa-edit"></i>
                                      </a>                                     

                                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this property?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; else: ?>
                            <tr><td colspan="8" class="text-center text-muted">No properties yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
