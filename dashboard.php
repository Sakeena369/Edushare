<?php
require_once "config.php";
requireLogin();

include "includes/header.php";

$totalResources = $pdo->query("SELECT COUNT(*) FROM resources WHERE status = 'approved' AND is_active = 1")->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM resources WHERE uploader_id = :uid");
$stmt->execute(['uid' => $_SESSION['user_id']]);
$userResources = $stmt->fetchColumn();

$pendingCount = 0;
if (currentUserRole() === 'faculty' || currentUserRole() === 'admin') {
    $pendingCount = $pdo->query("SELECT COUNT(*) FROM resources WHERE status = 'pending'")->fetchColumn();
}
?>
<section class="section-padding-top">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h1 class="h4 fw-semibold mb-1">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h1>
                <p class="small text-muted mb-0">
                    Welcome to your EduShare dashboard. Manage uploads, reviews and access resources in one place.
                </p>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="glass-card stat-card fade-in-up">
                    <div class="stat-icon bg-soft-primary">📚</div>
                    <div>
                        <div class="small text-muted mb-1">Approved Resources</div>
                        <div class="h4 mb-0"><?php echo (int)$totalResources; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card stat-card fade-in-up">
                    <div class="stat-icon bg-soft-success">⬆️</div>
                    <div>
                        <div class="small text-muted mb-1">Your Uploads</div>
                        <div class="h4 mb-0"><?php echo (int)$userResources; ?></div>
                    </div>
                </div>
            </div>
            <?php if (currentUserRole() === 'faculty' || currentUserRole() === 'admin'): ?>
            <div class="col-md-4">
                <div class="glass-card stat-card fade-in-up">
                    <div class="stat-icon bg-soft-warning">⏳</div>
                    <div>
                        <div class="small text-muted mb-1">Pending Review</div>
                        <div class="h4 mb-0"><?php echo (int)$pendingCount; ?></div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="glass-card fade-in">
                    <h2 class="h6 fw-semibold mb-2">Quick Search</h2>
                    <p class="small text-muted mb-3">Jump directly to resources using filters.</p>
                    <form class="row g-2" method="get" action="resources.php">
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm" name="q" placeholder="Keyword or title">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm" name="subject" placeholder="Subject">
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="semester" placeholder="Sem">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button class="btn btn-primary btn-pill btn-sm" type="submit">Search Resources</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="glass-card fade-in">
                    <h2 class="h6 fw-semibold mb-2">Shortcuts</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="upload_resource.php" class="badge rounded-pill text-bg-primary-soft">Upload Resource</a>
                        <a href="resources.php" class="badge rounded-pill text-bg-primary-soft">Browse All</a>
                        <?php if (currentUserRole() === 'faculty' || currentUserRole() === 'admin'): ?>
                            <a href="review_resources.php" class="badge rounded-pill text-bg-primary-soft">Review Queue</a>
                        <?php endif; ?>
                        <?php if (currentUserRole() === 'admin'): ?>
                            <a href="manage_users.php" class="badge rounded-pill text-bg-primary-soft">Manage Users</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>
