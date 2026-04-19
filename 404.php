<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | RealEstate</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-box {
            background: white;
            border-radius: 20px;
            padding: 60px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        .error-number {
            font-size: 8rem;
            font-weight: 900;
            color: #0d6efd;
            line-height: 1;
        }
        .house-icon {
            font-size: 5rem;
            color: #0d6efd;
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <div class="error-box">
        <div class="house-icon mb-3">🏠</div>
        <div class="error-number">404</div>
        <h2 class="fw-bold mt-3">Oops! Page Not Found</h2>
        <p class="text-muted mb-4">The page you are looking for doesn't exist or has been moved.</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="index.php" class="btn btn-primary btn-lg px-4">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
            <a href="properties.php" class="btn btn-outline-primary btn-lg px-4">
                <i class="fas fa-search me-2"></i>Browse Properties
            </a>
        </div>
        <hr class="my-4">
        <p class="text-muted small">
            <i class="fas fa-arrow-left me-2"></i>
            <a href="javascript:history.back()" class="text-decoration-none">Go back to previous page</a>
        </p>
    </div>
</body>
</html>