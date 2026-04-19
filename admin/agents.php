<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

// Delete agent
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM agents WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: agents.php?msg=deleted');
    exit;
}

// Add agent
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_POST['user_id'];
    $bio = $_POST['bio'];
    $experience = $_POST['experience'];
    
    $photo = '';
    if($_FILES['photo']['name']){
        $photo = time().'_'.$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/'.$photo);
    }

    $stmt = $pdo->prepare("INSERT INTO agents (user_id, bio, experience, photo) VALUES (?,?,?,?)");
    $stmt->execute([$user_id, $bio, $experience, $photo]);
    header('Location: agents.php?msg=added');
    exit;
}

$agents = $pdo->query("
    SELECT a.*, u.name, u.email, u.phone 
    FROM agents a 
    LEFT JOIN users u ON a.user_id = u.id
")->fetchAll();

$users = $pdo->query("SELECT * FROM users WHERE role='agent'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Agents - Admin</title>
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
            <h2 class="mb-4">👔 Manage Agents</h2>

            <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?= $_GET['msg'] == 'added' ? 'Agent added successfully!' : 'Agent deleted!' ?>
            </div>
            <?php endif; ?>

            <!-- Add Agent Form -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ Add New Agent</h5>
                </div>
                <div class="card-body">
                    <?php if($users): ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Select User (Agent)</label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">Select Agent User</option>
                                    <?php foreach($users as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Experience (years)</label>
                                <input type="number" name="experience" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control" rows="3" placeholder="Agent bio..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Agent
                        </button>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No agent users found! First go to <a href="users.php">Users</a> and make someone an Agent.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Agents Table -->
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">📋 All Agents (<?= count($agents) ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if($agents): ?>
                    <div class="row">
                        <?php foreach($agents as $agent): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <?php if($agent['photo']): ?>
                                <img src="../uploads/<?= $agent['photo'] ?>" class="rounded-circle mx-auto mb-3" width="80" height="80" style="object-fit:cover;">
                                <?php else: ?>
                                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                                    <?= strtoupper(substr($agent['name'], 0, 1)) ?>
                                </div>
                                <?php endif; ?>
                                <h5 class="fw-bold"><?= htmlspecialchars($agent['name']) ?></h5>
                                <p class="text-muted mb-1"><i class="fas fa-envelope me-1"></i><?= $agent['email'] ?></p>
                                <p class="text-muted mb-1"><i class="fas fa-phone me-1"></i><?= $agent['phone'] ?></p>
                                <p class="text-muted mb-2"><i class="fas fa-briefcase me-1"></i><?= $agent['experience'] ?> years experience</p>
                                <?php if($agent['bio']): ?>
                                <p class="text-muted small"><?= htmlspecialchars(substr($agent['bio'], 0, 100)) ?>...</p>
                                <?php endif; ?>
                                <a href="?delete=<?= $agent['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete agent?')">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No agents yet!</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
