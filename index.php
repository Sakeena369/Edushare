<?php
require_once "config.php";
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}
include "includes/header.php";
?>
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-badge d-inline-flex align-items-center mb-3">
                    <span class="badge-dot me-2"></span>
                    <span class="small">Centralized College Resource Portal</span>
                </div>
                <h1 class="hero-title">
                    All Your <span class="text-gradient">Notes &amp; Question Papers</span><br>
                    in One Smart Place.
                </h1>
                <p class="hero-subtitle">
                    EduShare keeps department-wise, semester-wise and subject-wise resources
                    organized for every bright student. Faculty-approved content, always available.
                </p>
                <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                    <a href="login.php" class="btn btn-primary btn-pill btn-lg hero-cta-main">
                        Explore Resources
                    </a>
                    <a href="register.php" class="btn btn-outline-light btn-pill hero-cta-secondary">
                        Create Student Account
                    </a>
                </div>
                <div class="d-flex align-items-center gap-3 mt-4 hero-meta">
                    <div class="avatar-group">
                        <div class="avatar-circle avatar-1"></div>
                        <div class="avatar-circle avatar-2"></div>
                        <div class="avatar-circle avatar-3"></div>
                    </div>
                    <p class="small text-muted mb-0">
                        Trusted by <strong>faculty</strong> and <strong>students</strong> across departments.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-illustration">
                    <div class="floating-card glass-card">
                        <h2 class="h6 mb-1">Instant Access</h2>
                        <p class="small text-muted mb-0">Previous papers · Lab manuals · E-books</p>
                    </div>
                    <div class="hero-student"></div>
                    <div class="shape-dot shape-dot-1"></div>
                    <div class="shape-dot shape-dot-2"></div>
                    <div class="shape-pill"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="features" class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-4">
            <h2 class="h4 fw-semibold">Why EduShare?</h2>
            <p class="text-muted small">Designed for real classrooms, labs and exam preparation.</p>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="feature-card glass-card fade-in">
                    <div class="feature-icon bg-soft-primary mb-3">📚</div>
                    <h3 class="h6 fw-semibold mb-1">Organized Repository</h3>
                    <p class="small text-muted mb-0">
                        Department-wise, semester-wise and subject-wise resources at a single place.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card glass-card fade-in">
                    <div class="feature-icon bg-soft-success mb-3">✅</div>
                    <h3 class="h6 fw-semibold mb-1">Faculty Reviewed</h3>
                    <p class="small text-muted mb-0">
                        Every upload goes through a review workflow before students see it.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card glass-card fade-in">
                    <div class="feature-icon bg-soft-warning mb-3">⚡</div>
                    <h3 class="h6 fw-semibold mb-1">Quick Search</h3>
                    <p class="small text-muted mb-0">
                        Filter by subject, semester, file type or keywords in seconds.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="how-it-works" class="section-padding section-soft">
    <div class="container">
        <div class="section-header text-center mb-4">
            <h2 class="h4 fw-semibold">How it works</h2>
        </div>
        <div class="row g-3 justify-content-center">
            <div class="col-md-3">
                <div class="step-card glass-card">
                    <div class="step-number">1</div>
                    <h3 class="h6 fw-semibold mb-1">Login</h3>
                    <p class="small text-muted mb-0">Students register once, faculty/admin accounts are created centrally.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card glass-card">
                    <div class="step-number">2</div>
                    <h3 class="h6 fw-semibold mb-1">Upload</h3>
                    <p class="small text-muted mb-0">Faculty and students upload resources mapped to department &amp; semester.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="step-card glass-card">
                    <div class="step-number">3</div>
                    <h3 class="h6 fw-semibold mb-1">Review &amp; Access</h3>
                    <p class="small text-muted mb-0">Faculty approves, students download. Old versions are archived.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>
