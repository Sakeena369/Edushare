<?php
require_once "config.php";
requireRole(['faculty', 'admin']);

$role = currentUserRole();

$deptFilter = null;
if ($role === 'faculty') {
    $st = $pdo->prepare("SELECT department FROM users WHERE id = :id");
    $st->execute(['id' => $_SESSION['user_id']]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    $deptFilter = $row['department'] ?? null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id && in_array($action, ['approve', 'reject'])) {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $stmt = $pdo->prepare("UPDATE resources SET status = :status WHERE id = :id");
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
    header("Location: review_resources.php");
    exit;
}

if ($role === 'faculty' && $deptFilter) {
    $stmt = $pdo->prepare("SELECT r.*, u.name as uploader_name FROM resources r 
                           JOIN users u ON r.uploader_id = u.id
                           WHERE r.status = 'pending' AND r.department = :dept
                           ORDER BY r.created_at DESC");
    $stmt->execute(['dept' => $deptFilter]);
} else {
    $stmt = $pdo->query("SELECT r.*, u.name as uploader_name FROM resources r 
                         JOIN users u ON r.uploader_id = u.id
                         WHERE r.status = 'pending'
                         ORDER BY r.created_at DESC");
}
$pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>
<section class="section-padding-top">
    <div class="container">
        <div class="mb-3">
            <h1 class="h5 fw-semibold mb-1">Review Resources</h1>
            <p class="small text-muted mb-0">
                Approve or reject uploaded resources to maintain quality and accuracy.
                <?php if ($role === 'faculty' && $deptFilter): ?>
                    (Showing resources for Department: <strong><?php echo htmlspecialchars($deptFilter); ?></strong>)
                <?php endif; ?>
            </p>
        </div>

        <?php if (!$pending): ?>
            <div class="glass-card text-center py-4">
                <p class="small text-muted mb-0">There are no resources pending review.</p>
            </div>
        <?php else: ?>
            <div class="list-group glass-list">
                <?php foreach ($pending as $r): ?>
                    <div class="list-group-item glass-card mb-2">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h2 class="h6 fw-semibold mb-1"><?php echo htmlspecialchars($r['title']); ?></h2>
                                <p class="small text-muted mb-1">
                                    Dept: <?php echo htmlspecialchars($r['department']); ?> ·
                                    Sem: <?php echo htmlspecialchars($r['semester']); ?> ·
                                    Subject: <?php echo htmlspecialchars($r['subject']); ?>
                                </p>
                                <p class="small text-muted mb-1">
                                    Uploaded by <?php echo htmlspecialchars($r['uploader_name']); ?>
                                    on <?php echo date('d M Y', strtotime($r['created_at'])); ?>
                                </p>
                                <?php if ($r['description']): ?>
                                    <p class="small mb-1"><?php echo nl2br(htmlspecialchars($r['description'])); ?></p>
                                <?php endif; ?>
                                <?php if ($r['keywords']): ?>
                                    <p class="small mb-1"><span class="text-muted">Keywords:</span> <?php echo htmlspecialchars($r['keywords']); ?></p>
                                <?php endif; ?>
                                <?php if ($r['file_type'] !== 'url'): ?>
                                    <a href="download.php?id=<?php echo $r['id']; ?>" class="small">Download file</a>
                                <?php else: ?>
                                    <a href="<?php echo htmlspecialchars($r['file_path']); ?>" target="_blank" class="small">Open URL</a>
                                <?php endif; ?>
                            </div>
                            <form method="post" class="ms-3">
                                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                <div class="btn-group-vertical btn-group-sm">
                                    <button class="btn btn-success btn-pill" name="action" value="approve" type="submit">Approve</button>
                                    <button class="btn btn-outline-danger btn-pill" name="action" value="reject" type="submit">Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include "includes/footer.php"; ?>
