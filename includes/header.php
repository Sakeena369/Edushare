<?php
require_once __DIR__ . '/../config.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>EduShare - Centralized College Resource Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body class="app-body">

<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo isLoggedIn() ? 'dashboard.php' : 'index.php'; ?>">
            <div class="brand-logo d-flex align-items-center justify-content-center">
                <span class="fw-bold text-white">E</span>
            </div>
            <span class="fw-semibold text-dark mb-0">EduShare</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a href="resources.php" class="nav-link">Resources</a></li>
                    <li class="nav-item"><a href="upload_resource.php" class="nav-link">Upload</a></li>
                    <?php if (currentUserRole() === 'faculty' || currentUserRole() === 'admin'): ?>
                        <li class="nav-item"><a href="review_resources.php" class="nav-link">Review</a></li>
                    <?php endif; ?>
                    <?php if (currentUserRole() === 'admin'): ?>
                        <li class="nav-item"><a href="manage_users.php" class="nav-link">Users</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item"><a href="#features" class="nav-link">Features</a></li>
                    <li class="nav-item"><a href="#how-it-works" class="nav-link">How it works</a></li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <?php if (isLoggedIn()): ?>
                    <span class="me-3 small text-muted d-none d-md-inline">
                        <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?> (<?php echo htmlspecialchars($_SESSION['role'] ?? ''); ?>)
                    </span>
                    <a href="logout.php" class="btn btn-outline-primary btn-pill btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary btn-pill btn-sm me-2">Login</a>
                    <a href="register.php" class="btn btn-primary btn-pill btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="page-wrapper">
