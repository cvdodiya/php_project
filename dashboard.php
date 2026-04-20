<?php
// dashboard.php
require_once 'includes/auth.php';
require_once 'includes/db.php';
requireLogin();

$pdo     = getDB();
$users   = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$cats    = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$parents = $pdo->query("SELECT COUNT(*) FROM parent_categories")->fetchColumn();
$flash   = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — PHP CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(90deg, #1e3a5f, #2563eb) !important; }
        .stat-card {
            border: none; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.15); }
        .stat-icon {
            width: 56px; height: 56px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
        }
        .quick-link {
            border: none; border-radius: 12px; padding: 1.2rem;
            background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            transition: all 0.3s; text-decoration: none; display: block;
        }
        .quick-link:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.12); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-cubes me-2"></i>PHP CRUD
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categories.php"><i class="fas fa-tags me-1"></i>Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid py-4 px-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?= sanitize($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">
            <i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard
        </h4>
        <p class="text-muted mb-0">Hello, <strong><?= sanitize($_SESSION['user_name']) ?></strong>! Here's an overview.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-dark"><?= $users ?></div>
                        <div class="text-muted small">Registered Users</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-dark"><?= $cats ?></div>
                        <div class="text-muted small">Categories</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-sitemap"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold text-dark"><?= $parents ?></div>
                        <div class="text-muted small">Parent Categories</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <a href="categories.php" class="quick-link text-dark">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-list"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Manage Categories</div>
                        <div class="text-muted small">Add, edit and delete categories</div>
                    </div>
                    <i class="fas fa-chevron-right ms-auto text-muted"></i>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="logout.php" class="quick-link text-dark">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Logout</div>
                        <div class="text-muted small">End your session safely</div>
                    </div>
                    <i class="fas fa-chevron-right ms-auto text-muted"></i>
                </div>
            </a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
