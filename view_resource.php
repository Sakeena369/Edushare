<?php
require_once "config.php";
requireLogin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT r.*, u.name as uploader_name FROM resources r 
                       JOIN users u ON r.uploader_id = u.id
                       WHERE r.id = :id");
$stmt->execute(['id' => $id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r || ($r['status'] !== 'approved' && currentUserRole() === 'student')) {
    header("HTTP/1.0 404 Not Found");
    echo "Resource not found.";
    exit;
}

include "includes/header.php";
?>
<section class="section-padding-top">
    <div class="container">
        <a href="resources.php" class="small text-muted d-inline-flex align-items-center mb-3">
            ← Back to Resources
        </a>

        <div class="glass-card fade-in-up">
            <h1 class="h5 fw-semibold mb-1"><?php echo htmlspecialchars($r['title']); ?></h1>
            <p class="small text-muted mb-2">
                Dept: <?php echo htmlspecialchars($r['department']); ?> ·
                Sem: <?php echo htmlspecialchars($r['semester']); ?> ·
                Subject: <?php echo htmlspecialchars($r['subject']); ?>
            </p>
            <p class="small text-muted mb-2">
                Uploaded by <?php echo htmlspecialchars($r['uploader_name']); ?>
                on <?php echo date('d M Y', strtotime($r['created_at'])); ?>
                · Type: <?php echo strtoupper(htmlspecialchars($r['file_type'])); ?>
            </p>
            <?php if ($r['description']): ?>
                <p class="small mb-2"><?php echo nl2br(htmlspecialchars($r['description'])); ?></p>
            <?php endif; ?>
            <?php if ($r['keywords']): ?>
                <p class="small mb-2"><span class="text-muted">Keywords:</span> <?php echo htmlspecialchars($r['keywords']); ?></p>
            <?php endif; ?>

            <div class="mt-3">
                <?php if ($r['file_type'] === 'url'): ?>
                    <a href="<?php echo htmlspecialchars($r['file_path']); ?>" target="_blank" class="btn btn-primary btn-pill btn-sm">
                        Open Reference URL
                    </a>
                <?php else: ?>
                    <a href="download.php?id=<?php echo $r['id']; ?>" class="btn btn-primary btn-pill btn-sm">
                        Download File
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include "includes/footer.php"; ?>
