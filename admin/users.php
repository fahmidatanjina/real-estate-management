<?php
require_once '../config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header('Location: ../login.php');
    exit;
}

// Delete user
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: users.php?msg=deleted');
    exit;
}

// Change role
if(isset($_GET['role']) && isset($_GET['id'])){
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$_GET['role'], $_GET['id']]);
    header('Location: users.php?msg=updated');
    exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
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
            <h2 class="mb-4">👥 Manage Users</h2>

            <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?= $_GET['msg'] == 'updated' ? 'User role updated!' : 'User deleted!' ?>
            </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">📋 All Users (<?= count($users) ?>)</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= $user['phone'] ?></td>
                                <td>
                                    <?php
                                    $badge = $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'agent' ? 'warning' : 'primary');
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= $user['role'] ?></span>
                                </td>
                                <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <?php if($user['role'] != 'admin'): ?>
                                    <a href="?role=admin&id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Make admin?')">
                                        Make Admin
                                    </a>
                                    <?php endif; ?>
                                    <?php if($user['role'] != 'agent'): ?>
                                    <a href="?role=agent&id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">
                                        Make Agent
                                    </a>
                                    <?php endif; ?>
                                    <?php if($user['id'] != $_SESSION['user_id']): ?>
                                    <a href="?delete=<?= $user['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete user?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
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
